<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'auth_id',
        'job_recruiter_id',
        'job_category_id',
        'property_listing_id',
        'job_role_id',
        'job_title',
        'company_name',
        'location',
        'job_type',
        'salary_range',
        'experience_required',
        'job_description',
        'status',
        'job_category',
        'skills',
        'application_deadline',
    ];

    protected function casts(): array
    {
        return [
            'application_deadline' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id', 'id');
    }

    public function recruiter()
    {
        return $this->belongsTo(JobRecruiter::class, 'job_recruiter_id', 'id');
    }

        public function appliedJobs()
    {
        return $this->hasMany(AppliedJob::class, 'job_listing_id', 'id');
    }

        public function category()
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id', 'id');
    }
    
        public function jobRole()
    {
        return $this->belongsTo(JobRole::class, 'job_role_id', 'id');
    }
    
        public function property()
    {
        return $this->belongsTo(
            PropertyListing::class,
            'property_listing_id',
            'id'
        );
    }
        
}