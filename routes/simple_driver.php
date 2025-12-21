<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Driver\SimpleDriverController;

Route::prefix('driver')->name('driver.')->group(function () {
    Route::get('login', [SimpleDriverController::class, 'login'])->name('login');
    Route::get('dashboard', [SimpleDriverController::class, 'dashboard'])->name('dashboard');
    Route::get('profile', [SimpleDriverController::class, 'profile'])->name('profile');
    Route::get('settings', [SimpleDriverController::class, 'settings'])->name('settings');
});