<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectCredentialHistory extends Model
{
    protected $table = 'project_credential_histories';

    protected $fillable = [
        'credential_id',
        'project_id',
        'changed_by',
        'credential_title',
        'credential_type',
        'action',
        'old_username',
        'new_username',
        'old_password',
        'new_password',
        'old_login_url',
        'new_login_url',
        'change_reason',
    ];

    public function getPlainOldPasswordAttribute(): string
    {
        return ProjectCredential::decryptSecret($this->old_password);
    }

    public function getPlainNewPasswordAttribute(): string
    {
        return ProjectCredential::decryptSecret($this->new_password);
    }

    public function credential()
    {
        return $this->belongsTo(ProjectCredential::class, 'credential_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
