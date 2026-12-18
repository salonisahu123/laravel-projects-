<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoachAvailability extends Model
{
    protected $fillable = [
        'coach_id',
        'date',
        'start_time',
        'end_time',
        'reason',
        'assigned_to_coach_id',
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function assignedCoach()
    {
        return $this->belongsTo(Coach::class, 'assigned_to_coach_id');
    }
}