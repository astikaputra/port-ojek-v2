<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Counter;
use App\Models\User;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class CounterController extends Controller
{
    /**
     * Display a listing of the counters.
     */
    public function index()
    {
        $counters = Counter::with(['staff', 'currentQueue'])
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        // Hitung statistik
        $stats = [
            'total_counters' => $counters->count(),
            'active_counters' => $counters->where('status', 'active')->count(),
            'online_counters' => $counters->where('is_online', true)->count(),
            'total_served_today' => $counters->sum('today_served'),
            'total_served_all' => $counters->sum('total_served'),
        ];

        return view('admin.counters.index', compact('counters', 'stats'));
    }

    /**
     * Show the form for creating a new counter.
     */
    public function create()
    {
        $staff = User::where('role', 'staff')->get();
        $serviceTypes = [
            'PICKUP_TRANSPORTASI',
            'TRANSUP',
            'SEWA_MOTOR',
            'TICKETING',
            'INFORMATION'
        ];

        return view('admin.counters.create', compact('staff', 'serviceTypes'));
    }

    /**
     * Store a newly created counter in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:counters',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,maintenance',
            'service_types' => 'required|array',
            'service_types.*' => 'string',
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i|after:open_time',
            'display_order' => 'nullable|integer',
            'printer_ip' => 'nullable|ip',
            'printer_port' => 'nullable|integer|min:1|max:65535',
            'current_staff_id' => 'nullable|exists:users,id',
        ]);

        $counter = Counter::create([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'location' => $request->location,
            'description' => $request->description,
            'status' => $request->status,
            'service_types' => $request->service_types,
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'display_order' => $request->display_order ?? 0,
            'printer_ip' => $request->printer_ip,
            'printer_port' => $request->printer_port,
            'current_staff_id' => $request->current_staff_id,
            'is_online' => $request->boolean('is_online'),
            'today_served' => 0,
            'total_served' => 0,
        ]);

        return redirect()->route('admin.counters.index')
            ->with('success', 'Counter berhasil ditambahkan.');
    }

    /**
     * Display the specified counter.
     */
    public function show(Counter $counter)
    {
        $counter->load(['staff', 'currentQueue.service', 'currentQueue.user']);
        
        // Ambil antrian hari ini untuk counter ini
        $todayQueues = Queue::where('counter_id', $counter->id)
            ->whereDate('created_at', today())
            ->with(['service', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        $todayStats = [
            'total_queues' => $todayQueues->count(),
            'completed_queues' => $todayQueues->where('status', 'completed')->count(),
            'waiting_queues' => $todayQueues->where('status', 'waiting')->count(),
            'avg_wait_time' => $todayQueues->where('status', 'completed')
                ->avg('estimated_wait_time'),
        ];

        // Status counter
        $counter->load('onlineStatus');

        return view('admin.counters.show', compact('counter', 'todayQueues', 'todayStats'));
    }

    /**
     * Show the form for editing the specified counter.
     */
    public function edit(Counter $counter)
    {
        $staff = User::where('role', 'staff')->get();
        $serviceTypes = [
            'PICKUP_TRANSPORTASI',
            'TRANSUP',
            'SEWA_MOTOR',
            'TICKETING',
            'INFORMATION'
        ];

        return view('admin.counters.edit', compact('counter', 'staff', 'serviceTypes'));
    }

    /**
     * Update the specified counter in storage.
     */
    public function update(Request $request, Counter $counter)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('counters')->ignore($counter->id),
            ],
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,maintenance',
            'service_types' => 'required|array',
            'service_types.*' => 'string',
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i|after:open_time',
            'display_order' => 'nullable|integer',
            'printer_ip' => 'nullable|ip',
            'printer_port' => 'nullable|integer|min:1|max:65535',
            'current_staff_id' => 'nullable|exists:users,id',
        ]);

        $counter->update([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'location' => $request->location,
            'description' => $request->description,
            'status' => $request->status,
            'service_types' => $request->service_types,
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'display_order' => $request->display_order ?? $counter->display_order,
            'printer_ip' => $request->printer_ip,
            'printer_port' => $request->printer_port,
            'current_staff_id' => $request->current_staff_id,
            'is_online' => $request->boolean('is_online'),
        ]);

        return redirect()->route('admin.counters.show', $counter)
            ->with('success', 'Counter berhasil diperbarui.');
    }

    /**
     * Remove the specified counter from storage.
     */
    public function destroy(Counter $counter)
    {
        // Cek apakah counter memiliki antrian aktif
        if (Queue::where('counter_id', $counter->id)
            ->whereIn('status', ['waiting', 'called', 'processing'])
            ->exists()) {
            return redirect()->route('admin.counters.index')
                ->with('error', 'Tidak dapat menghapus counter yang memiliki antrian aktif.');
        }

        $counter->delete();

        return redirect()->route('admin.counters.index')
            ->with('success', 'Counter berhasil dihapus.');
    }

    /**
     * Toggle online status of counter.
     */
    public function toggleOnline(Counter $counter)
    {
        $counter->update([
            'is_online' => !$counter->is_online,
        ]);

        $status = $counter->is_online ? 'online' : 'offline';
        return back()->with('success', "Counter berhasil diubah menjadi $status.");
    }

    /**
     * Set counter online with staff.
     */
    public function setOnline(Request $request, Counter $counter)
    {
        $request->validate([
            'staff_id' => 'required|exists:users,id'
        ]);

        $counter->setOnline($request->staff_id);

        return back()->with('success', 'Counter berhasil diaktifkan.');
    }

    /**
     * Set counter offline.
     */
    public function setOffline(Counter $counter)
    {
        $counter->setOffline();

        return back()->with('success', 'Counter berhasil dinonaktifkan.');
    }

    /**
     * Complete current queue.
     */
    public function completeQueue(Counter $counter)
    {
        if (!$counter->current_queue_id) {
            return back()->with('error', 'Counter tidak memiliki antrian aktif.');
        }

        $counter->completeQueue();

        return back()->with('success', 'Antrian berhasil diselesaikan.');
    }

    /**
     * Get next queue for counter.
     */
    public function getNextQueue(Counter $counter)
    {
        // Cari antrian berikutnya berdasarkan service types counter
        $nextQueue = Queue::where('status', 'waiting')
            ->whereHas('service', function($query) use ($counter) {
                $query->whereIn('category', $counter->service_types);
            })
            ->orderBy('created_at', 'asc')
            ->first();

        if ($nextQueue) {
            $counter->assignQueue($nextQueue->id);
            $nextQueue->update(['status' => 'called', 'counter_id' => $counter->id]);
        }

        return response()->json([
            'success' => (bool)$nextQueue,
            'next_queue' => $nextQueue,
        ]);
    }

    /**
     * Call specific queue.
     */
    public function callQueue(Request $request, Counter $counter)
    {
        $request->validate([
            'queue_id' => 'required|exists:queues,id'
        ]);

        $queue = Queue::find($request->queue_id);
        
        if ($queue->status !== 'waiting') {
            return back()->with('error', 'Antrian tidak dalam status waiting.');
        }

        if (!$counter->canHandleService($queue->service->category)) {
            return back()->with('error', 'Counter tidak dapat menangani layanan ini.');
        }

        $counter->assignQueue($queue->id);
        $queue->update(['status' => 'called', 'counter_id' => $counter->id]);

        return back()->with('success', "Antrian {$queue->queue_number} berhasil dipanggil.");
    }

    /**
     * Reset today's served count.
     */
    public function resetTodayServed(Counter $counter)
    {
        $counter->update(['today_served' => 0]);

        return back()->with('success', 'Counter today served berhasil direset.');
    }

    /**
     * Get waiting queues count for API.
     */
    public function waitingCount()
    {
        $count = Queue::where('status', 'waiting')->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }
}