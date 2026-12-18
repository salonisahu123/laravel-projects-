<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetSubcategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_category_id',
        'name',
        'slug',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(
            AssetCategory::class,
            'asset_category_id',
            'id'
        );
    }

    public function assetListings()
    {
        return $this->hasMany(
            AssetListing::class,
            'asset_subcategory_id',
            'id'
        );
    }
}