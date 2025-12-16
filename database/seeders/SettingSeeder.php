<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'app_name',
                'value' => 'PORT-OJEK-V2',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Nama aplikasi',
                'is_public' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'company_name',
                'value' => 'Pelabuhan Indonesia',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Nama perusahaan',
                'is_public' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'company_address',
                'value' => 'Jl. Pelabuhan No. 123, Jakarta',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Alamat perusahaan',
                'is_public' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'company_phone',
                'value' => '(021) 12345678',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Telepon perusahaan',
                'is_public' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Queue Settings
            [
                'key' => 'queue_prefix_pickup',
                'value' => 'P',
                'type' => 'string',
                'group' => 'queue',
                'description' => 'Prefix antrian PICKUP',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'queue_prefix_transup',
                'value' => 'T',
                'type' => 'string',
                'group' => 'queue',
                'description' => 'Prefix antrian TRANSUP',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'queue_prefix_motor',
                'value' => 'M',
                'type' => 'string',
                'group' => 'queue',
                'description' => 'Prefix antrian SEWA MOTOR',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'queue_start_number',
                'value' => '001',
                'type' => 'string',
                'group' => 'queue',
                'description' => 'Nomor awal antrian',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'max_queue_per_day',
                'value' => '999',
                'type' => 'integer',
                'group' => 'queue',
                'description' => 'Maksimal antrian per hari',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'queue_reset_daily',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'queue',
                'description' => 'Reset nomor antrian setiap hari',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Notification Settings
            [
                'key' => 'notification_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'notification',
                'description' => 'Aktifkan notifikasi',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'notification_channels',
                'value' => json_encode(['display', 'sound']),
                'type' => 'json',
                'group' => 'notification',
                'description' => 'Channel notifikasi yang aktif',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'call_timeout',
                'value' => '120',
                'type' => 'integer',
                'group' => 'notification',
                'description' => 'Timeout panggilan (detik)',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Display Settings
            [
                'key' => 'display_refresh_interval',
                'value' => '10',
                'type' => 'integer',
                'group' => 'display',
                'description' => 'Interval refresh display (detik)',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'display_show_next_count',
                'value' => '5',
                'type' => 'integer',
                'group' => 'display',
                'description' => 'Jumlah antrian berikutnya yang ditampilkan',
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Working Hours
            [
                'key' => 'working_hours_start',
                'value' => '08:00',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Jam mulai operasional',
                'is_public' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'working_hours_end',
                'value' => '17:00',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Jam selesai operasional',
                'is_public' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('settings')->insert($settings);
    }
}