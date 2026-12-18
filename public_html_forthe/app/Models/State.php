<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $fillable = [
        'lgd_code',
        'name',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function vendorDetails()
    {
        return $this->hasMany(
            UserVendorDetail::class,
            'state_id',
            'id'
        );
    }

    public function districts()
    {
        return $this->hasMany(
            District::class,
            'state_id',
            'id'
        )->orderBy('name');
    }

    public function propertyListings()
    {
        return $this->hasMany(
            PropertyListing::class,
            'state_id',
            'id'
        );
    }
}