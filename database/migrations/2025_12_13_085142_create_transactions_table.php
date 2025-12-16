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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique();
            
            // Relasi
            $table->foreignId('queue_id')->constrained('queues')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('driver_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Informasi pembayaran
            $table->decimal('amount', 12, 2);
            $table->decimal('admin_fee', 12, 2)->default(0);
            $table->decimal('driver_commission', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            
            // Metode pembayaran
            $table->enum('payment_method', [
                'cash',
                'qris',
                'bank_transfer',
                'e_wallet',
                'credit_card'
            ])->default('cash');
            
            // Status pembayaran
            $table->enum('status', [
                'pending',
                'waiting_payment',
                'processing',
                'success',
                'failed',
                'expired',
                'refunded'
            ])->default('pending');
            
            // Informasi pembayaran eksternal
            $table->string('external_id')->nullable();
            $table->string('payment_gateway')->nullable();
            $table->json('payment_data')->nullable();
            
            // Waktu pembayaran
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            
            // Bukti pembayaran
            $table->string('proof_of_payment')->nullable();
            $table->string('receipt_number')->nullable();
            
            // Catatan
            $table->text('notes')->nullable();
            
            // Audit
            $table->foreignId('confirmed_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            
            // Index
            $table->index(['status', 'created_at']);
            $table->index(['transaction_code', 'user_id']);
            $table->index('paid_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};