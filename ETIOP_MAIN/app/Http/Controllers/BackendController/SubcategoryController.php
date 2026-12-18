<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class SubcategoryController extends Controller
{
    
 public function getSubcategoriesByCategory($category_id)
{
    $subcategories = Subcategory::where('category_id', $category_id)
                                ->with('category')
                                ->orderBy('subcategory_name', 'asc') // Assuming the subcategory name is stored in the 'name' column
                                ->get();
    return response()->json($subcategories);
}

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
             'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
         
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['subcategory_viewall'] === 2)) ){
               $subcategories = Subcategory::with('category', 'owner')->orderBy('id', 'desc')->get();
         
                // Paginate the results with 10 records per page
                
            }
            elseif((isset($permissions)) && (
                ($permissions['subcategory_viewown'] === 2) && ($permissions['subcategory_viewall'] === 1)) ){
                    
                   $subcategories = Subcategory::with('category', 'owner')->where('owner_id', Auth::id())->orderBy('id', 'desc')->get();
         
                    // Paginate the results with 10 records per page
                
                }else{
                     $subcategories = [];
         
                
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
                  'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
           $subcategories = Subcategory::with('category', 'owner')->orderBy('id', 'desc')->get();
            
          
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
                  'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
             $subcategories = [];
        }



         $categories = Category::all();
        
        return view('backend.subcategories.index', compact('subcategories','categories','permissions'));
    }

 

  public function store(Request $request)
{
  
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'subcategory_name' => 'required|string|max:255',
        'subcategory_image' => 'nullable|image',
       
    ]);

    $data = $request->all();

    if ($request->hasFile('subcategory_image')) {
        // Get original file name and extension
        $fileNameWithExtension = $request->file('subcategory_image')->getClientOriginalName();
        $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
        $extension = $request->file('subcategory_image')->getClientOriginalExtension();

        // Generate unique file name
        $uniqueFileName = $fileName . '_' . time() . '.' . $extension;

        // Move the file to the public/images/subcategories folder
        $request->file('subcategory_image')->move(public_path('images/subcategories'), $uniqueFileName);

        // Store the file path in the database
        $data['subcategory_image'] = 'images/subcategories/' . $uniqueFileName;
    }
$data['owner_id']=Auth::user()->id;
    // Create the subcategory
    Subcategory::create($data);

    return redirect()->route('subcategories.index')->with('success', 'Subcategory created successfully.');
}


    public function show(Subcategory $subcategory)
    {
        // return view('backend.subcategories.show', compact('subcategory'));
    }

    public function edit(Subcategory $subcategory)
    {
        $categories = Category::all();
        return view('backend.subcategories.edit', compact('subcategory', 'categories'));
    }

    public function update(Request $request, Subcategory $subcategory)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'subcategory_name' => 'required|string|max:255',
        'subcategory_image' => 'nullable|image',
        
    ]);

    $data = $request->all();

    if ($request->hasFile('subcategory_image')) {
        // Get original file name and extension
        $fileNameWithExtension = $request->file('subcategory_image')->getClientOriginalName();
        $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
        $extension = $request->file('subcategory_image')->getClientOriginalExtension();

        // Generate unique file name
        $uniqueFileName = $fileName . '_' . time() . '.' . $extension;

        // Move the file to the public/images/subcategories folder
        $request->file('subcategory_image')->move(public_path('images/subcategories'), $uniqueFileName);

        // Delete the old image if exists
        if ($subcategory->subcategory_image && file_exists(public_path($subcategory->subcategory_image))) {
            unlink(public_path($subcategory->subcategory_image));
        }

        // Update the file path in the database
        $data['subcategory_image'] = 'images/subcategories/' . $uniqueFileName;
    }

    // Update the subcategory
    $subcategory->update($data);

    return redirect()->route('subcategories.index')->with('success', 'Subcategory updated successfully.');
}


    public function destroy(Subcategory $subcategory)
    {
        $subcategory->delete();
        return redirect()->route('subcategories.index')->with('success', 'Subcategory deleted successfully.');
    }
}
