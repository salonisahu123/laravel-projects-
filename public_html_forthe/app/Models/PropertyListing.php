<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'auth_id',
        'property_category_id',
        'property_theme_id',
        'property_consultant_id',

        'property_title',
        'listing_type',

        'state_id',
        'district_id',
        'city',
        'pincode',
        'price',

        'description',
        'image',

        'is_document_verified',
        'is_owner_verified',
        'is_insight_verified',

        'is_nda_required',
        'access_type',
        'access_note',
        'status',
        
        'listing_role',
        'keys_or_land_area',
        'indicative_deal_band',
        'confidentiality_level',
        'public_teaser',
        'contact_name',
        'company_name',
        'mobile',
        'whatsapp',
        'email',
        'owner_involved',
        'broker_involved',
        'documents_available',
        'financials_available',
        'public_preview_allowed',
        'advisor_support_required',
        'listing_notes',
        'deal_model',
        'allow_direct_contact',
    ];

    protected $casts = [
    'price' => 'decimal:2',

    'is_document_verified' => 'boolean',
    'is_owner_verified' => 'boolean',
    'is_insight_verified' => 'boolean',
    'is_nda_required' => 'boolean',
    'broker_involved' => 'boolean',
    'public_preview_allowed' => 'boolean',
    'allow_direct_contact' => 'boolean',
    'status' => 'integer',
   ];

    /**
     * Property owner or creator.
     */
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'auth_id',
            'id'
        );
    }

    /**
     * Property category.
     */
    public function category()
    {
        return $this->belongsTo(
            PropertyCategory::class,
            'property_category_id',
            'id'
        );
    }

    /**
     * Property theme.
     */
    public function theme()
    {
        return $this->belongsTo(
            PropertyTheme::class,
            'property_theme_id',
            'id'
        );
    }

    /**
     * Assigned property consultant.
     */
    public function consultant()
    {
        return $this->belongsTo(
            PropertyConsultant::class,
            'property_consultant_id',
            'id'
        );
    }

    /**
     * Property state.
     */
    public function stateRelation()
    {
        return $this->belongsTo(
            State::class,
            'state_id',
            'id'
        );
    }

    /**
     * Property district.
     */
    public function district()
    {
        return $this->belongsTo(
            District::class,
            'district_id',
            'id'
        );
    }

    /**
     * Dynamic property features.
     */
    public function features()
    {
        return $this->hasMany(
            PropertyFeature::class,
            'property_listing_id',
            'id'
        )->orderBy('sort_order');
    }

    /**
     * Property documents.
     */
    public function documents()
    {
        return $this->hasMany(
            PropertyDocument::class,
            'property_listing_id',
            'id'
        )->orderBy('sort_order');
    }

    /**
     * Property enquiries.
     */
    public function enquiries()
    {
        return $this->hasMany(
            PropertyEnquiry::class,
            'property_listing_id',
            'id'
        )->latest();
    }


      public function state()
    {
        return $this->belongsTo(
            State::class,
            'state_id',
            'id'
        );
    }

    /**
     * Selected district.
     */


    /**
     * Property labels.
     */
    public function labels()
    {
        return $this->morphToMany(
            Label::class,
            'labelable'
        )->withTimestamps();
    }
    
        public function accessRequests()
    {
        return $this->hasMany(
            PropertyAccessRequest::class,
            'property_listing_id'
        );
    }
}