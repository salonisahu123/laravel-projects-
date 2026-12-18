<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Project;
use App\Models\Conversation;
use App\Models\MessageReadReceipt;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'project_id',
        'sender_user_id',
        'message_text',
        'attachment_url',
        'attachment_name',
        'is_read_by_client',
        'is_read_by_staff',
        'message_type',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    public function readReceipts()
    {
        return $this->hasMany(MessageReadReceipt::class, 'message_id');
    }
}