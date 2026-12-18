<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Shop;
use App\Models\SubscriptionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\UserWallet;
use App\Models\WalletTransaction;
use App\Models\UserWalletTransaction;


class loginApiController extends Controller
{
    // public function store(Request $request)
    // {
    //     $isOwner = $request->user_type_owner === 'yes';

    //     // ================= VALIDATION =================
    //     if ($isOwner) {
    //         $rules = [
    //             'name' => 'required|string|max:255',
    //             'email' => 'required|email|unique:users,email',
    //             'mobile_no' => 'required|max:15',
    //             'address' => 'required|string|max:500',
    //             'aadhar_no' => 'required|string|max:20',
    //             'password' => 'required|min:8|confirmed',
    //             'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

    //             'shop_name' => 'nullable|string|max:255',
    //             'shop_no' => 'nullable|string|max:255',
    //             'area' => 'nullable|string|max:255',
    //             'city' => 'required|string|max:255',
    //             'state' => 'nullable|string|max:255',
    //             'district' => 'nullable|string|max:255',
    //             'country' => 'nullable|string|max:255',
    //             'zipcode' => 'required|string|max:10',
    //             'shop_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
    //             'description' => 'nullable|string',
    //             'services' => 'nullable|string',
    //             'category_id' => 'required|integer|exists:categories,id',
    //             'subcategory_id' => 'required|integer|exists:subcategories,id',
    //             'website_link' => 'nullable|string|max:255',
    //             'shop_email' => 'required|email|max:255',
    //             'shop_mobile_no' => 'required|string|max:15',
    //             'google_map_link' => 'nullable|string|max:255',
    //         ];
    //     } else {
    //         $rules = [
    //             'name' => 'required|string|max:255',
    //             'email' => 'required|email|unique:users,email',
    //             'location' => 'required|string|max:255',
    //             'gender' => 'required|string',
    //             'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    //             'password' => 'required|min:8|confirmed',
    //         ];
    //     }

    //     $validator = Validator::make($request->all(), $rules);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     DB::beginTransaction();

    //     try {

    //         // ================= IMAGE UPLOAD =================
    //         $avatarPath = null;
    //         if ($request->hasFile('profile_image')) {
    //             $file = $request->file('profile_image');
    //             $fileName = time() . '_' . $file->getClientOriginalName();
    //             $file->move(public_path('avatars'), $fileName);
    //             $avatarPath = 'avatars/' . $fileName;
    //         }

    //         // ================= PASSWORD =================
    //         $password = Hash::make($request->password);
    //         $plainPassword = $request->password;
    //         $isAdmin = $isOwner ? 'shopowner' : 'user';

    //         // ================= REFERRAL CODE =================
    //         $referralCode = null;

    //         if ($isOwner) {
    //             $lastUser = User::where('is_admin', 'shopowner')
    //                 ->whereNotNull('referral_code')
    //                 ->orderBy('id', 'desc')
    //                 ->first();

    //             if ($lastUser && preg_match('/ETIOP(\d+)/', $lastUser->referral_code, $matches)) {
    //                 $number = (int)$matches[1] + 1;
    //             } else {
    //                 $number = 1;
    //             }

    //             $digits = max(4, strlen($number));
    //             $referralCode = 'ETIOP' . str_pad($number, $digits, '0', STR_PAD_LEFT);
    //         }

    //         // ================= CREATE USER =================
    //         $user = User::create([
    //             'name' => $request->name,
    //             'email' => $request->email,
    //             'mobile_number' => $request->mobile_no ?? null,
    //             'gender' => $request->gender ?? null,
    //             'address' => $request->address ?? $request->location ?? null,
    //             'addhar' => $request->aadhar_no ?? null,
    //             'avatar' => $avatarPath,
    //             'is_admin' => $isAdmin,
    //             'password' => $password,
    //             'password_word' => $plainPassword,
    //             'status' => 1,
    //             'referral_code' => $referralCode
    //         ]);

    //         // ================= CREATE SHOP + FREE SUBSCRIPTION =================
    //         $shop = null;

    //         if ($isOwner) {

    //             $maxPriority = Shop::where('category_id', $request->category_id)->max('priority');
    //             $nextPriority = $maxPriority ? $maxPriority + 1 : 1;

    //             $uploadedFiles = $this->handleShopUploads($request);

    //             $shop = Shop::create([
    //                 'shop_owner_id' => $user->id,
    //                 'owner_id' => $user->id,
    //                 'shop_name' => $request->shop_name,
    //                 'shop_no' => $request->shop_no ?? null,
    //                 'area' => $request->area,
    //                 'city' => $request->city,
    //                 'state' => $request->state,
    //                 'district' => $request->district,
    //                 'country' => $request->country ?? 'India',
    //                 'zipcode' => $request->zipcode,
    //                 'shop_image' => $uploadedFiles['shop_image'] ?? null,
    //                 'description' => $request->description,
    //                 'services' => $request->services,
    //                 'category_id' => $request->category_id,
    //                 'subcategory_id' => $request->subcategory_id,
    //                 'email' => $request->shop_email,
    //                 'website_link' => $request->website_link,
    //                 'mobile_no' => $request->shop_mobile_no,
    //                 'google_map_link' => $request->google_map_link,
    //                 'priority' => $nextPriority,
    //             ]);

    //             // ===== FREE 1 MONTH SUBSCRIPTION =====
    //             $startDate = Carbon::today();
    //             $expiryDate = $startDate->copy()->addMonth();

