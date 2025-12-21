<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Driver;
use Carbon\Carbon;

class DriverAuthController extends Controller
{
    /**
     * Login driver
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required_without:phone|email',
            'phone' => 'required_without:email|string',
            'password' => 'required|string',
            'device_token' => 'nullable|string',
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

        // Cari user by email atau phone
        $user = User::where(function($query) use ($request) {
                if ($request->email) {
                    $query->where('email', $request->email);
                } elseif ($request->phone) {
                    $query->where('phone', $request->phone);
                }
            })
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email/telepon atau password salah'
            ], 401);
        }

        // Check if user is a driver
        $driver = $user->driver;
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Akun ini bukan driver'
            ], 403);
        }

        // Check driver license and insurance validity
        if (!$driver->has_valid_license) {
            return response()->json([
                'success' => false,
                'message' => 'Lisensi driver telah kadaluarsa'
            ], 403);
        }

        if (!$driver->has_valid_insurance) {
            return response()->json([
                'success' => false,
                'message' => 'Asuransi driver telah kadaluarsa'
            ], 403);
        }

        // Update driver status and location
        $updateData = [
            'device_token' => $request->device_token,
            'status' => Driver::STATUS_AVAILABLE,
            'location_updated_at' => Carbon::now()
        ];

        if ($request->has('latitude') && $request->has('longitude')) {
            $driver->updateLocation($request->latitude, $request->longitude);
        }

        $driver->update($updateData);

        // Create token
        $token = $user->createToken('driver-token', ['driver'])->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone
                ],
                'driver' => [
                    'driver_id' => $driver->driver_id,
                    'status' => $driver->status,
                    'status_label' => $driver->status_label,
                    'status_color' => $driver->status_color,
                    'vehicle' => [
                        'brand' => $driver->vehicle_brand,
                        'model' => $driver->vehicle_model,
                        'year' => $driver->vehicle_year,
                        'color' => $driver->vehicle_color
                    ],
                    'rating' => $driver->rating,
                    'total_rides' => $driver->total_rides,
                    'completed_rides' => $driver->completed_rides,
                    'cancelled_rides' => $driver->cancelled_rides,
                    'total_earnings' => $driver->total_earnings,
                    'today_earnings' => $driver->today_earnings,
                    'commission_rate' => $driver->commission_rate,
                    'current_location' => [
                        'latitude' => $driver->current_latitude,
                        'longitude' => $driver->current_longitude
                    ],
                    'validations' => [
                        'license' => $driver->has_valid_license,
                        'insurance' => $driver->has_valid_insurance
                    ]
                ]
            ]
        ]);
    }

    /**
     * Logout driver
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        if ($user->driver) {
            $user->driver->setStatus(Driver::STATUS_OFFLINE);
        }
        
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }

    /**
     * Update driver status
     */
    public function updateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:available,busy,offline,break',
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

