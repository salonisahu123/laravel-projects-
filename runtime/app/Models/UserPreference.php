<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'email_alerts',
        'sms_alerts',
        'browser_push_alerts',
        'daily_attendance_summary',
        'onboarding_updates',
        'employee_confirmation_reminders',
        'flight_risk_changes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
