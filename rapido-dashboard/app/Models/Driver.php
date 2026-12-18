<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class Driver extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'city',
        'emergency_contact',
        'is_online',
        'destination_filter_address',
        'destination_filter_lat',
        'destination_filter_lng',
        'destination_filter_radius_km',
        'destination_filters_remaining_today',
        'is_duty_paused',
        'duty_paused_until',
        'duty_pause_reason',
        'pre_duty_safety_approved_at',
        'current_lat',
        'current_lng',
        'current_bearing',
        'current_speed',
        'active_vehicle_id',
        'kyc_step',
        'rejection_reason',
        'fcm_token',
        'aadhar_card',
        'driving_license',
        'vehicle_rc',
        'driver_selfie',
        'vehicle_type',
        'vehicle_model',
        'vehicle_number',
        'license_number',
        'license_document',
        'vehicle_document',
        'status',
        'verification_status',
        'avatar',
        'rating',
        'address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'decimal:2',
            'is_online' => 'boolean',
            'current_lat' => 'decimal:7',
            'current_lng' => 'decimal:7',
            'current_bearing' => 'float',
            'current_speed' => 'float',
            'kyc_step' => 'integer',
        ];
    }

    /**
     * Get JWT identifier.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Return custom key-value array for JWT payload.
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'guard' => 'driver-api',
            'driver_id' => $this->id,
            'phone' => $this->phone,
            'verification_status' => $this->verification_status,
            'is_online' => (bool) $this->is_online,
        ];
    }

    /**
     * Get rides assigned to this driver.
     */
    public function rides(): HasMany
    {
        return $this->hasMany(Ride::class);
    }

    /**
     * Resolve a safe browser URL for the driver's profile image (bypasses /storage 403).
     */
    public function profileImageUrl(bool $fallbackToSelfie = false): ?string
    {
        $path = $this->avatar ?: ($fallbackToSelfie ? $this->driver_selfie : null);

        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $type = ! empty($this->avatar) ? 'avatar' : 'selfie';
        $version = $this->updated_at ? $this->updated_at->timestamp : time();

        return route('drivers.document', [$this, $type]) . '?v=' . $version;
    }

    /**
     * Calculate Haversine distance in kilometers between two coordinates.
     */
    public static function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);

        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    /**
     * Sort drivers closest-first to a pickup coordinate, prioritizing those within radiusKm.
     */
    public static function prioritizeNearest(\Illuminate\Support\Collection $drivers, float $pickupLat, float $pickupLng, float $radiusKm = 15.0, int $limit = 10): \Illuminate\Support\Collection
    {
        $scored = $drivers->map(function ($driver) use ($pickupLat, $pickupLng) {
            $hasCoords = $driver->current_lat !== null && $driver->current_lng !== null
                && ((float) $driver->current_lat !== 0.0 || (float) $driver->current_lng !== 0.0);

            $distance = $hasCoords
                ? self::haversineKm($pickupLat, $pickupLng, (float) $driver->current_lat, (float) $driver->current_lng)
                : null;

            return ['driver' => $driver, 'distance' => $distance];
        });

        $withinRadius = $scored
            ->filter(fn ($item) => $item['distance'] !== null && $item['distance'] <= $radiusKm)
            ->sortBy('distance')
            ->pluck('driver');

        if ($withinRadius->isNotEmpty()) {
            return $withinRadius->take($limit)->values();
        }

        // Fallback: sort nearest known GPS first, then drivers without telemetry
        return $scored
            ->sortBy(fn ($item) => $item['distance'] ?? 999999.0)
            ->pluck('driver')
            ->take($limit)
            ->values();
    }

    /**
     * Get vehicles registered by this driver.
     */
    public function vehicles(): HasMany
    {
        return $this->hasMany(DriverVehicle::class);
    }

    /**
     * Get driver wallet.
     */
    public function wallet(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(DriverWallet::class);
    }

    /**
     * Get wallet transactions.
     */
    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    /**
     * Get linked bank accounts.
     */
    public function bankAccounts(): HasMany
    {
        return $this->hasMany(BankAccount::class);
    }

    /**
     * Get cashout requests.
     */
    public function cashoutRequests(): HasMany
    {
        return $this->hasMany(CashoutRequest::class);
    }

    /**
     * Get courier parcels handled by this driver.
     */
    public function parcels(): HasMany
    {
        return $this->hasMany(Parcel::class);
    }

    /**
     * Get incentive claims.
     */
    public function incentiveClaims(): HasMany
    {
        return $this->hasMany(DriverIncentiveClaim::class);
    }

    /**
     * Get support tickets.
     */
    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    /**
     * Get logged expenses.
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(DriverExpense::class);
    }

    /**
     * Get emergency SOS alerts.
     */
    public function sosAlerts(): HasMany
    {
        return $this->hasMany(SosAlert::class);
    }

    /**
     * Check if driver is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if driver documents are verified.
     */
    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }
}
