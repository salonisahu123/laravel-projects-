<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'client_user_id',
        'name',
        'cin',
        'gstin',
        'address',
        'district',
        'state',
        'industry_type',
        'contact_person',
        'contact_mobile',
        'contact_email',
    ];

        public function user()
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }
}