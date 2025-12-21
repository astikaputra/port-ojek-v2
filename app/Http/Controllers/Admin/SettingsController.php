<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        // Get all settings grouped by group
        $settings = Setting::getGroupedSettings();
        
        // Define setting groups structure
        $settingGroups = [
            'general' => [
                'label' => 'Pengaturan Umum',
                'icon' => 'fas fa-cog',
            ],
            'company' => [
                'label' => 'Informasi Perusahaan',
                'icon' => 'fas fa-building',
            ],
            'business' => [
                'label' => 'Pengaturan Bisnis',
                'icon' => 'fas fa-chart-line',
            ],
            'payment' => [
                'label' => 'Pembayaran',
                'icon' => 'fas fa-credit-card',
            ],
            'notification' => [
                'label' => 'Notifikasi',
                'icon' => 'fas fa-bell',
            ],
            'queue' => [
                'label' => 'Antrian',
                'icon' => 'fas fa-list-ol',
            ],
            'driver' => [
                'label' => 'Driver',
                'icon' => 'fas fa-motorcycle',
            ],
        ];

        // Get statistics for info panel
        $stats = [
            'totalServices' => Service::count(),
            'totalTransactions' => Transaction::count(),
            'monthlyRevenue' => Transaction::where('status', 'success')
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount'),
            'driverCommission' => Transaction::where('status', 'success')
                ->whereMonth('created_at', now()->month)
                ->sum('driver_commission'),
            'adminFee' => Transaction::where('status', 'success')
                ->whereMonth('created_at', now()->month)
                ->sum('admin_fee'),
        ];

        return view('admin.settings.index', compact('settings', 'settingGroups', 'stats'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'nullable',
            'settings.*.type' => 'required|string',
            'settings.*.group' => 'required|string',
        ]);

        // Update settings
        foreach ($validated['settings'] as $settingData) {
            Setting::setValue(
                $settingData['key'],
                $settingData['value'],
                $settingData['type'],
                $settingData['group']
            );
        }

        // Clear settings cache if exists
        cache()->forget('settings.all');

        return redirect()->route('admin.settings')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }

    /**
     * Show form to edit a specific group of settings
     */
    public function editGroup($group)
    {
        $groupLabels = [
            'general' => 'Pengaturan Umum',
            'company' => 'Informasi Perusahaan',
            'business' => 'Pengaturan Bisnis',
            'payment' => 'Pembayaran',
            'notification' => 'Notifikasi',
            'queue' => 'Antrian',
            'driver' => 'Driver',
        ];

        if (!array_key_exists($group, $groupLabels)) {
            abort(404);
        }

        $settings = Setting::where('group', $group)->get();
        $groupName = $groupLabels[$group];

        // Define field types and validation for each group
        $fieldConfigs = $this->getFieldConfigs($group);

        return view('admin.settings.edit-group', compact('settings', 'group', 'groupName', 'fieldConfigs'));
    }

    /**
     * Update settings for a specific group
     */
    public function updateGroup(Request $request, $group)
    {
        $fieldConfigs = $this->getFieldConfigs($group);
        
        $validationRules = [];
        foreach ($fieldConfigs as $key => $config) {
            if (isset($config['validation'])) {
                $validationRules[$key] = $config['validation'];
            }
        }

        $validated = $request->validate($validationRules);

        foreach ($validated as $key => $value) {
            $config = $fieldConfigs[$key] ?? ['type' => 'string', 'group' => $group];
            
            Setting::setValue(
                $key,
                $value,
                $config['type'],
                $group,
                $config['description'] ?? null,
                $config['is_public'] ?? false
            );
        }

        return redirect()->route('admin.settings')
            ->with('success', "Pengaturan $group berhasil diperbarui.");
    }

    /**
     * Get field configurations for each group
     */
    private function getFieldConfigs($group)
    {
        $configs = [
            'general' => [
                'app_name' => [
                    'label' => 'Nama Aplikasi',
                    'type' => 'string',
                    'validation' => 'required|string|max:255',
                    'description' => 'Nama aplikasi yang akan ditampilkan',
                    'is_public' => true,
                ],
                'app_url' => [
                    'label' => 'URL Aplikasi',
                    'type' => 'string',
                    'validation' => 'required|url',
                    'description' => 'URL utama aplikasi',
                    'is_public' => true,
                ],
                'timezone' => [
                    'label' => 'Zona Waktu',
                    'type' => 'string',
                    'validation' => 'required|string',
                    'description' => 'Zona waktu sistem',
                    'is_public' => false,
                ],
                'currency' => [
                    'label' => 'Mata Uang',
                    'type' => 'string',
                    'validation' => 'required|string|size:3',
                    'description' => 'Kode mata uang (IDR, USD, dll)',
                    'is_public' => true,
                ],
                'admin_email' => [
                    'label' => 'Email Admin',
                    'type' => 'string',
                    'validation' => 'required|email',
                    'description' => 'Email administrator',
                    'is_public' => false,
                ],
            ],
            'company' => [
                'company_name' => [
                    'label' => 'Nama Perusahaan',
                    'type' => 'string',
                    'validation' => 'required|string|max:255',
                    'description' => 'Nama perusahaan',
                    'is_public' => true,
                ],
                'company_address' => [
                    'label' => 'Alamat Perusahaan',
                    'type' => 'string',
                    'validation' => 'nullable|string',
                    'description' => 'Alamat lengkap perusahaan',
                    'is_public' => true,
                ],
                'company_phone' => [
                    'label' => 'Telepon Perusahaan',
                    'type' => 'string',
                    'validation' => 'nullable|string|max:20',
                    'description' => 'Nomor telepon perusahaan',
                    'is_public' => true,
                ],
                'company_email' => [
                    'label' => 'Email Perusahaan',
                    'type' => 'string',
                    'validation' => 'nullable|email',
                    'description' => 'Email perusahaan',
                    'is_public' => true,
                ],
                'company_logo' => [
                    'label' => 'Logo Perusahaan',
                    'type' => 'string',
                    'validation' => 'nullable|string',
                    'description' => 'URL logo perusahaan',
                    'is_public' => true,
                ],
            ],
            'business' => [
                'tax_percentage' => [
                    'label' => 'Persentase Pajak (%)',
                    'type' => 'float',
                    'validation' => 'nullable|numeric|min:0|max:100',
                    'description' => 'Persentase pajak yang dikenakan',
                    'is_public' => false,
                ],
                'driver_commission_percentage' => [
                    'label' => 'Komisi Driver (%)',
                    'type' => 'float',
                    'validation' => 'required|numeric|min:0|max:100',
                    'description' => 'Persentase komisi untuk driver',
                    'is_public' => false,
                ],
                'minimum_withdrawal' => [
                    'label' => 'Minimum Penarikan (Rp)',
                    'type' => 'integer',
                    'validation' => 'required|integer|min:0',
                    'description' => 'Minimum jumlah penarikan untuk driver',
                    'is_public' => false,
                ],
                'queue_expiry_minutes' => [
                    'label' => 'Kadaluarsa Antrian (menit)',
                    'type' => 'integer',
                    'validation' => 'required|integer|min:1|max:1440',
                    'description' => 'Waktu kadaluarsa antrian dalam menit',
                    'is_public' => false,
                ],
            ],
            'payment' => [
                'payment_methods' => [
                    'label' => 'Metode Pembayaran',
                    'type' => 'array',
                    'validation' => 'nullable',
                    'description' => 'Daftar metode pembayaran yang tersedia',
                    'is_public' => true,
                ],
                'auto_confirm_payment' => [
                    'label' => 'Konfirmasi Otomatis',
                    'type' => 'boolean',
                    'validation' => 'nullable|boolean',
                    'description' => 'Konfirmasi pembayaran otomatis',
                    'is_public' => false,
                ],
                'payment_timeout_minutes' => [
                    'label' => 'Timeout Pembayaran (menit)',
                    'type' => 'integer',
                    'validation' => 'required|integer|min:1|max:1440',
                    'description' => 'Waktu timeout pembayaran',
                    'is_public' => false,
                ],
            ],
            'notification' => [
                'notify_new_queue' => [
                    'label' => 'Notifikasi Antrian Baru',
                    'type' => 'boolean',
                    'validation' => 'nullable|boolean',
                    'description' => 'Kirim notifikasi saat ada antrian baru',
                    'is_public' => false,
                ],
                'notify_payment' => [
                    'label' => 'Notifikasi Pembayaran',
                    'type' => 'boolean',
                    'validation' => 'nullable|boolean',
                    'description' => 'Kirim notifikasi saat ada pembayaran',
                    'is_public' => false,
                ],
                'notify_driver_assigned' => [
                    'label' => 'Notifikasi Driver Ditetapkan',
                    'type' => 'boolean',
                    'validation' => 'nullable|boolean',
                    'description' => 'Kirim notifikasi saat driver ditetapkan',
                    'is_public' => false,
                ],
            ],
            'queue' => [
                'max_queue_per_user' => [
                    'label' => 'Maks Antrian per User',
                    'type' => 'integer',
                    'validation' => 'required|integer|min:1',
                    'description' => 'Maksimal antrian aktif per user',
                    'is_public' => false,
                ],
                'queue_prefix' => [
                    'label' => 'Prefix Nomor Antrian',
                    'type' => 'string',
                    'validation' => 'nullable|string|max:10',
                    'description' => 'Prefix untuk nomor antrian (A, B, C, dll)',
                    'is_public' => false,
                ],
                'auto_assign_counter' => [
                    'label' => 'Assign Counter Otomatis',
                    'type' => 'boolean',
                    'validation' => 'nullable|boolean',
                    'description' => 'Assign counter otomatis untuk antrian',
                    'is_public' => false,
                ],
            ],
            'driver' => [
                'driver_approval_required' => [
                    'label' => 'Persetujuan Driver Diperlukan',
                    'type' => 'boolean',
                    'validation' => 'nullable|boolean',
                    'description' => 'Persetujuan admin diperlukan untuk driver baru',
                    'is_public' => false,
                ],
                'max_active_orders' => [
                    'label' => 'Maks Order Aktif per Driver',
                    'type' => 'integer',
                    'validation' => 'required|integer|min:1',
                    'description' => 'Maksimal order aktif per driver',
                    'is_public' => false,
                ],
                'driver_rating_enabled' => [
                    'label' => 'Rating Driver Diaktifkan',
                    'type' => 'boolean',
                    'validation' => 'nullable|boolean',
                    'description' => 'Aktifkan fitur rating untuk driver',
                    'is_public' => true,
                ],
            ],
        ];

        return $configs[$group] ?? [];
    }

    /**
     * Upload company logo
     */
    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|max:2048',
        ]);

        $path = $request->file('logo')->store('logos', 'public');

        Setting::setValue('company_logo', $path, 'string', 'company', 'Logo perusahaan', true);

        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => asset('storage/' . $path),
        ]);
    }

    /**
     * Delete company logo
     */
    public function deleteLogo()
    {
        $logo = Setting::where('key', 'company_logo')->first();
        
        if ($logo && $logo->value) {
            Storage::disk('public')->delete($logo->value);
            $logo->delete();
        }

        return response()->json(['success' => true]);
    }

    /**
     * Reset settings to defaults
     */
    public function resetDefaults($group = null)
    {
        if ($group) {
            // Delete all settings in the group
            Setting::where('group', $group)->delete();
        } else {
            // Delete all settings
            Setting::truncate();
        }

        // You can call a seeder here to restore defaults
        $this->seedDefaultSettings();

        return redirect()->route('admin.settings')
            ->with('success', 'Pengaturan telah direset ke default.');
    }

    /**
     * Seed default settings
     */
    private function seedDefaultSettings()
    {
        $defaultSettings = [
            // General settings
            ['key' => 'app_name', 'value' => 'PORT-OJEK-V2', 'type' => 'string', 'group' => 'general', 'description' => 'Nama aplikasi', 'is_public' => true],
            ['key' => 'app_url', 'value' => config('app.url'), 'type' => 'string', 'group' => 'general', 'description' => 'URL aplikasi', 'is_public' => true],
            ['key' => 'timezone', 'value' => 'Asia/Jakarta', 'type' => 'string', 'group' => 'general', 'description' => 'Zona waktu', 'is_public' => false],
            ['key' => 'currency', 'value' => 'IDR', 'type' => 'string', 'group' => 'general', 'description' => 'Mata uang', 'is_public' => true],
            ['key' => 'admin_email', 'value' => 'admin@portojek.test', 'type' => 'string', 'group' => 'general', 'description' => 'Email admin', 'is_public' => false],
            
            // Company settings
            ['key' => 'company_name', 'value' => 'PORT-OJEK', 'type' => 'string', 'group' => 'company', 'description' => 'Nama perusahaan', 'is_public' => true],
            ['key' => 'company_address', 'value' => 'Jl. Contoh No. 123, Jakarta', 'type' => 'string', 'group' => 'company', 'description' => 'Alamat perusahaan', 'is_public' => true],
            ['key' => 'company_phone', 'value' => '+62 812 3456 7890', 'type' => 'string', 'group' => 'company', 'description' => 'Telepon perusahaan', 'is_public' => true],
            ['key' => 'company_email', 'value' => 'info@portojek.test', 'type' => 'string', 'group' => 'company', 'description' => 'Email perusahaan', 'is_public' => true],
            
            // Business settings
            ['key' => 'tax_percentage', 'value' => '0', 'type' => 'float', 'group' => 'business', 'description' => 'Persentase pajak', 'is_public' => false],
            ['key' => 'driver_commission_percentage', 'value' => '10', 'type' => 'float', 'group' => 'business', 'description' => 'Komisi driver', 'is_public' => false],
            ['key' => 'minimum_withdrawal', 'value' => '50000', 'type' => 'integer', 'group' => 'business', 'description' => 'Minimum penarikan', 'is_public' => false],
            ['key' => 'queue_expiry_minutes', 'value' => '30', 'type' => 'integer', 'group' => 'business', 'description' => 'Kadaluarsa antrian', 'is_public' => false],
            
            // Payment settings
            ['key' => 'payment_methods', 'value' => json_encode(['cash', 'qris', 'bank_transfer', 'e_wallet']), 'type' => 'array', 'group' => 'payment', 'description' => 'Metode pembayaran', 'is_public' => true],
            ['key' => 'auto_confirm_payment', 'value' => '0', 'type' => 'boolean', 'group' => 'payment', 'description' => 'Konfirmasi otomatis', 'is_public' => false],
            ['key' => 'payment_timeout_minutes', 'value' => '30', 'type' => 'integer', 'group' => 'payment', 'description' => 'Timeout pembayaran', 'is_public' => false],
            
            // Notification settings
            ['key' => 'notify_new_queue', 'value' => '1', 'type' => 'boolean', 'group' => 'notification', 'description' => 'Notifikasi antrian baru', 'is_public' => false],
            ['key' => 'notify_payment', 'value' => '1', 'type' => 'boolean', 'group' => 'notification', 'description' => 'Notifikasi pembayaran', 'is_public' => false],
            ['key' => 'notify_driver_assigned', 'value' => '1', 'type' => 'boolean', 'group' => 'notification', 'description' => 'Notifikasi driver ditetapkan', 'is_public' => false],
            
            // Queue settings
            ['key' => 'max_queue_per_user', 'value' => '3', 'type' => 'integer', 'group' => 'queue', 'description' => 'Maks antrian per user', 'is_public' => false],
            ['key' => 'queue_prefix', 'value' => 'A', 'type' => 'string', 'group' => 'queue', 'description' => 'Prefix antrian', 'is_public' => false],
            ['key' => 'auto_assign_counter', 'value' => '1', 'type' => 'boolean', 'group' => 'queue', 'description' => 'Assign counter otomatis', 'is_public' => false],
            
            // Driver settings
            ['key' => 'driver_approval_required', 'value' => '1', 'type' => 'boolean', 'group' => 'driver', 'description' => 'Persetujuan driver diperlukan', 'is_public' => false],
            ['key' => 'max_active_orders', 'value' => '5', 'type' => 'integer', 'group' => 'driver', 'description' => 'Maks order aktif per driver', 'is_public' => false],
            ['key' => 'driver_rating_enabled', 'value' => '1', 'type' => 'boolean', 'group' => 'driver', 'description' => 'Rating driver diaktifkan', 'is_public' => true],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::create($setting);
        }
    }
}