<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadConverted extends Model
{
    use HasFactory;

    protected $table = 'lead_converteds';

    protected $fillable = [
        'lead_id',
        'user_id',
        'auth_id',
        'status',
        'due_date',
        'lost_reason'
    ];

    // Optional Relationships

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
}