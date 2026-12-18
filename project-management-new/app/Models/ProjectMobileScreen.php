<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMobileScreen extends Model
{
    protected $table = 'project_mobile_screens';

    protected $fillable = [
        'project_id',
        'module_id',
        'app_task_id',
        'api_task_id',
        'auth_id',
        'company_id',
        'screen_code',
        'screen_name',
        'platform',
        'functionality',
        'design_link',
        'api_method',
        'api_endpoint',
        'required_apis',
        'api_status',
        'app_assigned_to',
        'app_deadline',
        'api_assigned_to',
        'api_deadline',
        'screen_status',
        'priority',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function module()
    {
        return $this->belongsTo(ProjectDevModule::class, 'module_id');
    }

    public function appAssignee()
    {
        return $this->belongsTo(User::class, 'app_assigned_to');
    }

    public function apiAssignee()
    {
        return $this->belongsTo(User::class, 'api_assigned_to');
    }

    public function appTask()
    {
        return $this->belongsTo(Task::class, 'app_task_id');
    }

    public function apiTask()
    {
        return $this->belongsTo(Task::class, 'api_task_id');
    }
}
