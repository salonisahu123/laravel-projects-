<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'auth_id',
        'company_id',
        'team_name',
    ];

    public function auth()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }

    public function members()
    {
        return $this->hasMany(TeamMember::class, 'team_id');
    }

    public function employees()
    {
        return $this->belongsToMany(
            User::class,
            'team_members',
            'team_id',
            'employee_id'
        );
    }
}