<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppliedJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_listing_id',
        'job_seeker_id',
        'auth_id',
        'applicant_name',
        'applicant_email',
        'applicant_mobile',
        'resume_file',
        'cover_letter',
        'status',
    ];

    protected $casts = [
        'job_listing_id' => 'integer',
        'job_seeker_id' => 'integer',
        'auth_id' => 'integer',
    ];

    public function jobListing()
    {
        return $this->belongsTo(
            JobListing::class,
            'job_listing_id'
        );
    }

    public function jobSeeker()
    {
        return $this->belongsTo(
            JobSeeker::class,
            'job_seeker_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'auth_id'
        );
    }
}