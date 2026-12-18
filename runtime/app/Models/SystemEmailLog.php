<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemEmailLog extends Model
{
    use HasFactory;

    protected $table = 'system_email_logs';

    protected $fillable = [
        'business_id',
        'recipient_email',
        'recipient_name',
        'subject',
        'template_category',
        'status',
        'sent_by',
        'sent_at',
        'response_details',
        'body_preview',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
