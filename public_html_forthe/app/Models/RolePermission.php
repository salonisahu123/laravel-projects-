<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    use HasFactory;

    protected $table = 'role_permissions';

    protected $fillable = [
        'role_id',
        'permission_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    // role_permissions.role_id -> roles.id
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    // role_permissions.permission_id -> permissions.id
    public function permission()
    {
        return $this->belongsTo(Permission::class, 'permission_id', 'id');
    }
}