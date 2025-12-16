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
        Schema::create('counters', function (Blueprint $table) {
            $table->id();
            
            // Informasi loket
            $table->string('name'); // Loket 1, Loket 2, dll
            $table->string('code')->unique(); // L1, L2, dll
            $table->string('location')->nullable();
            
            // Status
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->boolean('is_online')->default(false);
            
            // Jenis layanan yang bisa ditangani
            $table->json('service_types')->nullable(); // ['PICKUP_TRANSPORTASI', 'TRANSUP']
            
            // Staff yang bertugas
            $table->foreignId('current_staff_id')->nullable()->constrained('users');
            
            // Statistik
            $table->integer('total_served')->default(0);
            $table->integer('today_served')->default(0);
            
            // Antrian saat ini
            $table->foreignId('current_queue_id')->nullable()->constrained('queues');
            
            // Waktu operasional
            $table->time('open_time')->default('08:00:00');
            $table->time('close_time')->default('17:00:00');
            
            // Konfigurasi
            $table->string('printer_ip')->nullable();
            $table->string('printer_port')->nullable();
            
            // Metadata
            $table->text('description')->nullable();
            $table->integer('display_order')->default(0);
            
            // Audit
            $table->timestamps();
            $table->softDeletes();
            
            // Index
            $table->index(['status', 'is_online']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('counters');
    }
};