<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsumableIssue extends Model
{
    use HasFactory;

    protected $fillable = [
        'blood_bank_name',
        'consumable_id',
        'issue_qty',
        'issue_date',
    ];
}
