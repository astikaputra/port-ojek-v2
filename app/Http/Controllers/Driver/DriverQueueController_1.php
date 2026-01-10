<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Events\QueueCalled;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DriverQueueController extends Controller
{
    public function take()
    {
        $user = auth()->user();
        $driver = $user->driver;

        if ($driver->current_queue_id) {
            return back()->with('error', 'Masih ada antrian aktif');
        }

        DB::beginTransaction();

        try {
            // Ambil antrian
            $queue = Queue::where('status', 'waiting')
                ->whereNull('driver_id')
                ->orderBy('created_at')
                ->lockForUpdate()
                ->first();

            if (!$queue) {
                DB::rollBack();
                return back()->with('error', 'Tidak ada antrian tersedia');
            }

            // Update antrian
            $queue->update([
                'driver_id' => $driver->id,
                'status' => 'called',
                'called_at' => now(),
            ]);

            // Update driver
            $driver->update([
                'current_queue_id' => $queue->id
            ]);

            DB::commit();

            // 🔥 RELOAD DENGAN RELASI LENGKAP
            $queue->refresh();
            $queue->load([
                'counter', 
                'driver.user' // Pastikan driver memiliki relasi ke user
            ]);

            // 🚨 DEBUG: Log data sebelum dikirim
            Log::info('Data antrian sebelum event:', [
                'queue_id' => $queue->id,
                'queue_number' => $queue->queue_number,
                'counter' => $queue->counter ? $queue->counter->name : null,
                'driver' => $queue->driver ? $queue->driver->name : null,
                'driver_user' => $queue->driver && $queue->driver->user ? $queue->driver->user->name : null
            ]);

            // 🔊 KIRIM EVENT DENGAN broadcast() HELPER
            try {
                broadcast(new QueueCalled($queue))->toOthers();
                Log::info('✅ Event QueueCalled berhasil dikirim', ['queue_id' => $queue->id]);
            } catch (\Exception $e) {
                Log::error('❌ Gagal mengirim event:', ['error' => $e->getMessage()]);
            }

            return redirect()
                ->route('driver.dashboard')
                ->with('success', 'Antrian berhasil diambil')
                ->with('queue_number', $queue->queue_number);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error di DriverQueueController::take:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}