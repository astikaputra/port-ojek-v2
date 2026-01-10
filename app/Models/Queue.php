<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Queue extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'queue_number',
        'queue_prefix',
        'queue_sequence',
        'service_id',
        'customer_id',
        'status',
        'priority',
        'customer_name',
        'customer_phone',
        'customer_email',
        'driver_id',
        'counter_id',
        'called_at',
        'processing_at',
        'completed_at',
        'cancelled_at',
        'estimated_wait_time',
        'estimated_completion_time',
        'notes',
        'payment_status',
        'amount',
        'payment_method',
        'created_by',
    ];

    protected $casts = [
        'called_at' => 'datetime',
        'processing_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'estimated_completion_time' => 'datetime',
        'amount' => 'decimal:2',
        'priority' => 'integer',
        'estimated_wait_time' => 'integer',
    ];

    /**
     * Status constants
     */
    const STATUS_WAITING = 'waiting';
    const STATUS_CALLED = 'called';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_SKIPPED = 'skipped';
    const STATUS_NO_SHOW = 'no_show';

    /**
     * Payment status constants
     */
    const PAYMENT_PENDING = 'pending';
    const PAYMENT_PAID = 'paid';
    const PAYMENT_UNPAID = 'unpaid';
    const PAYMENT_FREE = 'free';

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($queue) {
            // Generate queue number jika belum ada
            if (empty($queue->queue_number)) {
                $queue->queue_number = $queue->generateQueueNumber();
            }
        });

        static::created(function ($queue) {
            // Buat log untuk queue created
            $queue->logs()->create([
                'action' => 'created',
                'description' => 'Antrian ' . $queue->queue_number . ' dibuat',
                'new_data' => $queue->toArray(),
            ]);
        });

        static::updated(function ($queue) {
            // Buat log untuk perubahan status
            if ($queue->isDirty('status')) {
                $queue->logs()->create([
                    'action' => 'status_changed',
                    'description' => 'Status antrian berubah dari ' . 
                                   $queue->getOriginal('status') . ' ke ' . $queue->status,
                    'old_data' => ['status' => $queue->getOriginal('status')],
                    'new_data' => ['status' => $queue->status],
                ]);
            }
        });
    }

    /**
     * Generate nomor antrian
     */
    public function generateQueueNumber()
    {
        $prefix = $this->queue_prefix;
        
        // Dapatkan sequence terakhir untuk prefix hari ini
        $lastQueue = self::where('queue_prefix', $prefix)
            ->whereDate('created_at', today())
            ->orderBy('queue_sequence', 'desc')
            ->first();
            
        $sequence = $lastQueue ? $lastQueue->queue_sequence + 1 : 1;
        
        $this->queue_sequence = $sequence;
        return $prefix . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Scope untuk antrian aktif (belum selesai)
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['waiting', 'called', 'processing']);
    }

    /**
     * Scope untuk antrian berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk antrian hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Scope untuk antrian berdasarkan service
     */
    public function scopeByService($query, $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }

    /**
     * Cek jika antrian bisa dipanggil
     */
    public function canBeCalled()
    {
        return in_array($this->status, ['waiting', 'skipped']);
    }

    /**
     * Cek jika antrian bisa diselesaikan
     */
    public function canBeCompleted()
    {
        return in_array($this->status, ['called', 'processing']);
    }

    /**
     * Panggil antrian
     */
    public function call($counterId = null, $userId = null)
    {
        if (!$this->canBeCalled()) {
            return false;
        }

        $this->update([
            'status' => self::STATUS_CALLED,
            'counter_id' => $counterId,
            'called_at' => now(),
        ]);

        // Buat log
        $this->logs()->create([
            'action' => 'called',
            'user_id' => $userId,
            'description' => 'Antrian ' . $this->queue_number . ' dipanggil',
        ]);

        return true;
    }

    /**
     * Mulai proses antrian (driver assign)
     */
    public function startProcessing($driverId = null, $userId = null)
    {
        $this->update([
            'status' => self::STATUS_PROCESSING,
            'driver_id' => $driverId,
            'processing_at' => now(),
        ]);

        // Buat log
        $this->logs()->create([
            'action' => 'processing',
            'user_id' => $userId,
            'description' => 'Antrian ' . $this->queue_number . ' mulai diproses',
        ]);

        return true;
    }

    /**
     * Selesaikan antrian
     */
    public function complete($userId = null)
    {
        if (!$this->canBeCompleted()) {
            return false;
        }

        $this->update([
            'status' => self::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        // Buat log
        $this->logs()->create([
            'action' => 'completed',
            'user_id' => $userId,
            'description' => 'Antrian ' . $this->queue_number . ' selesai',
        ]);

        return true;
    }

    /**
     * Relationship dengan service
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Relationship dengan customer
     */
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Relationship dengan driver
     */
    public function driver()
    {
       // return $this->belongsTo(User::class, 'driver_id');
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    /**
 * Relationship dengan driver user (untuk akses data user)
 */
public function driverUser()
{
    return $this->hasOneThrough(
        User::class, // Target model
        Driver::class, // Intermediate model
        'id', // Foreign key di intermediate model (drivers.id)
        'id', // Foreign key di target model (users.id)
        'driver_id', // Local key di model ini (queues.driver_id)
        'user_id' // Foreign key di intermediate model (drivers.user_id)
    );
}

/**
 * Accessor untuk nama driver
 */
public function getDriverNameAttribute()
{
    if (!$this->driver_id) {
        return 'Belum ada driver';
    }
    
    // Akses melalui driver->user
    if ($this->driver && $this->driver->user) {
        return $this->driver->user->name;
    }
    
    return 'Driver #' . $this->driver_id;
}

    /**
     * Relationship dengan counter
     */
    public function counter()
    {
        return $this->belongsTo(Counter::class);
    }

    /**
     * Relationship dengan queue logs
     */
    public function logs()
    {
        return $this->hasMany(QueueLog::class);
    }

    /**
     * Relationship dengan transactions
     */
    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    /**
     * Relationship dengan creator
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Dapatkan estimasi waktu tunggu
     */
    public function getEstimatedWaitTimeAttribute()
    {
        if ($this->attributes['estimated_wait_time']) {
            return $this->attributes['estimated_wait_time'];
        }

        // Hitung berdasarkan antrian di depan
        $queuesAhead = self::where('service_id', $this->service_id)
            ->where('status', 'waiting')
            ->where('id', '<', $this->id)
            ->count();

        return $queuesAhead * $this->service->estimated_time;
    }

    /**
     * Dapatkan warna berdasarkan status
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            'waiting' => 'gray',
            'called' => 'yellow',
            'processing' => 'blue',
            'completed' => 'green',
            'cancelled' => 'red',
            'skipped' => 'orange',
            'no_show' => 'purple',
        ];

        return $colors[$this->status] ?? 'gray';
    }

    /**
     * Dapatkan label status
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            'waiting' => 'Menunggu',
            'called' => 'Dipanggil',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'skipped' => 'Dilewati',
            'no_show' => 'Tidak Hadir',
        ];

        return $labels[$this->status] ?? $this->status;
    }
}