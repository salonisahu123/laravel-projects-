<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsumablesStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'invoice_no',
        'invoice_date',
        'quantity',
        'batch_number',
        'expiry',
        'manufacturer',
        'purchased_from',
        'threshold',
        'balance',
        'blood_bank_name',
    ];
}
