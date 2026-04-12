<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Queue;
use App\Models\Counter;
use App\Services\Queue\QueueNumberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;


class KioskController extends Controller
{
    protected $queueNumberService;
    
    public function __construct(QueueNumberService $queueNumberService)
    {
        $this->queueNumberService = $queueNumberService;
    }
    
    /**
     * Display kiosk interface untuk ambil antrian
     */
    public function index()
    {
        // Dapatkan semua layanan aktif
        $services = Service::active()
            ->orderBy('display_order')
            ->get()
            ->groupBy('category');
        
        // Dapatkan informasi antrian untuk setiap kategori
        $queueInfo = [];
        foreach (['PICKUP_TRANSPORTASI', 'TRANSUP', 'SEWA_MOTOR'] as $category) {
            $queueInfo[$category] = $this->queueNumberService->getNextQueueInfo($category);
        }
        
        // Dapatkan counters aktif
        $activeCounters = Counter::online()->get();
        
        return view('kiosk.index', [
            'title' => 'Kiosk - Ambil Antrian',
            'systemName' => 'PORT-OJEK-V2',
            'services' => $services,
            'queueInfo' => $queueInfo,
            'activeCounters' => $activeCounters,
            'currentTime' => now()->format('H:i'),
            'currentDate' => now()->format('d F Y'),
        ]);
    }
    
    /**
     * API: Dapatkan layanan berdasarkan kategori
     */
    public function getServices(Request $request)
    {
        $category = $request->input('category');
        
        $services = Service::active();
        
        if ($category) {
            $services = $services->where('category', $category);
        }
        
        $services = $services->orderBy('display_order')->get();
        
        return response()->json([
            'success' => true,
            'services' => $services->map(function ($service) {
                return [
                    'id' => $service->id,
                    'name' => $service->name,
                    'full_name' => $service->full_name,
                    'category' => $service->category,
                    'price' => $service->price,
                    'formatted_price' => $service->price ? 'Rp ' . number_format($service->price, 0, ',', '.') : null,
                    'estimated_time' => $service->estimated_time,
                    'description' => $service->description,
                    'icon' => $service->icon,
                ];
            }),
        ]);
    }
    
    /**
     * Proses pengambilan nomor antrian
     */
    // public function takeNumber(Request $request)
    // {
    //     \Log::info('Kiosk takeNumber called', ['request' => $request->all()]);
        
    //     // Validasi input
    //     $validator = Validator::make($request->all(), [
    //         'service_id' => 'required|exists:services,id',
    //         'customer_name' => 'nullable|string|max:100',
    //         'customer_phone' => 'nullable|string|max:20',
    //         'customer_email' => 'nullable|email|max:100',
    //     ]);
        
    //     \Log::info('Validation result', [
    //         'passed' => $validator->passes(),
    //         'errors' => $validator->errors()->toArray()
    //     ]);
        
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validasi gagal',
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }
        
    //     try {
    //         \Log::info('Processing queue creation for service: ' . $request->service_id);
            
    //         // Dapatkan service
    //         $service = Service::findOrFail($request->service_id);
            
    //         // Generate queue number
    //         $queueData = $this->queueNumberService->generateQueueNumber($service);
            
    //         \Log::info('Generated queue data', $queueData);
            
    //         // Create queue
    //         $queue = Queue::create([
    //             'queue_number' => $queueData['queue_number'],
    //             'queue_prefix' => $queueData['queue_prefix'],
    //             'queue_sequence' => $queueData['queue_sequence'],
    //             'service_id' => $service->id,
    //             'customer_name' => $request->customer_name,
    //             'customer_phone' => $request->customer_phone,
    //             'customer_email' => $request->customer_email,
    //             'status' => Queue::STATUS_WAITING,
    //             'payment_status' => $service->price ? Queue::PAYMENT_PENDING : Queue::PAYMENT_FREE,
    //             'amount' => $service->price,
    //         ]);
            
    //         \Log::info('Queue created successfully', ['queue_id' => $queue->id]);

    //         // === KIRIM KE PYTHON PRINT SERVICE ===
    //         try {
    //             Http::timeout(2)->post('http://127.0.0.1:9100/print', [
    //                 'queue_number' => $queue->queue_number,
    //                 'service_name' => $service->full_name,
    //                 'customer_name' => $queue->customer_name,
    //                 'customer_phone' => $queue->customer_phone,
    //                 'date' => now()->format('d/m/Y'),
    //                 'time' => now()->format('H:i:s'),
    //                 'price_formatted' => $service->price
    //                     ? 'Rp ' . number_format($service->price, 0, ',', '.')
    //                     : 'GRATIS',
    //                 'estimated_wait_time_formatted' => '15 menit',
    //             ]);
    //         } catch (\Exception $e) {
    //             \Log::error('PRINT SERVICE ERROR: ' . $e->getMessage());
    //         }

            
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Nomor antrian berhasil diambil',
    //             'queue' => [
    //                 'id' => $queue->id,
    //                 'queue_number' => $queue->queue_number,
    //                 'service_name' => $service->full_name,
    //                 'estimated_wait_time' => 15, // Default
    //                 'estimated_wait_time_formatted' => '15 menit',
    //                 'created_at' => $queue->created_at->format('H:i:s'),
    //             ],
    //         ]);
            
    //     } catch (\Exception $e) {
    //         \Log::error('Error taking queue number: ' . $e->getMessage(), [
    //             'trace' => $e->getTraceAsString()
    //         ]);
            
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.',
    //             'error' => config('app.debug') ? $e->getMessage() : null,
    //         ], 500);
    //     }
    // }
    /**
     * Proses pengambilan nomor antrian dengan transaksi dan lock untuk menghindari race condition
     */
