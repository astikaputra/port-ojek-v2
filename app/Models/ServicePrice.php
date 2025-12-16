<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicePrice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'service_id',
        'price_type',
        'price',
        'effective_date',
        'expiry_date',
        'notes',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'effective_date' => 'date',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Price type constants
     */
    const TYPE_DEFAULT = 'default';
    const TYPE_WEEKEND = 'weekend';
    const TYPE_HOLIDAY = 'holiday';
    const TYPE_PREMIUM = 'premium';

    /**
     * Scope untuk harga aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk harga yang berlaku saat ini
     */
    public function scopeCurrent($query)
    {
        return $query->where('effective_date', '<=', now())
                     ->where(function($q) {
                         $q->whereNull('expiry_date')
                           ->orWhere('expiry_date', '>=', now());
                     });
    }

    /**
     * Cek jika harga berlaku saat ini
     */
    public function isCurrent()
    {
        $now = now();
        return $this->effective_date <= $now && 
               ($this->expiry_date === null || $this->expiry_date >= $now);
    }

    /**
     * Relationship dengan service
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Relationship dengan creator
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Attribute untuk price type label
     */
    protected function priceTypeLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                $labels = [
                    'default' => 'Standar',
                    'weekend' => 'Akhir Pekan',
                    'holiday' => 'Hari Libur',
                    'premium' => 'Premium',
                ];

                return $labels[$this->price_type] ?? $this->price_type;
            }
        );
    }

    /**
     * Format harga
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}