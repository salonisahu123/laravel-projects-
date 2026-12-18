<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Role;
use App\Models\PaymentDetail;
use App\Models\Requirement;
class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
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
        'staff_add',
        'staff_edit',
        'staff_update',
        'staff_delete',
        'staff_viewown',
        'staff_viewall',
        'staff_change_status',
        
            ];
            
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
            
                    $permissions["{$module}"] = 1;
                
            }
        }
        if((isset($permissions)) && (($permissions['staff_viewall'] === 2)) ){
           
            $users = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')->where('users.is_admin','staff')
            ->select('users.*', 'roles.role_name as role_name') // Select all user fields and role name
            ->get();
             
        }
        elseif((isset($permissions)) && (
            ($permissions['staff_viewown'] === 2) && ($permissions['staff_viewall'] === 1)) ){
              
                $users = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')->where('users.is_admin','staff')->where('users.owner_id',Auth::user()->id)
                ->select('users.*', 'roles.role_name as role_name') // Select all user fields and role name
                ->get();         
            }else{
                $users = [];     
        }
     
        
    } else if (Auth::user()->is_admin === 'admin') {
        // Create an array to hold the modified permissions
        $permissions = [];
    
        // List of modules and permission suffixes
        $modules = [
    'staff_add',
    'staff_edit',
    'staff_update',
    'staff_delete',
    'staff_viewown',
    'staff_viewall',
    'staff_change_status',
   
        ];
    // Set permissions for the allowed actions to 2 (admin level)
        foreach ($modules as $module) {
           
            $permissions["{$module}"] = 2;
            
        }
        $users = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')->where('users.is_admin','staff')
        ->select('users.*', 'roles.role_name as role_name') // Select all user fields and role name
        ->get();
      
    } else {
        // Create an array to hold the modified permissions
        $permissions = [];
    
        // List of modules and permission suffixes
        $modules = [
     'staff_add',
    'staff_edit',
    'staff_update',
    'staff_delete',
    'staff_viewown',
    'staff_viewall',
    'staff_change_status',
   
        ];
        
    
        // Set permissions for the allowed actions to 0 (default)
        foreach ($modules as $module) {
            
                $permissions["{$module}"] = 1;
            
        }
        $users = [];
    }




    // Perform a LEFT JOIN with the roles table to fetch users and their roles
 

    return view('backend.Staff.index', compact('users','permissions'));
}

