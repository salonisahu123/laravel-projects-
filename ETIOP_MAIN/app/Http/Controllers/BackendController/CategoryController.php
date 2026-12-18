<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class CategoryController extends Controller
{
    
    public function indexApi()
{
    // Fetch categories and order by 'id' in descending order
    $categories = Category::orderBy('id', 'desc')->get();

    // Return the categories as a JSON response
    return response()->json([
        'status' => 'success',
        'data' => $categories
    ], 200); // You can use the appropriate HTTP status code, 200 for success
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
             'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         
                ];
                
                // Set permissions for the allowed actions to 0 (default)
                foreach ($modules as $module) {
                
                        $permissions["{$module}"] = 1;
                    
                }
            }
            if((isset($permissions)) && (($permissions['category_viewall'] === 2)) ){
                $categories = Category::orderBy('id', 'desc')->get();
                // Paginate the results with 10 records per page
                
            }
            elseif((isset($permissions)) && (
                ($permissions['category_viewown'] === 2) && ($permissions['category_viewall'] === 1)) ){
                    $categories = Category::where('owner_id', Auth::id())->orderBy('id', 'desc')->get();
                  
                    // Paginate the results with 10 records per page
                
                }else{
                    $categories = [];
                
            }
         
            
        } else if (Auth::user()->is_admin === 'admin') {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
                  'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
            ];
        // Set permissions for the allowed actions to 2 (admin level)
            foreach ($modules as $module) {
               
                $permissions["{$module}"] = 2;
                
            }
           
             $categories = Category::orderBy('id', 'desc')->get();
          
        } else {
            // Create an array to hold the modified permissions
            $permissions = [];
        
            // List of modules and permission suffixes
            $modules = [
                  'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
            ];
            
        
            // Set permissions for the allowed actions to 0 (default)
            foreach ($modules as $module) {
                
                    $permissions["{$module}"] = 1;
                
            }
              $categories =[]; 
        }




    
        return view('backend.Categories.index', compact('categories','permissions'));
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
            'category_name' => 'required|string|max:255',
        ]);

        Category::create([
            'category_name' => $request->category_name,
            'owner_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        return view('backend.Categories.edit', compact('category'));
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $category = Category::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $category->update([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::where('id', $id)->where('owner_id', Auth::id())->firstOrFail();
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }
}
