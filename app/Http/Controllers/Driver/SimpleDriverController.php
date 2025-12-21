<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;

class SimpleDriverController extends Controller
{
    public function dashboard()
    {
        return view('driver.dashboard');
    }
    
    public function login()
    {
        return view('driver.auth.login');
    }
    
    public function profile()
    {
        return view('driver.profile');
    }
    
    public function settings()
    {
        return view('driver.settings');
    }
}