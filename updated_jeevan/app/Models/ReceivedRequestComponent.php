<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceivedRequestComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'received_request_id',
        'component',
        'blood_group',
        'quantity',
    ];
}
