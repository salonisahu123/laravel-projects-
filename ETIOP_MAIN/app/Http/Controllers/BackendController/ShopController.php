<?php

namespace App\Http\Controllers\BackendController;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Shop;
use GuzzleHttp\Client;
use Firebase\JWT\JWT;
use Carbon\Carbon;
use App\Models\ShopLike;
use App\Models\Category;
use App\Models\ShopOther;
use App\Models\Subcategory;
use App\Models\Payment;


class ShopController extends Controller
{
    
     public function likeShop(Request $request, Shop $shop)
    {
       
        $user = $request->user_id;

        // ❌ Prevent duplicate likes
        $alreadyLiked = ShopLike::where('shop_id', $shop->id)
            ->where('user_id',$user)
            ->exists();

        if ($alreadyLiked) {
            return response()->json([
                'status' => false,
                'message' => 'You have already liked this shop.'
            ], 409);
        }

        // ✅ Save like
        ShopLike::create([
            'shop_id' => $shop->id,
            'user_id' => $user,
        ]);

        // ✅ Give 1 coin to shop owner
        $shopOwner = User::find($shop->shop_owner_id);
        $shopOwner->increment('coins', 1);

        return response()->json([
            'status' => true,
            'message' => 'Shop liked successfully.',
            'owner_total_coins' => $shopOwner->coins
        ]);
    }

    
    public function renewShopSubscriptionApi(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'shop_id' => 'required|exists:shops,id',
    ]);

    // Find the shop
    $shop = Shop::where('id', $request->shop_id)
                ->where('shop_owner_id', $request->user_id)
                ->first();

    if (!$shop) {
        return response()->json([
            'status' => false,
            'message' => 'Shop not found for this user.'
        ], 404);
    }

    // Example: set expiry date to 1 month from now
    $newExpiry = Carbon::now()->addMonth();

    // Update shop subscription
    $shop->update([
        'payment_status' => 'Active',
        'expiry_date' => $newExpiry,
    ]);

    // Record payment (dummy data used here)
    Payment::create([
    'user_id'        => $request->user_id,
    'amount'         => $request->amount,
    'duration_type'  => 'monthly',
    'order_id'       => $request->order_id,
    'trasaction_id'  => $request->trasaction_id,
    'payment_date'   => now(), // or $request->payment_date if passed
    'status'         => 'success',
]);


    return response()->json([
        'status' => true,
        'message' => 'Subscription renewed successfully.',
        'expiry_date' => $newExpiry->toDateString()
    ]);
}
//  public function index()
//     {
//         if (Auth::user()->is_admin === 'staff' || Auth::user()->is_admin === 'shopowner') {
//             // Fetch permissions for 'staff' from the database as an array
//             $permission = DB::table('rolepermissions')
//                 ->where('role_id', Auth::user()->role_id)
//                 ->first();
        
//             // Check if permissions are found
//             if ($permission) {
//                 // Convert the object to an associative array
//                 $permissions = (array) $permission;
//             } else {
//                 // Create an array to hold the modified permissions
//                 $permissions = [];
        
//                 // List of modules and permission suffixes
//                 $modules = [
            
//             'shop_add',
//             'shop_edit',
//             'shop_delete',
//             'shop_viewown',
//             'shop_viewall',
//             'shop_change_status'
            
//                 ];
                
//                 // Set permissions for the allowed actions to 0 (default)
//                 foreach ($modules as $module) {
                
//                         $permissions["{$module}"] = 1;
                    
//                 }
//             }
//             if((isset($permissions)) && (($permissions['shop_viewall'] === 2)) ){
               
//             $shops = Shop::with(['shopOwner', 'category', 'subcategory'])->orderBy('priority', 'desc')->orderBy('id', 'desc')->get();
                 
//             }
//             elseif((isset($permissions)) && (
//                 ($permissions['shop_viewown'] === 2) && ($permissions['shop_viewall'] === 1)) ){
                  
//                     $shops = Shop::with(['shopOwner', 'category', 'subcategory'])->where('shops.owner_id', Auth::id())->orderBy('priority', 'desc')->orderBy('id', 'desc')->get();
                       
//                 }else{
//                     $shops = [];       
//             }
         
            
//         } else if (Auth::user()->is_admin === 'admin') {
//             // Create an array to hold the modified permissions
//             $permissions = [];
        
//             // List of modules and permission suffixes
//             $modules = [
               
//         'shop_add',
//         'shop_edit',
//         'shop_delete',
//         'shop_viewown',
//         'shop_viewall',
//         'shop_change_status'
        
//             ];
//         // Set permissions for the allowed actions to 2 (admin level)
//             foreach ($modules as $module) {
               
//                 $permissions["{$module}"] = 2;
                
//             }
//             $shops = Shop::with(['shopOwner', 'category', 'subcategory'])->orderBy('priority', 'desc')->orderBy('id', 'desc')->get();
          
//         } else {
//             // Create an array to hold the modified permissions
//             $permissions = [];
        
//             // List of modules and permission suffixes
//             $modules = [
               
//         'shop_add',
//         'shop_edit',
//         'shop_delete',
//         'shop_viewown',
//         'shop_viewall',
//         'shop_change_status'
//             ];
            
        
//             // Set permissions for the allowed actions to 0 (default)
//             foreach ($modules as $module) {
                
//                     $permissions["{$module}"] = 1;
                
//             }
//             $shops = [];
//         }




       
//         return view('backend.Shop.index', compact('shops','permissions'));
//     }



    

    public function create()
    {
        $owner = User::where('is_admin','!=', 'staff')->get();
        $categories = Category::all();
       $subcategories = Subcategory::with('category', 'owner')->get();
        return view('backend.Shop.create', compact('owner', 'categories'));
    }
    
    
//   public function store(Request $request)
//     { 
      
//         $validatedData = $request->validate([
//             'shop_owner_id' => 'required|exists:users,id',
//             'shop_name' => 'nullable|string|max:255',
//             'shop_no' => 'nullable|string|max:255',
//             'area' => 'nullable|string|max:255',
//             'city' => 'required|string|max:255',
//             'state' => 'nullable|string|max:255',
//             'district' => 'nullable|string|max:255',
//             'country' => 'nullable|string|max:255',
//             'zipcode' => 'required|string|max:10',
//             'shop_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
//             'description' => 'nullable|string',
//             'services' => 'nullable|string',
//             'category_id' => 'required',
//             'department_name' => $request->category_id == 6 ? 'required|string|max:255' : '',
//             'office_name' => $request->category_id == 6 ? 'required|string|max:255' : '',
//             'officer_name' => $request->category_id == 6 ? 'required|string|max:255' : '',
//             'subcategory_id'=>'required',
//             'website_link' => 'nullable',
//             'email' => 'required|email',
//             'mobile_no' => 'required',
//             'google_map_link' => 'nullable',
             
            
//         ]);
    
//         $uploadedFiles = $this->handleUploads($request);
    
