<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BannerController extends Controller
{
    public function indexApi()
{
    $banners = Banner::orderBy('id', 'desc')->get();

    // Return banners as JSON
    return response()->json([
        'status' => 'success',
        'data' => $banners
    ]);
}
    // public function __construct()
    // {
    //     $this->middleware('auth'); // Ensure only authenticated users can access the banner management
    // }

    /**
     * Display a listing of the banners.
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
            
            'banner_add',
            'banner_edit',
            'banner_delete',
            'banner_viewown',
            'banner_viewall'
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['banner_viewall'] === 2)) ){
                $banners = Banner::orderBy('id', 'desc')->get();
                // Paginate the results with 10 records per page
                
            }
            elseif((isset($permissions)) && (
                ($permissions['banner_viewown'] === 2) && ($permissions['banner_viewall'] == 1)) ){
                    $banners = Banner::where('owner_id', Auth::user()->id)
                    ->orderBy('id', 'desc')->get();
                    // Paginate the results with 10 records per page
                
                }else{
                $banners = []; 
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [

            'banner_add',
            'banner_edit',
            'banner_delete',
            'banner_viewown',
            'banner_viewall'
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
             $banners = Banner::all();
             
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
                
            'banner_add',
            'banner_edit',
            'banner_delete',
            'banner_viewown',
            'banner_viewall'
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
              $banners =[]; 
        }



        // Get all banners
     
        return view('backend.Banner.index', compact('banners','permissions'));
    }

    /**
     * Show the form for creating a new banner.
     */
    public function create()
    {
        }

    /**
     * Store a newly created banner in storage.
     */
    public function store(Request $request)
    {
      
        // Validate the incoming data
        $request->validate([
            'banner_name' => 'required',
            'banner_doc' => 'required',
        ]);

        // Handle file upload
        if ($request->hasFile('banner_doc')) {
            $fileNameWithExtension = $request->file('banner_doc')->getClientOriginalName();
            $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
            $extension = $request->file('banner_doc')->getClientOriginalExtension();
            $uniqueFileName = $fileName . '_' . time() . '.' . $extension;

            // Move the file to the public/images folder
            $request->file('banner_doc')->move(public_path('images'), $uniqueFileName);

            // Store banner in the database
            Banner::create([
                'banner_name' => $request->banner_name,
                'banner_doc' => 'images/' . $uniqueFileName,
                'owner_id' => Auth::user()->id,  // Ensure only the logged-in user can add banners
            ]);
        }

        return redirect()->route('banner.index')->with('success', 'Banner created successfully!');
    }

    /**
     * Display the specified banner.
     */
    public function show($id)
    {
        $banner = Banner::findOrFail($id);
        return view('backend.Banner.show', compact('banner'));  // Show banner details
    }

    /**
     * Show the form for editing the specified banner.
     */
    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('backend.Banner.edit', compact('banner'));
    }

    /**
     * Update the specified banner in storage.
     */
    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        // Validate the incoming data
        $request->validate([
            'banner_name' => 'required|string|max:255',
            'banner_doc' => 'nullable',  // Make the image upload optional on update
        ]);

        // Handle file upload if a new file is provided
        if ($request->hasFile('banner_doc')) {
            // Delete old file if it exists
            if (Storage::exists($banner->banner_doc)) {
                Storage::delete($banner->banner_doc);
            }

            $fileNameWithExtension = $request->file('banner_doc')->getClientOriginalName();
            $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
            $extension = $request->file('banner_doc')->getClientOriginalExtension();
            $uniqueFileName = $fileName . '_' . time() . '.' . $extension;

            // Move the new file to the public/images folder
            $request->file('banner_doc')->move(public_path('images'), $uniqueFileName);

            // Update banner in the database with the new image
            $banner->update([
                'banner_name' => $request->banner_name,
                'banner_doc' => 'images/' . $uniqueFileName,
               
            ]);
        } else {
            // Update the banner name and owner_id if no new file is uploaded
            $banner->update([
                'banner_name' => $request->banner_name,
                 // Assuming the logged-in user is the owner
            ]);
        }

        return redirect()->route('banner.index')->with('success', 'Banner updated successfully!');
    }

    /**
     * Remove the specified banner from storage.
     */
    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        // Delete the banner image from storage
        if (Storage::exists($banner->banner_doc)) {
            Storage::delete($banner->banner_doc);
        }

        // Delete the banner record from the database
        $banner->delete();

        return redirect()->route('banner.index')->with('success', 'Banner deleted successfully!');
    }
}