public function indexowner()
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
        'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete'
            ];
            
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
            
                    $permissions["{$module}"] = 1;
                
            }
        }
        if((isset($permissions)) && (($permissions['owners_viewall'] === 2)) ){
           
            $users = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')->where('users.is_admin','shopowner')
            ->select('users.*', 'roles.role_name as role_name') // Select all user fields and role name
            ->get();
             
        }
        elseif((isset($permissions)) && (
            ($permissions['owners_viewown'] === 2) && ($permissions['owners_viewall'] === 1)) ){
              

                $users = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')->where('users.is_admin','shopowner')->where('users.owner_id',Auth::user()->id)
                 ->select('users.*', 'roles.role_name as role_name') // Select all user fields and role name
                 ->get();
                       
            }else{
                $users = [];     
        }
     
        
    } else if (Auth::user()->is_admin === 'admin') {
        // Create an array to hold the modified permissions
        $permissions = [];
    
        // List of modules and permission suffixes
        $modules = [
  'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete'
        ];
    // Set permissions for the allowed actions to 2 (admin level)
        foreach ($modules as $module) {
           
            $permissions["{$module}"] = 2;
            
        }
        $users = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')->where('users.is_admin','shopowner')
        ->select('users.*', 'roles.role_name as role_name') // Select all user fields and role name
        ->get();
      
    } else {
        // Create an array to hold the modified permissions
        $permissions = [];
    
        // List of modules and permission suffixes
        $modules = [
     'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete'
        ];
        
    
        // Set permissions for the allowed actions to 0 (default)
        foreach ($modules as $module) {
            
                $permissions["{$module}"] = 1;
            
        }
        $users = [];
    }






    // Perform a LEFT JOIN with the roles table to fetch users and their roles
    

    return view('backend.ShopOwner.index', compact('users','permissions'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $roles = Role::whereIn('id', function ($query) {
        $query->select('role_id')
              ->from('rolepermissions');
    })->get();
    return view('backend.Staff.create', compact('roles'));
}

public function createowner()
{
    $roles = Role::whereIn('id', function ($query) {
        $query->select('role_id')
              ->from('rolepermissions');
    })->get(); // Assuming you are using a Role model
    return view('backend.ShopOwner.create', compact('roles'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
   
    // Validate the incoming data
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'last_name' => 'required',
        'email' => 'required|email|unique:users,email',
        'mobile_number' => 'required|max:15',
        'gender' => 'required',
        'date_of_joining' => 'required',
        'dob' => 'required',
        'addhar' => 'nullable',
        'password' => 'required|min:8|confirmed',
        'role_id' => 'required|exists:roles,id', // Assuming you have a roles table
        'address' => 'required',
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Profile picture validation
    ]);

    // Check if validation fails
    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Handle file upload for avatar (optional)
    $avatarPath = null;

    if ($request->hasFile('avatar')) {
        $fileNameWithExtension = $request->file('avatar')->getClientOriginalName();
        $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
        $extension = $request->file('avatar')->getClientOriginalExtension();
        $uniqueFileName = $fileName . '_' . time() . '.' . $extension;

        // Move the file to the public/images folder with the unique file name
        $request->file('avatar')->move(public_path('avatars'), $uniqueFileName);

        // Store the unique file path in the database
        $avatarPath = 'avatars/' . $uniqueFileName;
    }

    // Create the new staff member
    $user = User::create([
        'name' => $request->input('name'),
        'last_name' => $request->input('last_name'),
        'email' => $request->input('email'),
        'mobile_number' => $request->input('mobile_number'),
        'gender' => $request->input('gender'),
        'date_of_joining' => $request->input('date_of_joining'),
        'dob' => $request->input('dob'),
        'addhar' => $request->input('addhar'),
        'password' => Hash::make($request->input('password')), // Store hashed password
        'password_word' => $request->input('password'), // Store password word directly
        'role_id' => $request->input('role_id'),
        'address' => $request->input('address'),
        'avatar' => $avatarPath, // Store avatar path if uploaded
        'status' => 1, // Assuming default status is active
        'owner_id' => Auth::id(), // Store the authenticated user's ID as the owner
        'is_admin' =>  $request->input('is_admin'), // Set user as staff
    ]);

    // Redirect back or to another page after successful creation
    if($user->is_admin === 'staff'){
    return redirect()->route('staff.index')->with('success', 'Staff member added successfully.');
    }
    else{
        return redirect()->route('shopownerindex')->with('success', 'Shop Owner added successfully.');   
    }
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Fetch the staff member by ID
        $staff = User::findOrFail($id);
        
        // Fetch all roles for the dropdown
        $roles = Role::whereIn('id', function ($query) {
            $query->select('role_id')
                  ->from('rolepermissions');
        })->get();
        
        return view('backend.Staff.edit', compact('staff', 'roles'));
    }
    public function editowner(string $id)
    {
        // Fetch the staff member by ID
        $staff = User::findOrFail($id);
        
        // Fetch all roles for the dropdown
        $roles = Role::whereIn('id', function ($query) {
            $query->select('role_id')
                  ->from('rolepermissions');
        })->get();
        
        return view('backend.ShopOwner.edit', compact('staff', 'roles'));
    }
    

// public function viewowner(string $id)
// {
//     $staff = User::with('subscriptions')->findOrFail($id);

//     $roles = Role::whereIn('id', function ($query) {
//         $query->select('role_id')->from('rolepermissions');
//     })->get();

//     $wallet = DB::table('user_wallets')
//         ->where('user_id', $staff->id)
//         ->first();

//     $transactions = DB::table('user_wallet_transactions')
//         ->where('user_id', $staff->id)
//         ->latest()
//         ->get();

//     // ✅ ALL SHOPS OF OWNER
//     $shops = DB::table('shops')
//         ->where('shop_owner_id', $staff->id)
//         ->get();

//     // ✅ REQUIREMENTS COUNT PER SHOP
//     $requirementsCount = DB::table('requirements')
//         ->select('shop_id', DB::raw('COUNT(*) as total'))
//         ->groupBy('shop_id')
//         ->pluck('total', 'shop_id');

//     // ✅ ALL REQUIREMENTS OF THIS OWNER'S SHOPS
//   $requirements = Requirement::with('shop')
//     ->whereIn('shop_id', $shops->pluck('id'))
//     ->latest()
//     ->get();

//     return view('backend.ShopOwner.view', compact(
//         'staff',
//         'roles',
//         'wallet',
//         'transactions',
//         'shops',
//         'requirements',
//         'requirementsCount'
//     ));
// }

public function viewowner(string $id)
{
    $staff = User::with('subscriptions')->findOrFail($id);

    $roles = Role::whereIn('id', function ($query) {
        $query->select('role_id')->from('rolepermissions');
    })->get();

    $wallet = DB::table('user_wallets')
        ->where('user_id', $staff->id)
        ->first();

    $transactions = DB::table('user_wallet_transactions')
        ->where('user_id', $staff->id)
        ->latest()
        ->get();

    // Owner Shops
    $shops = DB::table('shops')
        ->where('shop_owner_id', $staff->id)
        ->get();

    // Requirements Count
    $requirementsCount = DB::table('requirements')
        ->select('shop_id', DB::raw('COUNT(*) as total'))
        ->groupBy('shop_id')
        ->pluck('total', 'shop_id');

    // Requirements
    $requirements = Requirement::with('shop')
        ->whereIn('shop_id', $shops->pluck('id'))
        ->latest()
        ->get();

    // ==========================
    // PAYMENT TRANSACTIONS
    // ==========================
    $payments = DB::table('payment_details')
        ->where('user_id', $staff->id)
        ->latest()
        ->get();

    return view('backend.ShopOwner.view', compact(
        'staff',
        'roles',
        'wallet',
        'transactions',
        'shops',
        'requirements',
        'requirementsCount',
        'payments'
    ));
}
public function paymentReceipt($id)
{
    $payment = DB::table('payment_details')->find($id);

    if (!$payment) {
        abort(404);
    }

    return view('backend.ShopOwner.receipt', compact('payment'));
}
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validate the incoming data
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id, // Exclude the current user's email from uniqueness check
            'mobile_number' => 'required|max:15',
            'gender' => 'required',
            'date_of_joining' => 'required',
            'dob' => 'required',
            'addhar' => 'nullable',
            'password' => 'nullable|min:8|confirmed', // Password is optional during update
            'role_id' => 'required|exists:roles,id',
            'address' => 'required',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Profile picture validation
        ]);
    
        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        // Retrieve the staff member
        $user = User::findOrFail($id);
    
        // Handle file upload for avatar (optional)
        $avatarPath = $user->avatar; // Keep the existing avatar path by default
        if ($request->hasFile('avatar')) {
            // Delete the old avatar file if exists
            if ($user->avatar && file_exists(public_path($user->avatar))) {
                unlink(public_path($user->avatar));
            }
    
            // Upload new avatar
            $fileNameWithExtension = $request->file('avatar')->getClientOriginalName();
            $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
            $extension = $request->file('avatar')->getClientOriginalExtension();
            $uniqueFileName = $fileName . '_' . time() . '.' . $extension;
    
            // Move the file to the public/images folder with the unique file name
            $request->file('avatar')->move(public_path('avatars'), $uniqueFileName);
    
            // Store the new avatar path
            $avatarPath = 'avatars/' . $uniqueFileName;
        }
    
        // Update the staff member's details
        $user->update([
            'name' => $request->input('name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('mobile_number'),
            'gender' => $request->input('gender'),
            'date_of_joining' => $request->input('date_of_joining'),
            'dob' => $request->input('dob'),
            'addhar' => $request->input('addhar'),
            'password' => $request->input('password') ? Hash::make($request->input('password')) : $user->password, // Only update password if provided
            'password_word' => $request->input('password'), 
            'role_id' => $request->input('role_id'),
            'address' => $request->input('address'),
            'avatar' => $avatarPath, // Store new avatar path if uploaded
            'status' => $request->input('status', 1), // Default to active if status not provided
        ]);
    
        // Redirect back or to another page after successful update
        if($user->is_admin === 'staff'){
            return redirect()->route('staff.index')->with('success', 'Staff member updated successfully.');
        }
            else{
                return redirect()->route('shopownerindex')->with('success', 'Shop Owner Updated successfully.');   
            }
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
   dd($id);
    // Retrieve the user by ID or fail if not found
    $user = User::findOrFail($id);

    // Delete the user record
    $user->delete();

    // Check if the user is an admin or not and redirect accordingly
    if ($user->is_admin === 'user') {
        return redirect()->route('userall.index')->with('success', 'User deleted successfully.');
    } else {
        return redirect()->route('staff.index')->with('success', 'Staff member deleted successfully.');
    }
}


}