//         // Create shop data
//         $shopData = [
//             'shop_owner_id' => $validatedData['shop_owner_id'],
//             'owner_id' => Auth::id(),
//             'shop_name' => $validatedData['shop_name'],
//             'shop_no' => $validatedData['shop_no'],
//             'area' => $validatedData['area'] ?? null,
//             'city' => $validatedData['city'],
//             'state' => $validatedData['state'] ?? null,
//             'district' => $validatedData['district'] ?? null,
//             'country' => $validatedData['country'] ?? 'India',
//             'zipcode' => $validatedData['zipcode'],
//             'shop_image' => $uploadedFiles['shop_image'] ?? null,
//             'catlog_0' => $uploadedFiles['catlog_0'] ?? null,
//             'catlog_1' => $uploadedFiles['catlog_1'] ?? null,
//             'catlog_2' => $uploadedFiles['catlog_2'] ?? null,
//             'catlog_3' => $uploadedFiles['catlog_3'] ?? null,
//             'catlog_4' => $uploadedFiles['catlog_4'] ?? null,
//             'description' => $validatedData['description'] ?? null,
//             'services' => $validatedData['services'] ?? null,
//             'category_id' => $validatedData['category_id'],
//              'department_name' => $validatedData['department_name'] ?? null,
//     'office_name' => $validatedData['office_name'] ?? null,
//     'officer_name' => $validatedData['officer_name'] ?? null,
//             'subcategory_id' => $validatedData['subcategory_id'],
//             'email' => $validatedData['email'] ?? null,
//             'website_link' => $validatedData['website_link'] ?? null,
//             'mobile_no' => $validatedData['mobile_no'] ?? null,
//             'google_map_link' => $validatedData['google_map_link'] ?? null,
            
//         ];
    
//         // Create the shop and retrieve the newly created shop's id
//         $shop = Shop::create($shopData);
        
   
//         return redirect()->route('shop.index')->with('success', 'Shop created successfully.');
//     }
public function store(Request $request)
{
    $validatedData = $request->validate([
        'shop_owner_id' => 'required|exists:users,id',
        'shop_name' => 'nullable|string|max:255',
        'shop_no' => 'nullable|string|max:255',
        'area' => 'nullable|string|max:255',
        'city' => 'required|string|max:255',
        'state' => 'nullable|string|max:255',
        'district' => 'nullable|string|max:255',
        'country' => 'nullable|string|max:255',
        'zipcode' => 'required|string|max:10',
        'shop_image' => 'nullable|image|mimes:jpeg,png,jpg',
        'description' => 'nullable|string',
        'services' => 'nullable|string',
        'category_id' => 'required|integer|exists:categories,id',
        'subcategory_id' => 'required|integer|exists:subcategories,id',
        'website_link' => 'nullable|string|max:255',
        'email' => 'required|email|max:255',
        'mobile_no' => 'required|string|max:15',
        'google_map_link' => 'nullable|string|max:255',

        // Conditional fields for category_id = 6
        'department_name' => $request->category_id == 6 ? 'required|string|max:255' : 'nullable|string|max:255',
        'office_name' => $request->category_id == 6 ? 'required|string|max:255' : 'nullable|string|max:255',
        'officer_name' => $request->category_id == 6 ? 'required|string|max:255' : 'nullable|string|max:255',
    ]);

    // ✅ 1. Get next priority based on category
    $maxPriority = Shop::where('category_id', $validatedData['category_id'])->max('priority');
    $nextPriority = $maxPriority ? $maxPriority + 1 : 1;

    // ✅ 2. Handle image uploads (your existing helper)
    $uploadedFiles = $this->handleUploads($request);

    // ✅ 3. Prepare shop data
    $shopData = [
        'shop_owner_id' => $validatedData['shop_owner_id'],
        'owner_id' => Auth::id(),
        'shop_name' => $validatedData['shop_name'],
        'shop_no' => $validatedData['shop_no'],
        'area' => $validatedData['area'] ?? null,
        'city' => $validatedData['city'],
        'state' => $validatedData['state'] ?? null,
        'district' => $validatedData['district'] ?? null,
        'country' => $validatedData['country'] ?? 'India',
        'zipcode' => $validatedData['zipcode'],
        'shop_image' => $uploadedFiles['shop_image'] ?? null,
        'catlog_0' => $uploadedFiles['catlog_0'] ?? null,
        'catlog_1' => $uploadedFiles['catlog_1'] ?? null,
        'catlog_2' => $uploadedFiles['catlog_2'] ?? null,
        'catlog_3' => $uploadedFiles['catlog_3'] ?? null,
        'catlog_4' => $uploadedFiles['catlog_4'] ?? null,
        'description' => $validatedData['description'] ?? null,
        'services' => $validatedData['services'] ?? null,
        'category_id' => $validatedData['category_id'],
        'subcategory_id' => $validatedData['subcategory_id'],
        'department_name' => $validatedData['department_name'] ?? null,
        'office_name' => $validatedData['office_name'] ?? null,
        'officer_name' => $validatedData['officer_name'] ?? null,
        'email' => $validatedData['email'],
        'website_link' => $validatedData['website_link'] ?? null,
        'mobile_no' => $validatedData['mobile_no'],
        'google_map_link' => $validatedData['google_map_link'] ?? null,

        // ✅ New auto-assigned category-based priority
        'priority' => $nextPriority,
    ];

    // ✅ 4. Create the shop record
    $shop = Shop::create($shopData);

    return redirect()->route('shop.index')->with('success', 'Shop created successfully with priority assigned.');
}

    

  public function edit($id)
    {
        $shop = Shop::findOrFail($id);
        $shop_others= ShopOther::where('shop_id',$id)->get();
        $shop->time = json_decode($shop->time, true);
        $subcategories = Subcategory::with('category', 'owner')->get();
        $categories = Category::all();
        $owner = User::where('is_admin','!=', 'staff')->get();
       
        return view('backend.Shop.edit', compact('shop', 'categories', 'owner','shop_others','subcategories'));
    }

    public function update(Request $request, $id)
{
     
    
    // Validate the request data
    $validatedData = $request->validate([
        'shop_owner_id' => 'required|exists:users,id',
        'shop_name' => 'nullable|string|max:255',
        'shop_no' => 'nullable|string|max:255',
        'area' => 'nullable|string|max:255',
        'city' => 'required|string|max:255',
        'state' => 'nullable',
        'district' => 'nullable',
        'country' => 'nullable|string|max:255',
        'zipcode' => 'required|string|max:10',
        'shop_image' => 'nullable|image|mimes:jpeg,png,jpg|',
        'description' => 'nullable|string',
        'services' => 'nullable|string',
        'subcategory_id' => 'required',
        'category_id' => 'required',
        'department_name' => $request->category_id == 6 ? 'required|string|max:255' : '',
    'office_name' => $request->category_id == 6 ? 'required|string|max:255' : '',
    'officer_name' => $request->category_id == 6 ? 'required|string|max:255' : '',
         'website_link' => 'nullable',
            'email' => 'required|email',
            'mobile_no' => 'required',
            'google_map_link' => 'nullable',
    ]);


        $uploadedFiles = $this->handleUploads($request);
    // Find the shop to update
    $shop = Shop::findOrFail($id);
    
    $shop->shop_image = $uploadedFiles['shop_image'] ?? $shop->shop_image ;
    $shop->catlog_0 = $request->hasFile('catlog_0')? $uploadedFiles['catlog_0']  : ($request->existing_catlog_0 != null ? $shop->catlog_0 : null);
    $shop->catlog_1 = $request->hasFile('catlog_1')? $uploadedFiles['catlog_1']  : ($request->existing_catlog_1 != null ? $shop->catlog_1 : null);
    $shop->catlog_2 = $request->hasFile('catlog_2')? $uploadedFiles['catlog_2']  : ($request->existing_catlog_2 != null ? $shop->catlog_2 : null);
    $shop->catlog_3 = $request->hasFile('catlog_3')? $uploadedFiles['catlog_3']  : ($request->existing_catlog_3 != null ? $shop->catlog_3 : null);
    $shop->catlog_4 = $request->hasFile('catlog_4')? $uploadedFiles['catlog_4']  : ($request->existing_catlog_4 != null ? $shop->catlog_4 : null);
    $shop->shop_owner_id = $validatedData['shop_owner_id'];
    $shop->owner_id = Auth::id();
    $shop->shop_name = $validatedData['shop_name'];
    $shop->shop_no = $validatedData['shop_no'];
    $shop->area = $validatedData['area'] ?? null;
    $shop->city = $validatedData['city'];
    $shop->state = $validatedData['state'] ?? $shop->state ;
    $shop->district = $validatedData['district'] ??  $shop->district;
    $shop->country = $validatedData['country'] ?? $shop->country ;
    $shop->zipcode = $validatedData['zipcode'];
    $shop->description = $validatedData['description'] ?? null;
    $shop->services = $validatedData['services'] ?? null;
    $shop->email = $validatedData['email'] ?? null;
    $shop->website_link = $validatedData['website_link'] ?? null;
    $shop->mobile_no = $validatedData['mobile_no'] ?? null;
    $shop->google_map_link = $validatedData['google_map_link'] ?? null;
    $shop->category_id = $validatedData['category_id'];
   $shop->department_name = $validatedData['department_name'] ?? null;
$shop->office_name = $validatedData['office_name'] ?? null;
$shop->officer_name = $validatedData['officer_name'] ?? null;

   $shop->subcategory_id = $validatedData['subcategory_id'];
    
    // Save the updated shop
    $shop->save();

    // Handle other images if they are provided
    // if ($request->hasFile('other_images')) {
    //     // First, delete the existing other images if you want to replace them
    //     // ShopOther::where('shop_id', $shop->id)->delete(); // Uncomment this if you want to delete existing images
        
    //     foreach ($request->file('other_images') as $image) {
    //         // Generate a unique name for each image
    //         $otherImageName = time() . '_' . $image->getClientOriginalName();
    
    //         // Move the image to the desired directory
    //         $image->move(public_path('uploads/shop_others'), $otherImageName);
    
    //         // Store the new image data in the shop_others table
    //         ShopOther::create([
    //             'shop_id' => $shop->id, // Use the id of the updated shop
    //             'other_image' => 'uploads/shop_others/' . $otherImageName,
    //         ]);
    //     }
    // }

    // Redirect with success message
    return redirect()->route('shop.index')->with('success', 'Shop updated successfully.');
}


    public function destroy($id)
    {
        $shop = Shop::findOrFail($id);
        if ($shop->shop_image) {
            Storage::disk('public')->delete($shop->shop_image);
        }
        $shop->delete();

        return redirect()->route('shop.index')->with('success', 'Shop deleted successfully.');
    }

    public function deleteOtherImage($id)
    {
       // Getting the image ID from the request
        
        // Find the ShopOther record by ID
        $shopOther = ShopOther::findOrFail($id);

        // Delete the image file from storage
        if (Storage::exists($shopOther->other_image)) {
            Storage::delete($shopOther->other_image);
        }

        // Delete the ShopOther record from the database
        $shopOther->delete();

        // Return a success response
        return response()->json(['success' => true]);
    }

