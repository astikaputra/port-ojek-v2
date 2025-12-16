<?php

namespace App\Services\Queue;

use App\Models\Service;
use App\Models\Setting;
use Carbon\Carbon;

class QueueNumberService
{
    /**
     * Generate queue number untuk service tertentu
     */
    public function generateQueueNumber(Service $service): array
    {
        // Dapatkan prefix berdasarkan kategori service
        $prefix = $this->getQueuePrefix($service->category);
        
        // Dapatkan sequence terakhir untuk prefix hari ini
        $lastSequence = $this->getLastSequenceToday($prefix);
        $sequence = $lastSequence + 1;
        
        // Format queue number
        $queueNumber = $prefix . str_pad($sequence, 3, '0', STR_PAD_LEFT);
        
        return [
            'queue_number' => $queueNumber,
            'queue_prefix' => $prefix,
            'queue_sequence' => $sequence,
        ];
    }
    
    /**
     * Dapatkan queue prefix berdasarkan kategori service
     */
    private function getQueuePrefix(string $category): string
    {
        $prefixMap = [
            'PICKUP_TRANSPORTASI' => Setting::getValue('queue_prefix_pickup', 'P'),
            'TRANSUP' => Setting::getValue('queue_prefix_transup', 'T'),
            'SEWA_MOTOR' => Setting::getValue('queue_prefix_motor', 'M'),
        ];
        
        return $prefixMap[$category] ?? 'X';
    }
    
    /**
     * Dapatkan sequence terakhir untuk prefix hari ini
     */
    private function getLastSequenceToday(string $prefix): int
    {
        $today = Carbon::today();
        
        $lastQueue = \App\Models\Queue::where('queue_prefix', $prefix)
            ->whereDate('created_at', $today)
            ->orderBy('queue_sequence', 'desc')
            ->first();
            
        return $lastQueue ? $lastQueue->queue_sequence : 0;
    }
    
    /**
     * Dapatkan estimasi waktu tunggu
     */
    public function getEstimatedWaitTime(Service $service, $queueSequence): int
    {
        // Hitung antrian di depan berdasarkan sequence
        $queuesAhead = $queueSequence - 1;
        
        // Estimasi waktu per antrian
        $timePerQueue = $service->estimated_time ?? 15; // menit
        
        return $queuesAhead * $timePerQueue;
    }
    
    /**
     * Dapatkan informasi antrian berikutnya
     */
    public function getNextQueueInfo(string $category): array
    {
        $prefix = $this->getQueuePrefix($category);
        
        $currentQueue = \App\Models\Queue::where('queue_prefix', $prefix)
            ->whereDate('created_at', Carbon::today())
            ->whereIn('status', ['waiting', 'called', 'processing'])
            ->orderBy('queue_sequence', 'asc')
            ->first();
            
        $waitingCount = \App\Models\Queue::where('queue_prefix', $prefix)
            ->whereDate('created_at', Carbon::today())
            ->where('status', 'waiting')
            ->count();
            
        return [
            'current_queue' => $currentQueue ? $currentQueue->queue_number : '-',
            'waiting_count' => $waitingCount,
        ];
    }
}