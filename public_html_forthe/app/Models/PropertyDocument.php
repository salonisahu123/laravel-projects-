<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_listing_id',
        'document_name',
        'document_type',
        'file',
        'verification_status',
        'verified_by',
        'verified_at',
        'remark',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    public function propertyListing()
    {
        return $this->belongsTo(
            PropertyListing::class,
            'property_listing_id',
            'id'
        );
    }

    public function verifiedBy()
    {
        return $this->belongsTo(
            User::class,
            'verified_by',
            'id'
        );
    }
}