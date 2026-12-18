<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'camp_id',
        'user_id',
        'blood_bank_name',
        'coupon_code',
        'start_date',
        'expiry_date',
        'status','used_at','used_patient_id'
    ];

    public function camp()
    {
        return $this->belongsTo(Camp::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
