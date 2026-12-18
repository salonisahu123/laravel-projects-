<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'auth_id','company_id','client_id','label_id',
        'project_name','project_type','project_category','development_type',
        'git_repo_url','git_mobile_repo_url','git_extra_repos','client_chat_member_ids','assign_type',
        'start_date','deadline',
        'description','project_file','project_logo','project_logo_dark',
        'brand_colors','brand_fonts','brand_guidelines','project_status'
    ];

    protected $casts = [
        'brand_colors'           => 'array',
        'git_extra_repos'        => 'array',
        'client_chat_member_ids' => 'array',
    ];

    public const CATEGORIES = [
        'digital_marketing' => 'Digital Marketing',
        'development'       => 'Development',
        'hr'                => 'HR',
        'other'             => 'Other',
    ];

    public const DEV_TYPES = [
        'static_website'     => 'Static Website',
        'dynamic_website'    => 'Dynamic Website',
        'website_mobile_app' => 'Website + Mobile Application',
        'only_mobile_app'    => 'Only Mobile Application',
        'only_software'      => 'Only Software',
        // Legacy backward compatibility
        'web'                => 'Web Application',
        'mobile_app'         => 'Mobile Application',
        'admin_api'          => 'Admin Panel / APIs',
        'other'              => 'Other Software',
    ];

    public function getDevelopmentScopesAttribute(): array
    {
        if (empty($this->development_type)) {
            return [];
        }
        if ($this->development_type === 'web_and_mobile') {
            return ['website_mobile_app'];
        }
        return array_values(array_filter(array_map('trim', explode(',', $this->development_type))));
    }

    public function getHasMobileAppAttribute(): bool
    {
        $scopes = $this->development_scopes;
        return !empty(array_intersect($scopes, ['website_mobile_app', 'only_mobile_app', 'mobile_app']));
    }

    public function getIsOnlyMobileAppAttribute(): bool
    {
        $scopes = $this->development_scopes;
        return count($scopes) === 1 && in_array($scopes[0], ['only_mobile_app', 'mobile_app'], true);
    }

    public function getDevelopmentTypeLabelAttribute(): ?string
    {
        $scopes = $this->development_scopes;
        if (empty($scopes)) {
            return null;
        }
        $labels = array_map(fn($s) => self::DEV_TYPES[$s] ?? ucfirst(str_replace('_', ' ', $s)), $scopes);
        return implode(', ', $labels);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->project_category ?? 'other'] ?? 'Other';
    }

    public function getCategoryBadgeClassAttribute(): string
    {
        return match ($this->project_category) {
            'digital_marketing' => 'bg-purple text-white',
            'development'       => 'bg-primary text-white',
            'hr'                => 'bg-info text-dark',
            default             => 'bg-secondary text-white',
        };
    }

    public function dmPlans()
    {
        return $this->hasMany(ProjectDmPlan::class, 'project_id')->orderByDesc('start_date');
    }

    public function socialAccounts()
    {
        return $this->hasMany(ProjectSocialAccount::class, 'project_id')->orderBy('id');
    }

    public function socialPageLogs()
    {
        return $this->hasMany(ProjectSocialPageLog::class, 'project_id')->orderByDesc('log_date')->orderByDesc('id');
    }

    public function deliverables()
    {
        return $this->hasMany(ProjectDeliverable::class, 'project_id')->orderByDesc('id');
    }

    public function devModules()
    {
        return $this->hasMany(ProjectDevModule::class, 'project_id')->orderBy('module_name')->orderBy('id');
    }

    public function testCases()
    {
        return $this->hasMany(ProjectTestCase::class, 'project_id')->orderByDesc('id');
    }

    public function mobileScreens()
    {
        return $this->hasMany(ProjectMobileScreen::class, 'project_id')->orderBy('id');
    }

    public function memberHistories()
    {
        return $this->hasMany(ProjectMemberHistory::class, 'project_id')->orderByDesc('assigned_at')->orderByDesc('id');
    }

    public function messages()
    {
        return $this->hasMany(ProjectMessage::class, 'project_id')->orderBy('id');
    }

    public function credentials()
    {
        return $this->hasMany(ProjectCredential::class, 'project_id')->orderByDesc('id');
    }

    public function credentialHistories()
    {
        return $this->hasMany(ProjectCredentialHistory::class, 'project_id')->orderByDesc('id');
    }

    public function gitLogs()
    {
        return $this->hasMany(ProjectGitLog::class, 'project_id')->orderByDesc('pushed_at')->orderByDesc('id');
    }

    public function meetings()
    {
        return $this->hasMany(Meeting::class, 'project_id')->orderByDesc('event_date')->orderByDesc('start_time');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'project_members', 'project_id', 'member_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function auth()
{
    return $this->belongsTo(User::class, 'auth_id');
}

public function company()
{
    return $this->belongsTo(User::class, 'company_id');
}

public function label()
{
    return $this->belongsTo(Label::class, 'label_id');
}
}
