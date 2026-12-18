<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OpportunityNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_converted_id',
        'auth_id',
        'company_id',
        'note',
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