    //             SubscriptionDetail::create([
    //                 'user_id' => $user->id,
    //                 'plan_name' => 'Free Trial',
    //                 'plan_price' => 0,
    //                 'plan_duration' => 1,
    //                 'plan_duration_type' => 'month',
    //                 'plan_start_from' => $startDate,
    //                 'plan_expiry_date' => $expiryDate,
    //                 'features' => [
    //                     'basic_listing' => true,
    //                     'priority_support' => false,
    //                     'ads_free' => false
    //                 ],
    //                 'status' => 'active'
    //             ]);
    //         }

    //         DB::commit();

    //         return response()->json([
    //             'status' => true,
    //             'message' => $isOwner
    //                 ? 'Shop owner, shop and free subscription created successfully'
    //                 : 'User created successfully',
    //             'data' => [
    //                 'user' => $user,
    //                 'shop' => $shop
    //             ]
    //         ]);

    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'status' => false,
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    
//     public function store(Request $request)
// {
//     $isOwner = $request->user_type_owner === 'yes';

//     // ================= VALIDATION =================
//     if ($isOwner) {
//         $rules = [
//             'name' => 'required|string|max:255',
//             'email' => 'required|email|unique:users,email',
//             'mobile_no' => 'required|max:15',
//             'address' => 'required|string|max:500',
//             'aadhar_no' => 'required|string|max:20',
//             'password' => 'required|min:8|confirmed',
//             'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

//             'shop_name' => 'nullable|string|max:255',
//             'shop_no' => 'nullable|string|max:255',
//             'area' => 'nullable|string|max:255',
//             'city' => 'required|string|max:255',
//             'state' => 'nullable|string|max:255',
//             'district' => 'nullable|string|max:255',
//             'country' => 'nullable|string|max:255',
//             'zipcode' => 'required|string|max:10',
//             'shop_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
//             'description' => 'nullable|string',
//             'services' => 'nullable|string',
//             'category_id' => 'required|integer|exists:categories,id',
//             'subcategory_id' => 'required|integer|exists:subcategories,id',
//             'website_link' => 'nullable|string|max:255',
//             'shop_email' => 'required|email|max:255',
//             'shop_mobile_no' => 'required|string|max:15',
//             'google_map_link' => 'nullable|string|max:255',

//             // 🔥 Referral from request
//             'related_shopowner_code' => 'nullable|string'
//         ];
//     } else {
//         $rules = [
//             'name' => 'required|string|max:255',
//             'email' => 'required|email|unique:users,email',
//             'location' => 'required|string|max:255',
//             'gender' => 'required|string',
//             'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
//             'password' => 'required|min:8|confirmed',
//         ];
//     }

//     $validator = Validator::make($request->all(), $rules);

//     if ($validator->fails()) {
//         return response()->json([
//             'status' => false,
//             'errors' => $validator->errors()
//         ], 422);
//     }

//     DB::beginTransaction();

//     try {

//         // ================= IMAGE UPLOAD =================
//         $avatarPath = null;
//         if ($request->hasFile('profile_image')) {
//             $file = $request->file('profile_image');
//             $fileName = time().'_'.$file->getClientOriginalName();
//             $file->move(public_path('avatars'), $fileName);
//             $avatarPath = 'avatars/'.$fileName;
//         }

//         // ================= PASSWORD =================
//         $password = Hash::make($request->password);
//         $plainPassword = $request->password;
//         $isAdmin = $isOwner ? 'shopowner' : 'user';

//         // ================= GENERATE REFERRAL CODE FOR NEW OWNER =================
//         $referralCode = null;

//         if ($isOwner) {

//             $lastUser = User::where('is_admin', 'shopowner')
//                 ->whereNotNull('referral_code')
//                 ->orderBy('id','desc')
//                 ->first();

//             if ($lastUser && preg_match('/ETIOP(\d+)/', $lastUser->referral_code, $matches)) {
//                 $number = (int)$matches[1] + 1;
//             } else {
//                 $number = 1;
//             }

//             $digits = max(4, strlen($number));
//             $referralCode = 'ETIOP'.str_pad($number, $digits, '0', STR_PAD_LEFT);
//         }

//         // ================= CREATE USER =================
//         $user = User::create([
//             'name' => $request->name,
//             'email' => $request->email,
//             'mobile_number' => $request->mobile_no ?? null,
//             'gender' => $request->gender ?? null,
//             'address' => $request->address ?? $request->location ?? null,
//             'addhar' => $request->aadhar_no ?? null,
//             'avatar' => $avatarPath,
//             'is_admin' => $isAdmin,
//             'password' => $password,
//             'password_word' => $plainPassword,
//             'status' => 1,
//             'referral_code' => $referralCode
//         ]);

//         // ================= CREATE WALLET =================
//         $userWallet = UserWallet::firstOrCreate(['user_id' => $user->id]);

//         // ================= APPLY RELATED SHOPOWNER CODE =================
//         if ($isOwner && $request->filled('related_shopowner_code')) {

//             $referrer = User::where('referral_code', $request->related_shopowner_code)
//                 ->where('is_admin','shopowner')
//                 ->first();

//             if ($referrer && $referrer->id != $user->id) {

//                 $referrerWallet = UserWallet::firstOrCreate(['user_id' => $referrer->id]);

//                 // Add ₹10 pending to both
//                 $referrerWallet->increment('referral_pending', 10);
//                 $userWallet->increment('referral_pending', 10);

//                 UserWalletTransaction::create([
//                     'user_id' => $referrer->id,
//                     'type' => 'referral_pending',
//                     'amount' => 10,
//                     'description' => 'Referral reward pending from user ID '.$user->id
//                 ]);

//                 UserWalletTransaction::create([
//                     'user_id' => $user->id,
//                     'type' => 'referral_pending',
//                     'amount' => 10,
//                     'description' => 'Referral signup bonus'
//                 ]);
//             }
//         }

//         // ================= CREATE SHOP + FREE SUBSCRIPTION =================
//         $shop = null;

//         if ($isOwner) {

//             $maxPriority = Shop::where('category_id',$request->category_id)->max('priority');
//             $nextPriority = $maxPriority ? $maxPriority+1 : 1;

//             $uploadedFiles = $this->handleShopUploads($request);

//             $shop = Shop::create([
//                 'shop_owner_id' => $user->id,
//                 'owner_id' => $user->id,
//                 'shop_name' => $request->shop_name,
//                 'shop_no' => $request->shop_no ?? null,
//                 'area' => $request->area,
//                 'city' => $request->city,
//                 'state' => $request->state,
//                 'district' => $request->district,
//                 'country' => $request->country ?? 'India',
//                 'zipcode' => $request->zipcode,
//                 'shop_image' => $uploadedFiles['shop_image'] ?? null,
//                 'description' => $request->description,
//                 'services' => $request->services,
//                 'category_id' => $request->category_id,
//                 'subcategory_id' => $request->subcategory_id,
//                 'email' => $request->shop_email,
//                 'website_link' => $request->website_link,
//                 'mobile_no' => $request->shop_mobile_no,
//                 'google_map_link' => $request->google_map_link,
//                 'priority' => $nextPriority,
//             ]);

//             // Free 1 Month Subscription
//             $startDate = Carbon::today();
//             $expiryDate = $startDate->copy()->addMonth();

//             SubscriptionDetail::create([
//                 'user_id' => $user->id,
//                 'plan_name' => 'Free Trial',
//                 'plan_price' => 0,
//                 'plan_duration' => 1,
//                 'plan_duration_type' => 'month',
//                 'plan_start_from' => $startDate,
//                 'plan_expiry_date' => $expiryDate,
//                 'features' => [
//                     'basic_listing' => true,
//                     'priority_support' => false,
//                     'ads_free' => false
//                 ],
//                 'status' => 'active'
//             ]);
//         }

//         DB::commit();

//         return response()->json([
//             'status' => true,
//             'message' => $isOwner
//                 ? 'Shop owner created, referral applied successfully'
//                 : 'User created successfully',
//             'data' => [
//                 'user' => $user,
//                 'shop' => $shop
//             ]
//         ]);

//     } catch (\Exception $e) {

//         DB::rollBack();

//         return response()->json([
//             'status' => false,
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }

