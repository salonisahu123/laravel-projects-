<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoachBatch extends Model
{
    protected $table = 'coach_batches';

    protected $fillable = [
        'coach_id',
        'batch_id',
    ];

    public $timestamps = true;

    // Relationship: belongs to Coach
    public function coach()
    {
        return $this->belongsTo(Coach::class, 'coach_id');
    }

    // Relationship: belongs to Batch
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }
}