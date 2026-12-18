<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveEncashment extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'employee_id',
        'user_id',
        'leave_type_id',
        'period_month',
        'period_year',
        'leave_balance',
        'daily_salary',
        'encashment_days',
        'encashment_amount',
        'status',
        'processed_by'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