// public function store(Request $request)
// {
//     $isOwner = $request->user_type_owner === 'yes';

//     // ================= VALIDATION =================
//     if ($isOwner) {
//         $rules = [
//             'name' => 'required|string|max:255',
//             'email' => 'required|email',
//             'mobile_no' => 'required|max:15',
//             'address' => 'required|string|max:500',
//             'aadhar_no' => 'required|string|max:20',
//             'password' => 'required|min:8|confirmed',
//             'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

//             'shop_name' => 'nullable|string|max:255',
//             'shop_no' => 'nullable|string|max:255',
//             'area' => 'nullable|string|max:255',
//             'city' => 'required|string|max:255',
//             'state' => 'nullable|string|max:255',
//             'district' => 'nullable|string|max:255',
//             'country' => 'nullable|string|max:255',
//             'zipcode' => 'required|string|max:10',
//             'shop_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
//             'description' => 'nullable|string',
//             'services' => 'nullable|string',
//             'category_id' => 'required|integer|exists:categories,id',
//             'subcategory_id' => 'required|integer|exists:subcategories,id',
//             'website_link' => 'nullable|string|max:255',
//             'shop_email' => 'required|email|max:255',
//             'shop_mobile_no' => 'required|string|max:15',
//             'google_map_link' => 'nullable|string|max:255',

//             'related_shopowner_code' => 'nullable|string'
//         ];
//     } else {
//         $rules = [
//             'name' => 'required|string|max:255',
//             'email' => 'required|email|unique:users,email',
//             'location' => 'required|string|max:255',
//             'gender' => 'required|string',
//             'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
//             'password' => 'required|min:8|confirmed',
//         ];
//     }

//     $validator = Validator::make($request->all(), $rules);

//     if ($validator->fails()) {
//         return response()->json([
//             'status' => false,
//             'errors' => $validator->errors()
//         ], 422);
//     }

//     DB::beginTransaction();

//     try {

//         // ================= VERIFY REFERRAL CODE FIRST =================
//         $referrer = null;

//         if ($isOwner && $request->filled('related_shopowner_code')) {

//             $referrer = User::where('referral_code', $request->related_shopowner_code)
//                 ->where('is_admin', 'shopowner')
//                 ->first();

//             if (!$referrer) {
//                 return response()->json([
//                     'status' => false,
//                     'message' => 'Invalid referral code'
//                 ], 422);
//             }
//         }

//         // ================= IMAGE UPLOAD =================
//         $avatarPath = null;
//         if ($request->hasFile('profile_image')) {
//             $file = $request->file('profile_image');
//             $fileName = time().'_'.$file->getClientOriginalName();
//             $file->move(public_path('avatars'), $fileName);
//             $avatarPath = 'avatars/'.$fileName;
//         }

