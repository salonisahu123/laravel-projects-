<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskCategory extends Model
{
    protected $fillable = ['name', 'slug', 'sort_order', 'is_active'];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
