<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = [
        'title',
        'category_type',
        'discussion_type',
        'type',
        'event_date',
        'start_time',
        'end_time',
        'reminder_minutes',
        'reminder_sent_at',
        'location',
        'description',
        'meeting_minutes',
        'action_items',
        'minutes_attachment',
        'minutes_attachment_name',
        'minutes_updated_by',
        'minutes_updated_at',
        'visible_to_client',
        'auth_id',
        'company_id',
        'lead_id',
        'project_id',
        'lead_client_email',
        'meeting_status',
    ];

    protected $casts = [
        'reminder_sent_at'   => 'datetime',
        'minutes_updated_at' => 'datetime',
        'visible_to_client'  => 'boolean',
    ];

    public const DISCUSSION_TYPES = [
        'client_discussion'   => 'Client Discussion (Client-to-Client / Client Meeting)',
        'employee_discussion' => 'Employee Discussion (Employee-to-Employee / Team)',
        'general'             => 'General / Company Event',
    ];

    public function getDiscussionTypeLabelAttribute(): string
    {
        return self::DISCUSSION_TYPES[$this->discussion_type ?? 'general'] ?? 'General';
    }

    public function getDiscussionBadgeClassAttribute(): string
    {
        return match ($this->discussion_type) {
            'client_discussion'   => 'bg-info text-dark',
            'employee_discussion' => 'bg-primary text-white',
            default               => 'bg-secondary text-white',
        };
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function attendees()
    {
        return $this->belongsToMany(User::class, 'meeting_user', 'meeting_id', 'user_id');
    }

    public function auth()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function minutesAuthor()
    {
        return $this->belongsTo(User::class, 'minutes_updated_by');
    }

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }
}
