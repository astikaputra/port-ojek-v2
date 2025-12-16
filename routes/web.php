<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QueueController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\ProfileController;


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

// Admin routes (akan dibuat nanti)
//require __DIR__.'/admin.php';
// Route::prefix('admin')->group(function () {
//     Route::get('/dashboard', function () {
//         return view('admin.dashboard');
//     })->name('admin.dashboard');
// })->middleware(['auth']);

// Admin routes - VERSION 1: Tanpa namespace group
// Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
//     Route::get('/dashboard/data', [DashboardController::class, 'dashboardData'])->name('dashboard.data');
//     Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
//     Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
// });

// Admin routes - VERSION 2: Testing tanpa middleware
// Route::prefix('admin')->name('admin.')->group(function () {
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Atau route sederhana untuk testing
//     Route::get('/test', function () {
//         return 'Admin Test Page';
//     });
// });

// routes/web.php
//Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'dashboardData'])->name('dashboard.data');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::resource('queues', QueueController::class);
    Route::resource('drivers', DriverController::class);

        // Profile
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [DashboardController::class, 'updatePassword'])->name('profile.password');
    // Counters routes
    Route::prefix('counters')->name('counters.')->group(function () {
    Route::get('/', [CounterController::class, 'index'])->name('index');
    Route::get('/create', [CounterController::class, 'create'])->name('create');
    Route::post('/', [CounterController::class, 'store'])->name('store');
    Route::get('/{counter}', [CounterController::class, 'show'])->name('show');
    Route::get('/{counter}/edit', [CounterController::class, 'edit'])->name('edit');
    Route::put('/{counter}', [CounterController::class, 'update'])->name('update');
    Route::delete('/{counter}', [CounterController::class, 'destroy'])->name('destroy');
    
    // Custom routes
    Route::post('/{counter}/toggle-online', [CounterController::class, 'toggleOnline'])->name('toggle-online');
    Route::post('/{counter}/set-online', [CounterController::class, 'setOnline'])->name('set-online');
    Route::post('/{counter}/set-offline', [CounterController::class, 'setOffline'])->name('set-offline');
    Route::post('/{counter}/complete-queue', [CounterController::class, 'completeQueue'])->name('complete-queue');
    Route::post('/{counter}/call-queue', [CounterController::class, 'callQueue'])->name('call-queue');
    Route::get('/{counter}/next-queue', [CounterController::class, 'getNextQueue'])->name('next-queue');
    Route::post('/{counter}/reset-today', [CounterController::class, 'resetTodayServed'])->name('reset-today');
    
    // Services routes
Route::prefix('services')->name('services.')->group(function () {
    Route::get('/', [ServiceController::class, 'index'])->name('index');
    Route::get('/create', [ServiceController::class, 'create'])->name('create');
    Route::post('/', [ServiceController::class, 'store'])->name('store');
    Route::get('/{service}', [ServiceController::class, 'show'])->name('show');
    Route::get('/{service}/edit', [ServiceController::class, 'edit'])->name('edit');
    Route::put('/{service}', [ServiceController::class, 'update'])->name('update');
    Route::delete('/{service}', [ServiceController::class, 'destroy'])->name('destroy');
    
    // Custom routes
    Route::post('/{service}/toggle-active', [ServiceController::class, 'toggleActive'])->name('toggle-active');
    Route::post('/{service}/update-price', [ServiceController::class, 'updatePrice'])->name('update-price');
});

    // API routes
    Route::get('/waiting/count', [CounterController::class, 'waitingCount'])->name('waiting.count');
});

});

Route::get('/admin/test1', function() {
    return 'Admin test route';
})->middleware(['auth', 'admin']);


// Kiosk routes
Route::prefix('kiosk')->group(function () {
    Route::get('/', [App\Http\Controllers\Kiosk\KioskController::class, 'index'])->name('kiosk.index');
    Route::post('/take-number', [App\Http\Controllers\Kiosk\KioskController::class, 'takeNumber'])->name('kiosk.take-number');
    Route::get('/print/{queue}', [App\Http\Controllers\Kiosk\KioskController::class, 'printTicket'])->name('kiosk.print');
    Route::get('/check-status', [App\Http\Controllers\Kiosk\KioskController::class, 'checkStatus'])->name('kiosk.check-status');
    Route::get('/dashboard-data', [App\Http\Controllers\Kiosk\KioskController::class, 'dashboardData'])->name('kiosk.dashboard-data');
    Route::get('/services', [App\Http\Controllers\Kiosk\KioskController::class, 'getServices'])->name('kiosk.services');
});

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
Route::prefix('webhook')->group(function () {
    Route::post('/telegram', function () {
        return response()->json(['status' => 'ok']);
    });
    Route::post('/whatsapp', function () {
        return response()->json(['status' => 'ok']);
    });
});