public function changeStatus(Request $request, $id)
{
    $shop = Shop::findOrFail($id);

    // Validate that the status is either approved or rejected
    $request->validate([
        'status' => 'required|in:approved,rejected',
    ]);

    // Update the status of the shop
    $shop->shop_status = $request->status;
    $shop->save();
    $getUser = User::where('id',$shop->shop_owner_id)->first();
    
    // Send notification to user
    if ($getUser && $getUser->firebase_token) {
        try {
            $this->sendFirebaseNotification($getUser->firebase_token, [
                'title' => 'Shop Status Update',
                'body' => "Your shop has been {$request->status}."
            ]);
        } catch (\Exception $e) {
            // You can log this if needed
            \Log::error("Failed to send notification to user ID {$getUser->id}: " . $e->getMessage());
        }
    }
    
            
        Notification::create([
            'user_id' => $shop->shop_owner_id,
            'title' => 'Shop Approved',
            'message' => 'Your business Approved successfully.',
        ]);

    return response()->json(['message' => 'Shop status updated successfully!']);
}

private function sendFirebaseNotification($firebaseToken, $notification)
{
    $serviceAccountPath = base_path(env('FIREBASE_SERVICE_ACCOUNT'));
    $serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);

    $now = Carbon::now()->timestamp;
    $exp = $now + 3600;

    $payload = [
        "iss" => $serviceAccount['client_email'],
        "scope" => "https://www.googleapis.com/auth/firebase.messaging",
        "aud" => "https://oauth2.googleapis.com/token",
        "iat" => $now,
        "exp" => $exp,
    ];

    $jwt = JWT::encode($payload, $serviceAccount['private_key'], 'RS256');

    $client = new Client();
    $tokenResponse = $client->post('https://oauth2.googleapis.com/token', [
        'form_params' => [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]
    ]);

    $accessToken = json_decode($tokenResponse->getBody(), true)['access_token'];
    $firebaseProjectId = env('FIREBASE_PROJECT_ID');

    $message = [
        'message' => [
            'token' => $firebaseToken,
            'notification' => $notification,
            'android' => ['priority' => 'high'],
            'apns' => ['headers' => ['apns-priority' => '10']],
            'data' => ['type' => 'shop_status_update']
        ]
    ];

    $client->post("https://fcm.googleapis.com/v1/projects/{$firebaseProjectId}/messages:send", [
        'headers' => [
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ],
        'json' => $message
    ]);
}

