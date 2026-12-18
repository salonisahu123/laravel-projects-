<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use App\Models\Project;
use App\Models\AuditLog;


class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'user_id',
        'fcm_token',
        'name',
        'email',
        'mobile',
        'image',
        'password_hash',
        'is_active',
        'last_login_at',
        'otp',
        'otp_hash',
        'otp_expires_at',
        'locked_time',
        'failed_login_count',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $casts = [
    'otp_expires_at' => 'datetime',
    'last_login_at' => 'datetime',
];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'otp_expires_at' => 'datetime',
        ];
    }
    
    public function assignedProjects()
{
    return Project::where(function ($query) {
        $query->where('assigned_staff_ids', 'like', '%"' . $this->id . '"%')
              ->orWhere('assigned_staff_ids', 'like', '%[' . $this->id . ']%');
    })->get();
}

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

        public function company()
    {
        return $this->hasOne(Company::class, 'client_user_id');
    }
    
        public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
    
        public function projects()
    {
        return $this->hasMany(Project::class,'assigned_staff_ids');
    }
    
        public function clientProjects()
    {
        return $this->hasMany(Project::class,'client_id');
    }

        public function projectDocuments()
    {
        return $this->hasMany(Document::class);
    }

    public function readReceipts()
    {
        return $this->hasMany(MessageReadReceipt::class, 'user_id');
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants', 'user_id', 'conversation_id')
            ->withPivot('last_read_message_id', 'last_read_at')
            ->withTimestamps();
    }

     public function getJWTIdentifier()
    {
        return $this->getKey();
    }
    
    public function submittedBy()
{
    return $this->belongsTo(User::class, 'submitted_by');
}

    public function getJWTCustomClaims()
    {
        return [];
    }
}