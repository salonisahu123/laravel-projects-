<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',
        'stage_number',
        'stage_name',
        'description',
        'who_acts',
        'triggers',

    ];

    /**
     * If stage belongs to a user (optional)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}