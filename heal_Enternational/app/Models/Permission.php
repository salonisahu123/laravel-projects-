<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'user_id',
        'role_id',
        'module_name',
        'permissions',
    ];

    protected $casts = [
        'permissions' => 'array',
    ];
}