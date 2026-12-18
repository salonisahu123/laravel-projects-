<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name', 'short_name', 'code', 'duration_years', 'total_semesters',
        'intake_capacity', 'affiliation', 'approval_body', 'eligibility', 'status',
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}