public function takeNumber(Request $request)
{
    $validator = Validator::make($request->all(), [
        'service_id' => 'required|exists:services,id',
        'customer_name' => 'nullable|string|max:100',
        'customer_phone' => 'nullable|string|max:20',
        'customer_email' => 'nullable|email|max:100',
        'priority' => 'nullable|integer|min:0|max:10',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors(),
        ], 422);
    }

    try {
        return DB::transaction(function () use ($request) {

            $service = Service::findOrFail($request->service_id);

            $prefix = $this->queueNumberService->getQueuePrefix($service->category);

            // 🔒 LOCK untuk hindari nomor double
            $lastSequence = Queue::where('queue_prefix', $prefix)
                ->whereDate('created_at', now())
                ->lockForUpdate()
                ->max('queue_sequence');

            $sequence = ($lastSequence ?? 0) + 1;

            $queueNumber = $prefix . str_pad($sequence, 3, '0', STR_PAD_LEFT);

            // 📊 Hitung estimasi
            $waitingCount = Queue::where('service_id', $service->id)
                ->where('status', 'waiting')
                ->count();

            $estimatedWait = $waitingCount * ($service->estimated_time ?? 10);

            $queue = Queue::create([
                'queue_number' => $queueNumber,
                'queue_prefix' => $prefix,
                'queue_sequence' => $sequence,
                'service_id' => $service->id,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'priority' => $request->priority ?? 0,
                'estimated_wait_time' => $estimatedWait,
                'status' => Queue::STATUS_WAITING,
                'payment_status' => $service->price
                    ? Queue::PAYMENT_PENDING
                    : Queue::PAYMENT_FREE,
                'amount' => $service->price,
            ]);

            // 🖨️ Print (optional)
            try {
                Http::timeout(2)->post('http://127.0.0.1:9100/print', [
                    'queue_number' => $queue->queue_number,
                    'service_name' => $service->full_name,
                    'customer_name' => $queue->customer_name,
                    'date' => now()->format('d/m/Y'),
                    'time' => now()->format('H:i:s'),
                    'price_formatted' => $service->price
                        ? 'Rp ' . number_format($service->price, 0, ',', '.')
                        : 'GRATIS',
                    'estimated_wait_time_formatted' => $this->formatWaitTime($estimatedWait),
                ]);
            } catch (\Exception $e) {
                \Log::error('PRINT ERROR: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Nomor antrian berhasil diambil',
                'queue' => [
                    'id' => $queue->id,
                    'queue_number' => $queue->queue_number,
                    'service_name' => $service->full_name,
                    'estimated_wait_time' => $estimatedWait,
                    'estimated_wait_time_formatted' => $this->formatWaitTime($estimatedWait),
                    'created_at' => $queue->created_at->format('H:i:s'),
                ],
            ]);
        });

    } catch (\Exception $e) {
        \Log::error('Queue Error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan sistem'
        ], 500);
    }
}
    
    /**
     * Cetak tiket antrian
     */
    // public function printTicket($queueId)
    // {
    //     try {
    //         $queue = Queue::findOrFail($queueId);
            
    //         // Generate receipt data
    //         $receiptData = $this->generateReceiptData($queue, $queue->service);
            
    //         // Untuk thermal printer (ESC/POS)
    //         $printerData = $this->formatForThermalPrinter($receiptData);
            
    //         // Simpan ke session untuk printer
    //         session(['print_job' => $printerData]);
            
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Data untuk cetak siap',
    //             'print_data' => $printerData,
    //             'receipt_data' => $receiptData,
    //         ]);
            
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Gagal memproses cetak tiket',
    //         ], 500);
    //     }
    // }

    public function printTicket($queueId)
    {
        $queue = Queue::with('service')->findOrFail($queueId);

        try {
            Http::timeout(2)->post('http://127.0.0.1:9100/print', [
                'queue_number' => $queue->queue_number,
                'service_name' => $queue->service->full_name,
                'customer_name' => $queue->customer_name,
                'customer_phone' => $queue->customer_phone,
                'date' => now()->format('d/m/Y'),
                'time' => now()->format('H:i:s'),
                'price_formatted' => $queue->amount
                    ? 'Rp ' . number_format($queue->amount, 0, ',', '.')
                    : 'GRATIS',
                'estimated_wait_time_formatted' => '15 menit',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Printer tidak tersedia'
            ], 500);
        }

        return response()->json(['success' => true]);
    }

    
    /**
     * Cek status antrian
     */
    public function checkStatus(Request $request)
    {
        $queueNumber = $request->input('queue_number');
        
        if (!$queueNumber) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor antrian tidak valid',
            ], 400);
        }
        
        $queue = Queue::where('queue_number', $queueNumber)
            ->with(['service', 'counter', 'driver'])
            ->first();
            
        if (!$queue) {
            return response()->json([
                'success' => false,
                'message' => 'Antrian tidak ditemukan',
            ], 404);
        }
        
        // Hitung antrian di depan
        $queuesAhead = Queue::where('service_id', $queue->service_id)
            ->where('status', 'waiting')
            ->where('queue_sequence', '<', $queue->queue_sequence)
            ->count();
            
        return response()->json([
            'success' => true,
            'queue' => [
                'queue_number' => $queue->queue_number,
                'service_name' => $queue->service->full_name,
                'status' => $queue->status,
                'status_label' => $queue->status_label,
                'status_color' => $queue->status_color,
                'called_at' => $queue->called_at ? $queue->called_at->format('H:i:s') : null,
                'counter' => $queue->counter ? [
                    'name' => $queue->counter->name,
                    'location' => $queue->counter->location,
                ] : null,
                'driver' => $queue->driver ? [
                    'name' => $queue->driver->name,
                    'phone' => $queue->driver->phone,
                ] : null,
                'queues_ahead' => $queuesAhead,
                'estimated_wait_time' => $queue->estimated_wait_time,
                'estimated_wait_time_formatted' => $this->formatWaitTime($queue->estimated_wait_time),
                'created_at' => $queue->created_at->format('H:i:s'),
            ],
        ]);
    }
    
    /**
     * Generate receipt data untuk tiket
     */
    private function generateReceiptData(Queue $queue, Service $service): array
    {
        $now = now();
        
        return [
            'queue_id' => $queue->id,
            'queue_number' => $queue->queue_number,
            'service_name' => $service->full_name,
            'customer_name' => $queue->customer_name,
            'customer_phone' => $queue->customer_phone,
            'date' => $now->format('d/m/Y'),
            'time' => $now->format('H:i:s'),
            'estimated_wait_time' => $queue->estimated_wait_time,
            'estimated_wait_time_formatted' => $this->formatWaitTime($queue->estimated_wait_time),
            'price' => $service->price,
            'price_formatted' => $service->price ? 'Rp ' . number_format($service->price, 0, ',', '.') : 'GRATIS',
            'barcode_data' => $queue->queue_number, // Untuk barcode generator
            'qr_data' => json_encode([
                'queue_id' => $queue->id,
                'queue_number' => $queue->queue_number,
                'service_id' => $service->id,
            ]),
            'company_info' => [
                'name' => Setting::getValue('app_name', 'PORT-OJEK-V2'),
                'address' => Setting::getValue('company_address', 'Pelabuhan Indonesia'),
                'phone' => Setting::getValue('company_phone', '(021) 12345678'),
            ],
            'instructions' => [
                '1. Tunggu di area tunggu yang tersedia.',
                '2. Perhatikan monitor display untuk panggilan antrian.',
                '3. Siapkan nomor antrian ketika dipanggil.',
                '4. Hubungi petugas jika ada pertanyaan.',
            ],
        ];
    }
    
    /**
     * Format data untuk thermal printer ESC/POS
     */
    private function formatForThermalPrinter(array $receiptData): string
    {
        $lines = [];
        
        // Company header
        $lines[] = str_repeat('=', 32);
        $lines[] = str_pad($receiptData['company_info']['name'], 32, ' ', STR_PAD_BOTH);
        $lines[] = str_pad('SISTEM ANTRIAN OJEK PELABUHAN', 32, ' ', STR_PAD_BOTH);
        $lines[] = str_repeat('=', 32);
        $lines[] = '';
        
        // Queue info
        $lines[] = str_pad('TIKET ANTRIAN', 32, ' ', STR_PAD_BOTH);
        $lines[] = str_repeat('-', 32);
        $lines[] = 'Nomor Antrian:';
        $lines[] = str_pad($receiptData['queue_number'], 32, ' ', STR_PAD_BOTH);
        $lines[] = '';
        
        // Service info
        $lines[] = 'Layanan:';
        $lines[] = wordwrap($receiptData['service_name'], 32, "\n");
        $lines[] = '';
        
        // Customer info
        if ($receiptData['customer_name']) {
            $lines[] = 'Nama: ' . substr($receiptData['customer_name'], 0, 26);
        }
        if ($receiptData['customer_phone']) {
            $lines[] = 'Telepon: ' . substr($receiptData['customer_phone'], 0, 23);
        }
        $lines[] = '';
        
        // Date and time
        $lines[] = 'Tanggal: ' . $receiptData['date'];
        $lines[] = 'Jam: ' . $receiptData['time'];
        $lines[] = '';
        
        // Price
        $lines[] = 'Biaya: ' . $receiptData['price_formatted'];
        $lines[] = '';
        
        // Wait time
        $lines[] = 'Estimasi Tunggu:';
        $lines[] = $receiptData['estimated_wait_time_formatted'];
        $lines[] = '';
        
        // Barcode area (placeholder)
        $lines[] = str_repeat('_', 32);
        $lines[] = '<< BARCODE AREA >>';
        $lines[] = str_repeat('_', 32);
        $lines[] = '';
        
        // Instructions
        $lines[] = str_repeat('-', 32);
        $lines[] = 'PETUNJUK:';
        foreach ($receiptData['instructions'] as $instruction) {
            $lines[] = wordwrap($instruction, 32, "\n");
        }
        $lines[] = str_repeat('-', 32);
        $lines[] = '';
        
        // Footer
        $lines[] = str_pad('TERIMA KASIH', 32, ' ', STR_PAD_BOTH);
        $lines[] = str_pad('SELAMAT JALAN', 32, ' ', STR_PAD_BOTH);
        $lines[] = str_repeat('=', 32);
        $lines[] = "\n\n\n\n\n"; // Paper cut
        
        return implode("\n", $lines);
    }
    
    /**
     * Format waktu tunggu
     */
    private function formatWaitTime($minutes): string
    {
        if ($minutes <= 0) {
            return 'Segera dipanggil';
        }
        
        if ($minutes < 60) {
            return $minutes . ' menit';
        }
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        if ($remainingMinutes == 0) {
            return $hours . ' jam';
        }
        
        return $hours . ' jam ' . $remainingMinutes . ' menit';
    }
    
    /**
     * Get dashboard data untuk kiosk (real-time)
     */
    public function dashboardData()
    {
        $data = [];
        
        // Get queue counts by category
        $categories = ['PICKUP_TRANSPORTASI', 'TRANSUP', 'SEWA_MOTOR'];
        
        foreach ($categories as $category) {
            $prefix = $this->queueNumberService->getQueuePrefix($category);
            
            $today = now()->format('Y-m-d');
            
            $data[$category] = [
                'waiting' => Queue::where('queue_prefix', $prefix)
                    ->whereDate('created_at', $today)
                    ->where('status', 'waiting')
                    ->count(),
                'processing' => Queue::where('queue_prefix', $prefix)
                    ->whereDate('created_at', $today)
                    ->whereIn('status', ['called', 'processing'])
                    ->count(),
                'completed' => Queue::where('queue_prefix', $prefix)
                    ->whereDate('created_at', $today)
                    ->where('status', 'completed')
                    ->count(),
                'next_queue' => $this->queueNumberService->getNextQueueInfo($category),
            ];
        }
        
        // Get active counters
        $data['active_counters'] = Counter::online()
            ->with('currentQueue')
            ->get()
            ->map(function ($counter) {
                return [
                    'id' => $counter->id,
                    'name' => $counter->name,
                    'location' => $counter->location,
                    'current_queue' => $counter->currentQueue ? [
                        'queue_number' => $counter->currentQueue->queue_number,
                        'service_name' => $counter->currentQueue->service->full_name,
                    ] : null,
                    'today_served' => $counter->today_served,
                    'status' => $counter->online_status,
                ];
            });
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'timestamp' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
 * Display kiosk fixed version (simplified)
 */
public function fixed()
{
    // Dapatkan semua layanan aktif
    $services = Service::active()
        ->orderBy('display_order')
        ->get()
        ->groupBy('category');
    
    return view('kiosk.fixed', [
        'title' => 'Kiosk - Ambil Antrian',
        'systemName' => 'PORT-OJEK-V2',
        'services' => $services,
    ]);
}
}