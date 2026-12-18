<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CoachAvailability;

class Coach extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'phone',
        'experience',
        'charges',
        'current_password',
        'city_country',
        'qualification',
        'fide_id',
        'coach_coordinator_name',
        'coach_coordinator_phone',
        'rating',
        'cv',
        'status',
        'mutual_condition','auth_id',
        'date_of_joining'
    ];
public function batches()
{
    return $this->belongsToMany(Batch::class, 'coach_batches', 'coach_id', 'batch_id');
}

public function batchHistory()
{
    return $this->hasMany(CoachBatchHistory::class, 'coach_id');
}

public function classes()
{
    return $this->hasMany(CoachClass::class, 'user_id', 'user_id');
}

public function schedules()
{
    return $this->hasMany(Schedule::class, 'user_id', 'user_id');
}

public function availabilities()
{
    return $this->hasMany(CoachAvailability::class, 'coach_id', 'id');
}

public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}


public static function getAvailableCoachesForSlot($date, $startTime)
{
    $activeCoaches = self::where('status', 'Approved')->with('user')->get();
    $availableCoaches = [];

    $timeFormat = \Carbon\Carbon::parse($startTime)->format('H:i:s');

    foreach ($activeCoaches as $coach) {
        if (!$coach->user || $coach->user->status == 'inactive') continue;

        // 1. Check if coach is on leave for this specific time slot
        $isOnLeave = \Illuminate\Support\Facades\DB::table('coach_availabilities')
            ->where('coach_id', $coach->id)
            ->whereDate('date', $date)
            ->where('start_time', '<=', $timeFormat)
            ->where('end_time', '>=', $timeFormat)
            ->exists();

        if ($isOnLeave) continue;

        // 2. Check if coach already has a class overlapping with this 1-hour slot
        // An overlapping class starts exactly at the same time, or within 59 minutes before/after.
        // Assuming all classes are exactly 60 minutes long.
        $hasOverlappingClass = \App\Models\Schedule::where('user_id', $coach->user_id)
            ->whereDate('schedule_date', $date)
            ->whereNotIn('status', ['cancelled_by_coach', 'cancelled_by_student', 'admin_cancelled'])
            ->get()
            ->contains(function ($schedule) use ($timeFormat) {
                $schedStart = \Carbon\Carbon::parse($schedule->schedule_time);
                $targetStart = \Carbon\Carbon::parse($timeFormat);
                $diffInMinutes = $schedStart->diffInMinutes($targetStart, false); // can be negative
                return abs($diffInMinutes) < 60; // if difference is less than 60 mins, it overlaps
            });

        if ($hasOverlappingClass) continue;

        $availableCoaches[] = $coach;
    }

    return $availableCoaches;
}

}
