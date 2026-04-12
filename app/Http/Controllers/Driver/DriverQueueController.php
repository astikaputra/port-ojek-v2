<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Events\QueueCalled;

class DriverQueueController extends Controller
{
    // public function take(Request $request)
    // {
    //     $user = auth()->user();
    //     $driver = $user->driver;

    //     abort_if(!$driver, 403, 'Driver not found');

    //     // ❌ Driver masih punya antrian aktif
    //     if ($driver->current_queue_id) {
    //         return back()->with('error', 'Anda masih memiliki antrian aktif');
    //     }

    //     DB::beginTransaction();

    //     try {
    //         // 🔒 Ambil queue waiting (lock)
    //         $queue = DB::table('queues')
    //             ->where('status', 'waiting')
    //             ->whereNull('driver_id')
    //             ->orderBy('created_at')
    //             ->lockForUpdate()
    //             ->first();

    //         if (!$queue) {
    //             DB::rollBack();
    //             return back()->with('error', 'Tidak ada antrian tersedia');
    //         }

    //         // ✅ Assign ke driver
    //         DB::table('queues')
    //             ->where('id', $queue->id)
    //             ->update([
    //                 'driver_id' => $driver->id,
    //                 'status' => 'called',
    //             ]);

    //         DB::table('drivers')
    //             ->where('id', $driver->id)
    //             ->update([
    //                 'current_queue_id' => $queue->id,
    //                 'last_served_at' => now(),
    //             ]);

    //         DB::commit();

    //         return redirect()
    //             ->route('driver.dashboard')
    //             ->with('success', 'Antrian berhasil diambil');

    //     } catch (\Throwable $e) {
    //         DB::rollBack();
    //         report($e);

    //         return back()->with('error', 'Gagal mengambil antrian');
    //     }
    // }
    public function take()
{
    $driver = auth()->user()->driver;

    if ($driver->current_queue_id) {
        return back()->with('error', 'Masih ada antrian aktif');
    }

    DB::beginTransaction();

    try {
        $queue = DB::table('queues')
            ->where('status', 'waiting')
            ->whereNull('driver_id')
            ->orderBy('created_at')
            ->lockForUpdate()
            ->first();

        if (!$queue) {
            return back()->with('error', 'Tidak ada antrian tersedia');
        }

        DB::table('queues')->where('id', $queue->id)->update([
            'driver_id' => $driver->id,
            'status' => 'called',
            'updated_at' => now()
        ]);

        DB::table('drivers')->where('id', $driver->id)->update([
            'current_queue_id' => $queue->id
        ]);

        DB::commit();

        // 🔥🔥🔥 INI KUNCI UTAMANYA 🔥🔥🔥
        event(new QueueCalled($queue));
        

        return redirect()->route('driver.dashboard')
            ->with('success', 'Antrian berhasil diambil');

    } catch (\Throwable $e) {
        DB::rollBack();
        throw $e;
    }
}

}
