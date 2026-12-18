<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodBankBanner extends Model
{
    protected $fillable = [
        'user_id',
        'image_path',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
