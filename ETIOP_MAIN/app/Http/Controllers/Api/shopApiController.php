<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\Notification;
use App\Models\AppSetting;
use App\Models\PaymentDetail;
use Illuminate\Support\Facades\Validator;

class shopApiController extends Controller
{
    public function store(Request $request)
    {
        // 🔹 1. Validation
        $validator = Validator::make($request->all(), [
            'shop_owner_id'   => 'required|exists:users,id',
            'shop_name'       => 'nullable|string|max:255',
            'shop_no'         => 'nullable|string|max:255',
            'area'            => 'nullable|string|max:255',
            'city'            => 'required|string|max:255',
            'state'           => 'nullable|string|max:255',
            'district'        => 'nullable|string|max:255',
            'country'         => 'nullable|string|max:255',
            'zipcode'         => 'required|string|max:10',
            'shop_image'      => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'description'     => 'nullable|string',
            'services'        => 'nullable|string',
            'category_id'     => 'required|integer|exists:categories,id',
            'subcategory_id'  => 'required|integer|exists:subcategories,id',
            'category_type'   => 'nullable|string|in:private,public,government,Private,Public,Government',
            'website_link'    => 'nullable|string|max:255',
            'email'           => 'required|email|max:255',
            'mobile_no'       => 'required|string|max:15',
            'google_map_link' => 'nullable|string|max:255',

            // Coordinates
            'latitude'        => 'nullable|numeric|between:-90,90',
            'longitude'       => 'nullable|numeric|between:-180,180',

            // Specialized fields
            'department_name' => 'nullable|string|max:255',
            'office_name'     => 'nullable|string|max:255',
            'officer_name'    => 'nullable|string|max:255',

            // Payment transaction
            'payment_id'      => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $validatedData = $validator->validated();
        $categoryType = strtolower($validatedData['category_type'] ?? 'private');
        $userId = $validatedData['shop_owner_id'];

        // Enforce required specialized fields if category_type is government
        if ($categoryType === 'government') {
            if (empty($validatedData['office_name']) || empty($validatedData['department_name'])) {
                return response()->json([
                    'status' => false,
                    'message' => 'Office name and department name are required for Government listings.'
                ], 422);
            }
        }

        // 🔹 2. Independent Server-Side Pricing & Eligibility Verification
        $appConfig = AppSetting::getAppConfig();
        $pricingRules = $appConfig['shop_pricing_rules'];
        $rule = $pricingRules[$categoryType] ?? [
            'is_free' => false,
            'fee' => 999,
            'subscription_required' => true,
        ];

        $isFreeEntry = false;
        $paymentStatus = 'unpaid';
        $verifiedPaymentId = null;

        // Check A: Rule is configured as Free
        if (!empty($rule['is_free']) || (int) $rule['fee'] === 0) {
            $isFreeEntry = true;
            $paymentStatus = 'free';
        }
        // Check B: Free Trial Eligibility
        else {
            $existingShopsCount = Shop::where('shop_owner_id', $userId)
                ->where('shop_status', '!=', 'rejected')
                ->count();
            $maxFreeQuota = (int) $appConfig['max_free_shops_per_user'];

            if ($appConfig['free_trial_enabled'] && $existingShopsCount < $maxFreeQuota) {
                $isFreeEntry = true;
                $paymentStatus = 'free';
            }
        }

        // 🔹 3. Enforce Payment Verification if NOT Free
        if (!$isFreeEntry) {
            $submittedPaymentId = trim($request->input('payment_id', ''));

            if (empty($submittedPaymentId)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Payment is required for this registration. Please provide a verified payment_id.',
                    'required_fee' => (int) $rule['fee']
                ], 402); // 402 Payment Required
            }

            // Anti-Replay Check: Ensure this payment_id has not already been used for another shop
            $alreadyUsed = Shop::where('payment_id', $submittedPaymentId)->exists();
            if ($alreadyUsed) {
                return response()->json([
                    'status' => false,
                    'message' => 'This payment ID has already been redeemed for an existing shop.'
                ], 422);
            }

            $verifiedPaymentId = $submittedPaymentId;
            $paymentStatus = 'paid';
        }

        // ✅ Auto priority per category
        $maxPriority = Shop::where('category_id', $validatedData['category_id'])->max('priority');
        $nextPriority = $maxPriority ? $maxPriority + 1 : 1;

        // 🔹 Upload images
        $uploadedFiles = $this->handleUploads($request);

        // 🔹 Prepare data
        $shopData = [
            'shop_owner_id'    => $validatedData['shop_owner_id'],
            'owner_id'         => $validatedData['shop_owner_id'],
            'shop_name'        => $validatedData['shop_name'] ?? null,
            'shop_no'          => $validatedData['shop_no'] ?? null,
            'area'             => $validatedData['area'] ?? null,
            'city'             => $validatedData['city'],
            'state'            => $validatedData['state'] ?? null,
            'district'         => $validatedData['district'] ?? null,
            'country'          => $validatedData['country'] ?? 'India',
            'zipcode'          => $validatedData['zipcode'],
            'shop_image'       => $uploadedFiles['shop_image'] ?? null,
            'catlog_0'         => $uploadedFiles['catlog_0'] ?? null,
            'catlog_1'         => $uploadedFiles['catlog_1'] ?? null,
            'catlog_2'         => $uploadedFiles['catlog_2'] ?? null,
            'catlog_3'         => $uploadedFiles['catlog_3'] ?? null,
            'catlog_4'         => $uploadedFiles['catlog_4'] ?? null,
            'description'      => $validatedData['description'] ?? null,
            'services'         => $validatedData['services'] ?? null,
            'category_id'      => $validatedData['category_id'],
            'subcategory_id'   => $validatedData['subcategory_id'],
            'category_type'    => $categoryType,
            'department_name'  => $validatedData['department_name'] ?? null,
            'office_name'      => $validatedData['office_name'] ?? null,
            'officer_name'     => $validatedData['officer_name'] ?? null,
            'latitude'         => $validatedData['latitude'] ?? null,
            'longitude'        => $validatedData['longitude'] ?? null,
            'is_free_entry'    => $isFreeEntry,
            'payment_status'   => $paymentStatus,
            'payment_id'       => $verifiedPaymentId,
            'shop_status'      => 'pending',
            'email'            => $validatedData['email'],
            'website_link'     => $validatedData['website_link'] ?? null,
            'mobile_no'        => $validatedData['mobile_no'],
            'google_map_link'  => $validatedData['google_map_link'] ?? null,
            'priority'         => $nextPriority,
        ];

        $shop = Shop::create($shopData);

        Notification::create([
            'user_id' => $shop->shop_owner_id,
            'title'   => 'Shop Approval Pending',
            'message' => 'Your listing has been submitted and will be live after admin approval.',
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Shop created successfully',
            'data'    => [
                'id'              => $shop->id,
                'shop_owner_id'   => $shop->shop_owner_id,
                'owner_id'        => $shop->owner_id,
                'shop_name'       => $shop->shop_name,
                'shop_no'         => $shop->shop_no,
                'area'            => $shop->area,
                'city'            => $shop->city,
                'state'           => $shop->state,
                'district'        => $shop->district,
                'country'         => $shop->country,
                'zipcode'         => $shop->zipcode,
                'category_id'     => $shop->category_id,
                'subcategory_id'  => $shop->subcategory_id,
                'category_type'   => $shop->category_type,
                'is_free_entry'   => (bool) $shop->is_free_entry,
                'payment_status'  => $shop->payment_status,
                'payment_id'      => $shop->payment_id,
                'shop_status'     => $shop->shop_status,
                'latitude'        => $shop->latitude,
                'longitude'       => $shop->longitude,
                'department_name' => $shop->department_name,
                'office_name'     => $shop->office_name,
                'officer_name'    => $shop->officer_name,
                'shop_image'      => $shop->shop_image ? asset($shop->shop_image) : null,
                'catlog_0'        => $shop->catlog_0 ? asset($shop->catlog_0) : null,
                'catlog_1'        => $shop->catlog_1 ? asset($shop->catlog_1) : null,
                'catlog_2'        => $shop->catlog_2 ? asset($shop->catlog_2) : null,
                'catlog_3'        => $shop->catlog_3 ? asset($shop->catlog_3) : null,
                'catlog_4'        => $shop->catlog_4 ? asset($shop->catlog_4) : null,
                'description'     => $shop->description,
                'services'        => $shop->services,
                'email'           => $shop->email,
                'website_link'    => $shop->website_link,
                'mobile_no'       => $shop->mobile_no,
                'google_map_link' => $shop->google_map_link,
                'priority'        => $shop->priority,
                'created_at'      => $shop->created_at,
                'updated_at'      => $shop->updated_at,
            ]
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $shop = Shop::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'shop_owner_id'   => 'required|exists:users,id',
            'shop_name'       => 'nullable|string|max:255',
            'shop_no'         => 'nullable|string|max:255',
            'area'            => 'nullable|string|max:255',
            'city'            => 'required|string|max:255',
            'state'           => 'nullable|string|max:255',
            'district'        => 'nullable|string|max:255',
            'country'         => 'nullable|string|max:255',
            'zipcode'         => 'required|string|max:10',
            'shop_image'      => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'description'     => 'nullable|string',
            'services'        => 'nullable|string',
            'category_id'     => 'required|integer|exists:categories,id',
            'subcategory_id'  => 'required|integer|exists:subcategories,id',
            'category_type'   => 'nullable|string|in:private,public,government,Private,Public,Government',
            'website_link'    => 'nullable|string|max:255',
            'email'           => 'required|email|max:255',
            'mobile_no'       => 'required|string|max:15',
            'google_map_link' => 'nullable|string|max:255',
            'latitude'        => 'nullable|numeric|between:-90,90',
            'longitude'       => 'nullable|numeric|between:-180,180',
            'department_name' => 'nullable|string|max:255',
            'office_name'     => 'nullable|string|max:255',
            'officer_name'    => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $validatedData = $validator->validated();
        $uploadedFiles = $this->handleUploads($request);

        $shopData = [
            'shop_owner_id'   => $validatedData['shop_owner_id'],
            'owner_id'        => $validatedData['shop_owner_id'],
            'shop_name'       => $validatedData['shop_name'] ?? null,
            'shop_no'         => $validatedData['shop_no'] ?? null,
            'area'            => $validatedData['area'] ?? null,
            'city'            => $validatedData['city'],
            'state'           => $validatedData['state'] ?? null,
            'district'        => $validatedData['district'] ?? null,
            'country'         => $validatedData['country'] ?? 'India',
            'zipcode'         => $validatedData['zipcode'],
            'description'     => $validatedData['description'] ?? null,
            'services'        => $validatedData['services'] ?? null,
            'category_id'     => $validatedData['category_id'],
            'subcategory_id'  => $validatedData['subcategory_id'],
            'category_type'   => strtolower($validatedData['category_type'] ?? $shop->category_type ?? 'private'),
            'department_name' => $validatedData['department_name'] ?? $shop->department_name,
            'office_name'     => $validatedData['office_name'] ?? $shop->office_name,
            'officer_name'    => $validatedData['officer_name'] ?? $shop->officer_name,
            'latitude'        => $validatedData['latitude'] ?? $shop->latitude,
            'longitude'       => $validatedData['longitude'] ?? $shop->longitude,
            'email'           => $validatedData['email'],
            'website_link'    => $validatedData['website_link'] ?? null,
            'mobile_no'       => $validatedData['mobile_no'],
            'google_map_link' => $validatedData['google_map_link'] ?? null,
        ];

        // Update images only if uploaded
        foreach (['shop_image', 'catlog_0', 'catlog_1', 'catlog_2', 'catlog_3', 'catlog_4'] as $file) {
            if (isset($uploadedFiles[$file])) {
                $shopData[$file] = $uploadedFiles[$file];
            }
        }

        $shop->update($shopData);

        return response()->json([
            'status'  => true,
            'message' => 'Shop updated successfully',
            'data'    => [
                'id'              => $shop->id,
                'shop_owner_id'   => $shop->shop_owner_id,
                'owner_id'        => $shop->owner_id,
                'shop_name'       => $shop->shop_name,
                'shop_no'         => $shop->shop_no,
                'area'            => $shop->area,
                'city'            => $shop->city,
                'state'           => $shop->state,
                'district'        => $shop->district,
                'country'         => $shop->country,
                'zipcode'         => $shop->zipcode,
                'category_id'     => $shop->category_id,
                'subcategory_id'  => $shop->subcategory_id,
                'category_type'   => $shop->category_type,
                'is_free_entry'   => (bool) $shop->is_free_entry,
                'payment_status'  => $shop->payment_status,
                'payment_id'      => $shop->payment_id,
                'shop_status'     => $shop->shop_status,
                'latitude'        => $shop->latitude,
                'longitude'       => $shop->longitude,
                'department_name' => $shop->department_name,
                'office_name'     => $shop->office_name,
                'officer_name'    => $shop->officer_name,
                'shop_image'      => $shop->shop_image ? asset($shop->shop_image) : null,
                'catlog_0'        => $shop->catlog_0 ? asset($shop->catlog_0) : null,
                'catlog_1'        => $shop->catlog_1 ? asset($shop->catlog_1) : null,
                'catlog_2'        => $shop->catlog_2 ? asset($shop->catlog_2) : null,
                'catlog_3'        => $shop->catlog_3 ? asset($shop->catlog_3) : null,
                'catlog_4'        => $shop->catlog_4 ? asset($shop->catlog_4) : null,
                'description'     => $shop->description,
                'services'        => $shop->services,
                'email'           => $shop->email,
                'website_link'    => $shop->website_link,
                'mobile_no'       => $shop->mobile_no,
                'google_map_link' => $shop->google_map_link,
                'created_at'      => $shop->created_at,
                'updated_at'      => $shop->updated_at,
            ]
        ], 200);
    }


    // ✅ Upload helper
    private function handleUploads(Request $request)
    {
        $uploadedFiles = [];
        $files = ['shop_image', 'catlog_0', 'catlog_1', 'catlog_2', 'catlog_3', 'catlog_4'];

        foreach ($files as $file) {
            if ($request->hasFile($file)) {

                $filename = time() . '_' . $request->file($file)->getClientOriginalName();

                $request->file($file)->move(
                    public_path('uploads/shops'),
                    $filename
                );

                $uploadedFiles[$file] = 'uploads/shops/' . $filename;
            }
        }

        return $uploadedFiles;
    }
    public function shopListByOwner($shop_owner_id)
{
    // 🔹 Check owner exists
    $shops = Shop::where('shop_owner_id', $shop_owner_id)
        ->orderBy('priority', 'asc')
        ->get();

    if ($shops->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No shops found for this owner',
            'data' => []
        ], 404);
    }

    // 🔹 Format response
    $formatted = $shops->map(function ($shop) {
        return [
            'id' => $shop->id,
            'shop_owner_id' => $shop->shop_owner_id,
            'owner_id' => $shop->owner_id,
            'shop_name' => $shop->shop_name,
            'shop_no' => $shop->shop_no,
            'area' => $shop->area,
            'city' => $shop->city,
            'state' => $shop->state,
            'district' => $shop->district,
            'country' => $shop->country,
            'zipcode' => $shop->zipcode,

            // ✅ full image URLs
            'shop_image' => $shop->shop_image ? asset($shop->shop_image) : null,
            'catlog_0' => $shop->catlog_0 ? asset($shop->catlog_0) : null,
            'catlog_1' => $shop->catlog_1 ? asset($shop->catlog_1) : null,
            'catlog_2' => $shop->catlog_2 ? asset($shop->catlog_2) : null,
            'catlog_3' => $shop->catlog_3 ? asset($shop->catlog_3) : null,
            'catlog_4' => $shop->catlog_4 ? asset($shop->catlog_4) : null,

            'description' => $shop->description,
            'services' => $shop->services,
            'category_id' => $shop->category_id,
            'subcategory_id' => $shop->subcategory_id,
            'department_name' => $shop->department_name,
            'office_name' => $shop->office_name,
            'officer_name' => $shop->officer_name,
            'email' => $shop->email,
            'website_link' => $shop->website_link,
            'mobile_no' => $shop->mobile_no,
            'google_map_link' => $shop->google_map_link,
            'priority' => $shop->priority,

            // ✅ include status
            'status' => $shop->status ?? 1,

            'created_at' => $shop->created_at,
            'updated_at' => $shop->updated_at,
        ];
    });

    return response()->json([
        'status' => true,
        'message' => 'Shops fetched successfully',
        'total' => $formatted->count(),
        'data' => $formatted
    ]);
}

public function shopDetailsById($shop_id)
{
    // 🔹 Find shop
    $shop = Shop::find($shop_id);

    if (!$shop) {
        return response()->json([
            'status' => false,
            'message' => 'Shop not found',
            'data' => null
        ], 404);
    }

    return response()->json([
        'status' => true,
        'message' => 'Shop details fetched successfully',
        'data' => [
            'id' => $shop->id,
            'shop_owner_id' => $shop->shop_owner_id,
            'owner_id' => $shop->owner_id,
            'shop_name' => $shop->shop_name,
            'shop_no' => $shop->shop_no,
            'area' => $shop->area,
            'city' => $shop->city,
            'state' => $shop->state,
            'district' => $shop->district,
            'country' => $shop->country,
            'zipcode' => $shop->zipcode,

            // ✅ full image URLs
            'shop_image' => $shop->shop_image ? asset($shop->shop_image) : null,
            'catlog_0' => $shop->catlog_0 ? asset($shop->catlog_0) : null,
            'catlog_1' => $shop->catlog_1 ? asset($shop->catlog_1) : null,
            'catlog_2' => $shop->catlog_2 ? asset($shop->catlog_2) : null,
            'catlog_3' => $shop->catlog_3 ? asset($shop->catlog_3) : null,
            'catlog_4' => $shop->catlog_4 ? asset($shop->catlog_4) : null,

            'description' => $shop->description,
            'services' => $shop->services,
            'category_id' => $shop->category_id,
            'subcategory_id' => $shop->subcategory_id,
            'department_name' => $shop->department_name,
            'office_name' => $shop->office_name,
            'officer_name' => $shop->officer_name,
            'email' => $shop->email,
            'website_link' => $shop->website_link,
            'mobile_no' => $shop->mobile_no,
            'google_map_link' => $shop->google_map_link,
            'priority' => $shop->priority,
            'status' => $shop->status ?? 1,

            'created_at' => $shop->created_at,
            'updated_at' => $shop->updated_at,
        ]
    ]);
}

public function shopListByOwnerStatus(Request $request, $shop_owner_id)
{
    $shops = Shop::where('shop_owner_id', $shop_owner_id)
        ->orderBy('priority', 'asc')
        ->get();

    if ($shops->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No shops found',
            'data' => []
        ], 404);
    }

    // 🔹 FULL formatter (your structure)
    $formatShop = function ($shop) {
        return [
            'id' => $shop->id,
            'shop_owner_id' => $shop->shop_owner_id,
            'owner_id' => $shop->owner_id,
            'shop_name' => $shop->shop_name,
            'shop_no' => $shop->shop_no,
            'area' => $shop->area,
            'city' => $shop->city,
            'state' => $shop->state,
            'district' => $shop->district,
            'country' => $shop->country,
            'zipcode' => $shop->zipcode,

            // ✅ full image URLs
            'shop_image' => $shop->shop_image ? asset($shop->shop_image) : null,
            'catlog_0' => $shop->catlog_0 ? asset($shop->catlog_0) : null,
            'catlog_1' => $shop->catlog_1 ? asset($shop->catlog_1) : null,
            'catlog_2' => $shop->catlog_2 ? asset($shop->catlog_2) : null,
            'catlog_3' => $shop->catlog_3 ? asset($shop->catlog_3) : null,
            'catlog_4' => $shop->catlog_4 ? asset($shop->catlog_4) : null,

            'description' => $shop->description,
            'services' => $shop->services,
            'category_id' => $shop->category_id,
            'subcategory_id' => $shop->subcategory_id,
            'department_name' => $shop->department_name,
            'office_name' => $shop->office_name,
            'officer_name' => $shop->officer_name,
            'email' => $shop->email,
            'website_link' => $shop->website_link,
            'mobile_no' => $shop->mobile_no,
            'google_map_link' => $shop->google_map_link,
            'priority' => $shop->priority,

            // ✅ status
            'status' => $shop->status ?? 1,

            'created_at' => $shop->created_at,
            'updated_at' => $shop->updated_at,
        ];
    };

    // 🔥 grouped arrays
    $grouped = [
        'pending' => [],
        'approved' => [],
        'rejected' => [],
        'other' => [],
    ];

    foreach ($shops as $shop) {
        $status = (int) ($shop->status ?? 0);

        if ($status === 0) {
            $grouped['pending'][] = $formatShop($shop);
        } elseif ($status === 1) {
            $grouped['approved'][] = $formatShop($shop);
        } elseif ($status === 2) {
            $grouped['rejected'][] = $formatShop($shop);
        } else {
            $grouped['other'][] = $formatShop($shop);
        }
    }

    return response()->json([
        'status' => true,
        'message' => 'Shops fetched successfully',
        'counts' => [
            'pending' => count($grouped['pending']),
            'approved' => count($grouped['approved']),
            'rejected' => count($grouped['rejected']),
            'other' => count($grouped['other']),
        ],
        'data' => $grouped
    ]);
}
}