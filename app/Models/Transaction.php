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
     * Generate transaction code
     */
    public static function generateTransactionCode()
    {
        $prefix = 'TRX-' . date('Ymd') . '-';
        $lastTransaction = self::where('transaction_code', 'like', $prefix . '%')
            ->orderBy('transaction_code', 'desc')
            ->first();
        
        if ($lastTransaction) {
            $lastNumber = (int) str_replace($prefix, '', $lastTransaction->transaction_code);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (empty($transaction->transaction_code)) {
                $transaction->transaction_code = self::generateTransactionCode();
            }
            if (empty($transaction->total_amount)) {
                $transaction->total_amount = $transaction->amount + $transaction->admin_fee;
            }
        });
    }

    /**
     * Scope untuk transaksi sukses
     */
    public function scopeSuccess($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope untuk transaksi pending
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope untuk transaksi waiting payment
     */
    public function scopeWaitingPayment($query)
    {
        return $query->where('status', 'waiting_payment');
    }

    /**
     * Scope untuk transaksi hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Cek jika transaksi sudah dibayar
     */
    public function isPaid()
    {
        return $this->status === 'success' && $this->paid_at !== null;
    }

    /**
     * Cek jika menunggu pembayaran
     */
    public function isWaitingPayment()
    {
        return $this->status === 'waiting_payment';
    }

    /**
     * Mark transaction as paid
     */
    public function markAsPaid($paymentMethod = 'cash', $receiptNumber = null, $proof = null)
    {
        $this->update([
            'status' => 'success',
            'payment_method' => $paymentMethod,
            'receipt_number' => $receiptNumber,
            'proof_of_payment' => $proof,
            'paid_at' => now(),
            'confirmed_at' => now(),
            'confirmed_by' => auth()->id(),
        ]);

        return $this;
    }

    /**
     * Mark transaction as waiting payment
     */
    public function markAsWaitingPayment()
    {
        $this->update([
            'status' => 'waiting_payment',
            'paid_at' => null,
        ]);

        return $this;
    }

    /**
     * Format amount untuk display
     */
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedAdminFeeAttribute()
    {
        return 'Rp ' . number_format($this->admin_fee, 0, ',', '.');
    }

    public function getFormattedDriverCommissionAttribute()
    {
        return 'Rp ' . number_format($this->driver_commission, 0, ',', '.');
    }

    /**
     * Get status label and color
     */
    public function getStatusInfoAttribute()
    {
        $statuses = [
            'pending' => ['label' => 'Menunggu', 'color' => 'warning'],
            'waiting_payment' => ['label' => 'Menunggu Pembayaran', 'color' => 'info'],
            'processing' => ['label' => 'Diproses', 'color' => 'primary'],
            'success' => ['label' => 'Sukses', 'color' => 'success'],
            'failed' => ['label' => 'Gagal', 'color' => 'danger'],
            'expired' => ['label' => 'Kadaluarsa', 'color' => 'secondary'],
            'refunded' => ['label' => 'Dikembalikan', 'color' => 'info'],
        ];

        return $statuses[$this->status] ?? ['label' => $this->status, 'color' => 'secondary'];
    }

    /**
     * Get payment method label
     */
    public function getPaymentMethodLabelAttribute()
    {
        $methods = [
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank',
            'e_wallet' => 'E-Wallet',
            'credit_card' => 'Kartu Kredit',
        ];

        return $methods[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Get net amount for driver (amount - admin_fee - driver_commission)
     */
    public function getNetAmountAttribute()
    {
        return $this->amount - $this->admin_fee - $this->driver_commission;
    }

    public function getFormattedNetAmountAttribute()
    {
        return 'Rp ' . number_format($this->net_amount, 0, ',', '.');
    }

    /**
     * Relationship dengan user (pelanggan)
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
     * Relationship dengan queue
     */
    public function queue()
    {
        return $this->belongsTo(Queue::class);
    }

    /**
     * Relationship dengan admin yang mengkonfirmasi
     */
    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    /**
     * Hitung komisi driver (jika ada)
     */
    public function calculateDriverCommission($percentage = 10)
    {
        if ($percentage > 0) {
            $this->driver_commission = ($this->amount * $percentage) / 100;
            $this->save();
        }

        return $this;
    }

    /**
     * Check if transaction has proof of payment
     */
    public function hasProofOfPayment()
    {
        return !empty($this->proof_of_payment);
    }

    /**
     * Get proof of payment URL
     */
    public function getProofOfPaymentUrlAttribute()
    {
        if ($this->proof_of_payment) {
            return asset('storage/' . $this->proof_of_payment);
        }
        return null;
    }
}