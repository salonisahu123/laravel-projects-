<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'banner_name',
        'banner_doc',
        'location',
        'owner_id',
    ];

    // Owner relationship
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
