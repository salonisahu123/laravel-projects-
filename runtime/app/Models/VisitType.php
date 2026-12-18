<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;

class VisitType extends Model
{
    use BelongsToBusiness;

    protected $fillable = [

        'user_id',
        'business_id',
        'name',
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