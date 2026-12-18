<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBusiness;

class SalaryDeduction extends Model
{
    use BelongsToBusiness;

    protected $fillable = [

        'business_id',

        'auth_id',

        'name',

        'short_name',

        'deduction_type',

        'active'
    ];

    protected $casts = [

        'active'=>'boolean'
    ];
}