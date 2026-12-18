<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverIncentiveClaim extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'incentive_tier_id',
        'claim_date',
        'reward_amount',
        'status',
    ];

    protected $casts = [
        'reward_amount' => 'decimal:2',
        'claim_date' => 'date',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(IncentiveTier::class, 'incentive_tier_id');
    }
}

