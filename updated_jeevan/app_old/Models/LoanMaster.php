<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanMaster extends Model
{
    use HasFactory;

    protected $fillable = [
        'blood_bank_name',
        'user_id',
        'loan_bank_name',
        'loan_type',
        'address',
        'contact_name',
        'contact_number',
        'license_no',
        'license_validity',
        'sbtc_certified',
    ];
}
