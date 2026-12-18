<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RolePermission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RolePermissionController extends Controller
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
            
            'rolepermission_add',
            'rolepermission_edit',
            'rolepermission_delete',
            'rolepermission_viewown',
            'rolepermission_viewall',
           
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['rolepermission_viewall'] === 2)) ){
               
                $rolePermissions = RolePermission::leftJoin('roles', 'rolepermissions.role_id', '=', 'roles.id')
                ->select('rolepermissions.*', 'roles.role_name')->orderBy('id', 'desc') // Select role permissions and role_name
                ->get();        
                // Paginate the results with 10 records per page
                
            }
            elseif((isset($permissions)) && (
                ($permissions['rolepermission_viewown'] === 2) && ($permissions['rolepermission_viewall'] === 1)) ){
                  
                   $rolePermissions = RolePermission::leftJoin('roles', 'rolepermissions.role_id', '=', 'roles.id')->where('rolepermissions.owner_id', Auth::id())->orderBy('id', 'desc')
                   ->select('rolepermissions.*', 'roles.role_name') // Select role permissions and role_name
                   ->get();     
                }else{
                    $rolePermissions = [];       
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
                
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall'
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
            $rolePermissions = RolePermission::leftJoin('roles', 'rolepermissions.role_id', '=', 'roles.id')
            ->select('rolepermissions.*', 'roles.role_name') // Select role permissions and role_name
            ->get();
          
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
                
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall'
       
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
            $rolePermissions = [];
        }



     

        return view('backend.Roles.Permission.index', compact('rolePermissions','permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    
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
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
           
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['rolepermission_viewall'] === 2)) ){
               
                $rolePermissions = RolePermission::leftJoin('roles', 'rolepermissions.role_id', '=', 'roles.id')
                ->select('rolepermissions.*', 'roles.role_name')->orderBy('id', 'desc') // Select role permissions and role_name
                ->get();        
                // Paginate the results with 10 records per page
                
            }
            elseif((isset($permissions)) && (
                ($permissions['rolepermission_viewown'] === 2) && ($permissions['rolepermission_viewall'] === 1)) ){
                  
                   $rolePermissions = RolePermission::leftJoin('roles', 'rolepermissions.role_id', '=', 'roles.id')->where('rolepermissions.owner_id', Auth::id())->orderBy('id', 'desc')
                   ->select('rolepermissions.*', 'roles.role_name') // Select role permissions and role_name
                   ->get();     
                }else{
                    $rolePermissions = [];       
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
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete'
        , 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
            $rolePermissions = RolePermission::leftJoin('roles', 'rolepermissions.role_id', '=', 'roles.id')
            ->select('rolepermissions.*', 'roles.role_name') // Select role permissions and role_name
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
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
       
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
            $rolePermissions = [];
        }
        // Fetch roles and users for the form
        $roles = Role::whereNotIn('id', RolePermission::pluck('role_id'))->get();
        $users = User::all();
        return view('backend.Roles.Permission.create', compact('roles', 'users','permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        $validated = $request->validate([
         'role_name' => 'required|exists:roles,id', // Using 'role_name' as per your input
            // Add validation for other fields here if necessary
        ]);
    
        // Prepare the data for RolePermission
        $rolePermissionData = [
            'owner_id' => auth()->id(),  // Use the authenticated user's ID
            'role_id' => $request->role_name,  // Assuming role_name is the role ID
        ];
    
       
        // Check and assign the permission values based on the request
        foreach ($request->all() as $key => $value) {
            if (in_array($key, ['dashboard_viewall', 'dashboard_viewown',  
            'staff_viewall', 'staff_viewown', 'staff_add', 'staff_edit', 'staff_delete', 'staff_change_status',
             'user_viewall', 'user_viewown', 'user_add', 'user_edit', 'user_delete', 'user_change_status',
              'shop_viewall', 'shop_viewown', 'shop_add', 'shop_edit', 'shop_delete', 'shop_change_status',
               'role_viewall', 'role_viewown', 'role_add', 'role_edit', 'role_delete', 'rolepermission_viewall',
                'rolepermission_viewown', 'rolepermission_add', 'rolepermission_edit', 'rolepermission_delete', 
                'banner_viewall', 'banner_viewown', 'banner_add', 'banner_edit', 'banner_delete', 'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
        'owners_delete'])) {
                // Assign permission value based on whether it's 2 or not
                $rolePermissionData[$key] = ($value == 2) ? 2 : 1;
            }
        }
   
        // Create a new RolePermission with the processed data
        RolePermission::create($rolePermissionData);
    
        // Redirect back with success message
        return redirect()->route('rolepermissions.index')
                         ->with('success', 'Role permission created successfully!');
    }
    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $rolePermission = RolePermission::findOrFail($id);
        $roles = Role::all();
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
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
           
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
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
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
           
          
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
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
       
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
           
        }
        return view('backend.Roles.Permission.view', compact('rolePermission','roles','permissions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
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
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
           
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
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
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
           
          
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
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
       
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
           
        }
        
        $rolePermission = RolePermission::findOrFail($id);
        $roles = Role::all();
       
        return view('backend.Roles.Permission.edit', compact('rolePermission', 'roles','permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    // Validate the request
    $validated = $request->validate([
        'role_name' => 'required|exists:roles,id', // Ensure the role exists
    ]);

    // Find the existing RolePermission by ID
    $rolePermission = RolePermission::findOrFail($id);

    // Update the basic fields
    $rolePermission->owner_id = auth()->id(); // Update owner ID
    $rolePermission->role_id = $request->role_name; // Update role ID

    // Define all permission fields
    $permissions = [
        'dashboard_viewall', 'dashboard_viewown',  
        'staff_viewall', 'staff_viewown', 'staff_add', 'staff_edit', 'staff_delete', 'staff_change_status',
        'user_viewall', 'user_viewown', 'user_add', 'user_edit', 'user_delete', 'user_change_status',
        'shop_viewall', 'shop_viewown', 'shop_add', 'shop_edit', 'shop_delete', 'shop_change_status',
        'role_viewall', 'role_viewown', 'role_add', 'role_edit', 'role_delete', 'rolepermission_viewall',
        'rolepermission_viewown', 'rolepermission_add', 'rolepermission_edit', 'rolepermission_delete', 
        'banner_viewall', 'banner_viewown', 'banner_add', 'banner_edit', 'banner_delete','category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete', 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',
    ];

    // Check and assign the permission values
    foreach ($permissions as $permission) {
        // If the permission exists in the request and has a value of 2, set it to 2; otherwise, set it to 1
        $rolePermission->{$permission} = ($request->input($permission) == 2) ? 2 : 1;
    }

    // Save the updated RolePermission
    $rolePermission->save();

    // Redirect back with a success message
    return redirect()->route('rolepermissions.index')
                     ->with('success', 'Role permission updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $rolePermission = RolePermission::findOrFail($id);
        $rolePermission->delete();

        return redirect()->route('rolepermissions.index')
                         ->with('success', 'Role permission deleted successfully!');
    }
}