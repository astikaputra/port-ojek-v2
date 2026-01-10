<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Driver\DriverViewController;
use App\Http\Controllers\Driver\DriverQueueViewController;
use App\Http\Controllers\Driver\DriverProfileController;
use App\Http\Controllers\Driver\DriverQueueController;

// Route::prefix('driver')->name('driver.')->group(function () {
//     // Login
//     Route::get('login', [DriverViewController::class, 'showLoginForm'])->name('login');    
//     Route::post('login', [DriverViewController::class, 'login']);
    
//     // Protected routes - HANYA untuk driver
//     Route::middleware(['auth', 'driver'])->group(function () {
//         // Dashboard
//         Route::get('dashboard', [DriverViewController::class, 'dashboard'])->name('dashboard');
        
//         // Queues
//         Route::prefix('queues')->name('queues.')->group(function () {
//             Route::get('available', [DriverQueueViewController::class, 'available'])->name('available');
//             Route::get('active', [DriverQueueViewController::class, 'active'])->name('active');
//             Route::get('history', [DriverQueueViewController::class, 'history'])->name('history');
            
//             Route::post('{queue}/take', [DriverQueueViewController::class, 'take'])->name('take');
//             Route::post('{queue}/start', [DriverQueueViewController::class, 'start'])->name('start');
//             Route::post('{queue}/complete', [DriverQueueViewController::class, 'complete'])->name('complete');
//             Route::post('{queue}/cancel', [DriverQueueViewController::class, 'cancel'])->name('cancel');
//         });
        
//         // Profile
//         Route::prefix('profile')->name('profile.')->group(function () {
//             Route::get('/', [DriverProfileController::class, 'index'])->name('index');
//             Route::post('/update', [DriverProfileController::class, 'update'])->name('update');
//             Route::post('/vehicle', [DriverProfileController::class, 'updateVehicle'])->name('vehicle.update');
//             Route::post('/license', [DriverProfileController::class, 'updateLicense'])->name('license.update');
//             Route::post('/insurance', [DriverProfileController::class, 'updateInsurance'])->name('insurance.update');
//         });
        
//         // Settings
//         Route::prefix('settings')->name('settings.')->group(function () {
//             Route::get('/', [DriverViewController::class, 'settings'])->name('index');
//             Route::post('/update', [DriverViewController::class, 'updateSettings'])->name('update');
//         });
        
//         // Status & Location
//         Route::post('status', [DriverViewController::class, 'updateStatus'])->name('status.update');
//         Route::post('location', [DriverViewController::class, 'updateLocation'])->name('location.update');
        
//         // Logout
//         Route::post('logout', [DriverProfileController::class, 'logout'])->name('logout');
//     });
// });

Route::prefix('driver')->name('driver.')->group(function () {

    // Login
    Route::get('login', [DriverViewController::class, 'showLoginForm'])->name('login');

    Route::post('login', [DriverViewController::class, 'login']);

    // Protected routes - HANYA untuk driver
    Route::middleware(['auth', 'driver'])->group(function () {

        Route::get('dashboard', [DriverViewController::class, 'dashboard'])
            ->name('dashboard');

        // Queues
        Route::prefix('queues')->name('queues.')->group(function () {
            Route::get('available', [DriverQueueViewController::class, 'available'])->name('available');
            Route::get('active', [DriverQueueViewController::class, 'active'])->name('active');
            Route::get('history', [DriverQueueViewController::class, 'history'])->name('history');

            //Route::post('{queue}/take', [DriverQueueViewController::class, 'take'])->name('take');
            Route::post('take', [DriverQueueController::class, 'take'])->name('take');
            Route::post('{queue}/start', [DriverQueueViewController::class, 'start'])->name('start');
            Route::post('{queue}/complete', [DriverQueueViewController::class, 'complete'])->name('complete');
            Route::post('{queue}/cancel', [DriverQueueViewController::class, 'cancel'])->name('cancel');
        });

        // Profile
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [DriverProfileController::class, 'index'])->name('index');
            Route::post('update', [DriverProfileController::class, 'update'])->name('update');
            Route::post('vehicle', [DriverProfileController::class, 'updateVehicle'])->name('vehicle.update');
            Route::post('license', [DriverProfileController::class, 'updateLicense'])->name('license.update');
            Route::post('insurance', [DriverProfileController::class, 'updateInsurance'])->name('insurance.update');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [DriverViewController::class, 'settings'])->name('index');
            Route::post('update', [DriverViewController::class, 'updateSettings'])->name('update');
        });

        Route::post('status', [DriverViewController::class, 'updateStatus'])->name('status.update');
        Route::post('location', [DriverViewController::class, 'updateLocation'])->name('location.update');

        Route::post('logout', [DriverProfileController::class, 'logout'])->name('logout');
    });
});
