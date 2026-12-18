<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalityExperience extends Model
{
    use HasFactory;

    protected $fillable = [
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
            'hospitality_experience_id',
            'id'
        );
    }
}