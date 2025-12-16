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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            
            // Kategori: PICKUP_TRANSPORTASI, TRANSUP, SEWA_MOTOR
            $table->enum('category', [
                'PICKUP_TRANSPORTASI', 
                'TRANSUP', 
                'SEWA_MOTOR'
            ]);
            
            $table->string('name'); // Drop, Tour, Tirtayatre, 110 CC, dll
            $table->string('code')->unique(); // Kode unik: PICKUP-DROP, MOTOR-110, dll
            
            // Harga untuk SEWA_MOTOR, nullable untuk layanan lain
            $table->decimal('price', 12, 2)->nullable();
            $table->string('unit')->nullable(); // CC untuk motor, KM untuk transport
            
            // Estimasi waktu dalam menit
            $table->integer('estimated_time')->default(15);
            
            // Status
            $table->boolean('is_active')->default(true);
            
            // Deskripsi
            $table->text('description')->nullable();
            
            // Metadata
            $table->integer('display_order')->default(0);
            $table->string('icon')->nullable();
            
            // Audit
            $table->timestamps();
            $table->softDeletes();
            
            // Index
            $table->index(['category', 'is_active']);
            $table->index('display_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};