<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class RoleController extends Controller
{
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
        
            'role_add',
            'role_edit',
            'role_delete',
            'role_viewown',
            'role_viewall',
            
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['role_viewall'] === 2)) ){
               
                $roles = Role::orderBy('id', 'desc')->get();
                    
                // Paginate the results with 10 records per page
                
            }
            elseif((isset($permissions)) && (
                ($permissions['role_viewown'] === 2) && ($permissions['role_viewall'] === 1)) ){
                   $roles = Role::where('owner_id', Auth::id())->orderBy('id', 'desc')->get();
                    // Paginate the results with 10 records per page
                
                }else{
                    $roles = [];
                
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
            
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
            $roles = Role::orderBy('id', 'desc')->get();
            
          
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
         'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
            $roles = [];
        }

       
        return view('backend.Roles.index', compact('roles','permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Not required if form is already on the index page.
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'role_name' => 'required|string|max:255',
        ]);

        Role::create([
            'role_name' => $request->role_name,
            'owner_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Role added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        return view('backend.Roles.edit', compact('role'));
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'role_name' => 'required|string|max:255',
        ]);

        $role = Role::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $role->update([
            'role_name' => $request->role_name,
        ]);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $role->delete();

        return redirect()->back()->with('success', 'Role deleted successfully!');
    }
}