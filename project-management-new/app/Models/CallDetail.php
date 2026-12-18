<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CallDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject',
        'description',
        'date',
        'time',
        'lead_converted_id',
        'auth_id',
        'company_id'
    ];

    public function leadConverted()
    {
        return $this->belongsTo(LeadConverted::class);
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