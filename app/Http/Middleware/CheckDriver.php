<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckDriver
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        if (!$user) {
            return redirect()->route('driver.login');
        }
        
        // Check if user has driver profile
        if (!$user->driver) {
            return redirect()->route('driver.login')->with('error', 'Akun Anda bukan driver');
        }
        
        return $next($request);
    }
}