<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobSeeker extends Model
{
    use HasFactory;

    protected $fillable = [
        'auth_id',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'current_designation',
        'current_city',
        'department',
        'experience',
        'preferred_location',
        'notice_period',
        'compensation_expectation',
        'is_confidential',
        'resume_file',
        'property_types',
        'management_types',
        'property_sizes',
        'career_metrics',
        'pre_opening_experience',
        'scope_highlights',
        'pms_systems',
        'pos_systems',
        'channel_managers',
        'system_comfort_level',
        'workstyle_scores',
        'preferred_culture',
        'preferred_hotel_types',
        'top_career_priorities',
        'growth_role_next',
        'growth_property_target',
        'what_brings_best',
        'what_drains_you',
        'non_negotiables',
        'notes',
        'visibility_mode',
        'privacy_settings',
        'system_type',
        'consent_agreed',
        'completion_percentage',
        'personality_tag',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_confidential' => 'boolean',
            'consent_agreed' => 'boolean',
            'status' => 'boolean',
            'privacy_settings' => 'array',
            'career_metrics' => 'array',
            'property_types' => 'array',
            'management_types' => 'array',
            'property_sizes' => 'array',
            'scope_highlights' => 'array',
            'pms_systems' => 'array',
            'pos_systems' => 'array',
            'channel_managers' => 'array',
            'workstyle_scores' => 'array',
            'preferred_culture' => 'array',
            'preferred_hotel_types' => 'array',
            'top_career_priorities' => 'array',
            'what_brings_best' => 'array',
            'what_drains_you' => 'array',
            'non_negotiables' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id', 'id');
    }

    public function achievements()
    {
        return $this->hasMany(JobSeekerAchievement::class, 'job_seeker_id', 'id');
    }
}