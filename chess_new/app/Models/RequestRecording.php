<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestRecording extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'schedule_id',
        'reason',
        'passcode',
        'recording_path',
        'status',
    ];


}
