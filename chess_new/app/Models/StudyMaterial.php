<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudyMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'level',
        'topic',
        'puzzle_file',
        'solution_file'
    ];

    public function batches()
    {
        return $this->belongsToMany(Batch::class, 'batch_study_materials', 'study_material_id', 'batch_id')->withTimestamps();
    }
}
