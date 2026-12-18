<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSosAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'booking_code',
        'current_lat',
        'current_lng',
        'dialed_number',
        'battery_percent',
        'status',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'current_lat' => 'decimal:7',
            'current_lng' => 'decimal:7',
            'battery_percent' => 'integer',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

