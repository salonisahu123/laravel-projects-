<?php
namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

use App\Models\Notification;

use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
public function validateReferralCodeGet($code)
{
    if (!$code) {
        return response()->json([
            'status' => false,
            'message' => 'Referral code is required.'
        ], 400);
    }

    $referrer = User::where('referral_code', $code)->first();

    if (!$referrer) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid referral code.'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'message' => 'Referral code is valid.',
        'referrer' => [
            'id' => $referrer->id,
            'name' => $referrer->name,
            'mobile' => $referrer->mobile_number
        ]
    ], 200);
}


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
         
            'user_add',
            'user_edit',
            'user_update',
            'user_delete',
            'user_viewown',
            'user_viewall',
            'user_change_status',
            
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['user_viewall'] === 2)) ){
               
                $users = User::where('is_admin','user')->where('status',1)->with([ 'category'])->get(); 
                   
                 
            }
            elseif((isset($permissions)) && (
                ($permissions['user_viewown'] === 2) && ($permissions['user_viewall'] === 1)) ){
                  
                    $users = User::where('is_admin','user')->where('status',1)->with([ 'category'])->where('users.owner_id',Auth::user()->id)->get(); 
                   
                           
                }else{
                    $users = [];     
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
      
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
            $users = User::where('is_admin','user')->orderBy('id','DESC')->with([ 'category'])->where('status',1)->get(); 
          
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
         
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
            $users = [];
        }
    

        
        return view('backend.Users.index',compact('users','permissions')); // This should show all users
    }

    public function Banindex()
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
           
            'user_add',
            'user_edit',
            'user_update',
            'user_delete',
            'user_viewown',
            'user_viewall',
            'user_change_status',
           
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['user_viewall'] === 2)) ){
               
                $users = User::where('is_admin','user')->with([ 'category'])->where('status',0)->get(); 
                   
                 
            }
            elseif((isset($permissions)) && (
                ($permissions['user_viewown'] === 2) && ($permissions['user_viewall'] === 1)) ){
                  
                    $users = User::where('is_admin','user')->with([ 'category'])->where('status',0)->where('users.owner_id',Auth::user()->id)->get(); 
                   
                           
                }else{
                    $users = [];     
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
        
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
            $users = User::where('is_admin','user')->with([ 'category'])->where('status',0)->get(); 
          
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
        
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
            $users = [];
        }
    
         return view('backend.Users.ban',compact('users','permissions')); // This should show all users
    }
  

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $categories = Category::all();
        return view('backend.Users.create',compact('categories'));
    }


 public function changePassfrm()
    {
   
        return view('auth.passwords.change-password');
    }
    
     public function changePassWord(Request $request)
{
  
    // Validate the incoming request data
    $request->validate([
        'password' => 'required|min:8|confirmed', // The 'confirmed' rule ensures password matches password_confirmation
    ]);

    // Get the authenticated user
    $user = Auth::user();

    // Update the user's password
    $user->password = Hash::make($request->password); // Save hashed password
    $user->password_word = $request->password; // Save plain text password
    $user->save();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Password changed successfully!');
}
    /**
     * Store a newly created resource in storage.
     */

     public function updateStatus(Request $request)
{
    $user = User::findOrFail($request->id);
    $user->status = $request->status; // Update the status
    $user->save();

    return response()->json(['success' => true]);
}

private function generateReferralCode()
{
    do {
        $code = 'REF' . strtoupper(Str::random(6));
    } while (User::where('referral_code', $code)->exists());

    return $code;
}

