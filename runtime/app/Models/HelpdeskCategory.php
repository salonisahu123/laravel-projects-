<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;

class HelpdeskCategory extends Model
{
    use BelongsToBusiness;

    protected $fillable = [

        'user_id',
        'business_id',
        'category_name',
        'primary_approver',
        'backup_approver',
        'is_active'
    ];
}