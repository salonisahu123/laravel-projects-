<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Requirement;

use App\Models\Support;

class SupportController extends Controller
{
    // Store a new support request
  public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required',
                'phone_no' => 'required',
                'email' => 'required|email|max:255',
                'message' => 'required',
                'users_id' => 'nullable|exists:users,id', // Make sure the user exists
            ]);

            $support = Support::create($validated);

            return response()->json($support, 201);
        } catch (QueryException $e) {
            // Handle database errors like constraint violations, etc.
            return response()->json(['error' => 'Database error occurred', 'message' => $e->getMessage()], 500);
        } catch (\Exception $e) {
            // General exception handling
            return response()->json(['error' => 'An unexpected error occurred', 'message' => $e->getMessage()], 500);
        }
    }
    
    public function frontEnquiryStore(Request $request){
              try {
            $validated = $request->validate([
                'name' => 'required',
                'phone_no' => 'required',
                'email' => 'required|email|max:255',
                'message' => 'required',
                'users_id' => 'nullable|exists:users,id', // Make sure the user exists
            ]);

            $support = Support::create($validated);

            return redirect()->back()->with('success','Enquiry submit successfully');
        } catch (QueryException $e) {
            // Handle database errors like constraint violations, etc.
            return response()->json(['error' => 'Database error occurred', 'message' => $e->getMessage()], 500);
        } catch (\Exception $e) {
            // General exception handling
            return response()->json(['error' => 'An unexpected error occurred', 'message' => $e->getMessage()], 500);
        }
    }


    // Get all support requests
    public function index()
    {
        $supports = Support::all();
        return response()->json($supports);
    }

    // Get a specific support request
    public function show($id)
    {
        $support = Support::find($id);

        if (!$support) {
            return response()->json(['message' => 'Support request not found'], 404);
        }

        return response()->json($support);
    }

    // Update a specific support request
    public function update(Request $request, $id)
    {
        $support = Support::find($id);

        if (!$support) {
            return response()->json(['message' => 'Support request not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'string|max:255',
            'phone_no' => 'string|max:20',
            'email' => 'string|email|max:255',
            'message' => 'string',
            'users_id' => 'exists:users,id', // Make sure the user exists
        ]);

        $support->update($validated);

        return response()->json($support);
    }

 public function indexenquiry()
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
            'support_view'  ,'support_delete' 
         
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['support_view'] === 2)) ){
                  $enquiries = Support::orderBy('id', 'desc')->get();
                // Paginate the results with 10 records per page
                
            }
            else{
                      $enquiries = [];
                 
                
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
            'support_view'  ,'support_delete' 
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
           
              $enquiries = Support::orderBy('id', 'desc')->get();
          
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
             'support_view'  ,'support_delete' 
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
              $enquiries = [];
              
        }
      
        return view('backend.Enquiry.enquiry', compact('enquiries','permissions'));
    }

 
    // Delete a support request
    public function destroy($id)
    {
        $enquiry = Support::findOrFail($id);
        $enquiry->delete();

        return redirect()->back()->with('success', 'Enquiry deleted successfully!');
    }
}