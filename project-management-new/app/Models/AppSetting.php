<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = ['key', 'value', 'auth_id', 'company_id'];

    public function auth()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }
}
