<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Queue;
use App\Models\Service;

class DriverQueueViewController extends Controller
{
    public function available()
    {
        $driver = Auth::user()->driver;
        
        $query = Queue::where('status', 'waiting')
            ->where('payment_status', 'paid')
            ->whereNull('driver_id')
            ->with(['service'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc');
        
        // Apply filters
        if (request('service_id')) {
            $query->where('service_id', request('service_id'));
        }
        
        $queues = $query->paginate(12);
        
        // Calculate distances
        if ($driver->current_latitude && $driver->current_longitude) {
            foreach ($queues as $queue) {
                if ($queue->service && $queue->service->pickup_latitude && $queue->service->pickup_longitude) {
                    $distance = $this->calculateDistance(
                        $driver->current_latitude,
                        $driver->current_longitude,
                        $queue->service->pickup_latitude,
                        $queue->service->pickup_longitude
                    );
                    
                    if ($distance <= ($driver->max_distance ?: 10)) {
                        $queue['distance'] = [
                            'text' => round($distance, 1) . ' km',
                            'estimation' => $this->estimateTravelTime($distance)
                        ];
                    }
                }
            }
        }
        
        $services = Service::all();
        
        return view('driver.queues.available', compact('queues', 'services', 'driver'));
    }

    public function active()
    {
        $driver = Auth::user()->driver;
        $activeQueue = $driver->current_queue;
        
        return view('driver.queues.active', compact('driver', 'activeQueue'));
    }

    public function history(Request $request)
    {
        $driver = Auth::user()->driver;
        
        $query = $driver->queues()
            ->whereIn('status', ['completed', 'cancelled', 'no_show'])
            ->with(['service'])
            ->orderBy('created_at', 'desc');
        
        // Apply filters
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // Apply sorting
        switch ($request->sort_by) {
            case 'created_at_asc':
                $query->orderBy('created_at', 'asc');
                break;
            case 'amount_desc':
                $query->orderBy('amount', 'desc');
                break;
            case 'amount_asc':
                $query->orderBy('amount', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $queues = $query->paginate(20);
        
        // Calculate stats
        $stats = [
            'total' => $queues->total(),
            'completed' => $driver->queues()->where('status', 'completed')->count(),
            'cancelled' => $driver->queues()->where('status', 'cancelled')->count(),
            'earnings' => $driver->total_earnings
        ];
        
        return view('driver.queues.history', compact('driver', 'queues', 'stats'));
    }

    public function take(Request $request, $queue)
    {
        $driver = Auth::user()->driver;
        
        // Check if driver is available
        if ($driver->status !== 'available') {
            return back()->with('error', 'Driver tidak dalam status tersedia');
        }
        
        // Check if driver already has active queue
        if ($driver->current_queue) {
            return back()->with('error', 'Anda masih memiliki antrian aktif');
        }
        
        $queue = Queue::findOrFail($queue);
        
        // Use driver's assignQueue method
        if ($driver->assignQueue($queue->id)) {
            return redirect()->route('driver.queues.active')->with('success', 'Antrian berhasil diambil');
        }
        
        return back()->with('error', 'Gagal mengambil antrian');
    }

    public function start(Request $request, $queue)
    {
        $driver = Auth::user()->driver;
        
        $queue = Queue::where('id', $queue)
            ->where('driver_id', Auth::id())
            ->where('status', 'called')
            ->firstOrFail();
        
        $queue->update([
            'status' => 'processing',
            'processing_at' => now(),
            'notes' => $request->notes ? 
                ($queue->notes . "\n[Driver start] " . $request->notes) : 
                $queue->notes
        ]);
        
        return redirect()->route('driver.queues.active')->with('success', 'Proses antrian dimulai');
    }

    public function complete(Request $request, $queue)
    {
        $request->validate([
            'actual_amount' => 'required|numeric|min:0',
            'customer_rating' => 'nullable|integer|min:1|max:5',
            'notes' => 'nullable|string'
        ]);
        
        $driver = Auth::user()->driver;
        
        $queue = Queue::where('id', $queue)
            ->where('driver_id', Auth::id())
            ->where('status', 'processing')
            ->firstOrFail();
        
        // Update amount if changed
        if ($request->actual_amount != $queue->amount) {
            $queue->update(['actual_amount' => $request->actual_amount]);
        }
        
        // Calculate commission
        $commission = ($request->actual_amount * $driver->commission_rate) / 100;
        
        // Update queue
        $queue->update([
            'status' => 'completed',
            'completed_at' => now(),
            'notes' => $request->notes ? 
                ($queue->notes . "\n[Driver complete] " . $request->notes) : 
                $queue->notes,
            'customer_rating' => $request->customer_rating
        ]);
        
        // Update driver stats
        $driver->increment('completed_rides');
        $driver->increment('total_earnings', $commission);
        $driver->increment('today_earnings', $commission);
        
        // Update rating if provided
        if ($request->customer_rating) {
            $driver->calculateNewRating($request->customer_rating);
        }
        
        // Set driver available again
        $driver->setStatus('available');
        
        return redirect()->route('driver.dashboard')->with('success', 'Antrian berhasil diselesaikan');
    }

    public function cancel(Request $request, $queue)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);
        
        $driver = Auth::user()->driver;
        
        $queue = Queue::where('id', $queue)
            ->where('driver_id', Auth::id())
            ->whereIn('status', ['called', 'processing'])
            ->firstOrFail();
        
        $queue->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'notes' => $queue->notes . "\n[Dibatalkan driver] " . $request->reason
        ]);
        
        // Update driver stats
        $driver->increment('cancelled_rides');
        $driver->setStatus('available');
        
        return redirect()->route('driver.dashboard')->with('success', 'Antrian berhasil dibatalkan');
    }

    /**
     * Calculate distance between two coordinates (Haversine formula)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) + 
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * 
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }

    /**
     * Estimate travel time
     */
    private function estimateTravelTime($distanceKm)
    {
        $averageSpeed = 40; // km/h in city
        $timeHours = $distanceKm / $averageSpeed;
        $timeMinutes = round($timeHours * 60);
        
        return $timeMinutes . ' menit';
    }
}