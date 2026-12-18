<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calibration extends Model
{
    protected $fillable = [
        'machine_name',
        'calibration_done_on',
        'calibration_expiry',
        'calibration_done_by',
        'calibration_document',
        'blood_bank_name',
        'user_id',
        'role_id',
        'blood_bank_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function bloodBank()
    {
        return $this->belongsTo(User::class, 'blood_bank_id');
    }
}
