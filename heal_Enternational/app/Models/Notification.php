<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Project;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'project_id',
        'type',
        'title',
        'body',
        'is_read',
        'sent_via_sms',
        'sent_via_email',
    ];
    
        public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
        public function project()
    {
        return $this->belongsTo(Project::class);
    }
}