public function show($id)
{
    $shop = Shop::findOrFail($id);
    $shop_others= ShopOther::where('shop_id',$id)->get();
    $shop->time = json_decode($shop->time, true);
    $categories = Category::where('id',$shop->category_id)->first();
    $subcategories = Subcategory::where('id',$shop->subcategory_id)->first();
    $owner = User::where('id',$shop->shop_owner_id)->first();
   
    return view('backend.Shop.view', compact('shop', 'categories', 'owner','shop_others','subcategories'));
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// ///////////////////////////////////////API Section ///////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  
// public function searchApi($search_input)
// {
//     // Trim and validate the input
//     $query = trim($search_input);

//     if (empty($query)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Search query is required',
//         ], 400);
//     }

// Fetch shops based on shop name, category name, subcategory name, or city
// $shops = Shop::with(['shopOwner', 'category', 'subcategory'])->whereHas('shopOwner', function ($query) {
//             $query->where('payment_status', 'active');
//         })
//     ->where(function ($queryBuilder) use ($query) {
//         $queryBuilder->where('shop_name', 'LIKE', '%' . $query . '%') // Search in shop_name
//             ->orWhereHas('category', function ($q) use ($query) {
//                 $q->where('category_name', 'LIKE', '%' . $query . '%'); // Search in related category_name
//             })
//             ->orWhereHas('subcategory', function ($q) use ($query) { 
//                 $q->where('subcategory_name', 'LIKE', '%' . $query . '%'); // Search in related subcategory_name
//             })
//             ->orWhere('district', 'LIKE', '%' . $query . '%')
//             ->orWhere('area', 'LIKE', '%' . $query . '%'); // Direct search in the city column of the shops table
//     })
//     ->where('shop_status', 'approved') // Ensure shop_status is 'approved'
//     ->get();

// $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
//     ->where('shop_status', 'approved')
//     ->whereHas('shopOwner', function ($query) {
//         $query->where(function ($q) {
//             $q->where('created_at', '>=', Carbon::now()->subMonth()); // Free trial
//         })->orWhere(function ($q) {
//             $q->where('created_at', '<', Carbon::now()->subMonth())   // Over a month old
//               ->where('payment_status', 'active');                    // Must have active payment
//         });
//     })
//     ->where(function ($queryBuilder) use ($query) {
//         $queryBuilder->where('shop_name', 'LIKE', '%' . $query . '%')
//             ->orWhereHas('category', function ($q) use ($query) {
//                 $q->where('category_name', 'LIKE', '%' . $query . '%');
//             })
//             ->orWhereHas('subcategory', function ($q) use ($query) {
//                 $q->where('subcategory_name', 'LIKE', '%' . $query . '%');
//             })
//             ->orWhere('district', 'LIKE', '%' . $query . '%')
//             ->orWhere('area', 'LIKE', '%' . $query . '%');
//     })
//     ->orderBy('id', 'DESC')
//     ->get();


//     // Check if any shops were found
//     if ($shops->isEmpty()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'No shops found matching the search query.',
//         ], 404);
//     }

//     // Transform the results
//     $transformedShops = $shops->map(function ($shop) {
//         return [
//             'id' => $shop->id,
//             'shop_owner_id' => $shop->shop_owner_id,
//             'owner_id' => $shop->owner_id,
//             'category_id' => $shop->category_id,
//             'subcategory_id' => $shop->subcategory_id,
//             'shop_name' => $shop->shop_name,
//             'shop_no' => $shop->shop_no,
//             'area' => $shop->area,
//             'city' => $shop->city,
//             'state' => $shop->state,
//             'district' => $shop->district,
//             'country' => $shop->country,
//             'zipcode' => $shop->zipcode,
//             'shop_image' => $shop->shop_image,
//             'shop_status' => $shop->shop_status,
//             'description' => strip_tags($shop->description),
//             'services' => strip_tags($shop->services),
//             'office_name' =>$shop->office_name,
//             'shop_owner' => $shop->shopOwner,
//             'category' => $shop->category,
//             'subcategory' => $shop->subcategory,
//             'created_at' => $shop->created_at,
//             'updated_at' => $shop->updated_at,
//         ];
//     });

//     // Return the transformed data
//     return response()->json([
//         'success' => true,
//         'data' => $transformedShops,
//         'message' => 'Search results retrieved successfully',
//     ]);
// }



public function searchApi($search_input)
{
    // Trim and validate the input
    $query = trim($search_input);

    if (empty($query)) {
        return response()->json([
            'success' => false,
            'message' => 'Search query is required',
        ], 400);
    }

    $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
        ->withCount([
            'visits as total_visits',
            'visits as unique_visitors' => function ($q) {
                $q->select(DB::raw('COUNT(DISTINCT user_id)'));
            }
        ])
        ->where('shop_status', 'approved')
        ->whereHas('shopOwner', function ($query) {
            $query->where(function ($q) {
                $q->where('created_at', '>=', Carbon::now()->subMonth()); // Free trial
            })->orWhere(function ($q) {
                $q->where('created_at', '<', Carbon::now()->subMonth())
                  ->where('payment_status', 'active');
            });
        })
        ->where(function ($queryBuilder) use ($query) {
            $queryBuilder->where('shop_name', 'LIKE', '%' . $query . '%')
                ->orWhereHas('category', function ($q) use ($query) {
                    $q->where('category_name', 'LIKE', '%' . $query . '%');
                })
                ->orWhereHas('subcategory', function ($q) use ($query) {
                    $q->where('subcategory_name', 'LIKE', '%' . $query . '%');
                })
                ->orWhere('district', 'LIKE', '%' . $query . '%')
                 ->orWhere('city', 'LIKE', '%' . $query . '%')
                ->orWhere('area', 'LIKE', '%' . $query . '%');
        })
        ->orderBy('id', 'DESC')
        ->get();

    if ($shops->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No shops found matching the search query.',
        ], 404);
    }

    $transformedShops = $shops->map(function ($shop) {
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
            'description' => strip_tags($shop->description),
            'services' => strip_tags($shop->services),
            'office_name' => $shop->office_name,
            'shop_owner' => $shop->shopOwner,
            'category' => $shop->category,
            'subcategory' => $shop->subcategory,
            'total_visits' => $shop->total_visits,
            'unique_visitors' => $shop->unique_visitors,
            'created_at' => $shop->created_at,
            'updated_at' => $shop->updated_at,
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $transformedShops,
        'message' => 'Search results retrieved successfully',
    ]);
}

public function CityShopApi($cityName)
{
    // Capitalize the input city name
    $capitalizedCity = ucwords(strtolower($cityName));

    // // Fetch shops matching the city name
    // $shops = Shop::whereRaw('LOWER(city) = ?', [strtolower($capitalizedCity)])->with(['shopOwner', 'category','subcategory'])->where('shop_status', 'approved')->get();
$shops = Shop::whereRaw('LOWER(city) = ?', [strtolower($capitalizedCity)])
    ->with(['shopOwner', 'category', 'subcategory'])
    ->where('shop_status', 'approved')
    ->whereHas('shopOwner', function ($query) {
        $query->where(function ($q) {
            $q->where('created_at', '>=', Carbon::now()->subMonth()); // Free trial
        })->orWhere(function ($q) {
            $q->where('created_at', '<', Carbon::now()->subMonth())   // Older than a month
              ->where('payment_status', 'active');                    // Paid users
        });
    })
    ->get();
    // Transform data
    $transformedShops = $shops->map(function ($shop) {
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
            'office_name' =>$shop->office_name,
            'district' => $shop->district,
            'country' => $shop->country,
            'zipcode' => $shop->zipcode,
            'shop_image' => $shop->shop_image,
            'shop_status' => $shop->shop_status,
            'description' => strip_tags($shop->description), // Remove HTML from description
            'services' => strip_tags($shop->services),       // Remove HTML from services
             'shop_owner' => $shop->shopOwner,                // Related shop owner data
            'category' => $shop->category, 
            'subcategory' => $shop->subcategory,     
            'created_at' => $shop->created_at,
            'updated_at' => $shop->updated_at,
        ];
    });

    // Return transformed data
    return response()->json([
        'success' => true,
        'data' => $transformedShops,
        'message' => 'Shops matching the city retrieved successfully',
    ]);
}


 
  public function CityApi()
{
    // Fetch unique city names from shops
    $cities = Shop::select('city')
    ->where('payment_status', 'active')
        ->distinct()
        ->get()
        ->map(function ($shop) {
            // Capitalize the city name
            return ucwords(strtolower($shop->city)); // Converts to "Capitalized Form"
        })
        ->unique() // Ensure the city names are unique
        ->values(); // Reset keys for JSON response

    // Return the data as a JSON response
    return response()->json([
        'success' => true,
        'data' => $cities,
        'message' => 'Unique city names retrieved successfully'
    ]);
}



  
// public function indexApi()
// {


// $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
//      ->orderBy('priority', 'desc')
//     ->where('shop_status', 'approved')
//     ->whereHas('shopOwner', function ($query) {
//         $query->where(function ($q) {
//             $q->where('created_at', '>=', Carbon::now()->subMonth()); // less than 1 month old
//         })->orWhere(function ($q) {
//             $q->where('created_at', '<', Carbon::now()->subMonth()) // more than 1 month old
//               ->where('payment_status', 'active'); // must have active payment
//         });
//     })
//     ->orderBy('id', 'DESC')
//     ->get();

//     // Fetch shops with related shopOwner and category
// // $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
// //     ->where('shop_status', 'approved')
// //     ->orderBy('id', 'DESC')
// //     ->get();

//     // Transform data
    
