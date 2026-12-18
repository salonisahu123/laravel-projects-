<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBusiness;

class CostCenter extends Model
{
    use BelongsToBusiness;

    protected $fillable = [

        'user_id',
        'business_id',

        'name',
        'is_default'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}