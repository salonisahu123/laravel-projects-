<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionEnquiry extends Model
{
    protected $fillable = [
        'enquiry_no', 'student_name', 'phone', 'email', 'course_id', 'course_name',
        'stream_12th', 'percentage_12th', 'city', 'source', 'status',
        'assigned_to', 'next_followup_date', 'remarks',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
