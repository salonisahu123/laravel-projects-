<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoachBatchHistory extends Model
{
    protected $table = 'coach_batch_history';

    protected $fillable = [
        'coach_id',
        'batch_id',
        'assigned_at',
        'removed_at',
        'duration_days'
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'removed_at' => 'datetime',
    ];

    /**
     * 🔗 Relationship: belongs to Coach
     */
    public function coach()
    {
        return $this->belongsTo(Coach::class, 'coach_id');
    }

    /**
     * 🔗 Relationship: belongs to Batch
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    /**
     * 🟢 Scope: Active batches (not removed yet)
     */
    public function scopeActive($query)
    {
        return $query->whereNull('removed_at');
    }

    /**
     * 🔴 Scope: Completed (removed)
     */
    public function scopeCompleted($query)
    {
        return $query->whereNotNull('removed_at');
    }
}