<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Kiosk\KioskController;
use App\Http\Controllers\Display\DisplayController;
use App\Http\Controllers\Driver\DriverViewController;
use App\Http\Controllers\Driver\DriverQueueViewController;
use App\Http\Controllers\Driver\DriverProfileController;
use App\Http\Controllers\Loket\LoketController;
use App\Http\Controllers\Telegram\TelegramQueueController;






/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Auth routes
require __DIR__.'/auth.php';

// Admin routes
require __DIR__.'/admin.php';

// Driver routes
require __DIR__.'/driver.php';

// Driver Web Routes

// Route::prefix('driver')->name('driver.')->group(function () {
//     // Authentication
//     Route::get('login', [DriverViewController::class, 'showLoginForm'])->name('login');
//     Route::post('login', [DriverAuthController::class, 'login'])->name('login.submit');
    
    // Protected Routes
   // Route::middleware(['auth:sanctum', 'driver'])->group(function () {
   // Route::prefix('driver')->name('driver.')->group(function () {
   // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

   // Driver Web Routes
// routes/web.php



// Route::prefix('driver')->name('driver.')->middleware(['auth', 'driver'])->group(function () {
//     // Dashboard
//     Route::get('dashboard', [DriverViewController::class, 'dashboard'])->name('dashboard');

//     // Queues
//     Route::get('queues/available', [DriverQueueViewController::class, 'available'])->name('queues.available');
//     Route::get('queues/active', [DriverQueueViewController::class, 'active'])->name('queues.active');
//     Route::get('queues/history', [DriverQueueViewController::class, 'history'])->name('queues.history');

//     // Queue Actions
//     Route::post('queues/{queue}/take', [DriverQueueViewController::class, 'take'])->name('queues.take');
//     Route::post('queues/{queue}/start', [DriverQueueViewController::class, 'start'])->name('queues.start');
//     Route::post('queues/{queue}/complete', [DriverQueueViewController::class, 'complete'])->name('queues.complete');
//     Route::post('queues/{queue}/cancel', [DriverQueueViewController::class, 'cancel'])->name('queues.cancel');

//     // Profile
//     Route::get('profile', [DriverProfileController::class, 'index'])->name('profile');
//     Route::post('profile/update', [DriverProfileController::class, 'update'])->name('profile.update');
//     Route::post('vehicle/update', [DriverProfileController::class, 'updateVehicle'])->name('vehicle.update');
//     Route::post('license/update', [DriverProfileController::class, 'updateLicense'])->name('license.update');
//     Route::post('insurance/update', [DriverProfileController::class, 'updateInsurance'])->name('insurance.update');

//     // Settings - menggunakan DriverViewController
//     Route::get('settings', [DriverViewController::class, 'settings'])->name('settings');
//     Route::post('settings/update', [DriverViewController::class, 'updateSettings'])->name('settings.update');

//     // Status & Location
//     Route::post('status/update', [DriverViewController::class, 'updateStatus'])->name('update.status');
//     Route::post('location/update', [DriverViewController::class, 'updateLocation'])->name('update.location');

//     // Logout
//     Route::post('logout', [DriverProfileController::class, 'logout'])->name('logout');
// });

// Driver Routes Sederhana
// Route::prefix('driver')->name('driver.')->group(function () {
//     Route::view('login', 'driver.auth.login')->name('login');
//     Route::view('dashboard', 'driver.dashboard')->name('dashboard');
//     Route::view('profile', 'driver.profile')->name('profile');
//     Route::view('settings', 'driver.settings')->name('settings');
//     Route::view('queues/available', 'driver.queues.available')->name('queues.available');
//     Route::view('queues/active', 'driver.queues.active')->name('queues.active');
//     Route::view('queues/history', 'driver.queues.history')->name('queues.history');
// });
    
// Atau route sederhana untuk testing
    Route::get('/test', function () {
        return 'Admin Test Page';
    });

// routes/web.php
//Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {


Route::get('/admin/test1', function() {
    return 'Admin test route';
})->middleware(['auth', 'admin']);


