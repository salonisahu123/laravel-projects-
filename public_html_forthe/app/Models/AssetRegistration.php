<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'auth_id',
        'name',
        'email',
        'mobile',
        'company_name',
        'registration_type',
        'asset_category_id',
        'asset_subcategory_id',
        'asset_type_id',
        'state_id',
        'district_id',
        'city',
        'asset_name',
        'quantity_requirement',
        'message',
        'review_status',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function assetCategory()
    {
        return $this->belongsTo(
            AssetCategory::class,
            'asset_category_id'
        );
    }

    public function assetSubcategory()
    {
        return $this->belongsTo(
            AssetSubcategory::class,
            'asset_subcategory_id'
        );
    }

    public function assetType()
    {
        return $this->belongsTo(
            AssetType::class,
            'asset_type_id'
        );
    }

    public function state()
    {
        return $this->belongsTo(
            State::class,
            'state_id'
        );
    }

    public function district()
    {
        return $this->belongsTo(
            District::class,
            'district_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }
}