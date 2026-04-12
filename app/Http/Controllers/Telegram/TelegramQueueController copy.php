<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Queue;
use App\Events\QueueCalled;

class TelegramQueueController extends Controller
{
    public function handle(Request $request)
    {
        dd($request->all());
        $message = $request->input('message');
        if (!$message) return response()->json(['ok' => true]);

        $chatId = $message['chat']['id'];
        $text   = trim($message['text'] ?? '');

        if ($text === '/start') {
            return $this->sendMessage(
                $chatId,
                "👋 *Bot Antrian Aktif*\n\n" .
                "Perintah:\n" .
                "/call P001\n" .
                "/next\n" .
                "/help"
            );
        }

        if ($text === '/help') {
            return $this->sendMessage(
                $chatId,
                "📢 *Perintah Antrian*\n\n" .
                "/call P001 → Panggil nomor\n" .
                "/next → Panggil berikutnya"
            );
        }

        if ($text === '/next') {
            return $this->callNextQueue($chatId);
        }

        if (str_starts_with($text, '/call')) {
            return $this->callByNumber($chatId, $text);
        }

        return $this->sendMessage($chatId, "❌ Perintah tidak dikenali");
    }

    /* =====================================================
       CALL BY NUMBER
    ===================================================== */
    private function callByNumber($chatId, $text)
    {
        $parts = explode(' ', $text);

        if (count($parts) < 2) {
            return $this->sendMessage($chatId, "❌ Format salah\n/call P001");
        }

        $queueNumber = strtoupper(trim($parts[1]));

        $queue = Queue::with(['counter', 'driver'])
            ->where('queue_number', $queueNumber)
            ->whereNull('called_at')
            ->first();

        if (!$queue) {
            return $this->sendMessage($chatId, "❌ Antrian tidak ditemukan / sudah dipanggil");
        }

        return $this->callQueue($chatId, $queue);
    }

    /* =====================================================
       CALL NEXT
    ===================================================== */
    private function callNextQueue($chatId)
    {
        $queue = Queue::with(['counter', 'driver'])
            ->whereNull('called_at')
            ->orderBy('created_at')
            ->first();

        if (!$queue) {
            return $this->sendMessage($chatId, "❌ Tidak ada antrian");
        }

        return $this->callQueue($chatId, $queue);
    }

    /* =====================================================
       CORE CALL (EVENT FIX)
    ===================================================== */
    private function callQueue($chatId, Queue $queue)
    {
        $queue->update([
            'called_at' => now(),
        ]);

        // ⚠️ PAYLOAD HARUS SAMA DENGAN DISPLAY
        $payload = [
            'id'            => $queue->id,
            'queue_number'  => $queue->queue_number,
            'counter_id'    => $queue->counter_id,
            'counter_name'  => $queue->counter->name ?? 'Tidak ada konter',
            'driver_id'     => $queue->driver_id,
            'driver_name'   => $queue->driver->name ?? '-',
            'called_at'     => now()->format('H:i:s'),
            'timestamp'     => time(),
        ];

        // 🔥 BROADCAST REALTIME
        broadcast(new QueueCalled($payload));

        $this->sendMessage(
            $chatId,
            "✅ *ANTRIAN DIPANGGIL*\n\n" .
            "Nomor : {$payload['queue_number']}\n" .
            "Konter : {$payload['counter_name']}\n" .
            "Driver : {$payload['driver_name']}"
        );

        return response()->json(['ok' => true]);
    }

    /* =====================================================
       SEND TELEGRAM MESSAGE
    ===================================================== */
    private function sendMessage($chatId, $text)
    {
        Http::post(
            "https://api.telegram.org/bot" . config('services.telegram.token') . "/sendMessage",
            [
                'chat_id'    => $chatId,
                'text'       => $text,
                'parse_mode' => 'Markdown',
            ]
        );
    }
}
