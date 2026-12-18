<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorBloodStock extends Model
{
    use HasFactory;

    protected $table = 'donor_blood_stocks';

    protected $fillable = [
        'blood_group_name',
        'stock_count',
        'stock_bagbarcode',
    ];

    protected $casts = [
        'stock_bagbarcode' => 'array',
    ];

    public function stockDetails()
    {
        return $this->hasMany(DonorBloodGroupStockDetail::class, 'blood_stock_id');
    }
}
