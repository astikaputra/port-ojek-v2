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
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom untuk role management
            $table->enum('role', ['admin', 'counter_staff', 'driver', 'customer'])->default('customer')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->text('address')->nullable()->after('phone');
            $table->string('photo')->nullable()->after('address');
            $table->boolean('is_active')->default(true)->after('photo');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            
            // Untuk driver
            $table->string('driver_license_number')->nullable()->after('last_login_at');
            $table->string('vehicle_number')->nullable()->after('driver_license_number');
            $table->string('vehicle_type')->nullable()->after('vehicle_number');
            $table->string('vehicle_color')->nullable()->after('vehicle_type');
            
            // Soft deletes
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 
                'phone', 
                'address', 
                'photo', 
                'is_active', 
                'last_login_at',
                'driver_license_number',
                'vehicle_number',
                'vehicle_type',
                'vehicle_color',
            ]);
            $table->dropSoftDeletes();
        });
    }
};