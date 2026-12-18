<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoticeEvent extends Model
{
    protected $table = 'notices_events';

    protected $fillable = [
        'user_id', 'title', 'event_type', 'course_id', 'department_id',
        'event_date', 'description', 'attachment', 'is_public',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
