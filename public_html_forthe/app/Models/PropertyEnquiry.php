<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyEnquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_listing_id',
        'name',
        'email',
        'mobile',
        'message',
        'status',
    ];

    public function propertyListing()
    {
        return $this->belongsTo(PropertyListing::class, 'property_listing_id', 'id');
    }
}