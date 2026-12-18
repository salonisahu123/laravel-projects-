<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserWallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
        'coins',
        'referral_pending',
        'referral_earned',
        'total_likes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}