<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GreetingSetting extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'type',
        'is_enabled',
        'send_to_managers',
        'post_on_feed',
        'subject',
        'body'
    ];
}
