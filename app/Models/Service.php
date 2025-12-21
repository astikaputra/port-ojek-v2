<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'pickup_latitude',
        'pickup_longitude',
        'pickup_address',
        'category',
        'code',
        'price',
        'unit',
        'estimated_time',
        'description',
        'display_order',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'estimated_time' => 'integer',
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Scope untuk layanan aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk kategori tertentu
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Relationship dengan queues
     */
    public function queues()
    {
        return $this->hasMany(Queue::class);
    }

    /**
     * Relationship dengan service_prices
     */
    public function prices()
    {
        return $this->hasMany(ServicePrice::class);
    }

    /**
     * Dapatkan harga aktif
     */
    public function getActivePriceAttribute()
    {
        $activePrice = $this->prices()
            ->where('is_active', true)
            ->where('effective_date', '<=', now())
            ->where(function($query) {
                $query->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>=', now());
            })
            ->orderBy('effective_date', 'desc')
            ->first();

        return $activePrice ? $activePrice->price : $this->price;
    }

    /**
     * Format nama layanan dengan kategori
     */
    public function getFullNameAttribute()
    {
        $categoryMap = [
            'PICKUP_TRANSPORTASI' => 'PICKUP',
            'TRANSUP' => 'TRANSUP',
            'SEWA_MOTOR' => 'MOTOR',
        ];

        $prefix = $categoryMap[$this->category] ?? $this->category;
        return $prefix . ' - ' . $this->name;
    }
}