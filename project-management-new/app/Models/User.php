<?php

namespace App\Models;

// use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        // Basic Info
        'name',
        'email',
        'password',
        'password_word',

        // User Type
        'is_admin',

        // Company Info
        'company_code',
        'employee_code',
        'website',
        'industry',

        // Owner Info
        'owner_fname',
        'owner_mname',
        'owner_lname',

        // Other Details
        'image',
        'mobile_no',
        'gender',
        'address',
        'joining_date',

        // Relations
        'role_id',
        'company_id',

        // Single Device Active Session Tracking
        'session_id',
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // 'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Role relation

        public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function tickets()
{
    return $this->hasMany(Ticket::class, 'staff_id');
}

    // Company (self relation)
    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }

    // Users created by this user
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    // Users under this user
    public function employees()
    {
        return $this->hasMany(User::class, 'company_id');
    }

   public function department()
{
    return $this->belongsTo(Department::class, 'department_id');
}

public function tasks()
{
    return $this->hasMany(Task::class, 'auth_id');
}

public function assignedTasks()
{
    return $this->hasMany(Task::class, 'assign_to');
}

public function leads()
{
    return $this->hasMany(Lead::class, 'auth_id');
}

public function projects()
{
    return $this->hasMany(Project::class, 'auth_id');
}

public function clientDocuments()
{
    return $this->hasMany(\App\Models\ClientDocument::class, 'client_id');
}
}