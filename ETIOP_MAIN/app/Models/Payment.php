<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    // Define the table name if it doesn't follow the default naming convention
    protected $table = 'payments';

    // Define the columns that can be mass-assigned
    protected $fillable = [
        'user_id',
        'duration_type',
        'amount',
        'order_id',
        'trasaction_id',
        'payment_date',
        'status',
    ];

    // Define the relationship: Each support request belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}
