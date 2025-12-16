<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'systemName' => 'PORT-OJEK-V2',
            'systemDescription' => 'Sistem Antrian Ojek Pelabuhan',
            'version' => '2.0.0'
        ]);
    }
}