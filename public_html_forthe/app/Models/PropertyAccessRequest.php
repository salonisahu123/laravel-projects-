<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyAccessRequest extends Model
{
    protected $fillable = [
        'property_listing_id',
        'user_id',
        'full_name',
        'company',
        'role',
        'mobile',
        'email',
        'budget_range',
        'timeline',
        'funding_readiness',
        'hospitality_experience',
        'purpose',
        'nda_agreed',
        'status',
    ];

    protected $casts = [
        'nda_agreed' => 'boolean',
    ];

    public function propertyListing()
    {
        return $this->belongsTo(
            PropertyListing::class,
            'property_listing_id'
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