<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Models\Counter;
use App\Models\Driver;
use App\Services\Queue\QueueNumberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QueueController extends Controller
{
    protected $queueNumberService;

    public function __construct(QueueNumberService $queueNumberService)
    {
        $this->queueNumberService = $queueNumberService;
    }

    /**
     * Display all queues
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'waiting');
        $date = $request->input('date', today()->format('Y-m-d'));

        $queues = Queue::with(['service', 'counter', 'driver', 'customer'])
            ->where('status', $status)
            ->whereDate('created_at', $date)
            ->orderBy('created_at', $request->input('order', 'asc'))
            ->paginate(20);

        $queueCounts = [
            'waiting' => Queue::where('status', 'waiting')->whereDate('created_at', $date)->count(),
            'called' => Queue::where('status', 'called')->whereDate('created_at', $date)->count(),
            'processing' => Queue::where('status', 'processing')->whereDate('created_at', $date)->count(),
            'completed' => Queue::where('status', 'completed')->whereDate('created_at', $date)->count(),
            'cancelled' => Queue::where('status', 'cancelled')->whereDate('created_at', $date)->count(),
        ];

        return view('admin.queues.index', compact('queues', 'queueCounts', 'status', 'date'));
    }

    /**
     * Call next queue for a counter
     */
    public function callNextQueue(Request $request)
    {
        $request->validate([
            'counter_id' => 'required|exists:counters,id',
            'service_category' => 'nullable|in:PICKUP_TRANSPORTASI,TRANSUP,SEWA_MOTOR',
        ]);

        $counter = Counter::find($request->counter_id);

        if (!$counter->is_online) {
            return response()->json([
                'success' => false,
                'message' => 'Counter tidak online',
            ]);
        }

        // Find next queue based on service category
        $query = Queue::where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc');

        if ($request->service_category) {
            $query->whereHas('service', function($q) use ($request) {
                $q->where('category', $request->service_category);
            });
        }

        // Filter queues that counter can handle
        $query->whereHas('service', function($q) use ($counter) {
            if ($counter->service_types) {
                $q->whereIn('category', $counter->service_types);
            }
        });

        $nextQueue = $query->first();

        if (!$nextQueue) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada antrian yang tersedia',
            ]);
        }

        // Call the queue
        $nextQueue->update([
            'status' => 'called',
            'counter_id' => $counter->id,
            'called_at' => now(),
        ]);

        // Update counter
        $counter->update([
            'current_queue_id' => $nextQueue->id,
        ]);

        // Log the action
        $nextQueue->logs()->create([
            'action' => 'called',
            'user_id' => Auth::id(),
            'description' => 'Antrian dipanggil di ' . $counter->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Antrian ' . $nextQueue->queue_number . ' dipanggil',
            'queue' => [
                'id' => $nextQueue->id,
                'queue_number' => $nextQueue->queue_number,
                'service_name' => $nextQueue->service->full_name,
                'counter_name' => $counter->name,
            ],
        ]);
    }

    /**
     * Complete current queue
     */
    public function completeQueue(Request $request)
    {
        $request->validate([
            'queue_id' => 'required|exists:queues,id',
        ]);

        $queue = Queue::find($request->queue_id);
        $counter = $queue->counter;

        if (!$queue->canBeCompleted()) {
            return response()->json([
                'success' => false,
                'message' => 'Antrian tidak dapat diselesaikan',
            ]);
        }

        // Complete the queue
        $queue->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Update counter
        if ($counter) {
            $counter->increment('total_served');
            $counter->increment('today_served');
            $counter->update(['current_queue_id' => null]);
        }

        // Log the action
        $queue->logs()->create([
            'action' => 'completed',
            'user_id' => Auth::id(),
            'description' => 'Antrian diselesaikan',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Antrian ' . $queue->queue_number . ' selesai',
        ]);
    }

    /**
     * Skip queue
     */
    public function skipQueue(Request $request)
    {
        $request->validate([
            'queue_id' => 'required|exists:queues,id',
        ]);

        $queue = Queue::find($request->queue_id);

        $queue->update([
            'status' => 'skipped',
            'cancelled_at' => now(),
        ]);

        // Log the action
        $queue->logs()->create([
            'action' => 'skipped',
            'user_id' => Auth::id(),
            'description' => 'Antrian dilewati',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Antrian ' . $queue->queue_number . ' dilewati',
        ]);
    }

    /**
     * Assign driver to queue
     */
    public function assignDriver(Request $request)
    {
        $request->validate([
            'queue_id' => 'required|exists:queues,id',
            'driver_id' => 'required|exists:users,id',
        ]);

        $queue = Queue::find($request->queue_id);
        $driver = Driver::where('user_id', $request->driver_id)->first();

        if (!$driver || $driver->status !== 'available') {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak tersedia',
            ]);
        }

        // Assign driver
        $queue->update([
            'driver_id' => $request->driver_id,
            'status' => 'processing',
            'processing_at' => now(),
        ]);

        // Update driver status
        $driver->update(['status' => 'busy']);

        // Log the action
        $queue->logs()->create([
            'action' => 'assigned',
            'user_id' => Auth::id(),
            'description' => 'Driver ' . $driver->driver_id . ' ditugaskan',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Driver berhasil ditugaskan',
            'queue' => [
                'driver_name' => $driver->user->name,
                'driver_phone' => $driver->user->phone,
                'vehicle_number' => $driver->vehicle_number,
            ],
        ]);
    }

    /**
     * Get queue details
     */
    public function show($id)
    {
        $queue = Queue::with(['service', 'counter', 'driver.user', 'customer', 'logs.user', 'transaction'])
            ->findOrFail($id);

        return view('admin.queues.show', compact('queue'));
    }

    /**
     * Update queue manually
     */
    public function update(Request $request, $id)
    {
        $queue = Queue::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:waiting,called,processing,completed,cancelled,skipped',
            'priority' => 'nullable|integer|min:0|max:2',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $queue->status;
        
        $queue->update($validated);

        // Log status change
        if ($oldStatus !== $queue->status) {
            $queue->logs()->create([
                'action' => 'status_changed',
                'user_id' => Auth::id(),
                'description' => 'Status diubah dari ' . $oldStatus . ' ke ' . $queue->status,
                'old_data' => ['status' => $oldStatus],
                'new_data' => ['status' => $queue->status],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Antrian berhasil diperbarui',
        ]);
    }

    /**
     * Cancel queue
     */
    public function cancel($id)
    {
        $queue = Queue::findOrFail($id);

        $queue->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // Log the action
        $queue->logs()->create([
            'action' => 'cancelled',
            'user_id' => Auth::id(),
            'description' => 'Antrian dibatalkan',
        ]);

        // If queue was assigned to counter, free the counter
        if ($queue->counter_id) {
            $counter = $queue->counter;
            $counter->update(['current_queue_id' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Antrian dibatalkan',
        ]);
    }

    /**
     * Search queues
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $queues = Queue::with(['service', 'counter', 'customer'])
            ->where(function($q) use ($query) {
                $q->where('queue_number', 'LIKE', "%{$query}%")
                  ->orWhere('customer_name', 'LIKE', "%{$query}%")
                  ->orWhere('customer_phone', 'LIKE', "%{$query}%");
            })
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'queues' => $queues,
        ]);
    }

    /**
     * Get queues for display (public API)
     */
    public function displayData()
    {
        $calledQueues = Queue::with(['service', 'counter'])
            ->whereIn('status', ['called', 'processing'])
            ->whereDate('created_at', today())
            ->orderBy('called_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($queue) {
                return [
                    'queue_number' => $queue->queue_number,
                    'service_name' => $queue->service->full_name,
                    'counter_name' => $queue->counter ? $queue->counter->name : 'Belum ditentukan',
                    'status' => $queue->status,
                    'called_at' => $queue->called_at ? $queue->called_at->format('H:i') : null,
                ];
            });

        $nextQueues = Queue::with('service')
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('created_at')
            ->limit(5)
            ->get()
            ->map(function ($queue) {
                return [
                    'queue_number' => $queue->queue_number,
                    'service_name' => $queue->service->full_name,
                    'waiting_since' => $queue->created_at->format('H:i'),
                ];
            });

        return response()->json([
            'success' => true,
            'called_queues' => $calledQueues,
            'next_queues' => $nextQueues,
            'last_updated' => now()->format('Y-m-d H:i:s'),
        ]);
    }
}