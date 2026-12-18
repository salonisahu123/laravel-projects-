<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ProjectMemberHistory extends Model
{
    protected $table = 'project_member_histories';

    protected $fillable = [
        'project_id',
        'user_id',
        'assigned_by',
        'unassigned_by',
        'assigned_at',
        'unassigned_at',
        'status',
        'remarks',
    ];

    protected $casts = [
        'assigned_at'   => 'datetime',
        'unassigned_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedByUser()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function unassignedByUser()
    {
        return $this->belongsTo(User::class, 'unassigned_by');
    }

    public function getDurationLabelAttribute(): string
    {
        if (!$this->assigned_at) {
            return '-';
        }
        $start = Carbon::parse($this->assigned_at);
        $end   = $this->unassigned_at ? Carbon::parse($this->unassigned_at) : now();
        $days  = (int)$start->diffInDays($end);

        if ($days === 0) {
            $hours = (int)$start->diffInHours($end);
            return $hours > 0 ? "{$hours} hr(s)" : '< 1 hr';
        }
        return "{$days} day(s)";
    }
}