//         // ================= PASSWORD =================
//         $password = Hash::make($request->password);
//         $plainPassword = $request->password;
//         $isAdmin = $isOwner ? 'shopowner' : 'user';

//         // ================= GENERATE REFERRAL CODE FOR NEW OWNER =================
//         $referralCode = null;

//         if ($isOwner) {

//             $lastUser = User::where('is_admin', 'shopowner')
//                 ->whereNotNull('referral_code')
//                 ->orderBy('id','desc')
//                 ->first();

//             if ($lastUser && preg_match('/ETIOP(\d+)/', $lastUser->referral_code, $matches)) {
//                 $number = (int)$matches[1] + 1;
//             } else {
//                 $number = 1;
//             }

//             $digits = max(4, strlen($number));
//             $referralCode = 'ETIOP'.str_pad($number, $digits, '0', STR_PAD_LEFT);
//         }

//         // ================= CREATE USER =================
//         $user = User::create([
//             'name' => $request->name,
//             'email' => $request->email,
//             'mobile_number' => $request->mobile_no ?? null,
//             'gender' => $request->gender ?? null,
//             'address' => $request->address ?? $request->location ?? null,
//             'addhar' => $request->aadhar_no ?? null,
//             'avatar' => $avatarPath,
//             'is_admin' => $isAdmin,
//             'password' => $password,
//             'password_word' => $plainPassword,
//             'status' => 1,
//             'referral_code' => $referralCode
//         ]);

//         // Prevent self referral
//         if ($referrer && $referrer->id == $user->id) {
//             return response()->json([
//                 'status' => false,
//                 'message' => 'You cannot use your own referral code'
//             ], 422);
//         }

//         // ================= CREATE WALLET =================
//         $userWallet = UserWallet::firstOrCreate(['user_id' => $user->id]);

//         // ================= APPLY REFERRAL REWARD =================
//         if ($isOwner && $referrer) {

//             $referrerWallet = UserWallet::firstOrCreate(['user_id' => $referrer->id]);

//             $referrerWallet->increment('referral_pending', 10);
//             $userWallet->increment('referral_pending', 10);

//             UserWalletTransaction::create([
//                 'user_id' => $referrer->id,
//                 'type' => 'referral_pending',
//                 'amount' => 10,
//                 'description' => 'Referral reward pending from user ID '.$user->id
//             ]);

//             UserWalletTransaction::create([
//                 'user_id' => $user->id,
//                 'type' => 'referral_pending',
//                 'amount' => 10,
//                 'description' => 'Referral signup bonus'
//             ]);
//         }

//         // ================= CREATE SHOP + FREE SUBSCRIPTION =================
//         $shop = null;

//         if ($isOwner) {

//             $maxPriority = Shop::where('category_id',$request->category_id)->max('priority');
//             $nextPriority = $maxPriority ? $maxPriority+1 : 1;

//             $uploadedFiles = $this->handleShopUploads($request);

//             $shop = Shop::create([
//                 'shop_owner_id' => $user->id,
//                 'owner_id' => $user->id,
//                 'shop_name' => $request->shop_name,
//                 'shop_no' => $request->shop_no ?? null,
//                 'area' => $request->area,
//                 'city' => $request->city,
//                 'state' => $request->state,
//                 'district' => $request->district,
//                 'country' => $request->country ?? 'India',
//                 'zipcode' => $request->zipcode,
//                 'shop_image' => $uploadedFiles['shop_image'] ?? null,
//                 'description' => $request->description,
//                 'services' => $request->services,
//                 'category_id' => $request->category_id,
//                 'subcategory_id' => $request->subcategory_id,
//                 'email' => $request->shop_email,
//                 'website_link' => $request->website_link,
//                 'mobile_no' => $request->shop_mobile_no,
//                 'google_map_link' => $request->google_map_link,
//                 'priority' => $nextPriority,
//             ]);

//             $startDate = Carbon::today();
//             $expiryDate = $startDate->copy()->addMonth();

//             SubscriptionDetail::create([
//                 'user_id' => $user->id,
//                 'plan_name' => 'Free Trial',
//                 'plan_price' => 0,
//                 'plan_duration' => 1,
//                 'plan_duration_type' => 'month',
//                 'plan_start_from' => $startDate,
//                 'plan_expiry_date' => $expiryDate,
//                 'features' => [
//                     'basic_listing' => true,
//                     'priority_support' => false,
//                     'ads_free' => false
//                 ],
//                 'status' => 'active'
//             ]);
//         }

//         DB::commit();

//         return response()->json([
//             'status' => true,
//             'message' => $isOwner
//                 ? 'Shop owner created, referral verified & reward added successfully'
//                 : 'User created successfully',
//             'data' => [
//                 'user' => $user,
//                 'shop' => $shop
//             ]
//         ]);

//     } catch (\Exception $e) {

//         DB::rollBack();

