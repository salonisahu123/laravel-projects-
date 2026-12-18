<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class SubscriptionDetail extends Model
{
    protected $table = 'subscription_details';

    protected $fillable = [
        'user_id',
        'plan_name',
        'plan_price',
        'plan_duration',
        'plan_duration_type',
        'plan_start_from',
        'plan_expiry_date',
        'features',
        'status'
    ];

    protected $casts = [
        'features' => 'array',
        'plan_start_from' => 'date',
        'plan_expiry_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired(Builder $query)
    {
        return $query->where('plan_expiry_date', '<', now());
    }

    public function scopeExpiringSoon(Builder $query, $days = 7)
    {
        return $query->whereBetween('plan_expiry_date', [now(), now()->addDays($days)]);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isExpired()
    {
        return $this->plan_expiry_date && $this->plan_expiry_date->isPast();
    }

    public function isExpiringSoon($days = 3)
    {
        return $this->plan_expiry_date &&
               now()->diffInDays($this->plan_expiry_date, false) <= $days &&
               now()->diffInDays($this->plan_expiry_date, false) >= 0;
    }

    public function daysRemaining()
    {
        return $this->plan_expiry_date
            ? now()->diffInDays($this->plan_expiry_date, false)
            : null;
    }

    public function formattedStartDate()
    {
        return $this->plan_start_from
            ? $this->plan_start_from->format('d M Y')
            : null;
    }

    public function formattedExpiryDate()
    {
        return $this->plan_expiry_date
            ? $this->plan_expiry_date->format('d M Y')
            : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Static Helpers
    |--------------------------------------------------------------------------
    */

    public static function latestForUser($userId)
    {
        return self::where('user_id', $userId)->latest()->first();
    }

    /*
    |--------------------------------------------------------------------------
    | Mutators (Optional Safety)
    |--------------------------------------------------------------------------
    */

    public function setPlanStartFromAttribute($value)
    {
        $this->attributes['plan_start_from'] = $value
            ? Carbon::parse($value)
            : null;
    }

    public function setPlanExpiryDateAttribute($value)
    {
        $this->attributes['plan_expiry_date'] = $value
            ? Carbon::parse($value)
            : null;
    }
}