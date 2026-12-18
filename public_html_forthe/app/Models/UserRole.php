<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    use HasFactory;

    protected $table = 'user_roles';

    protected $fillable = [
        'user_id',
        'role_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    // user_roles.user_id -> users.id
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // user_roles.role_id -> roles.id
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }
}