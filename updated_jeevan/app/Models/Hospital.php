<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;
protected $fillable = [
    'blood_bank_name',
    'user_id',
    'name',
    'mobile',
    'address',
];

}
