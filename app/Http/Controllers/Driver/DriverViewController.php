<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Queue;
use App\Models\Service;
use Carbon\Carbon;

class DriverViewController extends Controller
{



    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Login user biasa
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah',
            ]);
        }

        $request->session()->regenerate();

        // Pastikan user adalah DRIVER
        if (!Auth::user()->driver) {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Akun ini bukan akun driver',
            ]);
        }

        return redirect()->route('driver.dashboard');
    }

    public function showLoginForm()
    {
        return view('driver.auth.login');
    }

    public function dashboard()
    //{
        // $driver = Auth::user()->driver;
        
        // // Get available queues count
        // $availableQueuesCount = Queue::where('status', 'waiting')
        //     ->where('payment_status', 'paid')
        //     ->whereNull('driver_id')
        //     ->count();
        
        // // Get today stats
        // $todayStats = [
        //     'completed' => $driver->queues()
        //         ->where('status', 'completed')
        //         ->whereDate('completed_at', today())
        //         ->count(),
        //     'cancelled' => $driver->queues()
        //         ->where('status', 'cancelled')
        //         ->whereDate('cancelled_at', today())
        //         ->count(),
        //     'queues' => $driver->queues()
        //         ->where('status', 'completed')
        //         ->whereDate('completed_at', today())
        //         ->orderBy('completed_at', 'desc')
        //         ->take(5)
        //         ->get()
        //         ->map(function($queue) use ($driver) {
        //             return [
        //                 'queue_number' => $queue->queue_number,
        //                 'customer_name' => $queue->customer_name,
        //                 'amount' => $queue->amount,
        //                 'commission' => ($queue->actual_amount ?? $queue->amount) * ($driver->commission_rate / 100),
        //                 'completed_at' => $queue->completed_at->format('H:i')
        //             ];
        //         })
        // ];
        
        // return view('driver.dashboard', compact('driver', 'availableQueuesCount', 'todayStats'));
    //}

        {
        $driver = Auth::user()->driver;

        // Cek apakah driver sudah punya antrian aktif
        $activeQueue = $driver->current_queue;

        if (!$activeQueue) {
            // Ambil antrian waiting teratas (priority + waktu)
            $queue = Queue::where('status', 'waiting')
                ->whereNull('driver_id')
                ->orderBy('priority', 'desc')
                ->orderBy('created_at', 'asc')
                ->first();

            if ($queue) {
                // Assign queue ke driver
                $queue->update([
                    'driver_id' => $driver->id,
                    'status' => 'called',
                    'called_at' => Carbon::now(),
                ]);

                $activeQueue = $queue;
            }
        }

        // Stats hari ini
        $todayStats = [
            'completed' => $driver->queues()->whereDate('created_at', now())->where('status', 'completed')->count(),
            'cancelled' => $driver->queues()->whereDate('created_at', now())->where('status', 'cancelled')->count(),
            'queues' => $driver->queues()->whereDate('created_at', now())->get(),
        ];

        return view('driver.dashboard', compact('driver', 'activeQueue', 'todayStats'));
    }

    public function settings()
    {
        $driver = Auth::user()->driver;
        return view('driver.settings', compact('driver'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'accepts_auto_assign' => 'boolean',
            'max_distance' => 'integer|min:1|max:50',
            'whatsapp_number' => 'nullable|string',
            'telegram_chat_id' => 'nullable|string'
        ]);
        
        $driver = Auth::user()->driver;
        $driver->update($request->only([
            'accepts_auto_assign',
            'max_distance',
            'whatsapp_number',
            'telegram_chat_id'
        ]));
        
        return back()->with('success', 'Pengaturan berhasil diperbarui');
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'status' => 'required|in:available,busy,offline,break'
        ]);
        
        $driver = Auth::user()->driver;
        
        // Check if can change to available when has active queue
        if ($request->status == 'available' && $driver->current_queue) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa mengubah status ke tersedia karena masih ada antrian aktif'
            ], 400);
        }
        
        $driver->setStatus($request->status);
        
        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui'
        ]);
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);
        
        $driver = Auth::user()->driver;
        $driver->updateLocation($request->latitude, $request->longitude);
        
        return response()->json([
            'success' => true,
            'message' => 'Lokasi berhasil diperbarui'
        ]);
    }

    public function active()
    {
        $driver = auth()->user()->driver;
        $activeQueue = $driver?->current_queue;

        return view('driver.queues.active', compact('activeQueue'));
    }

}