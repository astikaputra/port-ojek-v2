<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QueueController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\CounterController;
use App\Http\Controllers\Admin\TransactionController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'dashboardData'])->name('dashboard.data');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    
    // Queues
    Route::prefix('queues')->name('queues.')->group(function () {
        Route::get('/', [QueueController::class, 'index'])->name('index');
        Route::get('/{id}', [QueueController::class, 'show'])->name('show');
        Route::post('/call-next', [QueueController::class, 'callNextQueue'])->name('call-next');
        Route::post('/{id}/call', [QueueController::class, 'callQueue'])->name('call');
        Route::post('/{id}/complete', [QueueController::class, 'completeQueue'])->name('complete');
        Route::post('/{id}/skip', [QueueController::class, 'skipQueue'])->name('skip');
        Route::post('/{id}/assign-driver', [QueueController::class, 'assignDriver'])->name('assign-driver');
        Route::post('/{id}/cancel', [QueueController::class, 'cancel'])->name('cancel');
        Route::patch('/{id}', [QueueController::class, 'update'])->name('update');
        Route::get('/search', [QueueController::class, 'search'])->name('search');
        Route::get('/waiting-count', function () {
            return response()->json([
                'success' => true,
                'count' => \App\Models\Queue::where('status', 'waiting')
                    ->whereDate('created_at', today())
                    ->count()
            ]);
        })->name('waiting-count');
    });
    
    // Display API (public)
    Route::get('/display-data', [QueueController::class, 'displayData']);
    
    // Drivers
    Route::prefix('drivers')->name('drivers.')->group(function () {
        Route::get('/', [DriverController::class, 'index'])->name('index');
        Route::get('/create', [DriverController::class, 'create'])->name('create');
        Route::post('/', [DriverController::class, 'store'])->name('store');
        Route::get('/{id}', [DriverController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DriverController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [DriverController::class, 'update'])->name('update');
        Route::delete('/{id}', [DriverController::class, 'destroy'])->name('destroy');
    });
    
    // Services
    Route::prefix('services')->name('services.')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('/create', [ServiceController::class, 'create'])->name('create');
        Route::post('/', [ServiceController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ServiceController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [ServiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [ServiceController::class, 'destroy'])->name('destroy');
    });
    
    // Counters
    Route::prefix('counters')->name('counters.')->group(function () {
        Route::get('/', [CounterController::class, 'index'])->name('index');
        Route::post('/{id}/toggle', [CounterController::class, 'toggle'])->name('toggle');
        Route::patch('/{id}', [CounterController::class, 'update'])->name('update');
    });
    
    // Transactions
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::get('/{id}', [TransactionController::class, 'show'])->name('show');
        Route::post('/{id}/confirm', [TransactionController::class, 'confirm'])->name('confirm');
    });
});