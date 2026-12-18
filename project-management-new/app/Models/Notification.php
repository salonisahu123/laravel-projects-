<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'auth_id',
        'company_id',
        'receiver_id',
        'lead_id',
        'follow_id',
        'lead_owner_id',
        'source',
        'title',
        'message',
        'is_read',
        'reminder_level',
        'scheduled_for'
    ];
}