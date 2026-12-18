<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyConsultant extends Model
{
    use HasFactory;

    protected $fillable = [
        'auth_id',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'company_name',
        'specialization',
        'city',
        'state',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id', 'id');
    }

    public function propertyListings()
    {
        return $this->hasMany(PropertyListing::class, 'property_consultant_id', 'id');
    }
}