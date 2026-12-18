<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopOther extends Model
{
    use HasFactory;

    // Define the table name if it's not the plural form of the model name
    protected $table = 'shop_others';

    // Define the fillable fields (columns that can be mass-assigned)
    protected $fillable = [
        'shop_id',
        'other_image',
    ];

    // Define the relationship to the Shop model (if necessary)
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
