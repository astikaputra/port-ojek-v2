<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    // public function boot(): void
    // {
    //     $this->loadRoutesFrom(base_path('routes/driver.php'));
    //     // Load simple driver routes
    //     $this->loadRoutesFrom(base_path('routes/simple_driver.php'));
    // }
    public function boot(): void
{
    if (app()->environment('production')) {
        URL::forceScheme('https');
    }
}
}