public function storeApi(Request $request)
{
    // Validate the incoming data
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'last_name' => 'required',
        'email' => 'required|email|unique:users,email',
        'mobile_number' => 'required|unique:users,mobile_number',
        'gender' => 'required|string',
        'address' => 'required|string|max:500',
        'dob' => 'nullable|date',
        'addhar' => 'nullable|string|max:15', // Adjust if needed for format
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Profile picture validation
        // 'category_id' => 'required',
        'password' => 'required|min:8',
    ]);

    // Check if validation fails
    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors(),
        ], 422); // Unprocessable Entity status code for validation errors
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
    
    $referralCode = $this->generateReferralCode();

    // Create the new user
    $user = User::create([
        'name' => $request->input('name'),
        'last_name' => $request->input('last_name'),
        'email' => $request->input('email'),
        'mobile_number' => $request->input('mobile_number'),
        'gender' => $request->input('gender'),
        'dob' => $request->input('dob'),
        'addhar' => $request->input('addhar'),
        'address' => $request->input('address'),
        'state' => $request->input('state'),
        'district' => $request->input('district'),
        'avatar' => $avatarPath, // Store avatar path if uploaded
        'status' => 1, // Assuming default status is active
        'is_admin' => 'user',
        // 'category_id' => $request->input('category_id'),
        'owner_id' => Auth::id(), // Set user type (e.g., 'user' or 'staff')
         'referral_code' => $referralCode,   // 🔥 Added
        'password' => Hash::make($request->input('password')), // Store hashed password
        'password_word' => $request->input('password'),
    ]);

    // Return a success response with the created user data
    return response()->json([
        'status' => 'success',
        'message' => 'User details added successfully.',
        'user' => $user,
    ], 201); // Created status code
}


    public function store(Request $request)
{
    // Validate the incoming data
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'last_name' => 'required',
        'email' => 'required|email|unique:users,email',
        'mobile_number' => 'required',
        'gender' => 'required|string',
        'address' => 'required|string|max:500',
        'state' => 'required|string|max:255',
        'district' => 'required|string|max:255',
        // 'dob' => 'nullable|date',
        // 'addhar' => 'nullable|string|max:15', // Adjust if needed for format
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Profile picture validation
        // 'category_id' => 'required',
        'password' => 'required|min:8|confirmed',
        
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

    // Create the new user
    $user = User::create([
        'name' => $request->input('name'),
        'last_name' => $request->input('last_name'),
        'email' => $request->input('email'),
        'mobile_number' => $request->input('mobile_number'),
        'gender' => $request->input('gender'),
        'state' => $request->input('state') ?? null,
        'district' => $request->input('district') ?? null,
        'address' => $request->input('address'),
        'avatar' => $avatarPath, // Store avatar path if uploaded
        'status' => 1, // Assuming default status is active
        'is_admin' => 'user',
        //   'category_id' => $request->input('category_id'),
       'owner_id' => Auth::id(), // Set user type (e.g., 'user' or 'staff')
       'password' => Hash::make($request->input('password')), // Store hashed password
        'password_word' => $request->input('password'),
    ]);

    // Redirect back or to another page after successful creation
    return redirect()->route('userall.index')->with('success', 'User details added successfully.');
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
         // Find the user by ID, or fail if not found
         $user = User::findOrFail($id); 
      $categories = Category::all();
         // Return the view with the user data to be edited
         return view('backend.Users.edit', compact('user','categories')); 
     }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Find the user by id
        $user = User::findOrFail($id);
    
        // Validate the incoming data
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'mobile_number' => 'required',
            'gender' => 'required|string',
            'address' => 'required|string|max:500',
            'state' => 'required|string|max:255',
        'district' => 'required|string|max:255',
            // 'dob' => 'nullable|date',
            // 'addhar' => 'nullable|string|max:15', // Adjust if needed for format
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Profile picture validation
            // 'category_id' => 'required',
             'password' => 'nullable|min:8|confirmed',
        ]);
    
        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        // Handle file upload for avatar (optional)
        $avatarPath = $user->avatar; // Retain the current avatar if no new image is uploaded
    
        if ($request->hasFile('avatar')) {
            // Delete the old avatar if it exists (optional)
            if ($user->avatar && file_exists(public_path($user->avatar))) {
                unlink(public_path($user->avatar));
            }
    
            // Process new avatar upload
            $fileNameWithExtension = $request->file('avatar')->getClientOriginalName();
            $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
            $extension = $request->file('avatar')->getClientOriginalExtension();
            $uniqueFileName = $fileName . '_' . time() . '.' . $extension;
    
            // Move the file to the public/images folder with the unique file name
            $request->file('avatar')->move(public_path('avatars'), $uniqueFileName);
    
            // Store the unique file path in the database
            $avatarPath = 'avatars/' . $uniqueFileName;
        }
    
        // Update the user details
        $user->update([
            'name' => $request->input('name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
            'mobile_number' => $request->input('mobile_number'),
            'gender' => $request->input('gender'),
            'dob' => $request->input('dob'),
            'addhar' => $request->input('addhar'),
            'address' => $request->input('address'),
            'state' => $request->input('state') ?? $user->state,
        'district' => $request->input('district') ?? $user->district,
            //  'category_id' => $request->input('category_id'),
              'password' => $request->input('password') ? Hash::make($request->input('password')) : $user->password, // Only update password if provided
            'password_word' => $request->input('password'),
            'avatar' => $avatarPath, // Update the avatar path if a new one is uploaded
            'status' => 1, // Assuming status is active
            'is_admin' => 'user', // User type (can be changed if needed)
        ]);
    
        // Redirect back or to another page after successful update
        return redirect()->route('userall.index')->with('success', 'User details updated successfully.');
    }
    

    /**
     * Remove the specified resource from storage.
     */
      public function destroy($id)
    {
     
        $shop = User::findOrFail($id);
     
        $shop->delete();

        return redirect()->route('userall.index')->with('success', 'User deleted successfully.');
    }
    