//         return response()->json([
//             'status' => false,
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }

  public function convertCoins(Request $request ,$userId)
    {
        return DB::transaction(function () use ($userId) {

            // 🔹 Get user (coins from users table)
            $user = User::findOrFail($userId);

            $coins = (int) $user->coins;

            if ($coins < 100) {
                return response()->json([
                    'status' => false,
                    'message' => 'Minimum 100 coins required'
                ]);
            }

            // 🔹 Convert coins → amount
            $amount = floor($coins / 100); // only full 100 blocks
            $usedCoins = $amount * 100;

            // 🔹 Create or get wallet
            $wallet = UserWallet::firstOrCreate(
                ['user_id' => $user->id],
                ['balance' => 0, 'coins' => 0]
            );

            // 🔹 Add amount to balance
            $wallet->balance += $amount;
            $wallet->save();

            // 🔹 Deduct used coins from users table
            $user->coins -= $usedCoins;
            $user->save();

            // 🔹 Create wallet transaction entry
            UserWalletTransaction::create([
                'user_id' => $user->id,
                'type' => 'referral_confirmed',
                'amount' => $amount,
                'coins' => $usedCoins,
                'reference_id' => null,
                'description' => 'Coins converted to wallet balance'
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Coins converted successfully',
                'converted_amount' => $amount,
                'used_coins' => $usedCoins,
                'new_balance' => $wallet->balance,
                'remaining_coins' => $user->coins
            ]);

        });
    }

public function store(Request $request)
{
    $isOwner = $request->user_type_owner === 'yes';

    // ================= VALIDATION =================
    if ($isOwner) {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'mobile_no' => 'required|max:15',
            'address' => 'required|string|max:500',
            'aadhar_no' => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            'shop_name' => 'nullable|string|max:255',
            'shop_no' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'zipcode' => 'required|string|max:10',
            'shop_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'description' => 'nullable|string',
            'services' => 'nullable|string',
            'category_id' => 'nullable|integer|exists:categories,id',
            'subcategory_id' => 'nullable|integer|exists:subcategories,id',
            'website_link' => 'nullable|string|max:255',
            'shop_email' => 'nullable|email|max:255',
            'shop_mobile_no' => 'nullable|string|max:15',
            'google_map_link' => 'nullable|string|max:255',
            'related_shopowner_code' => 'nullable|string'
        ];
    } else {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'location' => 'required|string|max:255',
            'gender' => 'required|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'password' => 'required|min:8|confirmed',
        ];
    }

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    DB::beginTransaction();

    try {

        // ================= VERIFY REFERRAL CODE =================
        $referrer = null;

        if ($isOwner && $request->filled('related_shopowner_code')) {
            $referrer = User::where('referral_code', $request->related_shopowner_code)
                ->where('is_admin', 'shopowner')
                ->first();

            if (!$referrer) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid referral code'
                ], 422);
            }
        }
       

        // ================= IMAGE UPLOAD =================
        $avatarPath = null;
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('avatars'), $fileName);
            $avatarPath = 'avatars/'.$fileName;
        }

        $isAdmin = $isOwner ? 'shopowner' : 'user';

        // ================= GENERATE REFERRAL CODE =================
        // $referralCode = null;

        // if ($isOwner) {
        //     $lastUser = User::where('is_admin', 'shopowner')
        //         ->whereNotNull('referral_code')
        //         ->orderBy('id','desc')
        //         ->first();

        //     if ($lastUser && preg_match('/ETIOP(\d+)/', $lastUser->referral_code, $matches)) {
        //         $number = (int)$matches[1] + 1;
        //     } else {
        //         $number = 1;
        //     }

        //     $digits = max(4, strlen($number));
        //     $referralCode = 'ETIOP'.str_pad($number, $digits, '0', STR_PAD_LEFT);
        // }
        
        $referralCode = null;