//     $transformedShops = $shops->map(function ($shop) {
//         return [
//             'id' => $shop->id,
//             'shop_owner_id' => $shop->shop_owner_id,
//             'owner_id' => $shop->owner_id,
//             'category_id' => $shop->category_id,
//             'subcategory_id' => $shop->subcategory_id,
//             'shop_name' => $shop->shop_name,
//             'shop_no' => $shop->shop_no,
//             'area' => $shop->area,
//             'city' => $shop->city,
//             'state' => $shop->state,
//             'district' => $shop->district,
//             'country' => $shop->country,
//             'zipcode' => $shop->zipcode,
//             'shop_image' => $shop->shop_image,
//             'shop_status' => $shop->shop_status,
//             'description' => strip_tags($shop->description), // Remove HTML from description
//             'services' => strip_tags($shop->services),       // Remove HTML from services
//             'shop_owner' => $shop->shopOwner,                // Related shop owner data
//             'category' => $shop->category, 
//             'subcategory' => $shop->subcategory, // Related category data
//             'created_at' => $shop->created_at,
//             'updated_at' => $shop->updated_at,
//         ];
//     });

//     // Return the transformed data as a JSON response
//     return response()->json([
//         'success' => true,
//         'data' => $transformedShops,
//         'message' => 'Shops retrieved successfully',
//     ]);
// }

// public function index()
// {
//     $user = Auth::user();

//     $defaultPermissions = [
//         'shop_add' => 1,
//         'shop_edit' => 1,
//         'shop_delete' => 1,
//         'shop_viewown' => 1,
//         'shop_viewall' => 1,
//         'shop_change_status' => 1,
//     ];

//     if ($user->is_admin === 'staff' || $user->is_admin === 'shopowner') {
//         $permission = DB::table('rolepermissions')->where('role_id', $user->role_id)->first();
//         $permissions = $permission ? (array)$permission : $defaultPermissions;

//         if (!empty($permissions) && ($permissions['shop_viewall'] === 2)) {
//             $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
//                 ->orderByRaw("
//                     CASE 
//                         WHEN priority = 1 THEN 1   -- High
//                         WHEN priority IN (2,3,4) THEN 2  -- Medium
//                         WHEN priority = 0 THEN 3   -- Low
//                         ELSE 4
//                     END
//                 ")
                
//                 ->get();
//         } elseif (!empty($permissions) && ($permissions['shop_viewown'] === 2 && $permissions['shop_viewall'] === 1)) {
//             $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
//                 ->where('shops.owner_id', $user->id)
//                  ->orderByRaw("
//         CASE 
//             WHEN priority = 1 THEN 1          -- High first
//             WHEN priority = 0 THEN 3          -- Low last
//             ELSE 2                            -- Medium (2,3,4,...)
//         END ASC
//     ")
//     ->orderByRaw("
//         CASE WHEN priority > 1 THEN priority ELSE 0 END ASC
//     ") 
              
//                 ->get();
//         } else {
//             $shops = [];
//         }
//     } elseif ($user->is_admin === 'admin') {
//         $permissions = [
//             'shop_add' => 2,
//             'shop_edit' => 2,
//             'shop_delete' => 2,
//             'shop_viewown' => 2,
//             'shop_viewall' => 2,
//             'shop_change_status' => 2,
//         ];

//         $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
//              ->orderByRaw("
//         CASE 
//             WHEN priority = 1 THEN 1          -- High first
//             WHEN priority = 0 THEN 3          -- Low last
//             ELSE 2                            -- Medium (2,3,4,...)
//         END ASC
//     ")
//     ->orderByRaw("
//         CASE WHEN priority > 1 THEN priority ELSE 0 END ASC
//     ") 
//             ->get();
//     } else {
//         $permissions = $defaultPermissions;
//         $shops = [];
//     }

//     return view('backend.Shop.index', compact('shops', 'permissions'));
// }
// public function index()
// {
//     $user = Auth::user();

//     $defaultPermissions = [
//         'shop_add' => 1,
//         'shop_edit' => 1,
//         'shop_delete' => 1,
//         'shop_viewown' => 1,
//         'shop_viewall' => 1,
//         'shop_change_status' => 1,
//     ];

//     if ($user->is_admin === 'staff' || $user->is_admin === 'shopowner') {
//         $permission = DB::table('rolepermissions')->where('role_id', $user->role_id)->first();
//         $permissions = $permission ? (array)$permission : $defaultPermissions;

//         if (!empty($permissions) && ($permissions['shop_viewall'] === 2)) {
//             $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
//                 ->orderBy('id', 'desc')
//                 ->get();
//         } elseif (!empty($permissions) && ($permissions['shop_viewown'] === 2 && $permissions['shop_viewall'] === 1)) {
//             $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
//                 ->where('shops.owner_id', $user->id)
//                 ->orderBy('id', 'desc')
//                 ->get();
//         } else {
//             $shops = [];
//         }
//     } elseif ($user->is_admin === 'admin') {
//         $permissions = [
//             'shop_add' => 2,
//             'shop_edit' => 2,
//             'shop_delete' => 2,
//             'shop_viewown' => 2,
//             'shop_viewall' => 2,
//             'shop_change_status' => 2,
//         ];

//         $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
//             ->orderBy('id', 'desc')
//             ->get();
//     } else {
//         $permissions = $defaultPermissions;
//         $shops = [];
//     }

//     return view('backend.Shop.index', compact('shops', 'permissions'));
// }



