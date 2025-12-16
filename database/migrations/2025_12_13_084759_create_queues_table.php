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
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            
            // Nomor antrian (format: P001, M012, T005)
            $table->string('queue_number')->unique();
            
            // Prefix berdasarkan service: P (PICKUP), T (TRANSUP), M (MOTOR)
            $table->string('queue_prefix');
            $table->integer('queue_sequence');
            
            // Relasi
            $table->foreignId('service_id')->constrained('services')->onDelete('restrict');
            $table->foreignId('customer_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Status antrian: waiting, called, processing, completed, cancelled, skipped
            $table->enum('status', [
                'waiting',
                'called', 
                'processing',
                'completed',
                'cancelled',
                'skipped',
                'no_show'
            ])->default('waiting');
            
            // Prioritas
            $table->integer('priority')->default(0); // 0 = normal, 1 = tinggi, 2 = sangat tinggi
            
            // Informasi pelanggan (jika tidak login)
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('customer_email')->nullable();
            
            // Informasi driver & loket
            $table->foreignId('driver_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('counter_id')->nullable()->constrained('counters')->onDelete('set null');
            
            // Waktu-waktu penting
            $table->timestamp('called_at')->nullable();
            $table->timestamp('processing_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            // Estimasi
            $table->integer('estimated_wait_time')->nullable(); // dalam menit
            $table->timestamp('estimated_completion_time')->nullable();
            
            // Catatan
            $table->text('notes')->nullable();
            
            // Payment
            $table->enum('payment_status', ['pending', 'paid', 'unpaid', 'free'])->default('pending');
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('payment_method')->nullable();
            
            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            
            // Index untuk performa query
            $table->index(['status', 'created_at']);
            $table->index(['service_id', 'status']);
            $table->index(['queue_prefix', 'queue_sequence']);
            $table->index('called_at');
            $table->index('completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};