public function updateApi(Request $request, $id)
{
    // Find the user by ID
    $user = User::find($id);

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'User not found.',
        ], 404);
    }

 

    // Handle avatar update (if provided)
    if ($request->hasFile('avatar')) {
        // Delete old avatar if exists
        if ($user->avatar && file_exists(public_path($user->avatar))) {
            unlink(public_path($user->avatar));
        }

        $fileNameWithExtension = $request->file('avatar')->getClientOriginalName();
        $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
        $extension = $request->file('avatar')->getClientOriginalExtension();
        $uniqueFileName = $fileName . '_' . time() . '.' . $extension;

        // Move the new file to public/avatars
        $request->file('avatar')->move(public_path('avatars'), $uniqueFileName);
        $user->avatar = 'avatars/' . $uniqueFileName;
    }

    // Update user details
    $user->update([
        'name' => $request->input('name', $user->name),
        'last_name' => $request->input('last_name', $user->last_name),
        'email' => $request->input('email', $user->email),
        'mobile_number' => $request->input('mobile_number', $user->mobile_number),
        'gender' => $request->input('gender', $user->gender),
        'dob' => $request->input('dob', $user->dob), // Updating DOB
        'addhar' => $request->input('addhar', $user->addhar),
        'address' => $request->input('address', $user->address),
        'state' => $request->input('state', $user->state),
        'district' => $request->input('district', $user->district),
        'password' => $request->filled('password') ? Hash::make($request->input('password')) : $user->password,
        'password_word' => $request->filled('password') ? $request->input('password') : $user->password_word,
    ]);

    // Return success response
    return response()->json([
        'status' => 'success',
        'message' => 'User details updated successfully.',
        'user' => $user,
    ], 200);
}

public function storeNotificationform(Request $request)
{
     $users = User::where('is_admin','user')->where('status',1)->with([ 'category'])->get();
    return view ('backend.Notification.notify_form',compact('users'));
}
public function storeNotification(Request $request)
{
    $request->validate([
        'user_ids' => 'required|array',
        'title'    => 'required|string|max:255',
        'message'  => 'required|string',
    ]);

    $userIds = $request->user_ids;

    // If "all" selected → get all users
    if (in_array('all', $userIds)) {
        $userIds = User::pluck('id')->toArray();
    }

    foreach ($userIds as $userId) {
        Notification::create([
            'user_id' => $userId,
            'title'   => $request->title,
            'message' => $request->message,
        ]);
    }

    return redirect()->back()->with('success', 'Notification(s) sent successfully!');
}

    
}