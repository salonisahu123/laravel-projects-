<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleCategory extends Model
{
    use HasFactory;

    protected $table = 'role_categories';

    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    // role_categories.id -> roles.role_category_id
    public function roles()
    {
        return $this->hasMany(Role::class, 'role_category_id', 'id');
    }
}