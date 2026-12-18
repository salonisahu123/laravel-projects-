<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopVisit extends Model
{
    use HasFactory;

    protected $table = 'shop_visits';

    protected $fillable = [
        'shop_id',
        'user_id',
        'ip_address',
        'device',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: Visit belongs to Shop
     */
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    /**
     * Relationship: Visit belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