// Kiosk routes
// Route::prefix('kiosk')->group(function () {
//     Route::get('/', [App\Http\Controllers\Kiosk\KioskController::class, 'index'])->name('kiosk.index');
//     Route::post('/take-number', [App\Http\Controllers\Kiosk\KioskController::class, 'takeNumber'])->name('kiosk.take-number');
//     Route::get('/print/{queue}', [App\Http\Controllers\Kiosk\KioskController::class, 'printTicket'])->name('kiosk.print');
//     Route::get('/check-status', [App\Http\Controllers\Kiosk\KioskController::class, 'checkStatus'])->name('kiosk.check-status');
//     Route::get('/dashboard-data', [App\Http\Controllers\Kiosk\KioskController::class, 'dashboardData'])->name('kiosk.dashboard-data');
//     Route::get('/services', [App\Http\Controllers\Kiosk\KioskController::class, 'getServices'])->name('kiosk.services');
// });

// API Routes for Kiosk
Route::prefix('api')->group(function () {
    Route::get('/services/{id}', function ($id) {
        $service = \App\Models\Service::find($id);
        
        if (!$service) {
            return response()->json(['error' => 'Service not found'], 404);
        }
        
        return response()->json([
            'id' => $service->id,
            'name' => $service->name,
            'full_name' => $service->full_name,
            'category' => $service->category,
            'price' => $service->price,
            'estimated_time' => $service->estimated_time,
            'description' => $service->description,
        ]);
    });
});

//Route::get('/test-kiosk', [App\Http\Controllers\TestController::class, 'testKiosk']);

// Di routes/web.php Debug
Route::get('/debug/kiosk', function () {
    // Test langsung tanpa form
    $service = \App\Models\Service::first();
    
    $queueService = new \App\Services\Queue\QueueNumberService();
    $queueData = $queueService->generateQueueNumber($service);
    
    $queue = \App\Models\Queue::create([
        'queue_number' => $queueData['queue_number'],
        'queue_prefix' => $queueData['queue_prefix'],
        'queue_sequence' => $queueData['queue_sequence'],
        'service_id' => $service->id,
        'customer_name' => 'Test dari Debug',
        'status' => 'waiting',
    ]);
    
    return response()->json([
        'success' => true,
        'message' => 'Test queue created',
        'queue' => $queue,
    ]);
});

Route::get('/debug/form-test', function () { 
    return view('kiosk.debug-form');
});

// Display routes
Route::prefix('display')->group(function () {
    Route::get('/', [App\Http\Controllers\Display\DisplayController::class, 'index'])->name('display.index');
});

// Kiosk routes
Route::prefix('kiosk')->group(function () {
    Route::get('/', [App\Http\Controllers\Kiosk\KioskController::class, 'index'])->name('kiosk.index');
    Route::post('/take-number', [App\Http\Controllers\Kiosk\KioskController::class, 'takeNumber'])->name('kiosk.take-number');
    Route::get('/print/{queue}', [App\Http\Controllers\Kiosk\KioskController::class, 'printTicket'])->name('kiosk.print');
    Route::get('/check-status', [App\Http\Controllers\Kiosk\KioskController::class, 'checkStatus'])->name('kiosk.check-status');
    Route::get('/dashboard-data', [App\Http\Controllers\Kiosk\KioskController::class, 'dashboardData'])->name('kiosk.dashboard-data');
    Route::get('/services', [App\Http\Controllers\Kiosk\KioskController::class, 'getServices'])->name('kiosk.services');
});

// Public API (akan dibuat nanti)
Route::prefix('api')->group(function () {
    Route::get('/queue/current', function () {
        return response()->json([
            'queues' => [],
            'timestamp' => now()
        ]);
    });
});

// Driver bot webhook (akan dibuat nanti)
// Route::prefix('webhook')->group(function () {
//     Route::post('/telegram', function () {
//         return response()->json(['status' => 'ok']);
//     });
//     Route::post('/whatsapp', function () {
//         return response()->json(['status' => 'ok']);
//     });

// });

//Route::post('/telegram/webhook', [TelegramQueueController::class, 'handle']);
Route::post('/telegram/webhook', TelegramQueueController::class)
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

// Loket routes

    // Route::get('/loket/{counter}', 
    //     [LoketController::class, 'show']
    // )->name('counter.show');

