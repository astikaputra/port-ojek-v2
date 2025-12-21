<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Queue;
use App\Models\Driver;
use App\Models\Service;
use Carbon\Carbon;

class DriverQueueController extends Controller
{
    /**
     * Get available queues for driver
     */
    public function availableQueues(Request $request)
    {
        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        // Cek status driver
        if ($driver->status !== Driver::STATUS_AVAILABLE) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak dalam status tersedia. Status saat ini: ' . $driver->status_label
            ], 400);
        }

        // Validasi input
        $validator = Validator::make($request->all(), [
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'service_id' => 'nullable|exists:services,id',
            'limit' => 'nullable|integer|min:1|max:50',
            'max_distance' => 'nullable|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $latitude = $request->latitude ?? $driver->current_latitude;
        $longitude = $request->longitude ?? $driver->current_longitude;
        $limit = $request->limit ?? 20;
        $maxDistance = $request->max_distance ?? $driver->max_distance;

        // Query antrian yang tersedia
        $query = Queue::where('status', 'waiting')
            ->where('payment_status', 'paid')
            ->whereNull('driver_id')
            ->with(['service'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc');

        // Filter by service
        if ($request->service_id) {
            $query->where('service_id', $request->service_id);
        }

        $queues = $query->limit($limit)->get();

        // Filter berdasarkan jarak jika ada koordinat
        if ($latitude && $longitude) {
            $queues = $queues->filter(function ($queue) use ($latitude, $longitude, $maxDistance) {
                // Cek apakah service memiliki lokasi pickup
                $service = Service::find($queue->service_id);
                if (!$service || !$service->pickup_latitude || !$service->pickup_longitude) {
                    return false; // Skip jika tidak ada lokasi
                }

                $distance = $this->calculateDistance(
                    $latitude,
                    $longitude,
                    $service->pickup_latitude,
                    $service->pickup_longitude
                );

                return $distance <= $maxDistance;
            })->values();
        }

        // Format response
        $formattedQueues = $queues->map(function ($queue) use ($latitude, $longitude) {
            $service = Service::find($queue->service_id);
            $pickupLocation = $service ? [
                'latitude' => $service->pickup_latitude,
                'longitude' => $service->pickup_longitude,
                'address' => $service->pickup_address
            ] : null;

            $data = [
                'id' => $queue->id,
                'queue_number' => $queue->queue_number,
                'customer_name' => $queue->customer_name,
                'customer_phone' => $queue->customer_phone,
                'service' => [
                    'id' => $service->id ?? null,
                    'name' => $service->name ?? 'Unknown Service',
                    'description' => $service->description ?? null,
                    'pickup_location' => $pickupLocation
                ],
                'amount' => $queue->amount,
                'priority' => $queue->priority,
                'waiting_time' => $queue->created_at->diffInMinutes(Carbon::now()) . ' menit',
                'estimated_wait_time' => $queue->estimated_wait_time,
                'notes' => $queue->notes,
                'created_at' => $queue->created_at->format('H:i')
            ];

            // Tambahkan jarak jika ada koordinat dan lokasi pickup
            if ($latitude && $longitude && $pickupLocation && $pickupLocation['latitude']) {
                $distance = $this->calculateDistance(
                    $latitude,
                    $longitude,
                    $pickupLocation['latitude'],
                    $pickupLocation['longitude']
                );
                $data['distance'] = [
                    'km' => round($distance, 2),
                    'text' => round($distance, 1) . ' km',
                    'estimation' => $this->estimateTravelTime($distance)
                ];
            }

            return $data;
        });

        // Urutkan berdasarkan jarak jika ada koordinat
        if ($latitude && $longitude) {
            $formattedQueues = $formattedQueues->sortBy('distance.km')->values();
        }

        return response()->json([
            'success' => true,
            'data' => $formattedQueues,
            'meta' => [
                'total' => $formattedQueues->count(),
                'driver' => [
                    'status' => $driver->status,
                    'status_label' => $driver->status_label,
                    'max_distance' => $driver->max_distance,
                    'accepts_auto_assign' => $driver->accepts_auto_assign,
                    'location' => [
                        'latitude' => $latitude,
                        'longitude' => $longitude
                    ]
                ]
            ]
        ]);
    }

    /**
     * Take/assign queue to driver (menggunakan method dari model Driver)
     */
    public function takeQueue(Request $request, $queueId)
    {
        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        // Cek status driver
        if ($driver->status !== Driver::STATUS_AVAILABLE) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak dalam status tersedia. Status saat ini: ' . $driver->status_label
            ], 400);
        }

        // Cek apakah driver sudah memiliki antrian aktif
        if ($driver->current_queue) {
            return response()->json([
                'success' => false,
                'message' => 'Anda masih memiliki antrian aktif: ' . $driver->current_queue->queue_number
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Lock antrian untuk prevent race condition
            $queue = Queue::where('id', $queueId)
                ->where('status', 'waiting')
                ->whereNull('driver_id')
                ->where('payment_status', 'paid')
                ->lockForUpdate()
                ->first();

            if (!$queue) {
                throw new \Exception('Antrian tidak tersedia atau sudah diambil');
            }

            // Gunakan method assignQueue dari model Driver
            if ($driver->assignQueue($queueId)) {
                DB::commit();
                
                // Reload queue dengan relationship
                $queue = Queue::with(['service'])->find($queueId);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Antrian berhasil diambil',
                    'data' => [
                        'queue' => [
                            'id' => $queue->id,
                            'queue_number' => $queue->queue_number,
                            'customer_name' => $queue->customer_name,
                            'customer_phone' => $queue->customer_phone,
                            'customer_email' => $queue->customer_email,
                            'service' => [
                                'name' => $queue->service->name ?? 'Unknown',
                                'description' => $queue->service->description ?? null
                            ],
                            'amount' => $queue->amount,
                            'estimated_wait_time' => $queue->estimated_wait_time,
                            'notes' => $queue->notes,
                            'called_at' => $queue->called_at->format('H:i:s'),
                            'status' => $queue->status,
                            'status_label' => $this->getStatusLabel($queue->status)
                        ],
                        'driver' => [
                            'status' => $driver->status,
                            'status_label' => $driver->status_label,
                            'driver_id' => $driver->driver_id
                        ]
                    ]
                ]);
            } else {
                throw new \Exception('Gagal menugaskan antrian');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil antrian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Start processing queue (setelah driver sampai di lokasi)
     */
    public function startQueue(Request $request, $queueId)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        $queue = Queue::where('id', $queueId)
            ->where('driver_id', $user->id)
            ->where('status', 'called')
            ->first();

        if (!$queue) {
            return response()->json([
                'success' => false,
                'message' => 'Antrian tidak ditemukan atau tidak dalam status called'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Update antrian
            $queue->update([
                'status' => 'processing',
                'processing_at' => Carbon::now(),
                'notes' => $request->notes ? 
                    ($queue->notes . "\n[Driver start] " . $request->notes) : 
                    $queue->notes
            ]);

            // Update lokasi driver jika ada
            if ($request->latitude && $request->longitude) {
                $driver->updateLocation($request->latitude, $request->longitude);
            }

            // Log activity
            $queue->logs()->create([
                'action' => 'started',
                'description' => 'Driver memulai proses antrian',
                'user_id' => $user->id,
                'user_type' => 'driver'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Proses antrian dimulai',
                'data' => [
                    'queue_number' => $queue->queue_number,
                    'status' => $queue->status,
                    'status_label' => $this->getStatusLabel($queue->status),
                    'started_at' => $queue->processing_at->format('H:i:s'),
                    'customer' => [
                        'name' => $queue->customer_name,
                        'phone' => $queue->customer_phone
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memulai antrian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Complete queue (menggunakan method dari model Driver)
     */
    public function completeQueue(Request $request, $queueId)
    {
        $validator = Validator::make($request->all(), [
            'actual_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'customer_rating' => 'nullable|integer|min:1|max:5',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        $queue = Queue::where('id', $queueId)
            ->where('driver_id', $user->id)
            ->where('status', 'processing')
            ->first();

        if (!$queue) {
            return response()->json([
                'success' => false,
                'message' => 'Antrian tidak ditemukan atau tidak dalam status processing'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Update amount jika ada actual_amount
            if ($request->actual_amount && $request->actual_amount != $queue->amount) {
                $queue->update(['actual_amount' => $request->actual_amount]);
            }

            $actualAmount = $request->actual_amount ?? $queue->amount;
            
            // Hitung komisi driver
            $commissionRate = $driver->commission_rate ?? 20.00;
            $driverEarnings = ($actualAmount * $commissionRate) / 100;

            // Gunakan method completeQueue dari model Driver
            if ($driver->completeQueue($queueId)) {
                // Update additional data
                $queue->update([
                    'completed_at' => Carbon::now(),
                    'notes' => $request->notes ? 
                        ($queue->notes . "\n[Driver complete] " . $request->notes) : 
                        $queue->notes,
                    'customer_rating' => $request->customer_rating
                ]);

                // Update lokasi jika ada
                if ($request->latitude && $request->longitude) {
                    $driver->updateLocation($request->latitude, $request->longitude);
                }

                // Update rating driver jika ada
                if ($request->customer_rating) {
                    $driver->calculateNewRating($request->customer_rating);
                }

                // Log activity
                $queue->logs()->create([
                    'action' => 'completed',
                    'description' => 'Driver menyelesaikan antrian',
                    'user_id' => $user->id,
                    'user_type' => 'driver',
                    'data' => [
                        'amount' => $actualAmount,
                        'driver_earnings' => $driverEarnings
                    ]
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Antrian berhasil diselesaikan',
                    'data' => [
                        'queue' => [
                            'queue_number' => $queue->queue_number,
                            'status' => $queue->status,
                            'status_label' => $this->getStatusLabel($queue->status),
                            'completed_at' => $queue->completed_at->format('H:i:s'),
                            'amount' => $actualAmount,
                            'duration' => $this->calculateDuration($queue->processing_at, $queue->completed_at)
                        ],
                        'driver' => [
                            'earnings' => $driverEarnings,
                            'total_earnings' => $driver->total_earnings,
                            'today_earnings' => $driver->today_earnings,
                            'today_commission' => $driver->today_commission,
                            'total_rides' => $driver->total_rides,
                            'completed_rides' => $driver->completed_rides,
                            'rating' => $driver->rating,
                            'status' => $driver->status,
                            'status_label' => $driver->status_label
                        ]
                    ]
                ]);
            } else {
                throw new \Exception('Gagal menyelesaikan antrian');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyelesaikan antrian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel queue
     */
    public function cancelQueue(Request $request, $queueId)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        $queue = Queue::where('id', $queueId)
            ->where('driver_id', $user->id)
            ->whereIn('status', ['called', 'processing'])
            ->first();

        if (!$queue) {
            return response()->json([
                'success' => false,
                'message' => 'Antrian tidak ditemukan'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Update antrian
            $queue->update([
                'status' => 'cancelled',
                'cancelled_at' => Carbon::now(),
                'notes' => $queue->notes . "\n[Dibatalkan driver] " . $request->reason
            ]);

            // Update driver stats
            $driver->increment('cancelled_rides');
            $driver->setStatus(Driver::STATUS_AVAILABLE);

            // Update lokasi jika ada
            if ($request->latitude && $request->longitude) {
                $driver->updateLocation($request->latitude, $request->longitude);
            }

            // Log activity
            $queue->logs()->create([
                'action' => 'cancelled',
                'description' => 'Driver membatalkan antrian: ' . $request->reason,
                'user_id' => $user->id,
                'user_type' => 'driver'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Antrian berhasil dibatalkan',
                'data' => [
                    'queue_number' => $queue->queue_number,
                    'status' => $queue->status,
                    'status_label' => $this->getStatusLabel($queue->status),
                    'reason' => $request->reason,
                    'driver_status' => $driver->status,
                    'driver_status_label' => $driver->status_label
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan antrian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get driver's active queue
     */
    public function activeQueue()
    {
        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        $queue = $driver->current_queue;

        if (!$queue) {
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'Tidak ada antrian aktif'
            ]);
        }

        // Load relationships
        $queue->load(['service']);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $queue->id,
                'queue_number' => $queue->queue_number,
                'customer' => [
                    'name' => $queue->customer_name,
                    'phone' => $queue->customer_phone,
                    'email' => $queue->customer_email
                ],
                'service' => [
                    'name' => $queue->service->name ?? 'Unknown',
                    'description' => $queue->service->description ?? null
                ],
                'amount' => $queue->amount,
                'status' => $queue->status,
                'status_label' => $this->getStatusLabel($queue->status),
                'timeline' => [
                    'created_at' => $queue->created_at->format('H:i'),
                    'called_at' => $queue->called_at ? $queue->called_at->format('H:i:s') : null,
                    'processing_at' => $queue->processing_at ? $queue->processing_at->format('H:i:s') : null,
                    'estimated_completion_time' => $queue->estimated_completion_time ? 
                        $queue->estimated_completion_time->format('H:i:s') : null
                ],
                'waiting_time' => $queue->created_at->diffInMinutes(Carbon::now()) . ' menit',
                'notes' => $queue->notes
            ]
        ]);
    }

    /**
     * Get driver's queue history
     */
    public function queueHistory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'nullable|in:completed,cancelled,no_show',
            'date' => 'nullable|date',
            'limit' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        $limit = $request->limit ?? 20;
        $page = $request->page ?? 1;

        $query = $driver->queues()
            ->whereIn('status', ['completed', 'cancelled', 'no_show'])
            ->with(['service'])
            ->orderBy('created_at', 'desc');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $total = $query->count();
        $queues = $query->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        $formattedQueues = $queues->map(function ($queue) {
            return [
                'id' => $queue->id,
                'queue_number' => $queue->queue_number,
                'customer_name' => $queue->customer_name,
                'customer_phone' => $queue->customer_phone,
                'service_name' => $queue->service->name ?? 'Unknown',
                'amount' => $queue->amount,
                'actual_amount' => $queue->actual_amount,
                'status' => $queue->status,
                'status_label' => $this->getStatusLabel($queue->status),
                'date' => $queue->created_at->format('Y-m-d'),
                'time' => $queue->created_at->format('H:i'),
                'completed_at' => $queue->completed_at ? $queue->completed_at->format('H:i:s') : null,
                'cancelled_at' => $queue->cancelled_at ? $queue->cancelled_at->format('H:i:s') : null,
                'notes' => $queue->notes,
                'duration' => $queue->processing_at && $queue->completed_at ? 
                    $this->calculateDuration($queue->processing_at, $queue->completed_at) : null
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formattedQueues,
            'meta' => [
                'total' => $total,
                'per_page' => $limit,
                'current_page' => $page,
                'last_page' => ceil($total / $limit),
                'stats' => [
                    'total_earnings' => $driver->total_earnings,
                    'today_earnings' => $driver->today_earnings,
                    'total_rides' => $driver->total_rides,
                    'completed_rides' => $driver->completed_rides,
                    'cancelled_rides' => $driver->cancelled_rides
                ]
            ]
        ]);
    }

    /**
     * Get driver's today earnings summary
     */
    public function todayEarnings()
    {
        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        // Get today's completed queues
        $todayQueues = $driver->queues()
            ->where('status', 'completed')
            ->whereDate('completed_at', Carbon::today())
            ->get();

        $summary = [
            'total_queues' => $todayQueues->count(),
            'total_amount' => $todayQueues->sum('amount'),
            'total_commission' => $todayQueues->sum(function($queue) use ($driver) {
                return ($queue->actual_amount ?? $queue->amount) * ($driver->commission_rate / 100);
            }),
            'average_per_queue' => $todayQueues->count() > 0 ? 
                $todayQueues->avg('amount') : 0,
            'queues' => $todayQueues->map(function($queue) use ($driver) {
                return [
                    'queue_number' => $queue->queue_number,
                    'customer_name' => $queue->customer_name,
                    'amount' => $queue->amount,
                    'commission' => ($queue->actual_amount ?? $queue->amount) * ($driver->commission_rate / 100),
                    'completed_at' => $queue->completed_at->format('H:i')
                ];
            })
        ];

        return response()->json([
            'success' => true,
            'data' => $summary
        ]);
    }

    /**
     * Helper: Calculate distance between two coordinates (Haversine formula)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) + 
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * 
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }

    /**
     * Helper: Estimate travel time
     */
    private function estimateTravelTime($distanceKm)
    {
        // Asumsi kecepatan rata-rata 40 km/jam dalam kota
        $averageSpeed = 40; // km/h
        $timeHours = $distanceKm / $averageSpeed;
        $timeMinutes = round($timeHours * 60);
        
        return $timeMinutes . ' menit';
    }

    /**
     * Helper: Calculate duration between two timestamps
     */
    private function calculateDuration($start, $end)
    {
        if (!$start || !$end) {
            return null;
        }

        $start = Carbon::parse($start);
        $end = Carbon::parse($end);
        
        $minutes = $end->diffInMinutes($start);
        
        if ($minutes < 60) {
            return $minutes . ' menit';
        } else {
            $hours = floor($minutes / 60);
            $remainingMinutes = $minutes % 60;
            return $hours . ' jam ' . $remainingMinutes . ' menit';
        }
    }

    /**
     * Helper: Get status label
     */
    private function getStatusLabel($status)
    {
        $labels = [
            'waiting' => 'Menunggu',
            'called' => 'Dipanggil',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'skipped' => 'Dilewati',
            'no_show' => 'Tidak Hadir'
        ];

        return $labels[$status] ?? $status;
    }
}