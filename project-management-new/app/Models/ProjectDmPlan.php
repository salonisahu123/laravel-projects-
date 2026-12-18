<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectDmPlan extends Model
{
    protected $table = 'project_dm_plans';

    protected $fillable = [
        'project_id',
        'auth_id',
        'company_id',
        'plan_period_type',
        'period_label',
        'start_date',
        'end_date',
        'target_videos',
        'target_posters',
        'target_reels',
        'target_other',
        'notes',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function deliverables()
    {
        return $this->hasMany(ProjectDeliverable::class, 'plan_id');
    }
}
