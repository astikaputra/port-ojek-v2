<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DriverAuthController;
use App\Http\Controllers\Api\DriverQueueController;

// Driver Routes
Route::prefix('driver')->group(function () {
    // Authentication
    Route::post('login', [DriverAuthController::class, 'login']);
    
    // Protected routes
    Route::middleware(['auth:sanctum', 'driver'])->group(function () {
        // Authentication & Profile
        Route::post('logout', [DriverAuthController::class, 'logout']);
        Route::get('profile', [DriverAuthController::class, 'profile']);
        Route::get('dashboard', [DriverAuthController::class, 'dashboard']);
        Route::post('status', [DriverAuthController::class, 'updateStatus']);
        Route::post('location', [DriverAuthController::class, 'updateLocation']);
        Route::post('settings', [DriverAuthController::class, 'updateSettings']);
        
        // Queue Management
        Route::prefix('queues')->group(function () {
            Route::get('available', [DriverQueueController::class, 'availableQueues']);
            Route::get('active', [DriverQueueController::class, 'activeQueue']);
            Route::get('history', [DriverQueueController::class, 'queueHistory']);
            Route::get('today-earnings', [DriverQueueController::class, 'todayEarnings']);
            
            Route::post('{queue}/take', [DriverQueueController::class, 'takeQueue']);
            Route::post('{queue}/start', [DriverQueueController::class, 'startQueue']);
            Route::post('{queue}/complete', [DriverQueueController::class, 'completeQueue']);
            Route::post('{queue}/cancel', [DriverQueueController::class, 'cancelQueue']);
        });
    });
});