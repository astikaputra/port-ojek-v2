<?php

namespace App\Events;

use App\Models\Queue; // ✅ INI YANG BENAR
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QueueProcessing implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $queue;

    public function __construct(Queue $queue)
    {
        $this->queue = $queue->load(['counter', 'driver.user']);
    }

    public function broadcastOn()
    {
        return new Channel('queue-display');
    }

    public function broadcastAs()
    {
        return 'QueueProcessing';
    }

    public function broadcastWith()
    {
        return [
            'id'           => $this->queue->id,
            'queue_number' => $this->queue->queue_number,
            'status'       => $this->queue->status,
            'counter_name' => $this->queue->counter->name ?? '-',
            'driver_name'  => $this->queue->driver->user->name ?? '-',
            'timestamp'    => now()->timestamp,
        ];
    }
}
