<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'name','auth_id'
    ];
public function permission()
{
    return $this->hasOne(Permission::class, 'role_id');
}
}