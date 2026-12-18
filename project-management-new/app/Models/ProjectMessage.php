<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMessage extends Model
{
    protected $table = 'project_messages';

    protected $fillable = [
        'project_id',
        'chat_channel',
        'forwarded_from_id',
        'forwarded_from_channel',
        'forwarded_by',
        'forwarded_original_sender',
        'sender_id',
        'message',
        'attachment',
        'attachment_name',
        'attachment_type',
        'read_by',
        'deleted_for_everyone',
        'deleted_by',
        'deleted_at',
        'deleted_for_users',
    ];

    protected $casts = [
        'read_by'              => 'array',
        'deleted_for_everyone' => 'boolean',
        'deleted_at'           => 'datetime',
        'deleted_for_users'    => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function receipts()
    {
        return $this->hasMany(ProjectMessageReceipt::class, 'message_id');
    }
}
