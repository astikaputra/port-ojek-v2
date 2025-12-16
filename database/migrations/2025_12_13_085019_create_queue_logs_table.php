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
        Schema::create('queue_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('queue_id')->constrained('queues')->onDelete('cascade');
            
            // Aksi yang dilakukan
            $table->enum('action', [
                'created',
                'called',
                'recalled',
                'processing',
                'completed',
                'cancelled',
                'skipped',
                'assigned',
                'transferred',
                'status_changed'
            ]);
            
            // User yang melakukan aksi
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Detail aksi
            $table->string('action_by_type')->nullable(); // system, admin, driver, customer
            $table->text('description')->nullable();
            
            // Data sebelum dan sesudah (JSON)
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();
            
            // IP & user agent
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            
            // Metadata
            $table->timestamps();
            
            // Index
            $table->index(['queue_id', 'created_at']);
            $table->index(['action', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queue_logs');
    }
};