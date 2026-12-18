<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ride extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'ride_code',
        'user_id',
        'driver_id',
        'pickup_address',
        'pickup_lat',
        'pickup_lng',
        'dropoff_address',
        'dropoff_lat',
        'dropoff_lng',
        'driver_lat_at_pickup',
        'driver_lng_at_pickup',
        'vehicle_type',
        'service_type',
        'service_title',
        'distance_km',
        'duration_mins',
        'fare_amount',
        'base_fare',
        'distance_fare',
        'tax_amount',
        'platform_fee',
        'captain_earnings',
        'promo_code',
        'discount_amount',
        'tip_amount',
        'tip_payment_mode',
        'status',
        'fsm_state',
        'start_otp',
        'payment_method',
        'payment_status',
        'cash_collected',
        'toll_charges',
        'parking_charges',
        'toll_receipt_url',
        'toll_location_note',
        'cancellation_fee_credited',
        'cancellation_reason',
        'accepted_at',
        'arrived_at',
        'started_at',
        'arrived_dropoff_at',
        'completed_at',
        'cancelled_at',
        'rider_rating',
        'rider_feedback',
        'rider_feedback_tags',
        'captain_rating',
        'captain_feedback_tags',
        'is_scheduled',
        'scheduled_at',
        'scheduled_date_label',
        'scheduled_time_slot',
        'advance_guarantee',
        'driver_dispatch_minutes_before',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pickup_lat' => 'decimal:7',
            'pickup_lng' => 'decimal:7',
            'dropoff_lat' => 'decimal:7',
            'dropoff_lng' => 'decimal:7',
            'duration_mins' => 'integer',
            'distance_km' => 'decimal:2',
            'fare_amount' => 'decimal:2',
            'base_fare' => 'decimal:2',
            'distance_fare' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tip_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'platform_fee' => 'decimal:2',
            'captain_earnings' => 'decimal:2',
            'cash_collected' => 'decimal:2',
            'driver_lat_at_pickup' => 'decimal:7',
            'driver_lng_at_pickup' => 'decimal:7',
            'accepted_at' => 'datetime',
            'arrived_at' => 'datetime',
            'started_at' => 'datetime',
            'arrived_dropoff_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'is_scheduled' => 'boolean',
            'advance_guarantee' => 'boolean',
            'driver_dispatch_minutes_before' => 'integer',
            'rider_feedback_tags' => 'array',
            'captain_feedback_tags' => 'array',
        ];
    }

    /**
     * Get the customer that booked this ride.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the driver assigned to this ride.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * In-trip chat messages.
     */
    public function chats(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TripChat::class);
    }
}

