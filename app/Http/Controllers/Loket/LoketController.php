<?php

namespace App\Http\Controllers\Loket;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class LoketController extends Controller
{
    /**
     * TAMPILAN LOKET
     */
public function show($loketId)
{
    $loket = DB::table('counters')->where('id', $loketId)->first();
    abort_if(!$loket, 404);

    // 1️⃣ Ambil dari counter (utama)
    $currentQueue = null;

    if ($loket->current_queue_id) {
        $currentQueue = DB::table('queues')
            ->select('id','queue_number','status')
            ->where('id', $loket->current_queue_id)
            ->first();
    }

    // 2️⃣ AUTO RECOVERY jika desync
    if (!$currentQueue) {
        $currentQueue = DB::table('queues')
            ->select('id','queue_number','status')
            ->where('counter_id', $loketId)
            ->whereIn('status', ['called','processing'])
            ->first();

        if ($currentQueue) {
            DB::table('counters')->where('id', $loketId)->update([
                'current_queue_id' => $currentQueue->id
            ]);
        }
    }

    $nextQueue = DB::table('queues')
        ->select('id','queue_number')
        ->where('status','waiting')
        ->whereNull('counter_id')
        ->orderBy('priority','desc')
        ->orderBy('created_at')
        ->first();

    return view('loket.index', compact('loket', 'currentQueue', 'nextQueue'));
}



    /**
     * 📣 CALL NEXT QUEUE
     * 
     */
public function callNext($loketId)
{
    DB::beginTransaction();

    try {
        $loket = DB::table('counters')
            ->where('id', $loketId)
            ->lockForUpdate()
            ->first();

        if ($loket->current_queue_id) {
            return response()->json(['message' => 'Loket masih aktif'], 400);
        }

        $queue = DB::table('queues')
            ->where('status', 'waiting')
            ->whereNull('counter_id')
            ->orderBy('created_at')
            ->lockForUpdate()
            ->first();

        if (!$queue) {
            return response()->json(['message' => 'Tidak ada antrian'], 404);
        }

        DB::table('queues')->where('id', $queue->id)->update([
            'status' => 'called',
            'counter_id' => $loketId,
            'called_at' => now(),
        ]);

        DB::table('counters')->where('id', $loketId)->update([
            'current_queue_id' => $queue->id
        ]);

        DB::commit();

        return response()->json([
            'queue_number' => $queue->queue_number
        ]);

    } catch (\Throwable $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}



    /**
     * ▶️ PROCESS
     */
public function process($loketId)
{
    $loket = DB::table('counters')->where('id', $loketId)->first();

    if (!$loket || !$loket->current_queue_id) {
        return response()->json(['message' => 'Tidak ada antrian'], 400);
    }

    DB::table('queues')
        ->where('id', $loket->current_queue_id)
        ->where('status', 'called')
        ->update([
            'status' => 'processing',
            'processing_at' => now()
        ]);

    return response()->json(['message' => 'Diproses']);
}


    /**
     * ✅ FINISH
     */
    public function finish($loketId)
    {
        DB::beginTransaction();

        try {
            DB::table('queues')->where('id', $queue->id)->update([
                'status' => 'completed',
                'completed_at' => now(),
                'counter_id' => null // 🔥 PENTING
            ]);

            if (!$queue) {
                return response()->json(['message' => 'Tidak ada antrian diproses'], 400);
            }

            DB::table('queues')->where('id', $queue->id)->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);

            DB::table('counters')->where('id', $loketId)->update([
                'current_queue_id' => null,
                'today_served' => DB::raw('today_served + 1'),
                'total_served' => DB::raw('total_served + 1'),
            ]);

            DB::commit();

            event(new \App\Events\QueueFinished($queue->id));

            return response()->json(['message' => 'Selesai']);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * 🔁 RECALL
     */
    public function recall($loketId)
    {
        $queue = DB::table('queues')
            ->where('counter_id', $loketId)
            ->whereIn('status', ['called', 'processing'])
            ->first();

        if (!$queue) {
            return response()->json(['message' => 'Tidak ada antrian'], 404);
        }

        $this->triggerPrinter($queue->queue_number, 'PANGGIL ULANG');

        event(new \App\Events\QueueCalled($queue->id));

        return response()->json(['message' => 'Recall dipanggil']);
    }

    /**
     * ⏭️ SKIP / NO SHOW
     */
    public function skip($loketId)
    {
        DB::beginTransaction();

        try {
        DB::table('queues')->where('id', $queue->id)->update([
            'status' => 'no_show',
            'cancelled_at' => now(),
            'counter_id' => null // 🔥 RESET
        ]);


            if (!$queue) {
                return response()->json(['message' => 'Tidak ada antrian'], 404);
            }

            DB::table('queues')->where('id', $queue->id)->update([
                'status' => 'no_show',
                'cancelled_at' => now()
            ]);

            DB::table('counters')->where('id', $loketId)->update([
                'current_queue_id' => null
            ]);

            DB::commit();

            event(new \App\Events\QueueSkipped($queue->id));

            return response()->json(['message' => 'Antrian dilewati']);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * 🖨 PRINT SERVER
     */
    private function triggerPrinter($queueNumber, $loketName)
    {
        try {
            Http::post(env('PRINT_SERVER_URL'), [
                'queue_number' => $queueNumber,
                'counter' => $loketName,
                'time' => now()->format('H:i')
            ]);
        } catch (\Exception $e) {
            \Log::error('Print error: ' . $e->getMessage());
        }
    }
}
