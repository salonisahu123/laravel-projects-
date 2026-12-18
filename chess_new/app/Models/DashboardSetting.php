<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardSetting extends Model
{
    protected $fillable = [
        'coach_coordinator_name',
        'coach_coordinator_phone',
        'student_coordinator_name',
        'student_coordinator_phone',
    ];
}