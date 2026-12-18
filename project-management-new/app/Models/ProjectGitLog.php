<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectGitLog extends Model
{
    protected $table = 'project_git_logs';

    protected $fillable = [
        'project_id',
        'pushed_by',
        'company_id',
        'repo_target',
        'repo_url',
        'branch_name',
        'commit_hash',
        'pushed_at',
        'push_title',
        'push_details',
        'files_changed',
        'attachment',
        'attachment_name',
    ];

    protected $casts = [
        'pushed_at' => 'datetime',
    ];

    public const REPO_TARGETS = [
        'web'    => 'Website / Backend / Software Repo',
        'mobile' => 'Mobile Application Repo',
        'api'    => 'Admin Panel / API Repo',
        'other'  => 'Other Repository',
    ];

    public function getRepoTargetLabelAttribute(): string
    {
        return self::REPO_TARGETS[$this->repo_target ?? 'web'] ?? ucfirst((string)$this->repo_target);
    }

    public function getRepoBadgeClassAttribute(): string
    {
        return match ($this->repo_target) {
            'mobile' => 'bg-info text-dark',
            'api'    => 'bg-warning text-dark',
            'other'  => 'bg-secondary text-white',
            default  => 'bg-primary text-white',
        };
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function pusher()
    {
        return $this->belongsTo(User::class, 'pushed_by');
    }
}
