<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetEnquiry extends Model
{
    protected $fillable = [
        'asset_listing_id',
        'user_id',
        'name',
        'enquirer_type',
        'interest',
        'quantity_wanted',
        'mobile',
        'email',
        'transport_support_needed',
        'timeline',
        'notes',
        'status',
    ];

    public function assetListing()
    {
        return $this->belongsTo(
            AssetListing::class,
            'asset_listing_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}