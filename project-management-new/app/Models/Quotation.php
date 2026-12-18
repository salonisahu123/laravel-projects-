<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $fillable = [
        'client_name','phone','location','type',
        'quotation_value','gst_amount','total_amount',
        'quotation_file','auth_id','company_id'
    ];

    public function auth()
{
    return $this->belongsTo(User::class, 'auth_id');
}

public function company()
{
    return $this->belongsTo(User::class, 'company_id');
}
}
