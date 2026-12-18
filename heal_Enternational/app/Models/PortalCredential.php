<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalCredential extends Model
{
    protected $table = 'portal_credentials';

    protected $fillable = [
        'project_id',
        'portal_name',
        'login_id',
        'password_encrypted',
        'registered_mobile',
        'last_status_fetched_at',
        'portal_status_raw',
    ];

    protected $casts = [
        'portal_status_raw' => 'array',
        'last_status_fetched_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}