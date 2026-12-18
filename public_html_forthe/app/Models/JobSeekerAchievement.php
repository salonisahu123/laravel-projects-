<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobSeekerAchievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_seeker_id',
        'title',
        'area',
        'property_type',
        'context',
        'action_taken',
        'metric_value',
        'is_measurable',
    ];

    protected function casts(): array
    {
        return [
            'is_measurable' => 'boolean',
        ];
    }

    public function jobSeeker()
    {
        return $this->belongsTo(JobSeeker::class, 'job_seeker_id', 'id');
    }
}
