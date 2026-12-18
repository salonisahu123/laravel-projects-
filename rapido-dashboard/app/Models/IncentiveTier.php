<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IncentiveTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'tier_number',
        'required_trips',
        'reward_amount',
        'is_active',
    ];

    protected $casts = [
        'tier_number' => 'integer',
        'required_trips' => 'integer',
        'reward_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function claims(): HasMany
    {
        return $this->hasMany(DriverIncentiveClaim::class);
    }
}

