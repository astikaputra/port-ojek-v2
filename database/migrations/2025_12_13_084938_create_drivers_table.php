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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            
            // Informasi driver
            $table->string('driver_id')->unique(); // ID Driver: DRV001
            $table->enum('status', ['available', 'busy', 'offline', 'break'])->default('offline');
            
            // Kendaraan
            $table->string('vehicle_brand')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->integer('vehicle_year')->nullable();
            $table->string('vehicle_color')->nullable();
            $table->string('vehicle_photo')->nullable();
            
            // Dokumen
            $table->string('license_number')->unique();
            $table->date('license_expiry')->nullable();
            $table->string('insurance_number')->nullable();
            $table->date('insurance_expiry')->nullable();
            
            // Rating & statistik
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('total_rides')->default(0);
            $table->integer('completed_rides')->default(0);
            $table->integer('cancelled_rides')->default(0);
            
            // Lokasi
            $table->decimal('current_latitude', 10, 8)->nullable();
            $table->decimal('current_longitude', 10, 8)->nullable();
            $table->timestamp('location_updated_at')->nullable();
            
            // Komisi & pembayaran
            $table->decimal('commission_rate', 5, 2)->default(20); // 20%
            $table->decimal('total_earnings', 12, 2)->default(0);
            $table->decimal('today_earnings', 12, 2)->default(0);
            
            // Bot integration
            $table->string('telegram_chat_id')->nullable()->unique();
            $table->string('whatsapp_number')->nullable()->unique();
            $table->string('device_token')->nullable(); // Untuk push notification
            
            // Settings
            $table->boolean('accepts_auto_assign')->default(true);
            $table->integer('max_distance')->default(10); // KM
            
            // Metadata
            $table->date('joined_date')->nullable();
            $table->text('notes')->nullable();
            
            // Audit
            $table->timestamps();
            $table->softDeletes();
            
            // Index
            $table->index(['status', 'current_latitude', 'current_longitude']);
            $table->index(['driver_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};