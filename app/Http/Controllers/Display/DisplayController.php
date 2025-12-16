<?php

namespace App\Http\Controllers\Display;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DisplayController extends Controller
{
    /**
     * Display screen untuk menampilkan antrian
     */
    public function index()
    {
        // Dummy data untuk display (nanti akan diganti dengan data real)
        $currentQueues = [
            [
                'counter' => 'LOKET 1',
                'queue_number' => 'A001',
                'service_type' => 'PICKUP - Drop',
                'status' => 'Diproses',
            ],
            [
                'counter' => 'LOKET 2', 
                'queue_number' => 'B005',
                'service_type' => 'SEWA MOTOR - 125 CC',
                'status' => 'Menunggu',
            ],
            [
                'counter' => 'LOKET 3',
                'queue_number' => 'C002',
                'service_type' => 'TRANSUP - Tour',
                'status' => 'Dipanggil',
            ],
        ];

        $nextQueues = [
            ['number' => 'A002', 'service' => 'PICKUP - Drop'],
            ['number' => 'B006', 'service' => 'SEWA MOTOR - 150 CC'],
            ['number' => 'C003', 'service' => 'TRANSUP - Tirtayatre'],
            ['number' => 'A003', 'service' => 'PICKUP - Tour'],
        ];

        return view('display.index', [
            'title' => 'Display Antrian',
            'systemName' => 'PORT-OJEK-V2',
            'currentQueues' => $currentQueues,
            'nextQueues' => $nextQueues,
            'lastUpdated' => now()->format('H:i:s'),
        ]);
    }
}