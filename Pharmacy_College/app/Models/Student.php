<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'enquiry_id', 'course_id', 'batch_id', 'current_semester',
        'enrollment_no', 'university_roll_no', 'barcode', 'name', 'father_name',
        'dob', 'gender', 'phone', 'parent_phone', 'email', 'address',
        'stream_12th', 'admission_date', 'photo', 'status',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
