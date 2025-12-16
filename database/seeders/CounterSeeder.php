<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CounterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $counters = [
            [
                'name' => 'Loket 1',
                'code' => 'L1',
                'location' => 'Area Utama',
                'status' => 'active',
                'is_online' => true,
                'service_types' => json_encode(['PICKUP_TRANSPORTASI', 'TRANSUP']),
                'open_time' => '08:00:00',
                'close_time' => '17:00:00',
                'description' => 'Loket utama untuk layanan PICKUP dan TRANSUP',
                'display_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Loket 2',
                'code' => 'L2',
                'location' => 'Area Motor',
                'status' => 'active',
                'is_online' => true,
                'service_types' => json_encode(['SEWA_MOTOR']),
                'open_time' => '08:00:00',
                'close_time' => '17:00:00',
                'description' => 'Loket khusus sewa motor',
                'display_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Loket 3',
                'code' => 'L3',
                'location' => 'Area Cadangan',
                'status' => 'inactive',
                'is_online' => false,
                'service_types' => json_encode(['PICKUP_TRANSPORTASI', 'TRANSUP', 'SEWA_MOTOR']),
                'open_time' => '08:00:00',
                'close_time' => '17:00:00',
                'description' => 'Loket cadangan',
                'display_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('counters')->insert($counters);
    }
}