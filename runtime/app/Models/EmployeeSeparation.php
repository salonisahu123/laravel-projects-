<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBusiness;

class EmployeeSeparation extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'employee_id',
        'resignation_date',
        'exit_date',
        'notice_period_days',
        'exit_reason',
        'exit_reason_id',
        'retention_attempted',
        'status',
        'remarks',
        'initiated_by',
    ];

    protected $casts = [
        'resignation_date' => 'date',
        'exit_date' => 'date',
        'retention_attempted' => 'boolean',
        'notice_period_days' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function exitReason()
    {
        return $this->belongsTo(ExitReason::class, 'exit_reason_id');
    }

    public function initiator()
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }
}

