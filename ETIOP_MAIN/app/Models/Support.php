<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    use HasFactory;

    // Define the table name if it doesn't follow the default naming convention
    protected $table = 'supports';

    // Define the columns that can be mass-assigned
    protected $fillable = [
        'name',
        'phone_no',
        'email',
        'message',
        'users_id',
    ];

    // Define the relationship: Each support request belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}
