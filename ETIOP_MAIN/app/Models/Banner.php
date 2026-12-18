<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    // Define the table name if it's not the plural form of the model name
    // protected $table = 'banners';

    // Define the fillable properties to protect against mass-assignment vulnerabilities
    protected $fillable = [
        'banner_name',
        'banner_doc',
        'owner_id',
    ];

    /**
     * Relationship to User (Owner of the Banner).
     * Assuming each banner is owned by a user.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
