<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;

class ExitReason extends Model
{
    use BelongsToBusiness;

    protected $fillable = [

        'user_id',
        'business_id',
        'reason_name',
        'esi_mapping',
    ];
}