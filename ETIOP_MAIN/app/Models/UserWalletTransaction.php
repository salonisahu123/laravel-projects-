<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserWalletTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'coins',
        'reference_id',
        'description'
    ];
}