<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QueueLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'queue_id',
        'action',
        'user_id',
        'action_by_type',
        'description',
        'old_data',
        'new_data',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Action constants
     */
    const ACTION_CREATED = 'created';
    const ACTION_CALLED = 'called';
    const ACTION_RECALLED = 'recalled';
    const ACTION_PROCESSING = 'processing';
    const ACTION_COMPLETED = 'completed';
    const ACTION_CANCELLED = 'cancelled';
    const ACTION_SKIPPED = 'skipped';
    const ACTION_ASSIGNED = 'assigned';
    const ACTION_TRANSFERRED = 'transferred';
    const ACTION_STATUS_CHANGED = 'status_changed';

    /**
     * Relationship dengan queue
     */
    public function queue()
    {
        return $this->belongsTo(Queue::class);
    }

    /**
     * Relationship dengan user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk action tertentu
     */
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope untuk hari tertentu
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Attribute untuk action label
     */
    protected function actionLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                $labels = [
                    'created' => 'Dibuat',
                    'called' => 'Dipanggil',
                    'recalled' => 'Dipanggil Ulang',
                    'processing' => 'Diproses',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    'skipped' => 'Dilewati',
                    'assigned' => 'Ditugaskan',
                    'transferred' => 'Ditransfer',
                    'status_changed' => 'Status Berubah',
                ];

                return $labels[$this->action] ?? $this->action;
            }
        );
    }

    /**
     * Format data untuk display
     */
    public function getFormattedData()
    {
        $data = [];
        
        if ($this->old_data) {
            $data['old'] = $this->old_data;
        }
        
        if ($this->new_data) {
            $data['new'] = $this->new_data;
        }
        
        return $data;
    }
}