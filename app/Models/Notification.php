<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recipient_type',
        'recipient_identifier',
        'type',
        'subject',
        'message',
        'data',
        'channels',
        'status',
        'provider_response',
        'message_id',
        'sent_at',
        'delivered_at',
        'read_at',
        'retry_count',
        'next_retry_at',
    ];

    protected $casts = [
        'data' => 'array',
        'channels' => 'array',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'read_at' => 'datetime',
        'next_retry_at' => 'datetime',
    ];

    /**
     * Status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_SENDING = 'sending';
    const STATUS_SENT = 'sent';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_FAILED = 'failed';
    const STATUS_READ = 'read';

    /**
     * Type constants
     */
    const TYPE_QUEUE_CALLED = 'queue_called';
    const TYPE_DRIVER_ASSIGNED = 'driver_assigned';
    const TYPE_PAYMENT_CONFIRMED = 'payment_confirmed';
    const TYPE_QUEUE_COMPLETED = 'queue_completed';
    const TYPE_DRIVER_ARRIVING = 'driver_arriving';
    const TYPE_SYSTEM_ANNOUNCEMENT = 'system_announcement';

    /**
     * Channel constants
     */
    const CHANNEL_EMAIL = 'email';
    const CHANNEL_SMS = 'sms';
    const CHANNEL_TELEGRAM = 'telegram';
    const CHANNEL_WHATSAPP = 'whatsapp';
    const CHANNEL_PUSH = 'push';

    /**
     * Scope untuk notifikasi pending
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING)
                     ->where(function($q) {
                         $q->whereNull('next_retry_at')
                           ->orWhere('next_retry_at', '<=', now());
                     });
    }

    /**
     * Scope untuk notifikasi failed yang bisa di-retry
     */
    public function scopeFailedRetryable($query)
    {
        return $query->where('status', self::STATUS_FAILED)
                     ->where('retry_count', '<', 3)
                     ->where(function($q) {
                         $q->whereNull('next_retry_at')
                           ->orWhere('next_retry_at', '<=', now());
                     });
    }

    /**
     * Mark as sent
     */
    public function markAsSent($messageId = null, $providerResponse = null)
    {
        $this->update([
            'status' => self::STATUS_SENT,
            'message_id' => $messageId,
            'provider_response' => $providerResponse,
            'sent_at' => now(),
            'retry_count' => 0,
        ]);

        return $this;
    }

    /**
     * Mark as delivered
     */
    public function markAsDelivered()
    {
        $this->update([
            'status' => self::STATUS_DELIVERED,
            'delivered_at' => now(),
        ]);

        return $this;
    }

    /**
     * Mark as failed
     */
    public function markAsFailed($errorMessage = null)
    {
        $retryCount = $this->retry_count + 1;
        $nextRetryAt = null;

        if ($retryCount < 3) {
            // Exponential backoff: 1 min, 5 min, 15 min
            $backoffMinutes = [1, 5, 15][$retryCount - 1] ?? 15;
            $nextRetryAt = now()->addMinutes($backoffMinutes);
        }

        $this->update([
            'status' => self::STATUS_FAILED,
            'provider_response' => $errorMessage,
            'retry_count' => $retryCount,
            'next_retry_at' => $nextRetryAt,
        ]);

        return $this;
    }

    /**
     * Mark as read
     */
    public function markAsRead()
    {
        $this->update([
            'status' => self::STATUS_READ,
            'read_at' => now(),
        ]);

        return $this;
    }

    /**
     * Relationship dengan user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Attribute untuk status color
     */
    protected function statusColor(): Attribute
    {
        return Attribute::make(
            get: function () {
                $colors = [
                    'pending' => 'gray',
                    'sending' => 'yellow',
                    'sent' => 'blue',
                    'delivered' => 'green',
                    'failed' => 'red',
                    'read' => 'purple',
                ];

                return $colors[$this->status] ?? 'gray';
            }
        );
    }

    /**
     * Attribute untuk status label
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                $labels = [
                    'pending' => 'Menunggu',
                    'sending' => 'Mengirim',
                    'sent' => 'Terkirim',
                    'delivered' => 'Terkirim',
                    'failed' => 'Gagal',
                    'read' => 'Dibaca',
                ];

                return $labels[$this->status] ?? $this->status;
            }
        );
    }

    /**
     * Attribute untuk type label
     */
    protected function typeLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                $labels = [
                    'queue_called' => 'Antrian Dipanggil',
                    'driver_assigned' => 'Driver Ditetapkan',
                    'payment_confirmed' => 'Pembayaran Dikonfirmasi',
                    'queue_completed' => 'Antrian Selesai',
                    'driver_arriving' => 'Driver Menuju Lokasi',
                    'system_announcement' => 'Pengumuman Sistem',
                ];

                return $labels[$this->type] ?? $this->type;
            }
        );
    }
}