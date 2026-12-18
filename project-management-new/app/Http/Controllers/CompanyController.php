<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    // ==========================================
    // INDEX (PERMISSION BASED LIST)
    // ==========================================
    public function index()
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        $query = User::where('is_admin', 'COM');

        // 🔥 ADMIN FULL ACCESS
        if ($authUser->is_admin == 'ADM') {

            $companies = $query->latest()->get();

        }
        // 🔥 ALL COMPANY VIEW
        elseif ($permission && $permission->all_company_view == 2) {

            $companies = $query->latest()->get();

        }
        // 🔥 ONLY OWN COMPANY VIEW
        elseif ($permission && $permission->company_show == 2) {

            $companies = $query
                ->where('company_id', $authUser->company_id)
                ->latest()
                ->get();

        }
        // ❌ NO ACCESS
        else {
            $companies = collect();
        }

        return view('company.index', compact('companies'));
    }

    // ==========================================
    // CREATE FORM
    // ==========================================
    public function create()
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || ($permission && $permission->company_add == 2))) {
            return back()->with('error', 'You do not have permission to create company');
        }

        $roles = Role::where('role_name', 'like', '%Company%')->orWhere('id', 10)->get();
        if ($roles->isEmpty()) {
            $roles = Role::where('company_id', 102)->get();
        }

        // NEXT COMPANY CODE PREVIEW
        $lastCompany = User::whereNotNull('company_code')
            ->where('company_code', 'LIKE', 'COM%')
            ->orderBy('id', 'DESC')
            ->first();

        $nextNumber = 1;
        if ($lastCompany && $lastCompany->company_code) {
            $lastNumber = (int) str_replace('COM', '', $lastCompany->company_code);
            $nextNumber = $lastNumber + 1;
        }
        $nextCompanyCode = 'COM' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('company.create', compact('roles', 'nextCompanyCode'));
    }

    // ==========================================
    // STORE COMPANY
    // ==========================================
    public function store(Request $request)
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || ($permission && $permission->company_add == 2))) {
            return back()->with('error', 'You do not have permission');
        }

        $request->validate([
            'company_name' => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'mobile_no'    => 'required|digits:10',
            'password'     => 'required|min:6',
            'role_id'      => 'nullable|exists:roles,id',
        ]);

        $company = new User();

        $company->name = $request->company_name;
        $company->email = $request->email;
        $company->mobile_no = $request->mobile_no;

        $company->company_id = $authUser->id;

        // COMPANY CODE
        $lastCompany = User::whereNotNull('company_code')
            ->where('company_code', 'LIKE', 'COM%')
            ->orderBy('id', 'DESC')
            ->first();
        
        if ($lastCompany && $lastCompany->company_code) {
        
            // NUMBER PART NIKALO
            $lastNumber = (int) str_replace('COM', '', $lastCompany->company_code);
        
            // NEXT NUMBER
            $nextNumber = $lastNumber + 1;
        
        } else {
        
            // AGAR KOI RECORD NA HO
            $nextNumber = 1;
        }
        
        // FINAL COMPANY CODE
        $code = 'COM' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        $company->company_code = $code;

        // EXTRA
        $company->website = $request->website;
        $company->industry = $request->industry;

        $company->owner_fname = $request->owner_fname;
        $company->owner_mname = $request->owner_mname;
        $company->owner_lname = $request->owner_lname;
        $company->address     = $request->address;
        $company->bio         = $request->bio;

        $company->role_id = $request->role_id ?: 10;
        $company->is_admin = 'COM';

        $company->password = Hash::make($request->password);
        $company->password_word = $request->password;

        // IMAGE
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/company'), $filename);
            $company->image = $filename;
        }

        $company->save();

        // SLUG
        $slug = Str::slug($request->company_name);
        $count = User::where('company_slug', 'LIKE', "{$slug}%")->count();

        $company->company_slug = $count ? $slug.'-'.$count : $slug;

        $company->save();

        Activity::create([
            'company_id' => $authUser->company_id,
            'auth_id'    => $authUser->id,
            'table_name' => 'companies',
            'table_id'   => $company->id,
            'operation'  => 'create',
            'description'=> 'Created company: '.$company->name,
        ]);

        return redirect()->route('companies.index')
            ->with('success', 'Company added successfully.');
    }

    // ==========================================
    // EDIT
    // ==========================================
    public function edit($id)
    {
        
        $authUser = Auth::user();
      
        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || ($permission && $permission->company_edit == 2))) {
            return back()->with('error', 'No permission');
        }

        $companyQuery = User::where('is_admin','COM');
        if ($authUser->is_admin !== 'ADM') {
            $companyQuery->where('company_id', $authUser->id);
        }
        $company = $companyQuery->findOrFail($id);

        $roles = Role::where('role_name', 'like', '%Company%')->orWhere('id', 10)->get();
        if ($roles->isEmpty()) {
            $roles = Role::where('company_id', 102)->get();
        }

        return view('company.edit', compact('company','roles'));
    }

    // ==========================================
    // UPDATE
    // ==========================================
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || ($permission && $permission->company_edit == 2))) {
            return back()->with('error', 'No permission');
        }

        $companyQuery = User::where('is_admin','COM');
        if ($authUser->is_admin !== 'ADM') {
            $companyQuery->where('company_id', $authUser->id);
        }
        $company = $companyQuery->findOrFail($id);

        $request->validate([
            'company_name' => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,'.$id,
            'mobile_no'    => 'required|digits:10',
        ]);

        $company->name = $request->company_name;
        $company->email = $request->email;
        $company->mobile_no = $request->mobile_no;

        $company->website = $request->website;
        $company->industry = $request->industry;
        $company->owner_fname = $request->owner_fname;
        $company->owner_mname = $request->owner_mname;
        $company->owner_lname = $request->owner_lname;
        $company->address     = $request->address;
        $company->bio         = $request->bio;

        if ($request->filled('role_id')) {
            $company->role_id = $request->role_id;
        }

        if ($request->filled('password')) {
            $company->password = Hash::make($request->password);
            $company->password_word = $request->password;
        }
        
        // ==========================================
        // IMAGE UPDATE (ADDED FIX)
        // ==========================================
        if ($request->hasFile('image')) {

        // old image delete (optional safe cleanup)
        if ($company->image && file_exists(public_path('uploads/company/'.$company->image))) {
            unlink(public_path('uploads/company/'.$company->image));
        }

        $image = $request->file('image');
        $filename = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/company'), $filename);

        $company->image = $filename;
    }


        $company->save();

        Activity::create([
            'company_id' => $authUser->company_id,
            'auth_id'    => $authUser->id,
            'table_name' => 'companies',
            'table_id'   => $company->id,
            'operation'  => 'update',
            'description'=> 'Updated company: '.$company->name,
        ]);

        return redirect()->route('companies.index')
            ->with('success','Company updated successfully');
    }

    // ==========================================
    // SHOW
    // ==========================================
    public function show($id)
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || ($permission && $permission->company_show == 2))) {
            return back()->with('error', 'No permission');
        }

        $companyQuery = User::where('is_admin','COM');
        if ($authUser->is_admin !== 'ADM') {
            $companyQuery->where('id', $authUser->is_admin === 'COM' ? $authUser->id : $authUser->company_id);
        }
        $company = $companyQuery->findOrFail($id);

        return view('company.show', compact('company'));
    }

    /**
     * Completely cascade delete all data belonging to a company across all tables.
     */
    public static function cascadeDeleteCompanyData($companyId)
    {
        \DB::transaction(function () use ($companyId) {
            // 1. Projects & Linked Project Data
            $projectIds = \DB::table('projects')->where('company_id', $companyId)->pluck('id')->all();

            if (!empty($projectIds)) {
                \DB::table('project_members')->whereIn('project_id', $projectIds)->delete();
                \DB::table('project_deliverables')->whereIn('project_id', $projectIds)->delete();
                \DB::table('project_credentials')->whereIn('project_id', $projectIds)->delete();
                \DB::table('project_social_accounts')->whereIn('project_id', $projectIds)->delete();
                \DB::table('project_social_page_logs')->whereIn('project_id', $projectIds)->delete();
                \DB::table('project_post_insights')->whereIn('project_id', $projectIds)->delete();
                \DB::table('project_dm_plans')->whereIn('project_id', $projectIds)->delete();

                if (\Illuminate\Support\Facades\Schema::hasTable('project_messages')) {
                    \DB::table('project_messages')->whereIn('project_id', $projectIds)->delete();
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('project_dev_modules')) {
                    \DB::table('project_dev_modules')->whereIn('project_id', $projectIds)->delete();
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('project_git_logs')) {
                    \DB::table('project_git_logs')->whereIn('project_id', $projectIds)->delete();
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('project_mobile_screens')) {
                    \DB::table('project_mobile_screens')->whereIn('project_id', $projectIds)->delete();
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('project_test_cases')) {
                    \DB::table('project_test_cases')->whereIn('project_id', $projectIds)->delete();
                }
            }

            // Direct company_id cleanup on project aux tables
            \DB::table('project_members')->where('company_id', $companyId)->delete();
            \DB::table('project_deliverables')->where('company_id', $companyId)->delete();
            \DB::table('project_credentials')->where('company_id', $companyId)->delete();
            \DB::table('project_social_accounts')->where('company_id', $companyId)->delete();
            \DB::table('project_social_page_logs')->where('company_id', $companyId)->delete();
            \DB::table('project_post_insights')->where('company_id', $companyId)->delete();
            \DB::table('project_dm_plans')->where('company_id', $companyId)->delete();

            // 2. Tasks & Timesheets
            \DB::table('timesheets')->where('company_id', $companyId)->delete();
            \DB::table('tasks')->where('company_id', $companyId)->delete();

            // 3. Tickets & Feedbacks
            \DB::table('ticket_feedbacks')->where('company_id', $companyId)->delete();
            \DB::table('tickets')->where('company_id', $companyId)->delete();

            // 4. Leads, Follows & Negotiations
            $leadIds = \DB::table('leads')->where('company_id', $companyId)->pluck('id')->all();
            if (!empty($leadIds)) {
                \DB::table('lead_follows')->whereIn('lead_id', $leadIds)->delete();
                \DB::table('lead_negotiations')->whereIn('lead_id', $leadIds)->delete();
            }
            \DB::table('lead_negotiations')->where('company_id', $companyId)->delete();
            \DB::table('quotations')->where('company_id', $companyId)->delete();
            \DB::table('leads')->where('company_id', $companyId)->delete();

            // 5. Meetings, Calls, Opportunities, Activities, Notifications
            \DB::table('meetings')->where('company_id', $companyId)->delete();
            \DB::table('call_details')->where('company_id', $companyId)->delete();
            \DB::table('opportunity_notes')->where('company_id', $companyId)->delete();
            \DB::table('activities')->where('company_id', $companyId)->delete();
            \DB::table('notifications')->where('company_id', $companyId)->delete();

            // 6. Departments, Teams, Labels
            \DB::table('teams')->where('company_id', $companyId)->delete();
            \DB::table('departments')->where('company_id', $companyId)->delete();
            \DB::table('labels')->where('company_id', $companyId)->delete();

            // 7. Projects
            \DB::table('projects')->where('company_id', $companyId)->delete();

            // 8. Employees & Clients of this company
            \DB::table('users')->where('company_id', $companyId)->where('id', '!=', $companyId)->delete();

            // 9. Finally, Company user itself
            \DB::table('users')->where('id', $companyId)->where('is_admin', 'COM')->delete();
        });
    }

    // ==========================================
    // DELETE
    // ==========================================
    public function destroy($id)
    {
        $authUser = Auth::user();

        $permission = \DB::table('permissions')
            ->where('role_id', $authUser->role_id)
            ->first();

        if (!($authUser->is_admin == 'ADM' || ($permission && $permission->company_delete == 2))) {
            return back()->with('error', 'No permission to delete company');
        }

        $company = User::where('is_admin', 'COM')->findOrFail($id);
        $companyName = $company->name;

        self::cascadeDeleteCompanyData($id);

        Activity::create([
            'company_id'  => $authUser->company_id,
            'auth_id'     => $authUser->id,
            'table_name'  => 'companies',
            'table_id'    => $id,
            'operation'   => 'delete',
            'description' => "Cascade deleted company: {$companyName} and all associated data.",
        ]);

        return back()->with('success', "Company '{$companyName}' and all its associated data deleted successfully.");
    }

    // ==========================================
    // MANAGE COMPANY MODULES & PERMISSIONS
    // ==========================================
    public function manageModules($id)
    {
        $authUser = Auth::user();
        if ($authUser->is_admin !== 'ADM') {
            abort(403, 'Only Super Admin can manage company module permissions.');
        }

        $company = User::where('is_admin', 'COM')->findOrFail($id);
        $companyModules = \App\Services\CompanyModuleService::getCompanyModules($company->id);
        $modulesMetadata = \App\Services\CompanyModuleService::getModules();

        return view('company.modules', compact('company', 'companyModules', 'modulesMetadata'));
    }

    public function updateModules(Request $request, $id)
    {
        $authUser = Auth::user();
        if ($authUser->is_admin !== 'ADM') {
            abort(403, 'Only Super Admin can update company module permissions.');
        }

        $company = User::where('is_admin', 'COM')->findOrFail($id);
        $selectedModules = $request->input('modules', []);

        \App\Services\CompanyModuleService::updateCompanyModules($company->id, $selectedModules);

        Activity::create([
            'company_id'  => $company->id,
            'auth_id'     => $authUser->id,
            'table_name'  => 'company_modules',
            'table_id'    => $company->id,
            'operation'   => 'update',
            'description' => "Updated module permissions for company: {$company->name}",
        ]);

        return redirect()->route('companies.index')
            ->with('success', "Module permissions for '{$company->name}' have been updated successfully!");
    }
}