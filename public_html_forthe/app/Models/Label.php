<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Label extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'applies_to',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function propertyListings()
    {
        return $this->morphedByMany(
            PropertyListing::class,
            'labelable'
        )->withTimestamps();
    }

    public function assets()
    {
        return $this->morphedByMany(
            AssetListing::class,
            'labelable'
        )->withTimestamps();
    }
}