<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QueueController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\CounterController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\SettingsController;

// Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
//     // Dashboard
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
//     Route::get('/dashboard/data', [DashboardController::class, 'dashboardData'])->name('dashboard.data');
//     Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
//     Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
//     Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    
//     // Queues
//     Route::prefix('queues')->name('queues.')->group(function () {
//         Route::get('/', [QueueController::class, 'index'])->name('index');
//         Route::get('/{id}', [QueueController::class, 'show'])->name('show');
//         Route::post('/call-next', [QueueController::class, 'callNextQueue'])->name('call-next');
//         Route::post('/{id}/call', [QueueController::class, 'callQueue'])->name('call');
//         Route::post('/{id}/complete', [QueueController::class, 'completeQueue'])->name('complete');
//         Route::post('/{id}/skip', [QueueController::class, 'skipQueue'])->name('skip');
//         Route::post('/{id}/assign-driver', [QueueController::class, 'assignDriver'])->name('assign-driver');
//         Route::post('/{id}/cancel', [QueueController::class, 'cancel'])->name('cancel');
//         Route::patch('/{id}', [QueueController::class, 'update'])->name('update');
//         Route::get('/search', [QueueController::class, 'search'])->name('search');
//         Route::get('/waiting-count', function () {
//             return response()->json([
//                 'success' => true,
//                 'count' => \App\Models\Queue::where('status', 'waiting')
//                     ->whereDate('created_at', today())
//                     ->count()
//             ]);
//         })->name('waiting-count');
//     });
    
//     // Display API (public)
//     Route::get('/display-data', [QueueController::class, 'displayData']);
    
//     // Drivers
//     Route::prefix('drivers')->name('drivers.')->group(function () {
//         Route::get('/', [DriverController::class, 'index'])->name('index');
//         Route::get('/create', [DriverController::class, 'create'])->name('create');
//         Route::post('/', [DriverController::class, 'store'])->name('store');
//         Route::get('/{id}', [DriverController::class, 'show'])->name('show');
//         Route::get('/{id}/edit', [DriverController::class, 'edit'])->name('edit');
//         Route::patch('/{id}', [DriverController::class, 'update'])->name('update');
//         Route::delete('/{id}', [DriverController::class, 'destroy'])->name('destroy');
//     });
    
//     // Services
//     Route::prefix('services')->name('services.')->group(function () {
//         Route::get('/', [ServiceController::class, 'index'])->name('index');
//         Route::get('/create', [ServiceController::class, 'create'])->name('create');
//         Route::post('/', [ServiceController::class, 'store'])->name('store');
//         Route::get('/{id}/edit', [ServiceController::class, 'edit'])->name('edit');
//         Route::patch('/{id}', [ServiceController::class, 'update'])->name('update');
//         Route::delete('/{id}', [ServiceController::class, 'destroy'])->name('destroy');
//     });
    
//     // Counters
//     Route::prefix('counters')->name('counters.')->group(function () {
//         Route::get('/', [CounterController::class, 'index'])->name('index');
//         Route::post('/{id}/toggle', [CounterController::class, 'toggle'])->name('toggle');
//         Route::patch('/{id}', [CounterController::class, 'update'])->name('update');
//     });
    
//     // Transactions
//     Route::prefix('transactions')->name('transactions.')->group(function () {
//         Route::get('/', [TransactionController::class, 'index'])->name('index');
//         Route::get('/{id}', [TransactionController::class, 'show'])->name('show');
//         Route::post('/{id}/confirm', [TransactionController::class, 'confirm'])->name('confirm');
//     });
// });


// admin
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
});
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


    // API routes
    Route::get('/waiting/count', [CounterController::class, 'waitingCount'])->name('waiting.count');
});

// Di dalam group admin, tambahkan:
// Transactions routes
Route::prefix('transactions')->name('transactions.')->group(function () {
    Route::get('/', [TransactionController::class, 'index'])->name('index');
    Route::get('/create', [TransactionController::class, 'create'])->name('create');
    Route::post('/', [TransactionController::class, 'store'])->name('store');
    Route::get('/{transaction}', [TransactionController::class, 'show'])->name('show');
    Route::get('/{transaction}/edit', [TransactionController::class, 'edit'])->name('edit');
    Route::put('/{transaction}', [TransactionController::class, 'update'])->name('update');
    Route::delete('/{transaction}', [TransactionController::class, 'destroy'])->name('destroy');
    
    // Custom routes
    Route::post('/{transaction}/mark-paid', [TransactionController::class, 'markAsPaid'])->name('mark-paid');
    Route::post('/{transaction}/confirm', [TransactionController::class, 'confirmTransaction'])->name('confirm');
    Route::post('/{transaction}/waiting-payment', [TransactionController::class, 'markAsWaitingPayment'])->name('waiting-payment');
    Route::delete('/{transaction}/delete-proof', [TransactionController::class, 'deleteProofOfPayment'])->name('delete-proof');
    Route::get('/export', [TransactionController::class, 'export'])->name('export');
    Route::get('/summary', [TransactionController::class, 'summary'])->name('summary');
    Route::get('/report', [TransactionController::class, 'report'])->name('report');
});

// Settings routes
Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::put('/', [SettingsController::class, 'update'])->name('update');
    Route::get('/group/{group}', [SettingsController::class, 'editGroup'])->name('group.edit');
    Route::put('/group/{group}', [SettingsController::class, 'updateGroup'])->name('group.update');
    Route::post('/upload-logo', [SettingsController::class, 'uploadLogo'])->name('upload.logo');
    Route::delete('/delete-logo', [SettingsController::class, 'deleteLogo'])->name('delete.logo');
    Route::post('/reset/{group?}', [SettingsController::class, 'resetDefaults'])->name('reset');
});

});