<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMember extends Model
{
    protected $fillable = ['project_id','member_id','team_id','auth_id','company_id'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function auth()
{
    return $this->belongsTo(User::class, 'auth_id');
}

public function company()
{
    return $this->belongsTo(User::class, 'company_id');
}
}
