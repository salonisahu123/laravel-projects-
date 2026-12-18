<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AssetSubcategory;

class AssetCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function subcategories()
    {
        return $this->hasMany(
            AssetSubcategory::class,
            'asset_category_id',
            'id'
        )->orderBy('name');
    }

    public function assetListings()
    {
        return $this->hasMany(
            AssetListing::class,
            'asset_category_id',
            'id'
        );
    }
    
    
}