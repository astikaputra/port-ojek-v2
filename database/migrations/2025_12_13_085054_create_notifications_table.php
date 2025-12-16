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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            
            // Penerima
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('recipient_type')->nullable(); // customer, driver, admin
            $table->string('recipient_identifier'); // email, phone, telegram_id
            
            // Konten notifikasi
            $table->string('type'); // queue_called, driver_assigned, payment_confirmed
            $table->string('subject');
            $table->text('message');
            $table->json('data')->nullable(); // Data tambahan
            
            // Channel pengiriman
            $table->json('channels'); // ['email', 'sms', 'telegram', 'whatsapp']
            
            // Status pengiriman
            $table->enum('status', [
                'pending',
                'sending',
                'sent',
                'delivered',
                'failed',
                'read'
            ])->default('pending');
            
            // Response dari provider
            $table->text('provider_response')->nullable();
            $table->string('message_id')->nullable(); // ID dari provider
            
            // Waktu pengiriman
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            
            // Retry
            $table->integer('retry_count')->default(0);
            $table->timestamp('next_retry_at')->nullable();
            
            // Audit
            $table->timestamps();
            
            // Index
            $table->index(['status', 'created_at']);
            $table->index(['user_id', 'type']);
            $table->index('recipient_identifier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};