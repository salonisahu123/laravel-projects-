<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'auth_id',

        'asset_category_id',
        'asset_subcategory_id',
        'asset_type_id',
        'asset_seller_id',

        'asset_title',
        'brand',
        'model',
        'year_purchased',
        'asset_level',
        'condition',

        'quantity',
        'quantity_available',

        'price',
        'price_tag',
        'sale_unit_type',

        'state_id',
        'district_id',
        'state',
        'city',
        'pincode',

        'under_amc',
        'warranty_available',
        'is_document_verified',
        'is_inspection_verified',

        'image',
        'description',
        'status',
        'asset_listing_type_id',
    ];

    protected $casts = [
        'status' => 'integer',
        'under_amc' => 'boolean',
        'warranty_available' => 'boolean',
        'year_purchased' => 'integer',
        'quantity' => 'integer',
        'is_document_verified' => 'boolean',
        'is_inspection_verified' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'auth_id',
            'id'
        );
    }

    public function category()
    {
        return $this->belongsTo(
            AssetCategory::class,
            'asset_category_id',
            'id'
        );
    }

    public function subcategory()
    {
        return $this->belongsTo(
            AssetSubcategory::class,
            'asset_subcategory_id',
            'id'
        );
    }

    public function assetType()
    {
        return $this->belongsTo(
            AssetType::class,
            'asset_type_id',
            'id'
        );
    }

    public function seller()
    {
        return $this->belongsTo(
            AssetSeller::class,
            'asset_seller_id',
            'id'
        );
    }

    public function stateRelation()
    {
        return $this->belongsTo(
            State::class,
            'state_id',
            'id'
        );
    }

    public function district()
    {
        return $this->belongsTo(
            District::class,
            'district_id',
            'id'
        );
    }

    public function labels()
    {
        return $this->morphToMany(
            Label::class,
            'labelable'
        )->withTimestamps();
    }

    public function detail()
    {
        return $this->hasOne(
            AssetListingDetail::class,
            'asset_listing_id',
            'id'
        );
    }
    
        public function enquiries()
    {
        return $this->hasMany(
            AssetEnquiry::class,
            'asset_listing_id'
        );
    }
    
        public function listingType()
    {
        return $this->belongsTo(
            AssetListingType::class,
            'asset_listing_type_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Presentational Accessors
    |--------------------------------------------------------------------------
    */

    public function getDisplayImageAttribute(): ?string
    {
        return !empty($this->image) ? asset(ltrim($this->image, '/')) : null;
    }

    public function getScoreNumberAttribute(): ?string
    {
        $label = $this->labels->first();
        if (!$label) return null;
        $parts = preg_split('/\s+/', trim($label->name), 2);
        return $parts[0] ?? null;
    }

    public function getScoreStatusAttribute(): ?string
    {
        $label = $this->labels->first();
        if (!$label) return null;
        $parts = preg_split('/\s+/', trim($label->name), 2);
        return $parts[1] ?? null;
    }

    public function getFormattedLocationAttribute(): string
    {
        $districtName = $this->district?->name;
        $stateName = $this->stateRelation?->name ?? $this->state;

        return collect([
            $this->city,
            $districtName,
            $stateName,
        ])->filter()->unique()->implode(' · ');
    }

    public function getSpecificationTextAttribute(): string
    {
        return collect([
            $this->brand,
            $this->model,
            $this->asset_level,
            $this->year_purchased,
        ])->filter()->implode(' · ');
    }

    public function getQuantityTextAttribute(): ?string
    {
        return $this->quantity_available ?: $this->quantity;
    }

    public function getIsInspectionAvailableAttribute(): bool
    {
        $inspection = strtolower(trim($this->detail?->inspection_allowed ?? ''));
        return !empty($inspection) && !in_array($inspection, ['no', 'none', 'not available'], true);
    }

    public function getIsTransportAvailableAttribute(): bool
    {
        $transport = strtolower(trim($this->detail?->transport_support ?? ''));
        return !empty($transport) && !in_array($transport, ['no', 'none', 'not available'], true);
    }

    public function getPriceMainTextAttribute(): string
    {
        $rawPriceStr = trim((string) $this->price);

        $priceRangesMap = [
            'under_2'             => '< ₹2 L',
            '2_10'                => '₹2-10 L',
            '10_25'               => '₹10-25 L',
            '25_plus'             => '₹25 L +',
            'on_request'          => 'On request',
            '< ₹2 L'              => '< ₹2 L',
            '₹2-10 L'             => '₹2-10 L',
            '₹10-25 L'            => '₹10-25 L',
            '₹25 L +'             => '₹25 L +',
            'Under ₹2 Lakh'       => '< ₹2 L',
            '₹2 Lakh - ₹10 Lakh'  => '₹2-10 L',
            '₹10 Lakh - ₹25 Lakh' => '₹10-25 L',
            'Above ₹25 Lakh'      => '₹25 L +',
            'On Request'          => 'On request',
        ];

        if (isset($priceRangesMap[$rawPriceStr])) {
            return $priceRangesMap[$rawPriceStr];
        } elseif ($rawPriceStr !== '' && is_numeric(preg_replace('/[^0-9.]/', '', $rawPriceStr)) && (float) preg_replace('/[^0-9.]/', '', $rawPriceStr) > 0) {
            return '₹' . number_format((float) preg_replace('/[^0-9.]/', '', $rawPriceStr), 0, '.', ',');
        } elseif ($rawPriceStr !== '') {
            return ucfirst($rawPriceStr);
        }

        return 'On request';
    }

    public function getSubPriceTextAttribute(): string
    {
        $subDetails = [];
        if (!empty($this->sale_unit_type)) {
            $subDetails[] = strtolower($this->sale_unit_type);
        }
        if (!empty($this->price_tag)) {
            $subDetails[] = strtolower($this->price_tag);
        }
        return implode(' · ', $subDetails);
    }

    public function getFallbackIconAttribute(): string
    {
        $cat = strtolower($this->category?->name ?? '');

        if (str_contains($cat, 'furniture')) return 'fa-solid fa-bed';
        if (str_contains($cat, 'kitchen')) return 'fa-solid fa-kitchen-set';
        if (str_contains($cat, 'laundry')) return 'fa-solid fa-shirt';
        if (str_contains($cat, 'wellness')) return 'fa-solid fa-spa';
        if (str_contains($cat, 'vehicle')) return 'fa-solid fa-truck';
        if (str_contains($cat, 'security')) return 'fa-solid fa-shield-halved';
        if (str_contains($cat, 'tech')) return 'fa-solid fa-laptop';

        return 'fa-solid fa-box-open';
    }

    public function getSaleLabelAttribute(): string
    {
        return $this->listingType?->name ?: 'Asset Opportunity';
    }
}