<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrNotification extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'subject',
        'message',
        'attachment_path',
        'sent_to_type',
        'sent_to_details',
        'send_date',
        'send_time',
        'status',
        'sent_at',
    ];
}
