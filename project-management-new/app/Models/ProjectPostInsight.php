<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectPostInsight extends Model
{
    protected $table = 'project_post_insights';

    protected $fillable = [
        'deliverable_id',
        'project_id',
        'company_id',
        'auth_id',
        'log_date',
        'views_count',
        'likes_count',
        'comments_count',
        'shares_count',
        'reach_count',
        'engagement_rate',
        'notes',
    ];

    protected $casts = [
        'log_date'        => 'date',
        'engagement_rate' => 'decimal:2',
    ];

    public function deliverable()
    {
        return $this->belongsTo(ProjectDeliverable::class, 'deliverable_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }
}
