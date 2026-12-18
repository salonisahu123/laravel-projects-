<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    protected $fillable = [
        'state_id',
        'lgd_code',
        'name',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function state()
    {
        return $this->belongsTo(
            State::class,
            'state_id',
            'id'
        );
    }

    public function propertyListings()
    {
        return $this->hasMany(
            PropertyListing::class,
            'district_id',
            'id'
        );
    }
}