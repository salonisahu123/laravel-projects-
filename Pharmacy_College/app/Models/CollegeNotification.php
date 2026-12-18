<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollegeNotification extends Model
{
    protected $fillable = [
        'user_id', 'type', 'source_key', 'title', 'message',
        'severity', 'severity_label', 'url', 'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
}
