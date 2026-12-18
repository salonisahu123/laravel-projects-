<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectSocialPageLog extends Model
{
    protected $table = 'project_social_page_logs';

    protected $fillable = [
        'project_id',
        'social_account_id',
        'company_id',
        'auth_id',
        'log_date',
        'followers_count',
        'net_followers_change',
        'profile_visits',
        'impressions_reach',
        'posts_count',
        'performance_status',
        'notes',
    ];

    protected $casts = [
        'log_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function account()
    {
        return $this->belongsTo(ProjectSocialAccount::class, 'social_account_id');
    }

    public function logger()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }
}
