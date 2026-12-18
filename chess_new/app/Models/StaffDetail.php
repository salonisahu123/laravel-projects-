<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffDetail extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'mobile_no',
        'gender',
        'dob',
        'address',
        'city',
        'state',
        'country',
        'pincode',
        'profile_image',
        'joining_date',
        'emergency_contact_name',
        'emergency_contact_mobile',
        'status',
        'role_id',
        'mutual_condition'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
      public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
    
}