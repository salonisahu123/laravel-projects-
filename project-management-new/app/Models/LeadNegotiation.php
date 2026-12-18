<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadNegotiation extends Model
{
    protected $fillable = [
        'lead_id','opportunity_id','user_id',
        'auth_id','company_id','lead_negotiation_file','note'
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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
