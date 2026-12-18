<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobRecruiter extends Model
{
    use HasFactory;

    protected $fillable = [
        'auth_id',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'company_name',
        'designation',
        'company_website',
        'state_id',
        'district_id',
        'city',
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

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function jobListings()
    {
        return $this->hasMany(JobListing::class, 'job_recruiter_id', 'id');
    }
}