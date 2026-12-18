<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'blood_bank_name',
        'user_name',
        'expense_name',
        'amount',
        'expense_date'
    ];
}