public function index()
{
    $user = Auth::user();

    $defaultPermissions = [
        'shop_add' => 1,
        'shop_edit' => 1,
        'shop_delete' => 1,
        'shop_viewown' => 1,
        'shop_viewall' => 1,
        'shop_change_status' => 1,
    ];

    if ($user->is_admin === 'staff' || $user->is_admin === 'shopowner') {

        $permission = DB::table('rolepermissions')
            ->where('role_id', $user->role_id)
            ->first();

        $permissions = $permission ? (array)$permission : $defaultPermissions;

        if (!empty($permissions) && ($permissions['shop_viewall'] === 2)) {

            $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
                ->orderBy('id', 'desc')
                ->get();

        } elseif (!empty($permissions) &&
                  ($permissions['shop_viewown'] === 2 &&
                   $permissions['shop_viewall'] === 1)) {

            $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
                ->where('shops.owner_id', $user->id)
                ->orderBy('id', 'desc')
                ->get();

        } else {

            $shops = collect();
        }

    } elseif ($user->is_admin === 'admin') {

        $permissions = [
            'shop_add' => 2,
            'shop_edit' => 2,
            'shop_delete' => 2,
            'shop_viewown' => 2,
            'shop_viewall' => 2,
            'shop_change_status' => 2,
        ];

        $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
            ->orderBy('id', 'desc')
            ->get();

    } else {

        $permissions = $defaultPermissions;
        $shops = collect();
    }

    $categories = Category::orderBy('category_name')->get();

    $subcategories = Subcategory::orderBy('subcategory_name')->get();

    return view('backend.Shop.index',
        compact(
            'shops',
            'permissions',
            'categories',
            'subcategories'
        ));
}
public function indexApi()
{
    $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
        ->where('shop_status', 'approved')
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
            WHEN priority = 1 THEN 1          -- High first
            WHEN priority = 0 THEN 3          -- Low last
            ELSE 2                            -- Medium (2,3,4,...)
        END ASC
    ")
    ->orderByRaw("
        CASE WHEN priority > 1 THEN priority ELSE 0 END ASC
    ") 
        ->get();

    $transformedShops = $shops->map(function ($shop) {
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
            'office_name' =>$shop->office_name,
            'state' => $shop->state,
            'district' => $shop->district,
            'country' => $shop->country,
            'zipcode' => $shop->zipcode,
            'shop_image' => $shop->shop_image,
            'shop_status' => $shop->shop_status,
            'priority' => $shop->priority, // numeric priority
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
        'success' => true,
        'data' => $transformedShops,
        'message' => 'Shops retrieved successfully',
    ]);
}


// public function indexApi()
// {
//     $shops = Shop::with(['shopOwner', 'category', 'subcategory'])
//         ->where('shop_status', 'approved')
//         ->whereHas('shopOwner', function ($query) {
//             $query->where(function ($q) {
//                 $q->where('created_at', '>=', \Carbon\Carbon::now()->subMonth());
//             })->orWhere(function ($q) {
//                 $q->where('created_at', '<', \Carbon\Carbon::now()->subMonth())
//                   ->where('payment_status', 'active');
//             });
//         })
//         ->orderByRaw("
//             CASE 
//                 WHEN priority = 1 THEN 1      -- High first
//                 WHEN priority = 0 THEN 3      -- Low last
//                 ELSE 2                        -- Medium
//             END ASC
//         ")
//         ->orderByRaw("
//             CASE WHEN priority > 1 THEN priority ELSE 0 END ASC
//         ")
//         ->paginate(20);  // ⭐ Add pagination here (20 per page)

//     // Transform paginated data
//     $transformed = $shops->getCollection()->map(function ($shop) {
//         return [
//             'id' => $shop->id,
//             'shop_owner_id' => $shop->shop_owner_id,
//             'owner_id' => $shop->owner_id,
//             'category_id' => $shop->category_id,
//             'subcategory_id' => $shop->subcategory_id,
//             'shop_name' => $shop->shop_name,
//             'shop_no' => $shop->shop_no,
//             'area' => $shop->area,
//             'city' => $shop->city,
//             'office_name' => $shop->office_name,
//             'state' => $shop->state,
//             'district' => $shop->district,
//             'country' => $shop->country,
//             'zipcode' => $shop->zipcode,
//             'shop_image' => $shop->shop_image,
//             'shop_status' => $shop->shop_status,
//             'priority' => $shop->priority,
//             'description' => strip_tags($shop->description),
//             'services' => strip_tags($shop->services),
//             'shop_owner' => $shop->shopOwner,
//             'category' => $shop->category,
//             'subcategory' => $shop->subcategory,
//             'created_at' => $shop->created_at,
//             'updated_at' => $shop->updated_at,
//         ];
//     });

//     // Replace paginated results with transformed version
//     $shops->setCollection($transformed);

//     return response()->json([
//         'success' => true,
//         'data' => $shops,
//         'message' => 'Shops retrieved successfully',
//     ]);
// }


public function updatePriority(Request $request, $id)
{
    $request->validate([
        'priority' => 'required|integer|min:1',
    ]);

    $shop = Shop::findOrFail($id);
    $newPriority = $request->priority;

    // Determine category scope (you can adapt for subcategory if needed)
    $categoryId = $shop->category_id;

    DB::transaction(function () use ($shop, $newPriority, $categoryId) {

        // Count total shops in same category
        $maxPriority = Shop::where('category_id', $categoryId)->count();

        // Clamp priority if user enters too large a number
        if ($newPriority > $maxPriority) {
            $newPriority = $maxPriority;
        }

        // Get the old priority before change
        $oldPriority = $shop->priority;

        if ($oldPriority == $newPriority) {
            // No change needed
            return;
        }

        if ($oldPriority < $newPriority) {
            // Moving down the list → shift up shops between old+1 and new
            Shop::where('category_id', $categoryId)
                ->whereBetween('priority', [$oldPriority + 1, $newPriority])
                ->decrement('priority');
        } else {
            // Moving up the list → shift down shops between new and old-1
            Shop::where('category_id', $categoryId)
                ->whereBetween('priority', [$newPriority, $oldPriority - 1])
                ->increment('priority');
        }

        // Finally, update the current shop’s priority
        $shop->priority = $newPriority;
        $shop->save();
    });

    return response()->json([
        'success' => true,
        'message' => 'Shop priority updated successfully and reordered within category.',
        'data' => $shop,
    ]);
}




public function showApi($id)
{
    // Fetch the shop details with LEFT JOINs for related data
    $shop = DB::table('shops as s')
        ->leftJoin('users as u', 's.owner_id', '=', 'u.id') // Join shop owners
        ->leftJoin('categories as c', 's.category_id', '=', 'c.id')
        ->leftJoin('subcategories as sc', 's.subcategory_id', '=', 'sc.id')// Join categories
        ->select(
            's.*',
            'u.name as owner_name',
            'u.email as owner_email',
            'c.category_name as category_name',
             'sc.subcategory_name as subcategory_name'
        )->where('s.shop_status','approved')
        ->where('s.id', $id)
        ->first();

    // If shop not found, return an error
    if (!$shop) {
        return response()->json([
            'status' => false,
            'message' => 'Shop not found.',
        ], 404);
    }

    // Fetch shop_others related to this shop
    $shopOthers = DB::table('shop_others')
        ->where('shop_id', $id)
        ->get();

    
    // Construct the response
    return response()->json([
        'status' => true,
        'message' => 'Shop details retrieved successfully.',
        'data' => [
            'shop' => $shop,
            'shop_others' => $shopOthers,
        ],
    ], 200);
}

// public function storeApi(Request $request)
// {
//     try {
//         // Manually retrieve inputs
//         $shop_owner_id = $request->input('shop_owner_id');
//         $category_id = $request->input('category_id');
//         $subcategory_id = $request->input('subcategory_id');

 

//         // Check if user exists
//         $user = User::find($shop_owner_id);
//         if (!$user) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Shop owner not found.',
//             ], 404);
//         }

//         // Handle file uploads
//         $uploadedFiles = $this->handleUploads($request);

//     $expiryDate = Carbon::now();
//     if ($request->duration_type === 'annual') {
//         $expiryDate = Carbon::now()->addYear();
//     } elseif ($request->duration_type === 'monthly') {
//         $expiryDate = Carbon::now()->addMonth();
//     }

//         // Prepare shop data
//         $shopData = [
//             'shop_owner_id' => $shop_owner_id,
//             'owner_id' => 1,
//             'shop_name' => $request->input('shop_name'),
//              'payment_status' => "Active",
//              'expiry_date' => "$expiryDate",
//             'shop_no' => $request->input('shop_no'),
//             'area' => $request->input('area'),
//             'city' => $request->input('city'),
//             'state' => $request->input('state'),
//             'district' => $request->input('district'),
//             'country' => $request->input('country', 'India'),
//             'zipcode' => $request->input('zipcode'),
//             'shop_image' => $uploadedFiles['shop_image'] ?? null,
//             'catlog_0' => $uploadedFiles['catlog_0'] ?? null,
//             'catlog_1' => $uploadedFiles['catlog_1'] ?? null,
//             'catlog_2' => $uploadedFiles['catlog_2'] ?? null,
//             'catlog_3' => $uploadedFiles['catlog_3'] ?? null,
//             'catlog_4' => $uploadedFiles['catlog_4'] ?? null,
//             'description' => $request->input('description'),
//             'category_id' => $category_id,
//             'subcategory_id' => $subcategory_id,
//             'department_name' => $request->input('department_name'),
//             'office_name' => $request->input('office_name'),
//             'officer_name' => $request->input('officer_name'),
//             'email' => $request->input('email'),
//             'website_link' => $request->input('website_link'),
//             'mobile_no' => $request->input('contact_number'),
//             'proposer_mobile_no' => $request->input('proposer_mobile_no'),
//             'google_map_link' => $request->input('google_map_link'),
//         ];

//         // Create shop entry
//         $shop = Shop::create($shopData);
        
//         Notification::create([
//             'user_id' => $shop_owner_id,
//             'title' => 'Shop Approval Pending',
//             'message' => 'Your business will be displayed in the list after admin approval. Please wait for confirmation.',
//         ]);

//         // Return success response
//         return response()->json([
//             'success' => true,
//             'message' => 'Your business will be displayed in the list after admin approval. Please wait for confirmation.',
//             'shop' => $shop,
//         ], 201);

//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => 'An error occurred.',
//             'error' => $e->getMessage(),
//         ], 500);
//     }
// }

public function storeApi(Request $request)
{
    try {
        // Manually retrieve inputs
        $shop_owner_id = $request->input('shop_owner_id');
        $category_id = $request->input('category_id');
        $subcategory_id = $request->input('subcategory_id');

        // Check if user exists
        $user = User::find($shop_owner_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Shop owner not found.',
            ], 404);
        }

        // Handle file uploads
        $uploadedFiles = $this->handleUploads($request);

        // Determine expiry date
        $expiryDate = Carbon::now();
        if ($request->duration_type === 'annual') {
            $expiryDate = Carbon::now()->addYear();
        } elseif ($request->duration_type === 'monthly') {
            $expiryDate = Carbon::now()->addMonth();
        }

        // ✅ Determine next priority value for this category
        $maxPriority = Shop::where('category_id', $category_id)->max('priority');
        $nextPriority = $maxPriority ? $maxPriority + 1 : 1;

        // Prepare shop data
        $shopData = [
            'shop_owner_id' => $shop_owner_id,
            'owner_id' => 1, // or Auth::id() if authenticated
            'shop_name' => $request->input('shop_name'),
            'payment_status' => "Active",
            'expiry_date' => $expiryDate,
            'shop_no' => $request->input('shop_no'),
            'area' => $request->input('area'),
            'city' => $request->input('city'),
            'state' => $request->input('state'),
            'district' => $request->input('district'),
            'country' => $request->input('country', 'India'),
            'zipcode' => $request->input('zipcode'),
            'shop_image' => $uploadedFiles['shop_image'] ?? null,
            'catlog_0' => $uploadedFiles['catlog_0'] ?? null,
            'catlog_1' => $uploadedFiles['catlog_1'] ?? null,
            'catlog_2' => $uploadedFiles['catlog_2'] ?? null,
            'catlog_3' => $uploadedFiles['catlog_3'] ?? null,
            'catlog_4' => $uploadedFiles['catlog_4'] ?? null,
            'description' => $request->input('description'),
            'category_id' => $category_id,
            'subcategory_id' => $subcategory_id,
            'department_name' => $request->input('department_name'),
            'office_name' => $request->input('office_name'),
            'officer_name' => $request->input('officer_name'),
            'email' => $request->input('email'),
            'website_link' => $request->input('website_link'),
            'mobile_no' => $request->input('contact_number'),
            'proposer_mobile_no' => $request->input('proposer_mobile_no'),
            'google_map_link' => $request->input('google_map_link'),

            // ✅ Automatically assigned category-based priority
            'priority' => $nextPriority,
        ];

        // Create shop entry
        $shop = Shop::create($shopData);

        // Send notification
        Notification::create([
            'user_id' => $shop_owner_id,
            'title' => 'Shop Approval Pending',
            'message' => 'Your business will be displayed in the list after admin approval. Please wait for confirmation.',
        ]);

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Your business will be displayed in the list after admin approval. Please wait for confirmation.',
            'shop' => $shop,
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred.',
            'error' => $e->getMessage(),
        ], 500);
    }
}


