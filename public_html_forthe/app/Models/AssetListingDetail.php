<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetListingDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_listing_id',
        'inspection_allowed',
        'photos_available',
        'video_available',
        'packing_available',
        'transport_support',
        'immediate_availability',
        'reason_for_sale',
        'ideal_buyer',
        'contact_name',
        'contact_company',
        'contact_mobile',
        'contact_email',
        'seller_notes',
    ];

    protected $casts = [
        'photos_available' => 'boolean',
        'video_available' => 'boolean',
        'packing_available' => 'boolean',
        'immediate_availability' => 'boolean',
    ];

    public function assetListing()
    {
        return $this->belongsTo(
            AssetListing::class,
            'asset_listing_id',
            'id'
        );
    }
}