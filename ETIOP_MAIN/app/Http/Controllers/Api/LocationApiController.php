<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LocationBanner;
use App\Models\Shop;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LocationApiController extends Controller
{
    
public function getAllLocations()
{
    // Get all unique cities (locations) from shops
    $locations = Shop::select('city')
        ->distinct()
        ->orderBy('city', 'asc') // optional: alphabetical order
        ->pluck('city'); // get as simple array

    return response()->json([
        'status' => 'success',
        'data' => $locations,
        'message' => 'All unique locations retrieved successfully'
    ]);
}

public function apiShopsByLocation(Request $request)
{
    // Get optional location filter from query parameter
    $location = strtolower($request->query('location')); // convert to lowercase

    // Get banners optionally filtered by location
    $banners = LocationBanner::when($location, function ($query, $location) {
        return $query->whereRaw('LOWER(location) = ?', [$location]);
    })->orderBy('id', 'desc')->get();

    $bannerData = $banners->map(function ($banner) {
        return [
            'id' => $banner->id,
            'banner_name' => $banner->banner_name,     
            'location' => ucfirst($banner->location),
             'city' => ucfirst($banner->location),
              'district' => ucfirst($banner->location),
            'banner_url' => $banner->banner_doc ? asset($banner->banner_doc) : null,
            'created_at' => $banner->created_at->toDateTimeString(),
        ];
    });

    // Query shops filtered by city matching the location
    $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
        ->where('shop_status', 'approved')
        ->when($location, function ($query, $location) {
            $query->whereRaw('LOWER(city) = ?', [$location]);
        })
        ->whereHas('shopOwner', function ($query) {
            $query->where(function ($q) {
                $q->where('created_at', '>=', \Carbon\Carbon::now()->subMonth());
            })->orWhere(function ($q) {
                $q->where('created_at', '<', \Carbon\Carbon::now()->subMonth())
                  ->where('payment_status', 'active');
            });
        })
        ->orderByRaw("
            CASE 
                WHEN priority = 1 THEN 1
                WHEN priority = 0 THEN 3
                ELSE 2
            END ASC
        ")
        ->orderByRaw("
            CASE WHEN priority > 1 THEN priority ELSE 0 END ASC
        ")
        ->get();

    $shopData = $shops->map(function ($shop) {
        return [
            'id' => $shop->id,
            'shop_owner_id' => $shop->shop_owner_id,
            'owner_id' => $shop->owner_id,
            'category_id' => $shop->category_id,
            'subcategory_id' => $shop->subcategory_id,
            'shop_name' => $shop->shop_name,
            'shop_no' => $shop->shop_no,
            'area' => $shop->area,
            'city' => $shop->city,
            'state' => $shop->state,
            'district' => $shop->district,
            'country' => $shop->country,
            'zipcode' => $shop->zipcode,
            'shop_image' => $shop->shop_image,
            'shop_status' => $shop->shop_status,
            'priority' => $shop->priority,
            'description' => strip_tags($shop->description),
            'services' => strip_tags($shop->services),
            'shop_owner' => $shop->shopOwner,
            'category' => $shop->category,
            'subcategory' => $shop->subcategory,
            'created_at' => $shop->created_at,
            'updated_at' => $shop->updated_at,
        ];
    });

    return response()->json([
        'status' => 'success',
        'banners' => $bannerData,
        'shops' => $shopData,
        'message' => 'Banners and shops retrieved successfully'
    ]);
}


}
