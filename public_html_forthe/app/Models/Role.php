<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'role_category_id',
        'name',
        'slug',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    // roles.role_category_id -> role_categories.id
    public function roleCategory()
    {
        return $this->belongsTo(
            RoleCategory::class,
            'role_category_id',
            'id'
        );
    }

    // roles.id -> user_roles.role_id
    public function userRoles()
    {
        return $this->hasMany(UserRole::class, 'role_id', 'id');
    }

    // Multiple users can have this role
    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_roles',
            'role_id',
            'user_id'
        )->withPivot('status')->withTimestamps();
    }

    // roles.id -> role_permissions.role_id
    public function rolePermissions()
    {
        return $this->hasMany(RolePermission::class, 'role_id', 'id');
    }

    // One role can have multiple permissions
    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'role_permissions',
            'role_id',
            'permission_id'
        )->withPivot('status')->withTimestamps();
    }
    
}