<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'user_id', 'task_category_id', 'title', 'mode', 'location_id',
        'department_id', 'group_id', 'priority', 'status', 'from_date',
        'to_date', 'description', 'file',
    ];

    public function category()
    {
        return $this->belongsTo(TaskCategory::class, 'task_category_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
