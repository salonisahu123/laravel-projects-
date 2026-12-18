<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobRole extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_category_id',
        'name',
        'slug',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(
            JobCategory::class,
            'job_category_id',
            'id'
        );
    }

    public function jobListings()
    {
        return $this->hasMany(
            JobListing::class,
            'job_role_id',
            'id'
        );
    }
}