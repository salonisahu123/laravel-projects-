<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TdsChallan extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'financial_year',
        'month',
        'bsr_code',
        'deposit_date',
        'challan_serial'
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
