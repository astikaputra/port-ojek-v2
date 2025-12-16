<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'transaction_code',
        'queue_id',
        'user_id',
        'driver_id',
        'amount',
        'admin_fee',
        'driver_commission',
        'total_amount',
        'payment_method',
        'status',
        'external_id',
        'payment_gateway',
        'payment_data',
        'paid_at',
        'confirmed_at',
        'proof_of_payment',
        'receipt_number',
        'notes',
        'confirmed_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'admin_fee' => 'decimal:2',
        'driver_commission' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'payment_data' => 'array',
        'paid_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    /**
     * Status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_WAITING_PAYMENT = 'waiting_payment';
    const STATUS_PROCESSING = 'processing';
    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED = 'failed';
    const STATUS_EXPIRED = 'expired';
    const STATUS_REFUNDED = 'refunded';

    /**
     * Payment method constants
     */
    const METHOD_CASH = 'cash';
    const METHOD_QRIS = 'qris';
    const METHOD_BANK_TRANSFER = 'bank_transfer';
    const METHOD_E_WALLET = 'e_wallet';
    const METHOD_CREDIT_CARD = 'credit_card';

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            // Generate transaction code jika belum ada
            if (empty($transaction->transaction_code)) {
                $transaction->transaction_code = $transaction->generateTransactionCode();
            }
        });
    }

    /**
     * Generate transaction code
     */
    public function generateTransactionCode()
    {
        $date = now()->format('Ymd');
        $lastTransaction = self::where('transaction_code', 'like', "TRX-$date-%")
            ->orderBy('transaction_code', 'desc')
            ->first();

        $sequence = $lastTransaction ? 
            intval(substr($lastTransaction->transaction_code, -4)) + 1 : 1;

        return "TRX-$date-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Scope untuk transaksi hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Scope untuk transaksi sukses
     */
    public function scopeSuccess($query)
    {
        return $query->where('status', self::STATUS_SUCCESS);
    }

    /**
     * Mark as paid
     */
    public function markAsPaid($paymentData = [])
    {
        $this->update([
            'status' => self::STATUS_SUCCESS,
            'paid_at' => now(),
            'payment_data' => array_merge($this->payment_data ?? [], $paymentData),
        ]);

        // Update queue payment status
        if ($this->queue) {
            $this->queue->update([
                'payment_status' => Queue::PAYMENT_PAID,
                'payment_method' => $this->payment_method,
            ]);
        }

        return $this;
    }

    /**
     * Mark as failed
     */
    public function markAsFailed($reason = null)
    {
        $this->update([
            'status' => self::STATUS_FAILED,
            'notes' => $reason,
        ]);

        return $this;
    }

    /**
     * Confirm payment manually
     */
    public function confirmPayment($confirmedBy)
    {
        $this->update([
            'status' => self::STATUS_SUCCESS,
            'confirmed_at' => now(),
            'confirmed_by' => $confirmedBy,
        ]);

        // Update queue payment status
        if ($this->queue) {
            $this->queue->update([
                'payment_status' => Queue::PAYMENT_PAID,
            ]);
        }

        return $this;
    }

    /**
     * Hitung total setelah komisi
     */
    public function getDriverEarningsAttribute()
    {
        return $this->driver_commission;
    }

    /**
     * Hitung pendapatan bersih perusahaan
     */
    public function getCompanyEarningsAttribute()
    {
        return $this->amount - $this->driver_commission;
    }

    /**
     * Relationship dengan queue
     */
    public function queue()
    {
        return $this->belongsTo(Queue::class);
    }

    /**
     * Relationship dengan user (customer)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship dengan driver
     */
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Relationship dengan confirmator
     */
    public function confirmator()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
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
                    'waiting_payment' => 'yellow',
                    'processing' => 'blue',
                    'success' => 'green',
                    'failed' => 'red',
                    'expired' => 'orange',
                    'refunded' => 'purple',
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
                    'waiting_payment' => 'Menunggu Pembayaran',
                    'processing' => 'Diproses',
                    'success' => 'Sukses',
                    'failed' => 'Gagal',
                    'expired' => 'Kadaluarsa',
                    'refunded' => 'Dikembalikan',
                ];

                return $labels[$this->status] ?? $this->status;
        });
    }

    /**
     * Attribute untuk payment method label
     */
    protected function paymentMethodLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                $labels = [
                    'cash' => 'Tunai',
                    'qris' => 'QRIS',
                    'bank_transfer' => 'Transfer Bank',
                    'e_wallet' => 'E-Wallet',
                    'credit_card' => 'Kartu Kredit',
                ];

                return $labels[$this->payment_method] ?? $this->payment_method;
            }
        );
    }
}