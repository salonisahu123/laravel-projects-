<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkflowRequest extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $table = 'workflow_requests';

    protected $fillable = [
        'business_id',
        'workflow_id',
        'workflow_name',
        'request_no',
        'user_id',
        'employee_id',
        'subject',
        'description',
        'details',
        'start_date',
        'end_date',
        'amount',
        'attachment',
        'status',
        'approved_by',
        'approved_at',
        'admin_remark',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'details' => 'array',
        'amount' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->request_no)) {
                $prefix = 'WR-' . date('Ym') . '-';
                $model->request_no = $prefix . strtoupper(substr(uniqid(), -4));
            }
        });
    }

    public function workflow()
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    /**
     * Smart accessor to get Employee details regardless of whether employee_id or user_id was stored
     */
    public function getEmployeeRecordAttribute()
    {
        if ($this->employee_id) {
            $emp = Employee::with(['profile', 'workProfiles'])->find($this->employee_id);
            if ($emp) return $emp;
        }

        if ($this->user_id) {
            $emp = Employee::with(['profile', 'workProfiles'])->where('user_id', $this->user_id)->first();
            if ($emp) return $emp;
        }

        return null;
    }

    /**
     * Formatted request display number
     */
    public function getDisplayRequestNoAttribute()
    {
        return $this->request_no ?: ('WR-' . str_pad($this->id, 5, '0', STR_PAD_LEFT));
    }
}
