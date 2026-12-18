<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadFollow extends Model
{
    protected $fillable = ['lead_id','lead_owner_id','auth_id','description','scheduled_at'];

    protected $casts = [
    'scheduled_at' => 'datetime',
   ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function auth()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

        public function leadowner()
    {
        return $this->belongsTo(User::class, 'lead_owner_id');
    }
}
