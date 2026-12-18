<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectDeliverable extends Model
{
    protected $table = 'project_deliverables';

    protected $fillable = [
        'project_id',
        'plan_id',
        'task_id',
        'auth_id',
        'company_id',
        'category',
        'title',
        'description',
        'assigned_to',
        'assigned_date',
        'deadline',
        'status',
        'client_status',
        'rejection_count',
        'rejection_reason',
        'rejected_at',
        'uploaded_file',
        'uploaded_link',
        'live_post_url',
        'uploaded_by',
        'uploaded_at',
        'completed_at',
        'published_at',
        'views_count',
        'likes_count',
        'comments_count',
        'shares_count',
        'reach_count',
        'engagement_rate',
        'metrics_updated_at',
    ];

    protected $casts = [
        'rejected_at'        => 'datetime',
        'uploaded_at'        => 'datetime',
        'completed_at'       => 'datetime',
        'published_at'       => 'datetime',
        'metrics_updated_at' => 'datetime',
        'engagement_rate'    => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function plan()
    {
        return $this->belongsTo(ProjectDmPlan::class, 'plan_id');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function revisions()
    {
        return $this->hasMany(ProjectDeliverableRevision::class, 'deliverable_id')->orderByDesc('id');
    }

    public function insights()
    {
        return $this->hasMany(ProjectPostInsight::class, 'deliverable_id')->orderByDesc('log_date')->orderByDesc('id');
    }
}
