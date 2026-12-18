<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopTrafficLog extends Model
{
    use HasFactory;

    protected $table = 'shop_traffic_logs';

    protected $fillable = [
        'shop_id',
        'user_id',
        'ip_address',
        'device',
        'city',
        'state',
        'login_time',
        'login_date'
    ];

    public $timestamps = false;

    // Relation to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation to Shop
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
