<?php

namespace App\Http\Controllers\Display;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Queue;

class DisplayController extends Controller
{
    public function index()
    {
        // Ambil semua antrian aktif (called/processing) yang belum selesai
        $queues = Queue::whereIn('status', ['called', 'processing'])
            ->with(['counter', 'driver'])
            ->orderBy('called_at', 'asc')
            ->get();

        return view('display.index', compact('queues'));
    }
}