Route::prefix('loket')->group(function () {
    Route::get('{id}', [LoketController::class, 'show'])->name('loket.show');

    Route::post('{id}/call-next', [LoketController::class, 'callNext']);
    Route::post('{id}/process', [LoketController::class, 'process']);
    Route::post('{id}/finish', [LoketController::class, 'finish']);
    Route::post('{id}/recall', [LoketController::class, 'recall']);
    Route::post('{id}/skip', [LoketController::class, 'skip']);
    
});

Route::get('/test-event', function () {
    $queue = \App\Models\Queue::with(['counter', 'driver.user'])->first();
    if ($queue) {
        event(new \App\Events\QueueCalled($queue));
        return "Event sent for queue: " . $queue->queue_number;
    }
    return "No queue found";
});

// routes/web.php
Route::get('/test-driver-take/{queue_id}', function($queue_id) {
    $driver = \App\Models\Driver::first();
    $queue = \App\Models\Queue::find($queue_id);
    
    if (!$driver || !$queue) {
        return response()->json(['error' => 'Data tidak ditemukan'], 404);
    }
    
    // Simulasi driver mengambil antrian
    $queue->update([
        'driver_id' => $driver->id,
        'status' => 'called',
        'called_at' => now(),
    ]);
    
    $queue->load(['counter', 'driver.user']);
    
    // Broadcast event
    broadcast(new \App\Events\QueueCalled($queue));
    
    return response()->json([
        'success' => true,
        'message' => 'Test event sent',
        'queue' => [
            'number' => $queue->queue_number,
            'counter' => $queue->counter->name ?? 'Test Counter',
            'driver' => $queue->driver->name ?? 'Test Driver'
        ]
    ]);
});


// routes/web.php
Route::get('/debug-driver-queue/{queue_id}', function($queue_id) {
    $queue = \App\Models\Queue::with(['counter'])->find($queue_id);
    
    if (!$queue) {
        return response()->json(['error' => 'Queue not found'], 404);
    }
    
    // Cek struktur relasi
    $driver = $queue->driver;
    $driverClass = $driver ? get_class($driver) : 'null';
    
    // Coba dapatkan driver dari model Driver
    $driverFromDriverTable = \App\Models\Driver::where('user_id', $queue->driver_id)->first();
    
    return response()->json([
        'queue' => [
            'id' => $queue->id,
            'queue_number' => $queue->queue_number,
            'driver_id' => $queue->driver_id,
            'driver_class' => $driverClass,
            'driver_data' => $driver ? $driver->toArray() : null,
            'counter' => $queue->counter ? $queue->counter->toArray() : null,
        ],
        'driver_from_drivers_table' => $driverFromDriverTable ? [
            'id' => $driverFromDriverTable->id,
            'user_id' => $driverFromDriverTable->user_id,
            'driver_id' => $driverFromDriverTable->driver_id,
            'user_name' => $driverFromDriverTable->user->name ?? null
        ] : null,
        'conclusion' => $driverFromDriverTable ? 
            "✅ driver_id di Queue merujuk ke user_id: " . $driverFromDriverTable->user_id :
            "❌ Tidak ditemukan Driver dengan user_id = " . $queue->driver_id
    ]);
});


