<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'mobile_number',
        'requirement',
        'status',
        'next_follow_up_date',
        'remark',
        'location'
    ];
}
