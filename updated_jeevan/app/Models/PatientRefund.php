<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientRefund extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'refund_amount',
        'remark',
        'created_by'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
