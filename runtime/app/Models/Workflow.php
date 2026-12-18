<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;

class Workflow extends Model
{
    use BelongsToBusiness;

    protected $fillable = [

        'user_id',
        'business_id',
        'workflow_name',
        'description',
        'is_active'
    ];
}