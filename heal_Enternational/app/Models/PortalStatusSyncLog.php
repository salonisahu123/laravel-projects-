<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalStatusSyncLog extends Model
{
    protected $table = 'portal_status_sync_logs';

    protected $fillable = [
        'project_id',
        'portal_name',
        'sync_type',
        'sync_status',
        'portal_status',
        'portal_remarks',
        'raw_response',
        'error_message',
        'synced_by',
        'synced_at',
    ];

    protected $casts = [
        'raw_response' => 'array',
        'synced_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}