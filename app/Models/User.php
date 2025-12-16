<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'photo',
        'is_active',
        'last_login_at',
        'driver_license_number',
        'vehicle_number',
        'vehicle_type',
        'vehicle_color',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope untuk filter berdasarkan role
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope untuk user aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Cek jika user adalah admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Cek jika user adalah staff loket
     */
    public function isCounterStaff()
    {
        return $this->role === 'counter_staff';
    }

    /**
     * Cek jika user adalah driver
     */
    public function isDriver()
    {
        return $this->role === 'driver';
    }

    /**
     * Cek jika user adalah customer
     */
    public function isCustomer()
    {
        return $this->role === 'customer';
    }

    /**
     * Relationship dengan Driver (jika user adalah driver)
     */
    public function driver()
    {
        return $this->hasOne(Driver::class);
    }

    /**
     * Relationship dengan queues sebagai customer
     */
    public function queues()
    {
        return $this->hasMany(Queue::class, 'customer_id');
    }

    /**
     * Relationship dengan queues sebagai driver
     */
    public function driverQueues()
    {
        return $this->hasMany(Queue::class, 'driver_id');
    }

    /**
     * Relationship dengan transactions
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Relationship dengan notifications
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Relationship dengan counters (staff yang bertugas)
     */
    public function assignedCounter()
    {
        return $this->hasOne(Counter::class, 'current_staff_id');
    }
}