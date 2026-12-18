<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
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
        'city',
        'wallet_balance',
        'fcm_token',
        'device_type',
        'device_model',
        'app_version',
        'emergency_contact_name',
        'emergency_contact_phone',
        'terms_agreed_at',
        'scheduled_deletion_at',
        'role',
        'status',
        'avatar',
        'password',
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
            'email_verified_at' => 'datetime',
            'terms_agreed_at' => 'datetime',
            'scheduled_deletion_at' => 'datetime',
            'wallet_balance' => 'decimal:2',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'guard' => 'user-api',
            'role' => $this->role ?? 'user',
            'phone' => $this->phone,
        ];
    }

    /**
     * Generate JWT access token for this user.
     */
    public function createUserToken(): string
    {
        return auth('user-api')->fromUser($this);
    }

    /**
     * Formatted string user ID according to Flutter User App model (e.g. usr_102).
     */
    public function getFormattedIdAttribute(): string
    {
        return 'usr_' . $this->id;
    }

    /**
     * Emergency contact representation.
     */
    public function getEmergencyContactAttribute(): ?array
    {
        if (! $this->emergency_contact_phone) {
            return null;
        }

        return [
            'name' => $this->emergency_contact_name ?: 'Contact',
            'phone' => $this->emergency_contact_phone,
        ];
    }

    /**
     * Get rides booked by this user.
     */
    public function rides(): HasMany
    {
        return $this->hasMany(Ride::class);
    }

    /**
     * Get parcels booked by this user.
     */
    public function parcels(): HasMany
    {
        return $this->hasMany(Parcel::class);
    }

    /**
     * Get insurance claims filed by this user.
     */
    public function insuranceClaims(): HasMany
    {
        return $this->hasMany(InsuranceClaim::class);
    }

    /**
     * Get saved favorite addresses of this user.
     */
    public function savedAddresses(): HasMany
    {
        return $this->hasMany(UserSavedAddress::class);
    }

    /**
     * Get emergency safety contacts for this user.
     */
    public function emergencyContacts(): HasMany
    {
        return $this->hasMany(UserEmergencyContact::class);
    }

    /**
     * Get wallet transactions of this user.
     */
    public function walletTransactions(): HasMany
    {
        return $this->hasMany(UserWalletTransaction::class);
    }

    /**
     * Get in-app notifications for this user.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

    /**
     * Get support tickets created by this user.
     */
    public function supportTickets(): HasMany
    {
        return $this->hasMany(UserSupportTicket::class);
    }

    /**
     * Check if user is an administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
