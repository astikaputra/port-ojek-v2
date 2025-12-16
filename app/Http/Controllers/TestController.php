<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Queue;
use App\Services\Queue\QueueNumberService;

class TestController extends Controller
{
    public function testKiosk()
    {
        // Test QueueNumberService
        $service = Service::first();
        $queueService = new QueueNumberService();
        
        $queueData = $queueService->generateQueueNumber($service);
        $waitTime = $queueService->getEstimatedWaitTime($service, $queueData['queue_sequence']);
        $nextQueue = $queueService->getNextQueueInfo($service->category);
        
        // Create a test queue
        $queue = Queue::create([
            'queue_number' => $queueData['queue_number'],
            'queue_prefix' => $queueData['queue_prefix'],
            'queue_sequence' => $queueData['queue_sequence'],
            'service_id' => $service->id,
            'customer_name' => 'Test Customer',
            'status' => 'waiting',
            'estimated_wait_time' => $waitTime,
        ]);
        
        return response()->json([
            'service' => $service->full_name,
            'queue_data' => $queueData,
            'wait_time' => $waitTime,
            'next_queue_info' => $nextQueue,
            'created_queue' => [
                'id' => $queue->id,
                'queue_number' => $queue->queue_number,
                'status' => $queue->status,
            ],
        ]);
    }
}