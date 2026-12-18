<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EssTravelSetting extends Model
{
    use HasFactory;

    protected $table = 'ess_travel_settings';

    protected $fillable = [
        'business_id',
        'reimbursement_calculation',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
