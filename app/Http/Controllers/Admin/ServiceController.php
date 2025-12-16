<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServicePrice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index()
    {
        $services = Service::orderBy('display_order')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        // Kelompokkan berdasarkan kategori
        $servicesByCategory = $services->groupBy('category');
        
        $categories = [
            'PICKUP_TRANSPORTASI' => 'Pickup Transportasi',
            'TRANSUP' => 'Transup',
            'SEWA_MOTOR' => 'Sewa Motor',
            'TICKETING' => 'Tiket',
            'INFORMATION' => 'Informasi'
        ];

        // Statistik
        $stats = [
            'total_services' => $services->count(),
            'active_services' => $services->where('is_active', true)->count(),
            'categories_count' => $services->groupBy('category')->count(),
        ];

        return view('admin.services.index', compact('services', 'servicesByCategory', 'categories', 'stats'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        $categories = [
            'PICKUP_TRANSPORTASI' => 'Pickup Transportasi',
            'TRANSUP' => 'Transup',
            'SEWA_MOTOR' => 'Sewa Motor',
            'TICKETING' => 'Tiket',
            'INFORMATION' => 'Informasi'
        ];

        $icons = [
            'fas fa-car' => 'Mobil',
            'fas fa-motorcycle' => 'Motor',
            'fas fa-truck' => 'Truk',
            'fas fa-bus' => 'Bus',
            'fas fa-ship' => 'Kapal',
            'fas fa-ticket-alt' => 'Tiket',
            'fas fa-info-circle' => 'Informasi',
            'fas fa-box' => 'Paket',
            'fas fa-gift' => 'Hadiah',
            'fas fa-cube' => 'Kotak',
        ];

        return view('admin.services.create', compact('categories', 'icons'));
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:services',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'unit' => 'nullable|string|max:50',
            'estimated_time' => 'required|integer|min:1',
            'icon' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $service = Service::create([
            'category' => $request->category,
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'price' => $request->price,
            'unit' => $request->unit ?? 'kali',
            'estimated_time' => $request->estimated_time,
            'icon' => $request->icon,
            'display_order' => $request->display_order ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        // Buat harga awal
        ServicePrice::create([
            'service_id' => $service->id,
            'price' => $request->price,
            'is_active' => true,
            'effective_date' => now(),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Display the specified service.
     */
    public function show(Service $service)
    {
        $service->load(['prices', 'queues' => function($query) {
            $query->whereDate('created_at', today())->orderBy('created_at', 'desc');
        }]);

        $todayStats = [
            'total_queues' => $service->queues->count(),
            'completed_queues' => $service->queues->where('status', 'completed')->count(),
            'waiting_queues' => $service->queues->where('status', 'waiting')->count(),
            'total_income' => $service->queues->where('status', 'completed')->sum('total_price'),
        ];

        return view('admin.services.show', compact('service', 'todayStats'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        $categories = [
            'PICKUP_TRANSPORTASI' => 'Pickup Transportasi',
            'TRANSUP' => 'Transup',
            'SEWA_MOTOR' => 'Sewa Motor',
            'TICKETING' => 'Tiket',
            'INFORMATION' => 'Informasi'
        ];

        $icons = [
            'fas fa-car' => 'Mobil',
            'fas fa-motorcycle' => 'Motor',
            'fas fa-truck' => 'Truk',
            'fas fa-bus' => 'Bus',
            'fas fa-ship' => 'Kapal',
            'fas fa-ticket-alt' => 'Tiket',
            'fas fa-info-circle' => 'Informasi',
            'fas fa-box' => 'Paket',
            'fas fa-gift' => 'Hadiah',
            'fas fa-cube' => 'Kotak',
        ];

        return view('admin.services.edit', compact('service', 'categories', 'icons'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'category' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('services')->ignore($service->id),
            ],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'unit' => 'nullable|string|max:50',
            'estimated_time' => 'required|integer|min:1',
            'icon' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $service->update([
            'category' => $request->category,
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'price' => $request->price,
            'unit' => $request->unit ?? $service->unit,
            'estimated_time' => $request->estimated_time,
            'icon' => $request->icon,
            'display_order' => $request->display_order ?? $service->display_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        // Update harga jika berubah
        if ($service->price != $request->price) {
            // Nonaktifkan harga lama
            $service->prices()->where('is_active', true)->update(['is_active' => false]);
            
            // Buat harga baru
            ServicePrice::create([
                'service_id' => $service->id,
                'price' => $request->price,
                'is_active' => true,
                'effective_date' => now(),
            ]);
        }

        return redirect()->route('admin.services.show', $service)
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        // Cek apakah layanan memiliki antrian
        if ($service->queues()->exists()) {
            return redirect()->route('admin.services.index')
                ->with('error', 'Tidak dapat menghapus layanan yang memiliki antrian.');
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * Toggle active status.
     */
    public function toggleActive(Service $service)
    {
        $service->update([
            'is_active' => !$service->is_active,
        ]);

        $status = $service->is_active ? 'aktif' : 'nonaktif';
        return back()->with('success', "Layanan berhasil diubah menjadi $status.");
    }

    /**
     * Update service price.
     */
    public function updatePrice(Request $request, Service $service)
    {
        $request->validate([
            'new_price' => 'required|numeric|min:0',
            'effective_date' => 'required|date',
            'reason' => 'nullable|string',
        ]);

        // Nonaktifkan harga lama
        $service->prices()->where('is_active', true)->update(['is_active' => false]);
        
        // Buat harga baru
        ServicePrice::create([
            'service_id' => $service->id,
            'price' => $request->new_price,
            'is_active' => true,
            'effective_date' => $request->effective_date,
            'reason' => $request->reason,
        ]);

        // Update harga di service utama
        $service->update(['price' => $request->new_price]);

        return back()->with('success', 'Harga layanan berhasil diperbarui.');
    }
}