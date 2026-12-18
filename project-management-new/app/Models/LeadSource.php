<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadSource extends Model
{
    protected $fillable = ['source_name','company_id','auth_id'];

    public function leads()
    {
        return $this->hasMany(Lead::class);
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
