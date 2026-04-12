<?php

namespace App\Services\Queue;

use App\Models\Driver;
use App\Models\Queue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DriverAssignmentService
{
    public function assignDriver(Queue $queue): ?Driver
    {
        return DB::transaction(function () use ($queue) {

            // Ambil driver siap (LOCK biar aman dari race condition)
            $drivers = Driver::where('status', 'available')
                ->where('accepts_auto_assign', 1)
                ->lockForUpdate()
                ->orderBy('id')
                ->get();

            if ($drivers->isEmpty()) {
                return null;
            }

            // Ambil pointer terakhir
            $lastDriverId = Cache::get('rr_last_driver_id');

            // Cari driver berikutnya
            $nextDriver = $drivers->firstWhere('id', '>', $lastDriverId);

            // Kalau tidak ada → ulang dari awal
            if (!$nextDriver) {
                $nextDriver = $drivers->first();
            }

            // Update pointer
            Cache::put('rr_last_driver_id', $nextDriver->id);

            // Assign driver
            $nextDriver->update([
                'status' => 'busy',
                'current_queue_id' => $queue->id,
            ]);

            $queue->update([
                'driver_id' => $nextDriver->id,
                'status' => 'assigned',
            ]);

            return $nextDriver;
        });
    }
}