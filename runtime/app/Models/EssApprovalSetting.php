<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EssApprovalSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'request_approval_settings' => 'array',
        'missed_punch_past_days' => 'integer',
        'time_relaxation_requests_limit' => 'integer',
        'time_relaxation_hours_limit' => 'integer',
    ];
}
