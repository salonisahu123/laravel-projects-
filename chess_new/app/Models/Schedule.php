<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Coach;

class Schedule extends Model
{
public function scopeVisibleToCoach(Builder $query, int $userId): Builder
{
    return $query->where(function (Builder $query) use ($userId) {
        $query->where('user_id', $userId)
            ->orWhere('standby_coach_id', $userId);
    });
}

protected $fillable = [
    'class_id',
    'batch_id',
    'batch_name',
    'class_name',
    'schedule_date',
    'schedule_time',
    'manual_rescheduled_from',
    'user_id',
    'status',
    'is_started',
    'started_at',

    'zoom_meeting_id',
    'zoom_join_url',
    'zoom_start_url',
    'zoom_recording_url',
    'zoom_recording_password',
    'is_manual_recording_password',
    'zoom_recording_uploaded_at',

    'standby_coach_id',
    'cancelled_by_user_id',
    'cancelled_by_user_type',
];

protected $casts = [
    'is_manual_recording_password' => 'boolean',
];

/**
 * Guard reads/writes so deployments remain safe before migrations run.
 */
public static function hasManualRecordingPasswordColumn(): bool
{
    return Schema::hasColumn('schedules', 'is_manual_recording_password');
}

/**
 * Only show auto-generated Zoom passcodes to staff/coaches/admins; students only see manual passcodes.
 */
public function shouldShowRecordingPasscodeTo(?string $userType): bool
{
    if (empty($this->zoom_recording_password)) {
        return false;
    }

    if ($userType === 'student') {
        return (bool) ($this->is_manual_recording_password ?? false);
    }

    return true;
}

public function class()
{
    return $this->belongsTo(\App\Models\CoachClass::class, 'class_id');
}

public function batch()
{
    return $this->belongsTo(\App\Models\Batch::class, 'batch_id');
}

public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function cancelledByUser()
{
    return $this->belongsTo(User::class, 'cancelled_by_user_id');
}

public function standbyCoach()
{
    return $this->belongsTo(User::class, 'standby_coach_id');
}
public function coach()
{
    return $this->belongsTo(
        Coach::class,
        'user_id',
        'user_id'
    );
}
}