if ($isOwner) {

    $lastNumber = 0;

    $lastCode = User::where('is_admin', 'shopowner')
        ->whereNotNull('referral_code')
        ->select('referral_code')
        ->get()
        ->map(function ($user) {
            preg_match('/ETIOP(\d+)/', $user->referral_code, $matches);
            return isset($matches[1]) ? (int) $matches[1] : 0;
        })
        ->max();

    $lastNumber = $lastCode ? $lastCode + 1 : 1;

    do {
        $referralCode = 'ETIOP' . str_pad($lastNumber, 4, '0', STR_PAD_LEFT);
        $lastNumber++;
    } while (
        User::where('referral_code', $referralCode)->exists()
    );
}

        // ================= CREATE OR UPDATE USER =================
        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {

            // UPDATE USER
            $existingUser->update([
                'name' => $request->name,
                'mobile_number' => $request->mobile_no ?? null,
                'gender' => $request->gender ?? $existingUser->gender,
                'address' => $request->address ?? $request->location ?? null,
                'addhar' => $request->aadhar_no ?? null,
                'avatar' => $avatarPath ?? $existingUser->avatar,
                'is_admin' => $isAdmin,
                'status' => 1,
                'referral_code' => $referralCode ?? $existingUser->referral_code,
            ]);

            if ($request->filled('password')) {
                $existingUser->update([
                    'password' => Hash::make($request->password),
                    'password_word' => $request->password,
                ]);
            }

            $user = $existingUser;

        } else {

            // CREATE NEW USER
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile_number' => $request->mobile_no ?? null,
                'gender' => $request->gender ?? null,
                'address' => $request->address ?? $request->location ?? null,
                'addhar' => $request->aadhar_no ?? null,
                'avatar' => $avatarPath,
                'is_admin' => $isAdmin,
                'password' => Hash::make($request->password),
                'password_word' => $request->password,
                'status' => 1,
                'referral_code' => $referralCode
            ]);
        }

        // Prevent self referral
        if ($referrer && $referrer->id == $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'You cannot use your own referral code'
            ], 422);
        }

        // ================= CREATE WALLET =================
        $userWallet = UserWallet::firstOrCreate(['user_id' => $user->id]);

        // ================= APPLY REFERRAL REWARD =================
        if ($isOwner && $referrer) {

            $referrerWallet = UserWallet::firstOrCreate(['user_id' => $referrer->id]);

            $referrerWallet->increment('referral_pending', 10);
            $userWallet->increment('referral_pending', 10);

            UserWalletTransaction::create([
                'user_id' => $referrer->id,
                'type' => 'referral_pending',
                'amount' => 10,
                'description' => 'Referral reward pending from user ID '.$user->id
            ]);

            UserWalletTransaction::create([
                'user_id' => $user->id,
                'type' => 'referral_pending',
                'amount' => 10,
                'description' => 'Referral signup bonus'
            ]);
        }

        // ================= CREATE SHOP =================
        $shop = null;

        if ($isOwner) {

            $maxPriority = Shop::where('category_id',$request->category_id)->max('priority');
            $nextPriority = $maxPriority ? $maxPriority+1 : 1;

            $uploadedFiles = $this->handleShopUploads($request);

            // $shop = Shop::create([
            //     'shop_owner_id' => $user->id,
            //     'owner_id' => $user->id,
            //     'shop_name' => $request->shop_name,
            //     'shop_no' => $request->shop_no ?? null,
            //     'area' => $request->area,
            //     'city' => $request->city,
            //     'state' => $request->state,
            //     'district' => $request->district,
            //     'country' => $request->country ?? 'India',
            //     'zipcode' => $request->zipcode,
            //     'shop_image' => $uploadedFiles['shop_image'] ?? null,
            //     'description' => $request->description,
            //     'services' => $request->services,
            //     'category_id' => $request->category_id,
            //     'subcategory_id' => $request->subcategory_id,
            //     'email' => $request->shop_email,
            //     'website_link' => $request->website_link,
            //     'mobile_no' => $request->shop_mobile_no,
            //     'google_map_link' => $request->google_map_link,
            //     'priority' => $nextPriority,
            // ]);

            // SubscriptionDetail::create([
            //     'user_id' => $user->id,
            //     'plan_name' => 'Free Trial',
            //     'plan_price' => 0,
            //     'plan_duration' => 1,
            //     'plan_duration_type' => 'month',
            //     'plan_start_from' => Carbon::today(),
            //     'plan_expiry_date' => Carbon::today()->addMonth(),
            //     'features' => [
            //         'basic_listing' => true,
            //         'priority_support' => false,
            //         'ads_free' => false
            //     ],
            //     'status' => 'active'
            // ]);
        }

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => $isOwner
                ? 'Shop owner created/updated successfully'
                : 'User created successfully',
            'data' => [
                'user' => $user,
                // 'shop' => $shop
            ]
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    // ================= PROFILE =================
    public function profile($user_id)
    {
        $user = User::find($user_id);

        return response()->json([
            'status' => true,
            'message' => 'Profile fetched successfully',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'mobile_number' => $user->mobile_number,
                'gender' => $user->gender,
                'address' => $user->address,
                   'city' => $user->city,
                'aadhar' => $user->addhar,
                'avatar' => $user->avatar ? url($user->avatar) : null,
                'role' => $user->is_admin,
                'referral_code' => $user->referral_code,
                'status' => $user->status,
            ]
        ]);
    }

    // ================= SHOP OWNER LOGIN =================
    // public function shopOwnerLogin(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'email' => 'required|email',
    //         'password' => 'required'
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     $user = User::where('email', $request->email)->first();

    //     if (!$user) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'User not found'
    //         ], 404);
    //     }

    //     if (!Hash::check($request->password, $user->password)) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Invalid password'
    //         ], 401);
    //     }

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Login successful',
    //         'data' => [
    //             'id' => $user->id,
    //             'name' => $user->name,
    //             'email' => $user->email,
    //             'mobile_number' => $user->mobile_number,
    //             'avatar' => $user->avatar ? url($user->avatar) : null,
    //             'role' => $user->is_admin,
    //             'referral_code' => $user->referral_code
    //         ]
    //     ]);
    // }
//     public function shopOwnerLogin(Request $request)
// {
//     $validator = Validator::make($request->all(), [
//         'email' => 'required|email',
//         'password' => 'required'
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'status' => false,
//             'errors' => $validator->errors()
//         ], 422);
//     }

//     // Load relations
//     $user = User::with([
//         'subscriptions',
//         'activeSubscription',
//         'payments',
//         'latestPayment','wallet','walletTransactions'
//     ])->where('email', $request->email)->first();
//      $wallet = $user->wallet()->first();
//     if (!$user) {
//         return response()->json([
//             'status' => false,
//             'message' => 'User not found'
//         ], 404);
//     }

//     if (!Hash::check($request->password, $user->password)) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Invalid password'
//         ], 401);
//     }

//     return response()->json([
//         'status' => true,
//         'message' => 'Login successful',
//         'data' => [
//             // ================= USER INFO =================
//             'id' => $user->id,
//             'name' => $user->name,
//             'email' => $user->email,
//             'mobile_number' => $user->mobile_number,
//             'avatar' => $user->avatar ? url($user->avatar) : null,
//             'role' => $user->is_admin,
//             'referral_code' => $user->referral_code,
            
// 'coins' => $user ? $user->coins : 0,
           

//             // ================= ACTIVE SUBSCRIPTION =================
//             'active_subscription' => $user->activeSubscription ? [
//                 'id' => $user->activeSubscription->id,
//                 'plan_name' => $user->activeSubscription->plan_name,
//                 'plan_price' => $user->activeSubscription->plan_price,
//                 'plan_duration' => $user->activeSubscription->plan_duration,
//                 'plan_duration_type' => $user->activeSubscription->plan_duration_type,
//                 'start_date' => $user->activeSubscription->plan_start_from,
//                 'expiry_date' => $user->activeSubscription->plan_expiry_date,
//                 'features' => $user->activeSubscription->features,
//                 'status' => $user->activeSubscription->status,
//             ] : null,

