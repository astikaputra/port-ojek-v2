<?php

namespace App\Events;

use App\Models\Queue;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QueueCalled implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $queue;

    public function __construct(Queue $queue)
    {
        $this->queue = $queue;
    }

    public function broadcastOn()
    {
        return new Channel('queue-display');
    }

    public function broadcastWith()
    {
        // Solusi aman: Coba berbagai cara untuk mendapatkan nama driver
        $driverName = 'Tidak ada driver';
        
        if ($this->queue->driver_id) {
            try {
                // Cara 1: Jika driver() merujuk ke User
                if ($this->queue->driver && $this->queue->driver instanceof \App\Models\User) {
                    $driverName = $this->queue->driver->name;
                }
                // Cara 2: Jika driver() merujuk ke Driver
                elseif ($this->queue->driver && $this->queue->driver instanceof \App\Models\Driver) {
                    $driverName = $this->queue->driver->user->name ?? 'Driver';
                }
                // Cara 3: Coba melalui relasi driverUser jika ada
                elseif (method_exists($this->queue, 'driverUser') && $this->queue->driverUser) {
                    $driverName = $this->queue->driverUser->name;
                }
            } catch (\Exception $e) {
                // Fallback ke driver_id
                $driverName = 'Driver #' . $this->queue->driver_id;
            }
        }

        return [
            'id' => $this->queue->id,
            'queue_number' => $this->queue->queue_number,
            'counter_name' => $this->queue->counter->name ?? 'Tidak ada konter',
            'counter_id' => $this->queue->counter_id,
            'driver_name' => $driverName,
            'driver_id' => $this->queue->driver_id,
            'called_at' => $this->queue->called_at ? 
                $this->queue->called_at->format('H:i:s') : now()->format('H:i:s'),
            'timestamp' => now()->timestamp,
        ];
    }

    public function broadcastAs()
    {
        return 'QueueCalled';
    }
}