// routes/web.php
Route::get('/setup-complete-test-data', function() {
    DB::beginTransaction();
    
    try {
        // 1. HAPUS DATA LAMA (Opsional)
        // \App\Models\Queue::truncate();
        // \App\Models\Counter::truncate();
        // \App\Models\Driver::truncate();
        // \App\Models\User::where('email', 'like', '%test%')->delete();

        // 2. BUAT COUNTER
        $counter = \App\Models\Counter::firstOrCreate(
            ['code' => 'CTR-001'],
            [
                'name' => 'Counter Utama',
                'location' => 'Lantai 1',
                'is_active' => true,
                'service_types' => json_encode(['general', 'priority'])
            ]
        );

        // 3. BUAT USER UNTUK DRIVER
        $driverUser = \App\Models\User::firstOrCreate(
            ['email' => 'driver.test@example.com'],
            [
                'name' => 'Budi Santoso (Driver)',
                'password' => bcrypt('password123'),
                'role' => 'driver'
            ]
        );

        // 4. BUAT DRIVER
        $driver = \App\Models\Driver::firstOrCreate(
            ['user_id' => $driverUser->id],
            [
                'driver_id' => 'DRV001',
                'status' => 'available',
                'vehicle_brand' => 'Honda',
                'vehicle_model' => 'Vario',
                'vehicle_year' => 2023,
                'rating' => 4.5,
                'accepts_auto_assign' => true
            ]
        );

        // 5. BUAT SERVICE JIKA PERLU
        $service = \App\Models\Service::firstOrCreate(
            ['name' => 'Layanan Umum'],
            [
                'code' => 'SVC-001',
                'estimated_time' => 15,
                'is_active' => true
            ]
        );

        // 6. BUAT QUEUE YANG LENGKAP
        $queue = \App\Models\Queue::create([
            'queue_number' => 'A' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
            'queue_prefix' => 'A',
            'queue_sequence' => 1,
            'service_id' => $service->id,
            'customer_name' => 'Customer Testing',
            'customer_phone' => '08123456789',
            'customer_email' => 'customer@test.com',
            'status' => 'waiting',
            'payment_status' => 'paid',
            'counter_id' => $counter->id,
            'priority' => 1,
            'amount' => 50000,
            'payment_method' => 'cash',
            'estimated_wait_time' => 5,
            'created_by' => 1
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => '✅ Data testing lengkap berhasil dibuat',
            'data' => [
                'counter' => [
                    'id' => $counter->id,
                    'name' => $counter->name,
                    'code' => $counter->code
                ],
                'driver_user' => [
                    'id' => $driverUser->id,
                    'name' => $driverUser->name,
                    'email' => $driverUser->email
                ],
                'driver' => [
                    'id' => $driver->id,
                    'user_id' => $driver->user_id,
                    'driver_id' => $driver->driver_id
                ],
                'service' => [
                    'id' => $service->id,
                    'name' => $service->name
                ],
                'queue' => [
                    'id' => $queue->id,
                    'queue_number' => $queue->queue_number,
                    'counter_id' => $queue->counter_id,
                    'driver_id' => $queue->driver_id,
                    'status' => $queue->status,
                    'payment_status' => $queue->payment_status
                ]
            ],
            'test_urls' => [
                '1_test_driver_take' => url("/test-driver-assign/{$queue->id}"),
                '2_test_broadcast' => url("/test-broadcast/{$queue->id}"),
                '3_display_page' => url('/display'),
                '4_debug_queue' => url("/debug-queue/{$queue->id}")
            ]
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'error' => true,
            'message' => 'Gagal membuat data testing: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// routes/web.php
Route::get('/test-driver-assign/{queue_id}', function($queue_id) {
    try {
        // Ambil queue
        $queue = \App\Models\Queue::with(['counter'])->find($queue_id);
        
        if (!$queue) {
            return response()->json(['error' => 'Queue not found'], 404);
        }

        // Cari driver yang available
        $driver = \App\Models\Driver::with('user')->where('status', 'available')->first();
        
        if (!$driver) {
            return response()->json(['error' => 'No available driver'], 404);
        }

        // Log sebelum update
        \Log::info('🔧 BEFORE UPDATE Queue:', [
            'queue_id' => $queue->id,
            'current_driver_id' => $queue->driver_id,
            'current_status' => $queue->status,
            'driver_to_assign' => [
                'driver_id' => $driver->id,
                'driver_user_id' => $driver->user_id,
                'driver_name' => $driver->user->name ?? 'Unknown'
            ]
        ]);

        // Update queue dengan driver_id = user_id dari driver
        $queue->update([
            'driver_id' => $driver->user_id, // 🔥 PENTING: user_id, bukan driver.id
            'status' => 'called',
            'called_at' => now(),
        ]);

        // Update driver status
        $driver->update([
            'status' => 'busy',
            'current_queue_id' => $queue->id
        ]);

        // Refresh queue dengan relasi
        $queue->refresh();
        $queue->load(['counter', 'driver']); // driver() akan load User

        // Log setelah update
        \Log::info('✅ AFTER UPDATE Queue:', [
            'queue_id' => $queue->id,
            'new_driver_id' => $queue->driver_id,
            'new_status' => $queue->status,
            'driver_loaded' => $queue->driver ? [
                'id' => $queue->driver->id,
                'name' => $queue->driver->name,
                'email' => $queue->driver->email
            ] : null,
            'counter_loaded' => $queue->counter ? [
                'id' => $queue->counter->id,
                'name' => $queue->counter->name
            ] : null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Driver berhasil mengambil antrian',
            'data' => [
                'queue' => [
                    'id' => $queue->id,
                    'queue_number' => $queue->queue_number,
                    'driver_id' => $queue->driver_id,
                    'driver_name' => $queue->driver ? $queue->driver->name : 'Unknown',
                    'counter_name' => $queue->counter ? $queue->counter->name : 'Unknown',
                    'status' => $queue->status,
                    'called_at' => $queue->called_at
                ],
                'driver' => [
                    'id' => $driver->id,
                    'user_id' => $driver->user_id,
                    'name' => $driver->user->name ?? 'Unknown',
                    'status' => $driver->status
                ]
            ],
            'next_step' => 'Test broadcast event: ' . url("/test-broadcast/{$queue->id}")
        ]);

    } catch (\Exception $e) {
        \Log::error('Error in test-driver-assign: ' . $e->getMessage());
        return response()->json([
            'error' => true,
            'message' => 'Error: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// routes/web.php - Test event manual
Route::get('/test-event-manual/{queue_id}', function($queue_id) {
    try {
        $queue = \App\Models\Queue::with(['counter', 'driver.user'])->find($queue_id);
        
        if (!$queue) {
            return response()->json(['error' => 'Queue not found'], 404);
        }
        
        // Pastikan queue memiliki driver dan counter
        if (!$queue->driver_id) {
            // Assign driver dummy
            $driver = \App\Models\Driver::first();
            if ($driver) {
                $queue->update(['driver_id' => $driver->id]);
                $queue->refresh();
                $queue->load(['counter', 'driver.user']);
            }
        }
        
        \Log::info('MANUAL EVENT TEST', [
            'queue_id' => $queue->id,
            'queue_number' => $queue->queue_number,
            'driver_name' => $queue->driver ? $queue->driver->user->name : 'No driver',
            'counter_name' => $queue->counter ? $queue->counter->name : 'No counter'
        ]);
        
        // Broadcast event
        event(new \App\Events\QueueCalled($queue));
        
        return response()->json([
            'success' => true,
            'message' => 'Manual event sent',
            'queue' => [
                'number' => $queue->queue_number,
                'counter' => $queue->counter->name ?? 'Counter',
                'driver' => $queue->driver ? $queue->driver->user->name : 'Driver'
            ]
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Manual event test failed: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Broadcast langsung tanpa melalui Laravel Event system
Route::get('/direct-broadcast/{queue_id}', function($queue_id) {
    $queue = \App\Models\Queue::with(['counter', 'driver.user'])->find($queue_id);
    
    if (!$queue) {
        return response()->json(['error' => 'Queue not found'], 404);
    }
    
    $data = [
        'id' => $queue->id,
        'queue_number' => $queue->queue_number,
        'counter_name' => $queue->counter->name ?? 'Counter',
        'driver_name' => $queue->driver->user->name ?? 'Driver',
        'called_at' => $queue->called_at ? $queue->called_at->format('H:i:s') : now()->format('H:i:s'),
        'timestamp' => now()->timestamp,
    ];
    
    // Broadcast langsung menggunakan Pusher instance
    $pusher = new \Pusher\Pusher(
        config('broadcasting.connections.reverb.key'),
        config('broadcasting.connections.reverb.secret'),
        config('broadcasting.connections.reverb.app_id'),
        [
            'host' => config('broadcasting.connections.reverb.options.host'),
            'port' => config('broadcasting.connections.reverb.options.port'),
            'scheme' => config('broadcasting.connections.reverb.options.scheme'),
            'useTLS' => config('broadcasting.connections.reverb.options.useTLS'),
            'cluster' => 'mt1',
        ]
    );
    
    $pusher->trigger('queue-display', 'QueueCalled', $data);
    
    return response()->json([
        'success' => true,
        'message' => 'Direct broadcast sent',
        'data' => $data
    ]);
});