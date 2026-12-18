<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Requirement;
use Illuminate\Support\Facades\Validator;

class RequirementController extends Controller
{
    /**
     * Store a newly created requirement in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
     public function showApi($owner_id)
{
    // Fetch the shop details for the given owner_id with LEFT JOINs for related data
    $shops = DB::table('shops as s')
        ->leftJoin('users as u', 's.shop_owner_id', '=', 'u.id') // Join shop owners
        ->leftJoin('categories as c', 's.category_id', '=', 'c.id') // Join categories
        ->select(
            's.*',
            'u.name as owner_name',
            'u.email as owner_email',
            'c.category_name as category_name'
        )
        ->where('s.shop_status', 'approved')
        ->where('s.shop_owner_id', $owner_id)
        ->get();

    // If no shops are found for the owner, return a not found message
    if ($shops->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No approved shops found for this owner.',
        ], 201);
    }

    // Loop through each shop and fetch its requirements
    $ownerShopsWithRequirements = $shops->map(function ($shop) {
        // Fetch the requirements for the current shop
        $requirements = DB::table('requirements as r')
            ->leftJoin('users as u', 'r.user_id', '=', 'u.id') // Join users for requirements
            ->select(
                'r.*',
                'u.name as user_name',
                'u.email as user_email',
                'u.mobile_number as user_phone'
            )
            ->where('r.shop_id', $shop->id)  // Filter requirements by shop ID
            ->get();

        // Return the shop with its associated requirements
        return [
            'shop' => [
          'payment_status'=> $shop->payment_status,      
          'expiry_date'=> $shop->expiry_date,         
      'id'=> $shop->id ,
      'shop_owner_id'=> $shop->shop_owner_id,
      'owner_id'=>  $shop->owner_id,
      'category_id'=>  $shop->category_id,
      'shop_name'=>  $shop->shop_name,
      'shop_no'=> $shop->shop_no,
      'area'=> $shop->area,
      'city'=> $shop->city,
      'state'=> $shop->state,
      'district'=> $shop->district,
      'country'=> $shop->country,
      'zipcode'=> $shop->zipcode,
      'shop_image'=> $shop->shop_image,
      'shop_status'=> $shop->shop_status,
      'description'=> $shop->description,
      'services'=> $shop->services,
      'created_at'=> $shop->created_at,
      'updated_at'=> $shop->updated_at,
      'email'=> $shop->email,
      'website_link'=> $shop->website_link,
      'google_map_link'=> $shop->google_map_link,
      'mobile_no'=> $shop->mobile_no,
      'subcategory_id'=> $shop->subcategory_id,
      'department_name'=> $shop->department_name,
      'office_name'=> $shop->office_name,
      'officer_name'=> $shop->officer_name,
      'catlog_0'=> $shop->catlog_0,
      'catlog_1'=> $shop->catlog_1,
      'catlog_2'=> $shop->catlog_2,
      'catlog_3'=> $shop->catlog_3,
      'catlog_4'=> $shop->catlog_4,
      'owner_name'=> $shop->owner_name,
      'owner_email'=> $shop->owner_email,
      'category_name'=> $shop->category_name,
              
            ],
            'requirements' => $requirements,  // Attach the requirements for the shop
        ];
    });

    // Return the owner with their shops and requirements
    return response()->json([
        'success' => true,
        'data' => [
            'owner' => [
                'id' => $owner_id,
                'name' => $shops->first()->owner_name,  // Assuming the owner name is the same for all shops
                'email' => $shops->first()->owner_email,  // Assuming the owner email is the same for all shops
            ],
            'shops' => $ownerShopsWithRequirements,
        ],
        'message' => 'Owner and their shops with requirements retrieved successfully.',
    ]);
}


public function store(Request $request)
{
    // ✅ Use Validator for API-friendly validation
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:users,id',
        'name'    => 'required',
        'email'   => 'required|email',
        'shop_id' => 'required|exists:shops,id',
        'message' => 'required',
        'subject'=>  'required',
          'phone'=>  'required',
    ]);

    // ❌ If validation fails, return JSON errors
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors'  => $validator->errors(),
        ], 422);
    }

    // ✅ Create requirement after validation
    $requirement = Requirement::create($validator->validated());

    return response()->json([
        'success' => true,
        'data'    => $requirement,
        'message' => 'Requirement created successfully',
    ], 201);
}

    /**
     * Display a listing of requirements.
     *
     * @return \Illuminate\Http\JsonResponse
     */
   public function index()
{
    
     if (Auth::user()->is_admin === 'staff' || Auth::user()->is_admin === 'shopowner') {
            // Fetch permissions for 'staff' from the database as an array
            $permission = DB::table('rolepermissions')
                ->where('role_id', Auth::user()->role_id)
                ->first();
        
            // Check if permissions are found
            if ($permission) {
                // Convert the object to an associative array
                $permissions = (array) $permission;
            } else {
                // Create an array to hold the modified permissions
                $permissions = [];
        
                // List of modules and permission suffixes
                $modules = [
            'requirement_view'  ,'requirement_delete' 
         
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['requirement_view'] === 2)) ){
                  $requirements = Requirement::with(['user', 'shop'])->orderBy('id', 'desc')->get();
                // Paginate the results with 10 records per page
                
            }
            else{
                      $requirements = [];
                 
                
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
            'requirement_view'  ,'requirement_delete'  
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
           
              $requirements = Requirement::with(['user', 'shop'])->orderBy('id', 'desc')->get();
          
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
             'requirement_view'  ,'requirement_delete' 
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
           $requirements = [];
              
        }
    // Eager load both 'user' and 'shop' relationships
   

    return view('backend.Requirement.index', compact('requirements','permissions'));
}

    public function destroy($id)
{
    $requirement = Requirement::find($id);

    if ($requirement) {
        $requirement->delete();
 return redirect()->route('requirement.index')->with('success', 'Requirement deleted successfully.');
       
    }

 
}

}