/**
 * Handle file uploads for shop and catalogs.
 *
 * @param Request $request
 * @return array
 */
private function handleUploads(Request $request)
{
    $uploadedFiles = [];
    $files = ['shop_image', 'catlog_0', 'catlog_1', 'catlog_2', 'catlog_3', 'catlog_4'];

    foreach ($files as $file) {
        if ($request->hasFile($file)) {
            $filename = pathinfo($request->file($file)->getClientOriginalName(), PATHINFO_FILENAME)
                        . '_' . time() . '.' . $request->file($file)->getClientOriginalExtension();
            
            // Store file in the uploads/shops directory
            $path = $request->file($file)->storeAs('uploads/shops', $filename, 'public');

            // Move file explicitly (Optional, since storeAs already places it in the correct folder)
            $destinationPath = public_path('uploads/shops');
            $request->file($file)->move($destinationPath, $filename);

            $uploadedFiles[$file] = 'uploads/shops/' . $filename;
        }
    }

    return $uploadedFiles;
}




public function updateApi(Request $request, $id)
{
    try {
        // Find the shop by ID
        $shop = Shop::find($id);
        if (!$shop) {
            return response()->json([
                'success' => false,
                'message' => 'Shop not found.',
            ], 404);
        }

        $user = User::find($shop->shop_owner_id);

        // Handle shop image upload (if provided)
        if ($request->hasFile('shop_image')) {
            if ($shop->shop_image && file_exists(public_path($shop->shop_image))) {
                unlink(public_path($shop->shop_image));
            }

            $fileNameWithExtension = $request->file('shop_image')->getClientOriginalName();
            $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
            $extension = $request->file('shop_image')->getClientOriginalExtension();
            $uniqueFileName = $fileName . '_' . time() . '.' . $extension;
            $request->file('shop_image')->move(public_path('uploads/shops'), $uniqueFileName);
            $shop->shop_image = 'uploads/shops/' . $uniqueFileName;
        }

        // Handle catalog images upload (if provided)
        $catalogFiles = ['catlog_0', 'catlog_1', 'catlog_2', 'catlog_3', 'catlog_4'];
        foreach ($catalogFiles as $file) {
            if ($request->hasFile($file)) {
                $fileNameWithExtension = $request->file($file)->getClientOriginalName();
                $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
                $extension = $request->file($file)->getClientOriginalExtension();
                $uniqueFileName = $fileName . '_' . time() . '.' . $extension;
                $request->file($file)->move(public_path('uploads/shops'), $uniqueFileName);
                $shop->$file = 'uploads/shops/' . $uniqueFileName;
            } else {
                $shop->$file = null;
            }
        }

        // Update the shop details
        $shop->shop_name = $request->shop_name ?? $shop->shop_name;
        $shop->shop_no = $request->shop_no ?? $shop->shop_no;
         $shop->proposer_mobile_no =$request->proposer_mobile_no ?? $shop->proposer_mobile_no;
        $shop->area = $request->area ?? $shop->area;
        $shop->city = $request->city ?? $shop->city;
        $shop->state = $request->state ?? $shop->state;
        $shop->district = $request->district ?? $shop->district;
        $shop->country = $request->country ?? $shop->country;
        $shop->zipcode = $request->zipcode ?? $shop->zipcode;
        $shop->description = $request->description ?? $shop->description;
        $shop->category_id = $request->has('category_id') ? $request->category_id : $shop->category_id;
        $shop->subcategory_id = $request->has('subcategory_id') ? $request->subcategory_id : $shop->subcategory_id;
        $shop->department_name = $request->department_name ?? $shop->department_name;
        $shop->office_name = $request->office_name ?? $shop->office_name;
        $shop->officer_name = $request->officer_name ?? $shop->officer_name;
        $shop->email = $request->email ?? $shop->email;
        $shop->website_link = filter_var($request->website_link, FILTER_VALIDATE_URL) ? $request->website_link : $shop->website_link;
        $shop->mobile_no = $request->mobile_no ?? $shop->mobile_no;
        $shop->google_map_link = filter_var($request->google_map_link, FILTER_VALIDATE_URL) ? $request->google_map_link : $shop->google_map_link;

        // Save the updated shop details
        $shop->save();

        return response()->json([
            'success' => true,
            'message' => 'Shop updated successfully.',
            'shop' => $shop,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while updating the shop.',
            'error' => $e->getMessage(),
        ], 500);
    }
}







