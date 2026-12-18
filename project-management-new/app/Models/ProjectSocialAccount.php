<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectSocialAccount extends Model
{
    protected $table = 'project_social_accounts';

    protected $fillable = [
        'project_id',
        'company_id',
        'auth_id',
        'platform',
        'page_name',
        'handle',
        'page_url',
        'assigned_to',
        'starting_followers',
        'current_followers',
        'notes',
    ];

    public const PLATFORMS = [
        'instagram' => [
            'label' => 'Instagram',
            'icon'  => 'ri-instagram-line',
            'badge' => 'bg-gradient-pink text-white',
            'color' => '#E1306C',
        ],
        'facebook' => [
            'label' => 'Facebook',
            'icon'  => 'ri-facebook-circle-fill',
            'badge' => 'bg-primary text-white',
            'color' => '#1877F2',
        ],
        'youtube' => [
            'label' => 'YouTube',
            'icon'  => 'ri-youtube-fill',
            'badge' => 'bg-danger text-white',
            'color' => '#FF0000',
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'icon'  => 'ri-linkedin-box-fill',
            'badge' => 'bg-info text-white',
            'color' => '#0A66C2',
        ],
        'twitter' => [
            'label' => 'X / Twitter',
            'icon'  => 'ri-twitter-x-line',
            'badge' => 'bg-dark text-white',
            'color' => '#000000',
        ],
        'gmb' => [
            'label' => 'Google Business (GMB)',
            'icon'  => 'ri-google-fill',
            'badge' => 'bg-success text-white',
            'color' => '#34A853',
        ],
        'pinterest' => [
            'label' => 'Pinterest',
            'icon'  => 'ri-pinterest-line',
            'badge' => 'bg-danger text-white',
            'color' => '#BD081C',
        ],
        'other' => [
            'label' => 'Other Channel',
            'icon'  => 'ri-global-line',
            'badge' => 'bg-secondary text-white',
            'color' => '#64748B',
        ],
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function logs()
    {
        return $this->hasMany(ProjectSocialPageLog::class, 'social_account_id')->orderByDesc('log_date')->orderByDesc('id');
    }

    public function getPlatformInfoAttribute(): array
    {
        $key = strtolower((string)$this->platform);
        if ($key === 'google_my_business') $key = 'gmb';
        return self::PLATFORMS[$key] ?? self::PLATFORMS['other'];
    }

    public function getGrowthTotalAttribute(): int
    {
        return (int)$this->current_followers - (int)$this->starting_followers;
    }
}
