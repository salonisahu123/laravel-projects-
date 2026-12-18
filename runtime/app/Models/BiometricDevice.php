<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBusiness;

class BiometricDevice extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'device_name',
        'ip_address',
        'port',
        'timezone_offset',
        'sync_code',
        'sync_pin',
        'last_seen',
        'app_version',
        'status',
    ];
}
