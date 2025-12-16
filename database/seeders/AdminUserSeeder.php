<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user super admin
        DB::table('users')->insert([
            'name' => 'Super Admin',
            'email' => 'admin@portojek.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'is_active' => true,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Buat user admin loket
        DB::table('users')->insert([
            'name' => 'Admin Loket 1',
            'email' => 'loket1@portojek.test',
            'password' => Hash::make('password123'),
            'role' => 'counter_staff',
            'phone' => '081234567891',
            'is_active' => true,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Buat sample driver
        DB::table('users')->insert([
            'name' => 'Budi Santoso',
            'email' => 'driver1@portojek.test',
            'password' => Hash::make('password123'),
            'role' => 'driver',
            'phone' => '081234567892',
            'is_active' => true,
            'driver_license_number' => 'SIM1234567890',
            'vehicle_number' => 'B 1234 ABC',
            'vehicle_type' => 'Motor',
            'vehicle_color' => 'Hitam',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}