//             // ================= ALL SUBSCRIPTIONS =================
//             'all_subscriptions' => $user->subscriptions,

//             // ================= LATEST PAYMENT =================
//             'latest_payment' => $user->latestPayment ? [
//                 'id' => $user->latestPayment->id,
//                 'order_id' => $user->latestPayment->razorpay_order_id,
//                 'payment_id' => $user->latestPayment->razorpay_payment_id,
//                 'amount' => $user->latestPayment->amount,
//                 'currency' => $user->latestPayment->currency,
//                 'status' => $user->latestPayment->payment_status,
//                 'created_at' => $user->latestPayment->created_at,
//             ] : null,

//             // ================= ALL PAYMENTS =================
//             'all_payments' => $user->payments,
       


// 'wallet' => [
//     'balance' => $wallet ? $wallet->balance : 0,
//   'coins' => $user ? $user->coins : 0,
//     'referral_pending' => $wallet ? $wallet->referral_pending : 0,
//     'referral_earned' => $wallet ? $wallet->referral_earned : 0,
//     'total_likes' => $wallet ? $wallet->total_likes : 0,
// ],
//              'walletTransactions' => $user->walletTransactions,
//         ]
//     ]);
// }
public function getUserDetailsById($id)
{
    $user = User::with([
        'subscriptions',
        'activeSubscription',
        'payments',
        'latestPayment',
        'wallet',
        'walletTransactions'
    ])->find($id);

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }

    // Create wallet if not exists
    $wallet = \App\Models\UserWallet::firstOrCreate(
        ['user_id' => $user->id],
        [
            'balance' => 0,
            'referral_pending' => 0,
            'referral_earned' => 0,
            'total_likes' => 0
        ]
    );

    return response()->json([
        'status' => true,
        'message' => 'User details fetched successfully',
        'data' => [

            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'mobile_number' => $user->mobile_number,
            'avatar' => $user->avatar ? url($user->avatar) : null,
            'role' => $user->is_admin,
            'referral_code' => $user->referral_code,
            'coins' => $user->coins ?? 0,

            'active_subscription' => $user->activeSubscription ? [
                'id' => $user->activeSubscription->id,
                'plan_name' => $user->activeSubscription->plan_name,
                'plan_price' => $user->activeSubscription->plan_price,
                'plan_duration' => $user->activeSubscription->plan_duration,
                'plan_duration_type' => $user->activeSubscription->plan_duration_type,
                'start_date' => $user->activeSubscription->plan_start_from,
                'expiry_date' => $user->activeSubscription->plan_expiry_date,
                'features' => $user->activeSubscription->features,
                'status' => $user->activeSubscription->status,
            ] : null,

            'all_subscriptions' => $user->subscriptions,

            'latest_payment' => $user->latestPayment ? [
                'id' => $user->latestPayment->id,
                'order_id' => $user->latestPayment->razorpay_order_id,
                'payment_id' => $user->latestPayment->razorpay_payment_id,
                'amount' => $user->latestPayment->amount,
                'currency' => $user->latestPayment->currency,
                'status' => $user->latestPayment->payment_status,
                'created_at' => $user->latestPayment->created_at,
            ] : null,

            'all_payments' => $user->payments,

            'wallet' => [
                'balance' => $wallet->balance ?? 0,
                'coins' => $user->coins ?? 0,
                'referral_pending' => $wallet->referral_pending ?? 0,
                'referral_earned' => $wallet->referral_earned ?? 0,
                'total_likes' => $wallet->total_likes ?? 0,
            ],

            'walletTransactions' => $user->walletTransactions ?? []
        ]
    ]);
}

// public function shopOwnerLogin(Request $request)
// {
//     $validator = Validator::make($request->all(), [
//         'email' => 'required|email',
//         'password' => 'required'
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'status' => false,
//             'errors' => $validator->errors()
//         ], 422);
//     }

//     // First fetch user
//     $user = User::with([
//         'subscriptions',
//         'activeSubscription',
//         'payments',
//         'latestPayment',
//         'wallet',
//         'walletTransactions'
//     ])->where('email', $request->email)->first();

//     if (!$user) {
//         return response()->json([
//             'status' => false,
//             'message' => 'User not found'
//         ], 404);
//     }

//     if (!Hash::check($request->password, $user->password)) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Invalid password'
//         ], 401);
//     }

//     // ✅ Create wallet if not exists
//     $wallet = \App\Models\UserWallet::firstOrCreate(
//         ['user_id' => $user->id],
//         [
//             'balance' => 0,
//             'referral_pending' => 0,
//             'referral_earned' => 0,
//             'total_likes' => 0
//         ]
//     );

//     return response()->json([
//         'status' => true,
//         'message' => 'Login successful',
//         'data' => [

//             'id' => $user->id,
//             'name' => $user->name,
//             'email' => $user->email,
//             'mobile_number' => $user->mobile_number,
//             'avatar' => $user->avatar ? url($user->avatar) : null,
//             'role' => $user->is_admin,
//             'referral_code' => $user->referral_code,
//             'coins' => $user->coins ?? 0,

