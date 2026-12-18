<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class ProjectCredential extends Model
{
    protected $table = 'project_credentials';

    protected $fillable = [
        'project_id',
        'auth_id',
        'updated_by',
        'company_id',
        'credential_type',
        'title',
        'login_url',
        'username',
        'password',
        'notes',
    ];

    public const TYPES = [
        'mobile_app'     => 'Mobile Application',
        'website_user'   => 'Website User',
        'website_admin'  => 'Website Admin',
        'software'       => 'Software / Hosting / Server',
        'instagram'      => 'Instagram Page',
        'facebook'       => 'Facebook Page / Business',
        'youtube_social' => 'YouTube / Ads / Other Social',
        'other'          => 'Other',
    ];

    public static function encryptSecret(?string $plain): ?string
    {
        if ($plain === null || $plain === '') {
            return null;
        }
        return Crypt::encryptString($plain);
    }

    public static function decryptSecret(?string $encrypted): string
    {
        if ($encrypted === null || $encrypted === '') {
            return '';
        }
        try {
            return Crypt::decryptString($encrypted);
        } catch (\Throwable $e) {
            return $encrypted;
        }
    }

    public function getPlainPasswordAttribute(): string
    {
        return self::decryptSecret($this->password);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->credential_type ?? 'other'] ?? ucfirst(str_replace('_', ' ', $this->credential_type ?? 'other'));
    }

    public function getTypeBadgeClassAttribute(): string
    {
        return match ($this->credential_type) {
            'mobile_app'     => 'bg-info text-dark',
            'website_user'   => 'bg-primary text-white',
            'website_admin'  => 'bg-danger text-white',
            'software'       => 'bg-dark text-white',
            'instagram'      => 'bg-purple text-white',
            'facebook'       => 'bg-primary-subtle text-primary border',
            'youtube_social' => 'bg-warning text-dark',
            default          => 'bg-secondary text-white',
        };
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function histories()
    {
        return $this->hasMany(ProjectCredentialHistory::class, 'credential_id')->orderByDesc('id');
    }
}
