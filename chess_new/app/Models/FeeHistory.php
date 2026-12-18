<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeHistory extends Model
{
    protected $table = 'fee_histories';

    protected $fillable = [
        'fee_id',
        'student_id',
        'action',
        'amount_paid',
        'old_due',
        'new_due',
        'advance_amount',
        'status',
        'payment_date',
        'remarks',
        'updated_by',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'amount_paid'  => 'float',
        'old_due'      => 'float',
        'new_due'      => 'float',
        'advance_amount' => 'float',
    ];

    public function fee()
    {
        return $this->belongsTo(Fee::class, 'fee_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}

