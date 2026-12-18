<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'auth_id',
        'name',
        'email',
        'mobile',
        'company_name',
        'property_category_id',
        'state_id',
        'district_id',
        'city',
        'registration_type',
        'property_name',
        'message',
        'review_status',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function propertyCategory()
    {
        return $this->belongsTo(
            PropertyCategory::class,
            'property_category_id'
        );
    }

    public function state()
    {
        return $this->belongsTo(
            State::class,
            'state_id'
        );
    }

    public function district()
    {
        return $this->belongsTo(
            District::class,
            'district_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }
}