public function destroyApii($id)
{
    try {
        // Find the shop by ID
        $shop = Shop::findOrFail($id);

        // Delete the shop image if it exists
        if ($shop->shop_image) {
            Storage::disk('public')->delete($shop->shop_image);
        }

        // Delete the shop record
        $shop->delete();

        // Return a JSON response indicating success
        return response()->json([
            'success' => true,
            'message' => 'Shop deleted successfully.',
        ], 200);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        // Handle case where shop is not found
        return response()->json([
            'success' => false,
            'message' => 'Shop not found.',
        ], 404);
    } catch (\Exception $e) {
        // Handle general errors
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while deleting the shop.',
            'error' => $e->getMessage(),
        ], 500);
    }
}



// public function shopbycat($cat_id)
// {
//     try {
//         $shops = Shop::where('category_id', $cat_id)
//     ->with(['shopOwner', 'category', 'subcategory'])
//     ->where('shop_status', 'approved')
//     ->whereHas('shopOwner', function ($query) {
//         $query->where(function ($q) {
//             $q->where('created_at', '>=', Carbon::now()->subMonth()); // Within 1 month (free trial)
//         })->orWhere(function ($q) {
//             $q->where('created_at', '<', Carbon::now()->subMonth())   // Older than 1 month
//               ->where('payment_status', 'active');                    // Must be active
//         });
//     })
//     ->orderBy('id', 'DESC')
//     ->get();
//     // Fetch the shops by category ID
// // $shops = Shop::where('subcategory_id', $subcat_id)
// //     ->with(['shopOwner', 'category', 'subcategory'])
// //     ->where('shop_status', 'approved')
// //     ->orderBy('id', 'DESC')
// //     ->get();

//         // Check if any shops exist
//         if ($shops->isEmpty()) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'No shops found for the given category ID.',
//             ], 404);
//         }

//         // Return the shop data as JSON
//         return response()->json([
//             'success' => true,
//             'message' => 'Related shops retrieved successfully.',
//             'data' => $shops,
//         ], 200);
//     } catch (\Exception $e) {
//         // Handle unexpected errors
//         return response()->json([
//             'success' => false,
//             'message' => 'An error occurred while retrieving the shops.',
//             'error' => $e->getMessage(),
//         ], 500);
//     }
// }

public function shopbycat($cat_id)
{
    try {
        $shops = Shop::where('category_id', $cat_id)
            ->with(['shopOwner', 'category', 'subcategory'])
            ->where('shop_status', 'approved')
            ->whereHas('shopOwner', function ($query) {
                $query->where(function ($q) {
                    // Free trial within 1 month
                    $q->where('created_at', '>=', Carbon::now()->subMonth());
                })->orWhere(function ($q) {
                    // Paid and active beyond 1 month
                    $q->where('created_at', '<', Carbon::now()->subMonth())
                      ->where('payment_status', 'active');
                });
            })
            ->orderByRaw("
                CASE 
                    WHEN priority = 1 THEN 1          -- High first
                    WHEN priority = 0 THEN 3          -- Low last
                    ELSE 2                            -- Medium next
                END ASC
            ")
            ->orderByRaw("
                CASE WHEN priority > 1 THEN priority ELSE 0 END ASC
            ")
            ->orderBy('id', 'DESC')
            ->get();

        // Check if any shops exist
        if ($shops->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No shops found for the given category ID.',
            ], 404);
        }

        // Optional: transform the response if you want consistency with indexApi()
        $transformedShops = $shops->map(function ($shop) {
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
                'office_name' =>$shop->office_name,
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
            'success' => true,
            'message' => 'Related shops retrieved successfully.',
            'data' => $transformedShops,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while retrieving the shops.',
            'error' => $e->getMessage(),
        ], 500);
    }
}



// public function shopbySubcat($subcat_id)
// {
//     try {
//         $shops = Shop::where('subcategory_id', $subcat_id)
//     ->with(['shopOwner', 'category', 'subcategory'])
//     ->where('shop_status', 'approved')
//     ->whereHas('shopOwner', function ($query) {
//         $query->where(function ($q) {
//             $q->where('created_at', '>=', Carbon::now()->subMonth()); // Free trial users
//         })->orWhere(function ($q) {
//             $q->where('created_at', '<', Carbon::now()->subMonth())   // Older users
//               ->where('payment_status', 'active');                    // Must have active payment
//         });
//     })
//     ->orderBy('id', 'DESC')
//     ->get();
//      // Fetch the shops by category ID
// // $shops = Shop::where('subcategory_id', $subcat_id)
// //     ->with(['shopOwner', 'category', 'subcategory'])
// //     ->where('shop_status', 'approved')
// //     ->orderBy('id', 'DESC')
// //     ->get();

//         // Check if any shops exist
//         if ($shops->isEmpty()) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'No shops found for the given Sub category ID.',
//             ], 404);
//         }

//         // Return the shop data as JSON
//         return response()->json([
//             'success' => true,
//             'message' => 'Related shops retrieved successfully.',
//             'data' => $shops,
//         ], 200);
//     } catch (\Exception $e) {
//         // Handle unexpected errors
//         return response()->json([
//             'success' => false,
//             'message' => 'An error occurred while retrieving the shops.',
//             'error' => $e->getMessage(),
//         ], 500);
//     }
// }
public function shopbySubcat($subcat_id)
{
    try {
        $shops = Shop::where('subcategory_id', $subcat_id)
            ->with(['shopOwner', 'category', 'subcategory'])
            ->where('shop_status', 'approved')
            
            ->orderByRaw("
                CASE 
                    WHEN priority = 1 THEN 1          -- High first
                    WHEN priority = 0 THEN 3          -- Low last
                    ELSE 2                            -- Medium next
                END ASC
            ")
            ->orderByRaw("
                CASE WHEN priority > 1 THEN priority ELSE 0 END ASC
            ")
            ->orderBy('id', 'DESC')
            ->get();
           

        // Check if any shops exist
        // if ($shops->isEmpty()) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'No shops found for the given subcategory ID.',
        //     ], 404);
        // }
        if ($shops->isEmpty()) {
return response()->json([
'success' => true,
'message' => 'No shops found.',
'data' => []
], 200);
}


        // Transform the data (consistent with indexApi)
        $transformedShops = $shops->map(function ($shop) {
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
                'office_name' =>$shop->office_name,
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

        // Success response
        return response()->json([
            'success' => true,
            'message' => 'Related shops retrieved successfully.',
            'data' => $transformedShops,
        ], 200);

    } catch (\Exception $e) {
        // Handle unexpected errors
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while retrieving the shops.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    public function allSubcategory()
{
    // Fetch categories and order by 'id' in descending order
    $categories = Subcategory::orderBy('id', 'desc')->get();

    // Return the categories as a JSON response
    return response()->json([
        'status' => 'success',
        'data' => $categories
    ], 200); // You can use the appropriate HTTP status code, 200 for success
}

    public function getNotification(Request $request)
{
    
       // Check if the user exists in the users table
    $user = User::where('id',$request->user_id)->first();

    // If the user is not found, return an error response
    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'User not found.',
        ], 404); // 404 Not Found
    }
    
    // Fetch categories and order by 'id' in descending order
    $notifications = DB::table('notifications')->where('user_id',$request->user_id)->orderBy('id', 'desc')->get();
    
    
   // Check if no notifications were found
    if ($notifications->isEmpty()) {
        return response()->json([
            'status' => 'success',
            'message' => 'No notifications found for this user.',
            'data' => [],
        ], 200); // Return an empty array if no notifications exist
    }

    // Return the categories as a JSON response
    return response()->json([
        'status' => 'success',
        'data' => $notifications
    ], 200); // You can use the appropriate HTTP status code, 200 for success
}





}