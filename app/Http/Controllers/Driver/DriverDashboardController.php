<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Queue;
use App\Models\Service;
use Carbon\Carbon;

class DriverDashboardController extends Controller
{
    /**
     * Tampilkan dashboard driver
     */
    public function index()
    {
        $driver = Auth::user()->driver;

        // Cek apakah driver sudah punya antrian aktif
        $activeQueue = $driver->current_queue;

        if (!$activeQueue) {
            // Ambil antrian waiting teratas (priority + waktu)
            $queue = Queue::where('status', 'waiting')
                ->whereNull('driver_id')
                ->orderBy('priority', 'desc')
                ->orderBy('created_at', 'asc')
                ->first();

            if ($queue) {
                // Assign queue ke driver
                $queue->update([
                    'driver_id' => $driver->id,
                    'status' => 'called',
                    'called_at' => Carbon::now(),
                ]);

                $activeQueue = $queue;
            }
        }

        // Stats hari ini
        $todayStats = [
            'completed' => $driver->queues()->whereDate('created_at', now())->where('status', 'completed')->count(),
            'cancelled' => $driver->queues()->whereDate('created_at', now())->where('status', 'cancelled')->count(),
            'queues' => $driver->queues()->whereDate('created_at', now())->get(),
        ];

        return view('driver.dashboard', compact('driver', 'activeQueue', 'todayStats'));
    }
}
