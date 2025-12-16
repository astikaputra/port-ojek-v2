<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            // PICKUP TRANSPORTASI
            [
                'category' => 'PICKUP_TRANSPORTASI',
                'name' => 'Drop',
                'code' => 'PICKUP-DROP',
                'price' => null,
                'unit' => null,
                'estimated_time' => 10,
                'description' => 'Layanan antar jemput drop point',
                'display_order' => 1,
                'icon' => 'car',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'PICKUP_TRANSPORTASI',
                'name' => 'Tour',
                'code' => 'PICKUP-TOUR',
                'price' => null,
                'unit' => null,
                'estimated_time' => 30,
                'description' => 'Layanan tour keliling',
                'display_order' => 2,
                'icon' => 'map',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'PICKUP_TRANSPORTASI',
                'name' => 'Tirtayatre',
                'code' => 'PICKUP-TIRTAYATRE',
                'price' => null,
                'unit' => null,
                'estimated_time' => 25,
                'description' => 'Layanan khusus Tirtayatre',
                'display_order' => 3,
                'icon' => 'water',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // TRANSUP
            [
                'category' => 'TRANSUP',
                'name' => 'Drop',
                'code' => 'TRANSUP-DROP',
                'price' => null,
                'unit' => null,
                'estimated_time' => 12,
                'description' => 'Layanan transup drop point',
                'display_order' => 4,
                'icon' => 'truck',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'TRANSUP',
                'name' => 'Tour',
                'code' => 'TRANSUP-TOUR',
                'price' => null,
                'unit' => null,
                'estimated_time' => 35,
                'description' => 'Layanan transup tour',
                'display_order' => 5,
                'icon' => 'globe',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'TRANSUP',
                'name' => 'Tirtayatre',
                'code' => 'TRANSUP-TIRTAYATRE',
                'price' => null,
                'unit' => null,
                'estimated_time' => 28,
                'description' => 'Layanan transup Tirtayatre',
                'display_order' => 6,
                'icon' => 'waves',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // SEWA MOTOR
            [
                'category' => 'SEWA_MOTOR',
                'name' => '110 CC',
                'code' => 'MOTOR-110',
                'price' => 80000,
                'unit' => 'CC',
                'estimated_time' => 5,
                'description' => 'Sewa motor 110 CC',
                'display_order' => 7,
                'icon' => 'bike',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'SEWA_MOTOR',
                'name' => '125 CC',
                'code' => 'MOTOR-125',
                'price' => 100000,
                'unit' => 'CC',
                'estimated_time' => 5,
                'description' => 'Sewa motor 125 CC',
                'display_order' => 8,
                'icon' => 'bike',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'SEWA_MOTOR',
                'name' => '150 CC',
                'code' => 'MOTOR-150',
                'price' => 150000,
                'unit' => 'CC',
                'estimated_time' => 5,
                'description' => 'Sewa motor 150 CC',
                'display_order' => 9,
                'icon' => 'bike',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'SEWA_MOTOR',
                'name' => '160 CC',
                'code' => 'MOTOR-160',
                'price' => 150000,
                'unit' => 'CC',
                'estimated_time' => 5,
                'description' => 'Sewa motor 160 CC',
                'display_order' => 10,
                'icon' => 'bike',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'SEWA_MOTOR',
                'name' => '250 CC',
                'code' => 'MOTOR-250',
                'price' => 500000,
                'unit' => 'CC',
                'estimated_time' => 5,
                'description' => 'Sewa motor 250 CC',
                'display_order' => 11,
                'icon' => 'bike',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('services')->insert($services);
    }
}