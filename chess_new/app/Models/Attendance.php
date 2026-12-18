<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
       protected $fillable = [
        'schedule_id',
        'student_id',
        'is_present',
        'duration_seconds',
        'duration_minutes',
        'attendance_percentage',
        'matched_by',
        'join_time',
        'leave_time',
    ];

    protected $casts = [
        'is_present' => 'boolean',
        'duration_seconds' => 'integer',
        'duration_minutes' => 'integer',
        'attendance_percentage' => 'float',
        'join_time' => 'datetime',
        'leave_time' => 'datetime',
    ];


    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
