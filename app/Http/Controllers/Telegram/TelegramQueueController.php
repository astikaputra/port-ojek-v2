<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramQueueController extends Controller
{
    public function __invoke(Request $request)
    {
        Log::info('TELEGRAM WEBHOOK', $request->all());

        $message = $request->input('message');
        if (!$message) {
            return response()->json(['ok' => true]);
        }

        $chatId = $message['chat']['id'] ?? null;
        $text   = trim($message['text'] ?? '');

        if (!$chatId) {
            return response()->json(['ok' => true]);
        }

        if ($text === '/start') {
            $this->reply($chatId, "👋 Halo!\nBot antrian aktif.\n\nGunakan:\n/call P001");
        }

        return response()->json(['ok' => true]);
    }

    protected function reply($chatId, $text)
    {
        Http::withoutVerifying()->post(
            "https://api.telegram.org/bot".config('services.telegram.bot_token')."/sendMessage",
            [
                'chat_id' => $chatId,
                'text' => $text
            ]
        );
    }
}
