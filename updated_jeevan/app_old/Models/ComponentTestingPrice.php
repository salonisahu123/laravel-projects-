<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComponentTestingPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'blood_bank_name',
        'name',
        'price',
        'type'
    ];

}
