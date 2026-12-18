<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobCategory extends Model
{
    use HasFactory;

    protected $fillable = [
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

    public function jobListings()
    {
        return $this->hasMany(JobListing::class, 'job_category_id', 'id');
    }
    
       public function jobRoles()
    {
        return $this->hasMany(JobRole::class, 'job_category_id', 'id');
    }

}