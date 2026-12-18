<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;
    protected $fillable = [
        'batch_name',
        'auth_id',
        'zoom_meeting_id',
        'zoom_join_url',
        'zoom_start_url',
    ];


    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function classes()
    {
        return $this->hasMany(\App\Models\CoachClass::class, 'batch_id');
    }
    public function schedules()
    {
        return $this->hasMany(BatchSchedule::class);
    }

    public function studyMaterials()
    {
        return $this->belongsToMany(StudyMaterial::class, 'batch_study_materials', 'batch_id', 'study_material_id')->withTimestamps();
    }
}
