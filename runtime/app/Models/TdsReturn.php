<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TdsReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'financial_year',
        'quarter',
        'receipt_number'
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
