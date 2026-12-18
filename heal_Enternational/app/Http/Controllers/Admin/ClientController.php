<?php

namespace App\Http\Controllers\Admin;
use App\Helpers\PermissionHelper;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\Document;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
   public function index(Request $request)
{
    if (
        !PermissionHelper::hasPermission('Client Management', 'view_all') &&
        !PermissionHelper::hasPermission('Client Management', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    $roleId = Role::where('slug', 'client')->value('id');

    $query = User::with(['company', 'clientProjects'])
        ->where('role_id', $roleId);
        
    if (
    PermissionHelper::hasPermission('Client Management', 'view_own') &&
    !PermissionHelper::hasPermission('Client Management', 'view_all')
    ) {
        $staffId = (string) auth()->id();

        $query->whereHas('clientProjects', function ($q) use ($staffId) {
            $q->whereNotNull('assigned_staff_ids')
            ->whereJsonContains('assigned_staff_ids', $staffId);
        });
    }

    if ($request->filled('status')) {
        $query->where('is_active', $request->status);
    }

    if ($request->filled('staff_id')) {
    $staffId = (string) $request->staff_id;

    $query->whereHas('clientProjects', function ($q) use ($staffId) {
        $q->whereNotNull('assigned_staff_ids')
          ->whereJsonContains('assigned_staff_ids', $staffId);
    });
}

    if ($request->filled('state')) {
        $query->whereHas('company', function ($q) use ($request) {
            $q->where('state', $request->state);
        });
    }
    
    if ($request->filled('industry_type')) {
    $query->whereHas('company', function ($q) use ($request) {
        $q->where('industry_type', $request->industry_type);
    });
}

    $clients = $query->latest()->get();

    $states = Company::whereNotNull('state')
        ->where('state', '!=', '')
        ->select('state')
        ->distinct()
        ->orderBy('state')
        ->pluck('state');
        
        $industries = Company::whereNotNull('industry_type')
    ->where('industry_type', '!=', '')
    ->select('industry_type')
    ->distinct()
    ->orderBy('industry_type')
    ->pluck('industry_type');
        
        

    return view('admin.clients.index', compact('clients', 'states','industries'));
}

        public function create()
    {
        if (!PermissionHelper::hasPermission('Client Management', 'add')) {
            return PermissionHelper::deny();
        }

        return view('admin.clients.create');
    }

public function store(Request $request)
{

    if (!PermissionHelper::hasPermission('Client Management', 'add')) {
        return PermissionHelper::deny();
    }

    $request->validate([
        // USER
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255|unique:users,email',
        'mobile' => 'required|digits:10|unique:users,mobile',
        'password' => 'required|min:6|max:30|confirmed',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'is_active' => 'required|in:0,1',
    
        // COMPANY
        'company_name' => 'required|string|max:255',
        'cin' => 'nullable|string|max:21|unique:companies,cin',
        'gstin' => 'nullable|string|max:15|unique:companies,gstin',
        'address' => 'required|string|max:500',
        'state' => 'required|string|max:100',
        'district' => 'nullable|string|max:100',
        'industry_type' => 'nullable|string|max:255',
        'contact_person' => 'nullable|string|max:255',
        'contact_mobile' => 'nullable|digits:10',
        'contact_email' => 'nullable|email|max:255',
    ]);

    $roleId = Role::where('slug', 'client')->value('id');

    $filePath = null;

if ($request->hasFile('image')) {

    $file = $request->file('image');

    // ✅ FIRST extract info
    $fileName = $file->getClientOriginalName();
    $fileSize = $file->getSize();

    // ✅ THEN move file
    $filename = time() . '_' . $fileName;
    $file->move(public_path('admin/uploads/client'), $filename);

    $filePath = 'admin/uploads/client/' . $filename;
}

    $user = User::create([
        'user_id' => Auth::id(),
        'name' => $request->name,
        'email' => $request->email,
        'mobile' => $request->mobile,
        'password_hash' => Hash::make($request->password),
        'role_id' => $roleId,
        'is_active' => $request->is_active ?? 1,
        'image' => $filePath,
    ]);

    $company = Company::create([
        'client_user_id' => $user->id,
        'name' => $request->company_name,
        'cin' => $request->cin,
        'gstin' => $request->gstin,
        'address' => $request->address,
        'state' => $request->state,
        'district' => $request->district,
        'industry_type' => $request->industry_type,
        'contact_person' => $request->contact_person,
        'contact_mobile' => $request->contact_mobile,
        'contact_email' => $request->contact_email,
    ]);

 AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => null,
    'action'      => 'client_created',
    'entity_type' => 'client',
    'entity_id'   => $user->id,

    'old_value' => null,

    'new_value' => [
        'client_name' => $user->name,
        'email' => $user->email,
        'mobile' => $user->mobile,
        'is_active' => $user->is_active,

        'company_name' => $company->name,
        'state' => $company->state,
        'industry_type' => $company->industry_type,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    return redirect()
        ->route('admin.clients.index')
        ->with('success', 'Client created successfully');
}

public function edit($id)
{
    if (!PermissionHelper::hasPermission('Client Management', 'edit')) {
        return PermissionHelper::deny();
    }

    $roleId = Role::where('slug', 'client')->value('id');

    $client = User::with('company')
        ->where('role_id', $roleId)
        ->where('id', $id)
        ->firstOrFail();
        
        if (
    PermissionHelper::hasPermission('Client Management', 'view_own') &&
    !PermissionHelper::hasPermission('Client Management', 'view_all')
    ) {
        if ($client->id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }

    return view('admin.clients.edit', compact('client'));
}

public function update(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Client Management', 'edit')) {
        return PermissionHelper::deny();
    }

    $user = User::findOrFail($id);
    
    if (
    PermissionHelper::hasPermission('Client Management', 'view_own') &&
    !PermissionHelper::hasPermission('Client Management', 'view_all')
    ) {
        if ($user->id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }

    $company = Company::where('client_user_id', $id)->first();
    
    $oldValue = [
    'client_name' => $user->name,
    'email' => $user->email,
    'mobile' => $user->mobile,
    'is_active' => $user->is_active,
    'image' => $user->image,

    'company_name' => $company->name ?? null,
    'cin' => $company->cin ?? null,
    'gstin' => $company->gstin ?? null,
    'address' => $company->address ?? null,
    'state' => $company->state ?? null,
    'district' => $company->district ?? null,
    'industry_type' => $company->industry_type ?? null,
    'contact_person' => $company->contact_person ?? null,
    'contact_mobile' => $company->contact_mobile ?? null,
    'contact_email' => $company->contact_email ?? null,
];

  $request->validate([

    // USER
    'name' => 'required|string|max:255',
    'email' => 'nullable|email|max:255|unique:users,email,' . $id,
    'mobile' => 'required|digits:10|unique:users,mobile,' . $id,

    // password optional in edit
    'password' => 'nullable|min:6|max:30|confirmed',

    'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    'is_active' => 'required|in:0,1',

    // COMPANY
    'company_name' => 'required|string|max:255',
    'cin' => 'nullable|string|max:21|unique:companies,cin,' . ($company->id ?? 0),
    'gstin' => 'nullable|string|max:15|unique:companies,gstin,' . ($company->id ?? 0),

    'address' => 'required|string|max:500',
    'state' => 'required|string|max:100',
    'district' => 'nullable|string|max:100',

    'industry_type' => 'nullable|string|max:255',
    'contact_person' => 'nullable|string|max:255',

    'contact_mobile' => 'nullable|digits:10',
    'contact_email' => 'nullable|email|max:255',

]);

    // ================= IMAGE UPDATE =================
    $filePath = $user->image;

    if ($request->hasFile('image')) {

        $file = $request->file('image');

        $fileName = $file->getClientOriginalName();

        $filename = time() . '_' . $fileName;

        $file->move(public_path('admin/uploads/client'), $filename);

        $filePath = 'admin/uploads/client/' . $filename;
    }

    // ================= UPDATE USER =================
    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'mobile' => $request->mobile,
        'is_active' => $request->is_active,
        'image' => $filePath,
        'password_hash' => $request->filled('password')
    ? Hash::make($request->password)
    : $user->password_hash,
    ]);

    // ================= UPDATE COMPANY =================
   if ($company) {
    $company->update([
        'name' => $request->company_name,
        'cin' => $request->cin,
        'gstin' => $request->gstin,
        'address' => $request->address,
        'state' => $request->state,
        'district' => $request->district,
        'industry_type' => $request->industry_type,
        'contact_person' => $request->contact_person,
        'contact_mobile' => $request->contact_mobile,
        'contact_email' => $request->contact_email,
    ]);
}

AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => null,
    'action'      => 'client_updated',
    'entity_type' => 'client',
    'entity_id'   => $user->id,

    'old_value' => $oldValue,

    'new_value' => [
        'client_name' => $user->name,
        'email' => $user->email,
        'mobile' => $user->mobile,
        'is_active' => $user->is_active,
        'image' => $user->image,

        'company_name' => $company->name ?? null,
        'cin' => $company->cin ?? null,
        'gstin' => $company->gstin ?? null,
        'address' => $company->address ?? null,
        'state' => $company->state ?? null,
        'district' => $company->district ?? null,
        'industry_type' => $company->industry_type ?? null,
        'contact_person' => $company->contact_person ?? null,
        'contact_mobile' => $company->contact_mobile ?? null,
        'contact_email' => $company->contact_email ?? null,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    return redirect()
        ->route('admin.clients.index')
        ->with('success', 'Client updated successfully');
}

   public function show($id)
{
    if (
        !PermissionHelper::hasPermission('Client Management', 'view_all') &&
        !PermissionHelper::hasPermission('Client Management', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    $roleId = Role::where('slug', 'client')->value('id');

    // ================= CLIENT =================
    $client = User::with(['company'])
        ->where('role_id', $roleId)
        ->where('id', $id)
        ->firstOrFail();
        
    if (
    PermissionHelper::hasPermission('Client Management', 'view_own') &&
    !PermissionHelper::hasPermission('Client Management', 'view_all')
    ) {
        if ($client->id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }

    // ================= PROJECTS =================
   $projects = Project::with([
    'stageRelation',
    'company'
])
->where('client_id', $id)
->latest()
->get();

    // ================= DOCUMENTS (ALL CLIENT PROJECTS) =================
$documents = Document::with([ 'project', 'uploadedBy', 'verifiedBy', ])
    ->whereIn('project_id', $projects->pluck('id'))
    ->whereNull('deleted_at')
    ->latest()
    ->get();

$documentSummary = [
    'total'    => $documents->count(),
    'uploaded' => $documents->where('status', 'uploaded')->count(),
    'verified' => $documents->where('status', 'verified')->count(),
    'rejected' => $documents->where('status', 'rejected')->count(),
    'pending'  => $documents->where('status', 'not_uploaded')->count(),
];
 // ================= AUDIT LOGS =================

$projectIds = $projects->pluck('id')->toArray();

$activities = AuditLog::with('user')
    ->where(function ($q) use ($id, $projectIds) {

        $q->where(function ($clientQ) use ($id) {
            $clientQ->where('entity_type', 'client')
                    ->where('entity_id', $id);
        });

        if (!empty($projectIds)) {
            $q->orWhereIn('project_id', $projectIds);
        }

    })
    ->latest()
    ->take(50)
    ->get();

    // ================= STAGE SUMMARY =================
   $stages = \App\Models\Stage::orderBy('id')->get();

    return view('admin.clients.show', compact(
        'client',
        'projects',
        'documents',
        'activities',
        'stages',
        'documentSummary',
    ));
}

    public function destroy($id)
{
    if (!PermissionHelper::hasPermission('Client Management', 'delete')) {
        return PermissionHelper::deny();
    }

    // Get user
    $user = User::findOrFail($id);
    
    if (
    PermissionHelper::hasPermission('Client Management', 'view_own') &&
    !PermissionHelper::hasPermission('Client Management', 'view_all')
    ) {
        if ($user->id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }

    // Get company
    $company = Company::where('client_user_id', $id)->first();
    
    $oldValue = [
    'client_name' => $user->name,
    'email' => $user->email,
    'mobile' => $user->mobile,
    'is_active' => $user->is_active,
    'image' => $user->image,

    'company_name' => $company->name ?? null,
    'state' => $company->state ?? null,
    'industry_type' => $company->industry_type ?? null,
];

    // ================= DELETE IMAGE =================
    if (!empty($user->image) && file_exists(public_path($user->image))) {
        unlink(public_path($user->image));
    }

    // ================= DELETE COMPANY (if exists) =================
    
    AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => null,
    'action'      => 'client_deleted',
    'entity_type' => 'client',
    'entity_id'   => $user->id,

    'old_value' => $oldValue,

    'new_value' => null,

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    // ================= DELETE USER =================
     if ($company) {
        $company->delete();
     }
    $user->delete();
    
    return redirect()
        ->route('admin.clients.index')
        ->with('success', 'Client deleted successfully');
}

public function toggleStatus($id)
{
    if (!PermissionHelper::hasPermission('Client Management', 'edit')) {
    return PermissionHelper::deny();
    }

    $client = User::findOrFail($id);
    
    if (
    PermissionHelper::hasPermission('Client Management', 'view_own') &&
    !PermissionHelper::hasPermission('Client Management', 'view_all')
    ) {
        if ($client->id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }
    $oldStatus = $client->is_active;

    $client->is_active =
        $client->is_active ? 0 : 1;

    $client->save();
    
    AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => null,
    'action'      => 'client_status_changed',
    'entity_type' => 'client',
    'entity_id'   => $client->id,

    'old_value' => [
        'is_active' => $oldStatus,
    ],

    'new_value' => [
        'is_active' => $client->is_active,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
  ]);

    return redirect()->back()
        ->with('success','Status updated');
}
}
