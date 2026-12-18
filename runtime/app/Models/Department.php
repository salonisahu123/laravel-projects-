<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBusiness;

class Department extends Model
{
    use BelongsToBusiness;

    protected $fillable = [

        'user_id',
        'business_id',

        'name',
        'head',
        'deputy_head',

        'is_default'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function workProfiles()
    {
        return $this->hasMany(EmployeeWorkProfile::class, 'department_id');
    }
}