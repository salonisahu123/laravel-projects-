<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoachClass extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'batch_id', 'class_name', 'class_date', 'class_time'];

    public function isLocked()
    {
        return \App\Models\Schedule::where('class_id', $this->id)->where('status', 'completed')->exists();
    }
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }
}
