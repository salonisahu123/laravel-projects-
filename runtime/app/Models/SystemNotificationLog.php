<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemNotificationLog extends Model
{
    use HasFactory;

    protected $table = 'system_notification_logs';

    protected $fillable = [
        'business_id',
        'title',
        'message',
        'channel',
        'target_audience',
        'recipient_count',
        'status',
        'sent_by',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'recipient_count' => 'integer',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
