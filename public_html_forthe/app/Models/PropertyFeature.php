<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyFeature extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_listing_id',
        'feature_name',
        'sort_order',
    ];

    public function propertyListing()
    {
        return $this->belongsTo(
            PropertyListing::class,
            'property_listing_id',
            'id'
        );
    }
}