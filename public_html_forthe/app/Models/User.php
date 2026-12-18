<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'google_id',
        'login_type',
        'avatar',
        'user_slug',
        'registration_type',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // users.id -> user_roles.user_id
    public function userRoles()
    {
        return $this->hasMany(UserRole::class, 'user_id', 'id');
    }

    // Users can have multiple roles
    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles',
            'user_id',
            'role_id'
        )->withPivot('status')->withTimestamps();
    }

    // user_vendor_details.auth_id -> users.id
    public function vendorDetail()
    {
        return $this->hasOne(UserVendorDetail::class, 'auth_id', 'id');
    }

    // vendor_documents.auth_id -> users.id
    public function vendorDocument()
    {
        return $this->hasOne(VendorDocument::class, 'auth_id', 'id');
    }

    // vendor_reviews.auth_id -> users.id
    public function vendorReview()
    {
        return $this->hasOne(VendorReview::class, 'auth_id', 'id');
    }

    public function propertyRegistration()
    {
        return $this->hasOne(PropertyRegistration::class, 'auth_id', 'id');
    }

    public function assetRegistration()
    {
        return $this->hasOne(AssetRegistration::class, 'auth_id', 'id');
    }

    public function jobRecruiter()
    {
        return $this->hasOne(JobRecruiter::class, 'auth_id', 'id');
    }

    public function jobSeeker()
    {
        return $this->hasOne(JobSeeker::class, 'auth_id', 'id');
    }
}