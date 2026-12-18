<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organiser extends Model
{
    use HasFactory;

    protected $table = 'organisers';

    protected $fillable = [
        'user_id',
        'blood_bank_name',
        'name',
        'type',
        'address',
        'mobile',
        'email',
    ];


}
