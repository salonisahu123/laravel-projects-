<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_owner_id',
        'owner_id',
        'shop_name',
        'expiry_date',
        'payment_status',
        'payment_id',
        'is_free_entry',
        'shop_no',
        'category_id',
        'subcategory_id',
        'category_type',
        'area',
        'city',
        'state',
        'district',
        'country',
        'zipcode',
        'shop_image',
        'shop_status',
        'description',
        'services',
        'email',
        'website_link',
        'google_map_link',
        'latitude',
        'longitude',
        'mobile_no',
        'proposer_mobile_no',
        'department_name',
        'office_name',
        'officer_name',
        'priority',
        'catlog_0',
        'catlog_1',
        'catlog_2',
        'catlog_3',
        'catlog_4'
    ];

    protected $appends = ['shop_image_url'];

    protected $casts = [
        'days'          => 'array',
        'is_free_entry' => 'boolean',
        'latitude'      => 'float',
        'longitude'     => 'float',
    ];

    /*
    |--------------------------------------------------------------------------
    | Accessor: Shop Image URL
    |--------------------------------------------------------------------------
    */
    public function getShopImageUrlAttribute()
    {
        if (!empty($this->shop_image)) {
            return asset($this->shop_image);
        }

        return asset('uploads/shops/default.png');
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function shopOwner()
    {
        return $this->belongsTo(User::class, 'shop_owner_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }
    
    public function visits()
{
    return $this->hasMany(ShopVisit::class, 'shop_id');
}

}
