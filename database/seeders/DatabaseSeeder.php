<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles
        $this->call(RoleSeeder::class);
        
        // Seed admin user
        $this->call(AdminUserSeeder::class);
        
        // Seed services
        $this->call(ServiceSeeder::class);
        
        // Seed counters
        $this->call(CounterSeeder::class);
        
        // Seed settings
        $this->call(SettingSeeder::class);

   
    }
}