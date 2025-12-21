<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Kiosk\KioskController;
use App\Http\Controllers\Display\DisplayController;
use App\Http\Controllers\Driver\DriverViewController;
use App\Http\Controllers\Driver\DriverQueueViewController;
use App\Http\Controllers\Driver\DriverProfileController;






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
Route::prefix('webhook')->group(function () {
    Route::post('/telegram', function () {
        return response()->json(['status' => 'ok']);
    });
    Route::post('/whatsapp', function () {
        return response()->json(['status' => 'ok']);
    });
});