//             'active_subscription' => $user->activeSubscription ? [
//                 'id' => $user->activeSubscription->id,
//                 'plan_name' => $user->activeSubscription->plan_name,
//                 'plan_price' => $user->activeSubscription->plan_price,
//                 'plan_duration' => $user->activeSubscription->plan_duration,
//                 'plan_duration_type' => $user->activeSubscription->plan_duration_type,
//                 'start_date' => $user->activeSubscription->plan_start_from,
//                 'expiry_date' => $user->activeSubscription->plan_expiry_date,
//                 'features' => $user->activeSubscription->features,
//                 'status' => $user->activeSubscription->status,
//             ] : null,

//             'all_subscriptions' => $user->subscriptions,

//             'latest_payment' => $user->latestPayment ? [
//                 'id' => $user->latestPayment->id,
//                 'order_id' => $user->latestPayment->razorpay_order_id,
//                 'payment_id' => $user->latestPayment->razorpay_payment_id,
//                 'amount' => $user->latestPayment->amount,
//                 'currency' => $user->latestPayment->currency,
//                 'status' => $user->latestPayment->payment_status,
//                 'created_at' => $user->latestPayment->created_at,
//             ] : null,

//             'all_payments' => $user->payments,

//             'wallet' => [
//                 'balance' => $wallet->balance ?? 0,
//                 'coins' => $user->coins ?? 0,
//                 'referral_pending' => $wallet->referral_pending ?? 0,
//                 'referral_earned' => $wallet->referral_earned ?? 0,
//                 'total_likes' => $wallet->total_likes ?? 0,
//             ],

//             'walletTransactions' => $user->walletTransactions ?? []
//         ]
//     ]);
// }

public function shopOwnerLogin(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required', // Email or Mobile Number
        'password' => 'required'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    // First fetch user by Email OR Mobile Number
    $user = User::with([
        'subscriptions',
        'activeSubscription',
        'payments',
        'latestPayment',
        'wallet',
        'walletTransactions'
    ])->where(function ($query) use ($request) {
        $query->where('email', $request->email)
              ->orWhere('mobile_number', $request->email);
    })->first();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }

    if (!Hash::check($request->password, $user->password)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid password'
        ], 401);
    }

    // Create wallet if not exists
    $wallet = \App\Models\UserWallet::firstOrCreate(
        ['user_id' => $user->id],
        [
            'balance' => 0,
            'referral_pending' => 0,
            'referral_earned' => 0,
            'total_likes' => 0
        ]
    );

    return response()->json([
        'status' => true,
        'message' => 'Login successful',
        'data' => [

            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'mobile_number' => $user->mobile_number,
            'avatar' => $user->avatar ? url($user->avatar) : null,
            'role' => $user->is_admin,
            'referral_code' => $user->referral_code,
            'coins' => $user->coins ?? 0,

            'active_subscription' => $user->activeSubscription ? [
                'id' => $user->activeSubscription->id,
                'plan_name' => $user->activeSubscription->plan_name,
                'plan_price' => $user->activeSubscription->plan_price,
                'plan_duration' => $user->activeSubscription->plan_duration,
                'plan_duration_type' => $user->activeSubscription->plan_duration_type,
                'start_date' => $user->activeSubscription->plan_start_from,
                'expiry_date' => $user->activeSubscription->plan_expiry_date,
                'features' => $user->activeSubscription->features,
                'status' => $user->activeSubscription->status,
            ] : null,

            'all_subscriptions' => $user->subscriptions,

            'latest_payment' => $user->latestPayment ? [
                'id' => $user->latestPayment->id,
                'order_id' => $user->latestPayment->razorpay_order_id,
                'payment_id' => $user->latestPayment->razorpay_payment_id,
                'amount' => $user->latestPayment->amount,
                'currency' => $user->latestPayment->currency,
                'status' => $user->latestPayment->payment_status,
                'created_at' => $user->latestPayment->created_at,
            ] : null,

            'all_payments' => $user->payments,

            'wallet' => [
                'balance' => $wallet->balance ?? 0,
                'coins' => $user->coins ?? 0,
                'referral_pending' => $wallet->referral_pending ?? 0,
                'referral_earned' => $wallet->referral_earned ?? 0,
                'total_likes' => $wallet->total_likes ?? 0,
            ],

            'walletTransactions' => $user->walletTransactions ?? []
        ]
    ]);
}
    // ================= SHOP IMAGE UPLOAD =================
    private function handleShopUploads(Request $request)
    {
        $uploadedFiles = [];
        $files = ['shop_image','catlog_0','catlog_1','catlog_2','catlog_3','catlog_4'];

        foreach ($files as $file) {
            if ($request->hasFile($file)) {
                $filename = time().'_'.$request->file($file)->getClientOriginalName();
                $request->file($file)->move(public_path('uploads/shops'), $filename);
                $uploadedFiles[$file] = 'uploads/shops/'.$filename;
            }
        }

        return $uploadedFiles;
    }
    
    public function walletDetails($id)
{
    $user = User::with([
        'wallet',
        'walletTransactions' => function ($query) {
            $query->latest();
        }
    ])->find($id);

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'data' => [
            'user_id' => $user->id,
            'name' => $user->name,

            'wallet' => [
                'balance' => $user->wallet->balance ?? 0,
                'coins' => $user->wallet->coins ?? 0,
                'referral_pending' => $user->wallet->referral_pending ?? 0,
            ],

            'transactions' => $user->walletTransactions->map(function ($txn) {
                return [
                    'type' => $txn->type,
                    'amount' => $txn->amount,
                    'description' => $txn->description,
                    'created_at' => $txn->created_at->format('d-m-Y H:i')
                ];
            })
        ]
    ]);
}
}