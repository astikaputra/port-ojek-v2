<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Counter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'location',
        'status',
        'is_online',
        'service_types',
        'current_staff_id',
        'current_queue_id',
        'total_served',
        'today_served',
        'open_time',
        'close_time',
        'printer_ip',
        'printer_port',
        'description',
        'display_order',
    ];

    protected $casts = [
        'is_online' => 'boolean',
        'service_types' => 'array',
        'total_served' => 'integer',
        'today_served' => 'integer',
        'open_time' => 'datetime:H:i',
        'close_time' => 'datetime:H:i',
        'display_order' => 'integer',
    ];

    /**
     * Status constants
     */
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_MAINTENANCE = 'maintenance';

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::updated(function ($counter) {
            // Reset today_served setiap hari
            if ($counter->isDirty('today_served')) {
                // Jika sudah melewati waktu reset (misal tengah malam)
                // Logic bisa ditambahkan di sini
            }
        });
    }

    /**
     * Scope untuk counter aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope untuk counter online
     */
    public function scopeOnline($query)
    {
        return $query->where('is_online', true)
                     ->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope untuk counter yang bisa menangani service tertentu
     */
    public function scopeCanHandleService($query, $serviceType)
    {
        return $query->where('status', self::STATUS_ACTIVE)
                     ->where('is_online', true)
                     ->whereJsonContains('service_types', $serviceType);
    }

    /**
     * Cek jika counter bisa menangani service tertentu
     */
    public function canHandleService($serviceType)
    {
        if (empty($this->service_types)) {
            return false;
        }

        return in_array($serviceType, $this->service_types);
    }

    /**
     * Cek jika counter sedang buka
     */
    public function isOpen()
    {
        $now = now()->format('H:i');
        return $now >= $this->open_time && $now <= $this->close_time;
    }

    /**
     * Set counter online
     */
    public function setOnline($staffId = null)
    {
        $this->update([
            'is_online' => true,
            'current_staff_id' => $staffId,
            'today_served' => 0, // Reset untuk hari baru
        ]);

        return $this;
    }

    /**
     * Set counter offline
     */
    public function setOffline()
    {
        $this->update([
            'is_online' => false,
            'current_staff_id' => null,
            'current_queue_id' => null,
        ]);

        return $this;
    }

    /**
     * Assign antrian ke counter
     */
    public function assignQueue($queueId)
    {
        $this->update([
            'current_queue_id' => $queueId,
        ]);

        return $this;
    }

    /**
     * Complete current queue
     */
    public function completeQueue()
    {
        if ($this->current_queue_id) {
            $queue = Queue::find($this->current_queue_id);
            if ($queue) {
                $queue->complete();
            }

            $this->increment('total_served');
            $this->increment('today_served');
            $this->update(['current_queue_id' => null]);
        }

        return $this;
    }

    /**
     * Relationship dengan staff yang bertugas
     */
    public function staff()
    {
        return $this->belongsTo(User::class, 'current_staff_id');
    }

    /**
     * Relationship dengan current queue
     */
    public function currentQueue()
    {
        return $this->belongsTo(Queue::class, 'current_queue_id');
    }

    /**
     * Relationship dengan queues (antrian yang ditangani)
     */
    public function queues()
    {
        return $this->hasMany(Queue::class);
    }

    /**
     * Dapatkan jumlah antrian yang sedang menunggu
     */
    public function getWaitingQueuesCountAttribute()
    {
        return Queue::where('counter_id', $this->id)
            ->where('status', 'waiting')
            ->count();
    }

    /**
     * Dapatkan antrian berikutnya untuk counter ini
     */
    public function getNextQueueAttribute()
    {
        return Queue::where('counter_id', $this->id)
            ->where('status', 'waiting')
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->first();
    }

    /**
     * Attribute untuk status color
     */
    protected function statusColor(): Attribute
    {
        return Attribute::make(
            get: function () {
                $colors = [
                    'active' => 'green',
                    'inactive' => 'gray',
                    'maintenance' => 'yellow',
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
                    'active' => 'Aktif',
                    'inactive' => 'Nonaktif',
                    'maintenance' => 'Perbaikan',
                ];

                return $labels[$this->status] ?? $this->status;
            }
        );
    }

    /**
     * Attribute untuk online status
     */
    protected function onlineStatus(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->is_online) {
                    return ['status' => 'offline', 'label' => 'Offline', 'color' => 'red'];
                }

                if (!$this->isOpen()) {
                    return ['status' => 'closed', 'label' => 'Tutup', 'color' => 'orange'];
                }

                if ($this->current_queue_id) {
                    return ['status' => 'busy', 'label' => 'Sibuk', 'color' => 'yellow'];
                }

                return ['status' => 'available', 'label' => 'Tersedia', 'color' => 'green'];
            }
        );
    }
}