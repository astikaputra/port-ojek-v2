<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverProfileController extends Controller
{
    public function index()
    {
        $driver = Auth::user()->driver;
        return view('driver.profile', compact('driver'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'required|string'
        ]);
        
        $user = Auth::user();
        $user->update($request->only(['name', 'email', 'phone']));
        
        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function updateVehicle(Request $request)
    {
        $request->validate([
            'vehicle_brand' => 'nullable|string',
            'vehicle_model' => 'nullable|string',
            'vehicle_year' => 'nullable|integer',
            'vehicle_color' => 'nullable|string'
        ]);
        
        $driver = Auth::user()->driver;
        $driver->update($request->only([
            'vehicle_brand', 
            'vehicle_model', 
            'vehicle_year', 
            'vehicle_color'
        ]));
        
        return back()->with('success', 'Informasi kendaraan berhasil diperbarui');
    }

    public function updateLicense(Request $request)
    {
        $request->validate([
            'license_number' => 'required|string',
            'license_expiry' => 'required|date'
        ]);
        
        $driver = Auth::user()->driver;
        $driver->update($request->only(['license_number', 'license_expiry']));
        
        return back()->with('success', 'Informasi lisensi berhasil diperbarui');
    }

    public function updateInsurance(Request $request)
    {
        $request->validate([
            'insurance_number' => 'nullable|string',
            'insurance_expiry' => 'nullable|date'
        ]);
        
        $driver = Auth::user()->driver;
        $driver->update($request->only(['insurance_number', 'insurance_expiry']));
        
        return back()->with('success', 'Informasi asuransi berhasil diperbarui');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('driver.login');
    }
}