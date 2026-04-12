<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Driver extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'driver_id',
        'status',
        'vehicle_brand',
        'vehicle_model',
        'vehicle_year',
        'vehicle_color',
        'vehicle_photo',
        'license_number',
        'license_expiry',
        'insurance_number',
        'insurance_expiry',
        'rating',
        'total_rides',
        'completed_rides',
        'cancelled_rides',
        'current_latitude',
        'current_longitude',
        'location_updated_at',
        'commission_rate',
        'total_earnings',
        'today_earnings',
        'telegram_chat_id',
        'whatsapp_number',
        'device_token',
        'accepts_auto_assign',
        'max_distance',
        'joined_date',
        'notes',
    ];

    protected $casts = [
        'rating' => 'decimal:2',
        'total_rides' => 'integer',
        'completed_rides' => 'integer',
        'cancelled_rides' => 'integer',
        'current_latitude' => 'decimal:8',
        'current_longitude' => 'decimal:8',
        'location_updated_at' => 'datetime',
        'commission_rate' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'today_earnings' => 'decimal:2',
        'license_expiry' => 'date',
        'insurance_expiry' => 'date',
        'joined_date' => 'date',
        'accepts_auto_assign' => 'boolean',
        'max_distance' => 'integer',
    ];

    /**
     * Status constants
     */
    const STATUS_AVAILABLE = 'available';
    const STATUS_BUSY = 'busy';
    const STATUS_OFFLINE = 'offline';
    const STATUS_BREAK = 'break';

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($driver) {
            // Generate driver_id jika belum ada
            if (empty($driver->driver_id)) {
                $driver->driver_id = $driver->generateDriverId();
            }
        });

        static::updated(function ($driver) {
            // Reset today_earnings setiap hari
            // Logic bisa ditambahkan di sini
        });
    }

    /**
     * Scope untuk driver available
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE)
                     ->where('accepts_auto_assign', true);
    }

    /**
     * Scope untuk driver online (available atau busy)
     */
    public function scopeOnline($query)
    {
        return $query->whereIn('status', [self::STATUS_AVAILABLE, self::STATUS_BUSY]);
    }

    /**
     * Scope untuk driver dalam radius tertentu
     */
    public function scopeWithinRadius($query, $latitude, $longitude, $radius = 10)
    {
        // Formula Haversine untuk menghitung distance
        $haversine = "(6371 * acos(cos(radians($latitude)) 
                     * cos(radians(current_latitude)) 
                     * cos(radians(current_longitude) - radians($longitude)) 
                     + sin(radians($latitude)) 
                     * sin(radians(current_latitude))))";

        return $query->select('*')
                     ->selectRaw("$haversine AS distance")
                     ->whereRaw("$haversine < ?", [$radius])
                     ->orderBy('distance');
    }

    /**
     * Generate driver ID
     */
    public function generateDriverId()
    {
        $lastDriver = self::orderBy('id', 'desc')->first();
        $sequence = $lastDriver ? intval(substr($lastDriver->driver_id, 3)) + 1 : 1;
        
        return 'DRV' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Set driver status
     */
    public function setStatus($status)
    {
        $validStatuses = [self::STATUS_AVAILABLE, self::STATUS_BUSY, self::STATUS_OFFLINE, self::STATUS_BREAK];
        
        if (in_array($status, $validStatuses)) {
            $this->update(['status' => $status]);
            return true;
        }
        
        return false;
    }

    /**
     * Update lokasi driver
     */
    public function updateLocation($latitude, $longitude)
    {
        $this->update([
            'current_latitude' => $latitude,
            'current_longitude' => $longitude,
            'location_updated_at' => now(),
        ]);

        return $this;
    }

    /**
     * Assign queue ke driver
     */
    // public function assignQueue($queueId)
    // {
    //     $queue = Queue::find($queueId);
    //     if (!$queue) {
    //         return false;
    //     }

    //     // Update queue
    //     $queue->update([
    //         'driver_id' => $this->user_id,
    //         'status' => Queue::STATUS_PROCESSING,
    //         'processing_at' => now(),
    //     ]);

    //     // Update driver status
    //     $this->setStatus(self::STATUS_BUSY);

    //     // Buat log
    //     $queue->logs()->create([
    //         'action' => 'assigned',
    //         'description' => 'Driver ' . $this->driver_id . ' ditugaskan ke antrian ' . $queue->queue_number,
    //     ]);

    //     return true;
    // }
// app/Models/Driver.php

public function assignQueue($queueId)
{
    $queue = Queue::find($queueId);
    if (!$queue) {
        return false;
    }

    // Update queue dengan status 'called' (untuk display)
    $queue->update([
        'driver_id' => $this->id, // 🔥 Gunakan driver ID, bukan user_id
        'status' => Queue::STATUS_CALLED, // 🔥 STATUS_CALLED, bukan PROCESSING
        'called_at' => now(),
    ]);

    // Update driver status
    $this->setStatus(self::STATUS_BUSY);
    $this->update(['current_queue_id' => $queue->id]);

    // 🔥 BROADCAST EVENT KE DISPLAY
    $queue->load(['counter', 'driver.user']);
    broadcast(new \App\Events\QueueCalled($queue))->toOthers();

    // Buat log
    $queue->logs()->create([
        'action' => 'assigned',
        'description' => 'Driver ' . $this->driver_id . ' ditugaskan ke antrian ' . $queue->queue_number,
    ]);

    return true;
}
    /**
     * Complete current queue
     */
    public function completeQueue($queueId)
    {
        $queue = Queue::find($queueId);
        if (!$queue || $queue->driver_id != $this->user_id) {
            return false;
        }

        // Hitung komisi
        $amount = $queue->amount ?? 0;
        $commission = $amount * ($this->commission_rate / 100);

        // Update queue
        $queue->complete();

        // Update driver stats
        $this->increment('completed_rides');
        $this->increment('total_earnings', $commission);
        $this->increment('today_earnings', $commission);

        // Set driver available kembali
        $this->setStatus(self::STATUS_AVAILABLE);

        return true;
    }

    /**
     * Hitung rating baru
     */
    public function calculateNewRating($newRating)
    {
        $currentRating = $this->rating;
        $totalRides = $this->completed_rides;
        
        $newTotalRating = ($currentRating * $totalRides) + $newRating;
        $newAverage = $newTotalRating / ($totalRides + 1);
        
        $this->update([
            'rating' => $newAverage,
            'completed_rides' => $totalRides + 1,
        ]);

        return $newAverage;
    }

    /**
     * Relationship dengan user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship dengan queues
     */
    public function queues()
    {
        return $this->hasMany(Queue::class, 'driver_id', 'id');
    }

  
    public function getTodayStats(): array
    {
        $today = Carbon::today();

        // Completed hari ini
        $completed = $this->queues()
            ->where('status', Queue::STATUS_COMPLETED)
            ->whereDate('completed_at', $today)
            ->count();

        // Cancelled hari ini
        $cancelled = $this->queues()
            ->where('status', Queue::STATUS_CANCELLED)
            ->whereDate('cancelled_at', $today)
            ->count();

        // Riwayat terakhir hari ini (untuk dashboard)
        $queues = $this->queues()
            ->where('status', Queue::STATUS_COMPLETED)
            ->whereDate('completed_at', $today)
            ->orderByDesc('completed_at')
            ->limit(5)
            ->get()
            ->map(function ($queue) {
                $amount = $queue->actual_amount ?? $queue->amount ?? 0;

                return [
                    'queue_number' => $queue->queue_number,
                    'customer_name' => $queue->customer_name,
                    'amount' => $amount,
                    'commission' => $amount * ($this->commission_rate / 100),
                    //'completed_at' => optional($queue->completed_at)->format('H:i'),
                    'completed_at' => $queue->completed_at ? $queue->completed_at->format('H:i') : '-',

                    
                ];
            });

        return [
            'completed' => $completed,
            'cancelled' => $cancelled,
            'queues' => $queues,
        ];
    }


    /**
     * Relationship dengan transactions
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'driver_id', 'user_id');
    }

    /**
     * Dapatkan antrian aktif driver
     */
    // public function getCurrentQueueAttribute()
    // {
    //     return $this->queues()
    //         ->whereIn('status', [Queue::STATUS_PROCESSING, Queue::STATUS_CALLED])
    //         ->first();
    // }

    // public function getCurrentQueueAttribute()
    // {
    //     return $this->queues()
    //         ->whereIn('status', ['called', 'processing'])
    //         ->orderBy('id', 'desc')
    //         ->first();
    // }

    public function getCurrentQueueAttribute()
{
    return Queue::where('driver_id', $this->id)
        ->whereIn('status', ['called', 'processing'])
        ->latest()
        ->first();
}

    /**
     * Dapatkan total komisi hari ini
     */
    public function getTodayCommissionAttribute()
    {
        return $this->today_earnings;
    }

    /**
     * Cek jika driver memiliki lisensi valid
     */
    public function getHasValidLicenseAttribute()
    {
        if (!$this->license_expiry) {
            return false;
        }

        return $this->license_expiry > now();
    }

    /**
     * Cek jika driver memiliki asuransi valid
     */
    public function getHasValidInsuranceAttribute()
    {
        if (!$this->insurance_expiry) {
            return false;
        }

        return $this->insurance_expiry > now();
    }

    /**
     * Attribute untuk status color
     */
    protected function statusColor(): Attribute
    {
        return Attribute::make(
            get: function () {
                $colors = [
                    'available' => 'green',
                    'busy' => 'yellow',
                    'offline' => 'gray',
                    'break' => 'orange',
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
                    'available' => 'Tersedia',
                    'busy' => 'Sibuk',
                    'offline' => 'Offline',
                    'break' => 'Istirahat',
                ];

                return $labels[$this->status] ?? $this->status;
            }
        );
    }

//     public function current_queue()
// {
//     return $this->hasOne(Queue::class)->whereIn('status', ['called', 'processing']);
// }

public function current_queue()
{
    return $this->hasOne(Queue::class)
        ->whereIn('status', ['called', 'processing'])
        ->latest();
}

}