<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
     protected $fillable = [
        'role_name','role_type','auth_id','company_id'
    ];
public function auth()
{
    return $this->belongsTo(User::class, 'auth_id');
}

public function company()
{
    return $this->belongsTo(User::class, 'company_id');
}
public function permission()
{
    return $this->hasOne(Permission::class, 'role_id', 'id');
}
}