        // Cek jika ingin ubah ke available tapi sedang ada antrian aktif
        if ($request->status === Driver::STATUS_AVAILABLE && $driver->current_queue) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa mengubah status ke tersedia karena masih ada antrian aktif: ' . 
                            $driver->current_queue->queue_number
            ], 400);
        }

        $driver->setStatus($request->status);

        // Update location if provided
        if ($request->has('latitude') && $request->has('longitude')) {
            $driver->updateLocation($request->latitude, $request->longitude);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diupdate',
            'data' => [
                'status' => $driver->status,
                'status_label' => $driver->status_label,
                'status_color' => $driver->status_color,
                'current_location' => [
                    'latitude' => $driver->current_latitude,
                    'longitude' => $driver->current_longitude
                ]
            ]
        ]);
    }

    /**
     * Update driver location
     */
    public function updateLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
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

        $driver->updateLocation($request->latitude, $request->longitude);

        return response()->json([
            'success' => true,
            'message' => 'Lokasi berhasil diupdate',
            'data' => [
                'latitude' => $driver->current_latitude,
                'longitude' => $driver->current_longitude,
                'updated_at' => $driver->location_updated_at
            ]
        ]);
    }

    /**
     * Get driver profile
     */
    public function profile()
    {
        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'avatar' => $user->avatar
                ],
                'driver' => [
                    'driver_id' => $driver->driver_id,
                    'status' => $driver->status,
                    'status_label' => $driver->status_label,
                    'status_color' => $driver->status_color,
                    'vehicle' => [
                        'brand' => $driver->vehicle_brand,
                        'model' => $driver->vehicle_model,
                        'year' => $driver->vehicle_year,
                        'color' => $driver->vehicle_color,
                        'photo' => $driver->vehicle_photo,
                        'license_number' => $driver->license_number,
                        'license_expiry' => $driver->license_expiry,
                        'insurance_number' => $driver->insurance_number,
                        'insurance_expiry' => $driver->insurance_expiry
                    ],
                    'stats' => [
                        'rating' => $driver->rating,
                        'total_rides' => $driver->total_rides,
                        'completed_rides' => $driver->completed_rides,
                        'cancelled_rides' => $driver->cancelled_rides,
                        'total_earnings' => $driver->total_earnings,
                        'today_earnings' => $driver->today_earnings,
                        'today_commission' => $driver->today_commission,
                        'commission_rate' => $driver->commission_rate
                    ],
                    'settings' => [
                        'accepts_auto_assign' => $driver->accepts_auto_assign,
                        'max_distance' => $driver->max_distance,
                        'whatsapp_number' => $driver->whatsapp_number,
                        'telegram_chat_id' => $driver->telegram_chat_id
                    ],
                    'location' => [
                        'latitude' => $driver->current_latitude,
                        'longitude' => $driver->current_longitude,
                        'updated_at' => $driver->location_updated_at
                    ],
                    'validations' => [
                        'license' => $driver->has_valid_license,
                        'insurance' => $driver->has_valid_insurance
                    ],
                    'current_queue' => $driver->current_queue ? [
                        'id' => $driver->current_queue->id,
                        'queue_number' => $driver->current_queue->queue_number,
                        'customer_name' => $driver->current_queue->customer_name,
                        'status' => $driver->current_queue->status
                    ] : null
                ]
            ]
        ]);
    }

    /**
     * Update driver settings
     */
    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'accepts_auto_assign' => 'nullable|boolean',
            'max_distance' => 'nullable|integer|min:1|max:50',
            'whatsapp_number' => 'nullable|string',
            'telegram_chat_id' => 'nullable|string'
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

        $driver->update($request->only([
            'accepts_auto_assign',
            'max_distance',
            'whatsapp_number',
            'telegram_chat_id'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan berhasil diupdate',
            'data' => [
                'accepts_auto_assign' => $driver->accepts_auto_assign,
                'max_distance' => $driver->max_distance,
                'whatsapp_number' => $driver->whatsapp_number,
                'telegram_chat_id' => $driver->telegram_chat_id
            ]
        ]);
    }

    /**
     * Get driver dashboard stats
     */
    public function dashboard()
    {
        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak ditemukan'
            ], 404);
        }

        // Get today's queues
        $todayQueues = $driver->queues()
            ->whereDate('created_at', Carbon::today())
            ->get();

        // Calculate stats
        $todayStats = [
            'total' => $todayQueues->count(),
            'completed' => $todayQueues->where('status', 'completed')->count(),
            'cancelled' => $todayQueues->where('status', 'cancelled')->count(),
            'earning' => $todayQueues->where('status', 'completed')
                ->sum('amount') * ($driver->commission_rate / 100)
        ];

        // Get weekly earnings
        $weeklyEarnings = $driver->queues()
            ->where('status', 'completed')
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->selectRaw('DAYNAME(created_at) as day, SUM(amount * ?) as earnings', [$driver->commission_rate / 100])
            ->groupBy('day')
            ->pluck('earnings', 'day');

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'total_rides' => $driver->total_rides,
                    'completed_rides' => $driver->completed_rides,
                    'cancelled_rides' => $driver->cancelled_rides,
                    'rating' => $driver->rating,
                    'total_earnings' => $driver->total_earnings,
                    'today_earnings' => $driver->today_earnings
                ],
                'today' => $todayStats,
                'weekly_earnings' => $weeklyEarnings,
                'status' => [
                    'current' => $driver->status,
                    'label' => $driver->status_label,
                    'color' => $driver->status_color
                ],
                'current_queue' => $driver->current_queue ? [
                    'queue_number' => $driver->current_queue->queue_number,
                    'customer_name' => $driver->current_queue->customer_name,
                    'status' => $driver->current_queue->status
                ] : null
            ]
        ]);
    }
}