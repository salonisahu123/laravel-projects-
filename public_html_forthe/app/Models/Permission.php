<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Http\Controllers\Admin\PermissionController;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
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

    // permissions.role_category_id -> role_categories.id
    public function roleCategory()
    {
        return $this->belongsTo(
            RoleCategory::class,
            'role_category_id',
            'id'
        );
    }

    // permissions.id -> role_permissions.permission_id
    public function rolePermissions()
    {
        return $this->hasMany(RolePermission::class, 'permission_id', 'id');
    }

    // Multiple roles can have this permission
    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'role_permissions',
            'permission_id',
            'role_id'
        )->withPivot('status')->withTimestamps();
    }
}