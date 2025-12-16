<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->json('permissions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Insert default roles
        DB::table('roles')->insert([
            [
                'name' => 'admin',
                'description' => 'Super administrator dengan akses penuh',
                'permissions' => json_encode(['*']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'counter_staff',
                'description' => 'Admin yang bertugas di loket untuk memanggil antrian',
                'permissions' => json_encode(['call_queue', 'manage_queue', 'view_reports']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'driver',
                'description' => 'Driver ojek yang melayani pelanggan',
                'permissions' => json_encode(['update_status', 'view_assignments']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'customer',
                'description' => 'Pelanggan yang menggunakan layanan',
                'permissions' => json_encode(['take_queue', 'view_status']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};