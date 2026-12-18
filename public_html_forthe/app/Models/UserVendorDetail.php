<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserVendorDetail extends Model
{
    use HasFactory;

    protected $table = 'user_vendor_details';

    protected $fillable = [
        'auth_id',
        'category_id',
        'company_name',
        'contact_person',
        'country_code',
        'mobile_number',
        'state_id',
        'district_id',
        'city',
        'service_geography_id',
        'hospitality_experience_id',
        'hotel_category_id',
        'project_size_id',
        'luxury_level_id',
        'profile_completed',
        'status',
    ];

    protected $casts = [
        'profile_completed' => 'boolean',
        'status' => 'boolean',
    ];

    // user_vendor_details.auth_id -> users.id
    public function user()
    {
        return $this->belongsTo(User::class, 'auth_id', 'id');
    }

    // user_vendor_details.category_id -> vendor_categories.id
    public function category()
    {
        return $this->belongsTo(VendorCategory::class, 'category_id', 'id');
    }

    // user_vendor_details.state_id -> states.id
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }

    // user_vendor_details.district_id -> districts.id
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }

    // user_vendor_details.service_geography_id -> service_geographies.id
    public function serviceGeography()
    {
        return $this->belongsTo(ServiceGeography::class, 'service_geography_id', 'id');
    }

    // user_vendor_details.hospitality_experience_id -> hospitality_experiences.id
    public function hospitalityExperience()
    {
        return $this->belongsTo(
            HospitalityExperience::class,
            'hospitality_experience_id',
            'id'
        );
    }

    // user_vendor_details.hotel_category_id -> hotel_categories.id
    public function hotelCategory()
    {
        return $this->belongsTo(HotelCategory::class, 'hotel_category_id', 'id');
    }

    // user_vendor_details.project_size_id -> project_sizes.id
    public function projectSize()
    {
        return $this->belongsTo(ProjectSize::class, 'project_size_id', 'id');
    }

    // user_vendor_details.luxury_level_id -> luxury_levels.id
    public function luxuryLevel()
    {
        return $this->belongsTo(LuxuryLevel::class, 'luxury_level_id', 'id');
    }

    // vendor_documents.vendor_id -> user_vendor_details.id
    public function vendorDocument()
    {
        return $this->hasOne(VendorDocument::class, 'vendor_id', 'id');
    }

    // vendor_reviews.vendor_id -> user_vendor_details.id
    public function vendorReview()
    {
        return $this->hasOne(VendorReview::class, 'vendor_id', 'id');
    }
}