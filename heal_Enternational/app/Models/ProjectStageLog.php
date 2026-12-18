<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectStageLog extends Model
{
    protected $fillable = [
        'project_id',
        'old_stage_id',
        'new_stage_id',
        'remarks',
        'changed_by',
    ];

    public function oldStage()
    {
        return $this->belongsTo(Stage::class, 'old_stage_id');
    }

    public function newStage()
    {
        return $this->belongsTo(Stage::class, 'new_stage_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}