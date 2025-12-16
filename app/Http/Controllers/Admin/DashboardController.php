<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Models\Counter;
use App\Models\Driver;
use App\Models\Service;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        // Statistics
        $stats = [
            'total_queues_today' => Queue::whereDate('created_at', today())->count(),
            'waiting_queues' => Queue::where('status', 'waiting')->whereDate('created_at', today())->count(),
            'active_counters' => Counter::where('is_online', true)->where('status', 'active')->count(),
            'available_drivers' => Driver::where('status', 'available')->count(),
            'completed_today' => Queue::where('status', 'completed')->whereDate('created_at', today())->count(),
            'total_earnings_today' => Transaction::whereDate('created_at', today())
                ->where('status', 'success')
                ->sum('amount'),
        ];

        // Recent queues
        $recentQueues = Queue::with(['service', 'counter'])
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Active counters with current queue
        $activeCounters = Counter::with(['currentQueue', 'staff'])
            ->where('is_online', true)
            ->where('status', 'active')
            ->get();

        // Waiting queues by service
        $waitingQueues = Queue::with('service')
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('created_at')
            ->get()
            ->groupBy('service.category');

        return view('admin.dashboard', compact('stats', 'recentQueues', 'activeCounters', 'waitingQueues'));
    }

    /**
     * Get dashboard data for real-time updates
     */
    public function dashboardData(Request $request)
    {
        $data = [];

        // Real-time queue counts
        $data['queue_stats'] = [
            'waiting' => Queue::where('status', 'waiting')->whereDate('created_at', today())->count(),
            'called' => Queue::where('status', 'called')->whereDate('created_at', today())->count(),
            'processing' => Queue::where('status', 'processing')->whereDate('created_at', today())->count(),
            'completed' => Queue::where('status', 'completed')->whereDate('created_at', today())->count(),
        ];

        // Next queues for each category
        $categories = ['PICKUP_TRANSPORTASI', 'TRANSUP', 'SEWA_MOTOR'];
        
        foreach ($categories as $category) {
            $nextQueue = Queue::whereHas('service', function($q) use ($category) {
                    $q->where('category', $category);
                })
                ->where('status', 'waiting')
                ->whereDate('created_at', today())
                ->orderBy('created_at')
                ->first();
            
            $data['next_queues'][$category] = $nextQueue ? [
                'queue_number' => $nextQueue->queue_number,
                'service_name' => $nextQueue->service->full_name,
                'waiting_time' => Carbon::parse($nextQueue->created_at)->diffForHumans(),
            ] : null;
        }

        // Active counters status
        $data['counters'] = Counter::with('currentQueue')
            ->where('is_online', true)
            ->get()
            ->map(function ($counter) {
                return [
                    'id' => $counter->id,
                    'name' => $counter->name,
                    'current_queue' => $counter->currentQueue ? $counter->currentQueue->queue_number : null,
                    'status' => $counter->current_queue_id ? 'busy' : 'available',
                    'today_served' => $counter->today_served,
                ];
            });

        // Driver status
        $data['drivers'] = [
            'available' => Driver::where('status', 'available')->count(),
            'busy' => Driver::where('status', 'busy')->count(),
            'offline' => Driver::where('status', 'offline')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
            'timestamp' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Display system settings
     */
    public function settings()
    {
        return view('admin.settings');
    }

    /**
     * Display reports
     */
    public function reports(Request $request)
    {
        $date = $request->input('date', today()->format('Y-m-d'));
        
        $queues = Queue::with(['service', 'counter', 'driver'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        $transactions = Transaction::with(['queue', 'user'])
            ->whereDate('created_at', $date)
            ->where('status', 'success')
            ->get();

        $stats = [
            'total_queues' => $queues->count(),
            'completed_queues' => $queues->where('status', 'completed')->count(),
            'total_earnings' => $transactions->sum('amount'),
            'avg_wait_time' => $queues->where('status', 'completed')->avg('estimated_wait_time'),
        ];

        return view('admin.reports', compact('queues', 'transactions', 'stats', 'date'));
    }

/**
 * Display admin profile
 */
public function profile()
{
    $user = auth()->user();
    return view('admin.profile', compact('user'));
}

/**
 * Update admin profile
 */
public function updateProfile(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . auth()->id(),
        'phone' => 'nullable|string|max:20',
    ]);

    $user = auth()->user();
    $user->update($request->only('name', 'email', 'phone'));

    return redirect()->route('admin.profile')
        ->with('success', 'Profile updated successfully.');
}

/**
 * Update admin password
 */
public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed',
    ]);

    $user = auth()->user();

    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'Current password is incorrect.']);
    }

    $user->update([
        'password' => Hash::make($request->new_password),
    ]);

    return redirect()->route('admin.profile')
        ->with('success', 'Password updated successfully.');
}
}