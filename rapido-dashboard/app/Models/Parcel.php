<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Parcel extends Model
{
    use HasFactory;

    protected $fillable = [
        'consignment_code',
        'user_id',
        'driver_id',
        'sender_name',
        'sender_phone',
        'receiver_name',
        'receiver_phone',
        'package_category',
        'vehicle_type',
        'weight_kg',
        'weight_label',
        'pickup_address',
        'dropoff_address',
        'pickup_lat',
        'pickup_lng',
        'dropoff_lat',
        'dropoff_lng',
        'package_notes',
        'insurance_opted',
        'price_quote',
        'payment_mode',
        'payment_status',
        'pickup_otp',
        'delivery_otp',
        'status',
        'share_token',
        'cancellation_reason',
        'cancelled_at',
        'courier_rating',
        'courier_feedback',
        'pod_slip_url',
        'picked_up_at',
        'delivered_at',
    ];

    protected $casts = [
        'weight_kg' => 'decimal:2',
        'price_quote' => 'decimal:2',
        'insurance_opted' => 'boolean',
        'pickup_lat' => 'float',
        'pickup_lng' => 'float',
        'dropoff_lat' => 'float',
        'dropoff_lng' => 'float',
        'picked_up_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'courier_rating' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function insuranceClaims(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(InsuranceClaim::class);
    }
}
