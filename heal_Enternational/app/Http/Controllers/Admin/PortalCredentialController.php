<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\PortalCredential;
use App\Helpers\PermissionHelper;
use App\Models\Project;
use App\Models\AuditLog;

class PortalCredentialController extends Controller
{
    public function store(Request $request, $projectId)
    {
        if (!PermissionHelper::hasPermission('Portal Credentials', 'add')) {
            return PermissionHelper::deny();
        }

        $request->validate([
            'portal_name' => 'required|string|max:100',
            'login_id' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'registered_mobile' => 'nullable|string|max:20',
        ]);

        $project = Project::findOrFail($projectId);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return back()->with(
            'error',
            \App\Helpers\ProjectLockHelper::message($project)
        );
    }
        
        if (
        PermissionHelper::hasPermission('Portal Credentials', 'view_own') &&
        !PermissionHelper::hasPermission('Portal Credentials', 'view_all')
        ) {
            $staffIds = $project->assigned_staff_ids ?? [];
        
            if (is_string($staffIds)) {
                $staffIds = json_decode($staffIds, true);
            }
        
            if (!in_array((string) auth()->id(), array_map('strval', $staffIds))) {
                return PermissionHelper::deny();
            }
        }

        $credential = PortalCredential::create([
            'project_id' => $project->id,
            'portal_name' => $request->portal_name,
            'login_id' => $request->login_id,
            'password_encrypted' => encrypt($request->password),
            'registered_mobile' => $request->registered_mobile,
        ]);
        
        AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $project->id,
        'action'      => 'portal_credential_created',
        'entity_type' => 'portal_credential',
        'entity_id'   => $credential->id,
    
        'old_value' => null,
    
        'new_value' => [
            'portal_name' => $credential->portal_name,
            'login_id' => $credential->login_id,
            'registered_mobile' => $credential->registered_mobile,
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return back()->with('success', 'Portal credential added successfully.');
    }

    public function update(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Portal Credentials', 'edit')) {
    return PermissionHelper::deny();
    }

    $credential = PortalCredential::findOrFail($id);
    
    $project = Project::findOrFail($credential->project_id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return back()->with(
        'error',
        \App\Helpers\ProjectLockHelper::message($project)
    );
   }

    if (
        PermissionHelper::hasPermission('Portal Credentials', 'view_own') &&
        !PermissionHelper::hasPermission('Portal Credentials', 'view_all')
    ) {
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) auth()->id(), array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }
    
    $oldValue = [
    'portal_name' => $credential->portal_name,
    'login_id' => $credential->login_id,
    'registered_mobile' => $credential->registered_mobile,
    ];

    $validator = Validator::make($request->all(), [
        'portal_name' => 'required|string|max:100',
        'login_id' => 'required|string|max:255',
        'password' => 'nullable|string|max:255',
        'registered_mobile' => 'nullable|digits:10',
    ], [
        'registered_mobile.digits' => 'Registered mobile must be exactly 10 digits.',
    ]);

    if ($validator->fails()) {
        return redirect()
            ->back()
            ->withErrors($validator)
            ->withInput();
    }

    $data = [
        'portal_name' => $request->portal_name,
        'login_id' => $request->login_id,
        'registered_mobile' => $request->registered_mobile,
    ];

    if ($request->filled('password')) {
        $data['password_encrypted'] = encrypt($request->password);
    }

    $credential->update($data);
    
    AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => $credential->project_id,
    'action'      => 'portal_credential_updated',
    'entity_type' => 'portal_credential',
    'entity_id'   => $credential->id,

    'old_value' => $oldValue,

    'new_value' => [
        'portal_name' => $credential->portal_name,
        'login_id' => $credential->login_id,
        'registered_mobile' => $credential->registered_mobile,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    return redirect()
        ->back()
        ->with('success', 'Portal credential updated successfully.');
}

    public function reveal($id)
    {
        if (!PermissionHelper::hasPermission('Portal Credentials', 'reveal_credentials')) {
        return PermissionHelper::deny();
        }

        $credential = PortalCredential::findOrFail($id);
        
        $project = Project::findOrFail($credential->project_id);

        if (
            PermissionHelper::hasPermission('Portal Credentials', 'view_own') &&
            !PermissionHelper::hasPermission('Portal Credentials', 'view_all')
        ) {
            $staffIds = $project->assigned_staff_ids ?? [];
        
            if (is_string($staffIds)) {
                $staffIds = json_decode($staffIds, true);
            }
        
            if (!in_array((string) auth()->id(), array_map('strval', $staffIds))) {
                return PermissionHelper::deny();
            }
        }

        return response()->json([
            'status' => true,
            'password' => decrypt($credential->password_encrypted),
        ]);
    }

    public function destroy($id)
    {
        if (!PermissionHelper::hasPermission('Portal Credentials', 'delete')) {
        return PermissionHelper::deny();
        }

        $credential = PortalCredential::findOrFail($id);
        
        $project = Project::findOrFail($credential->project_id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return back()->with(
            'error',
            \App\Helpers\ProjectLockHelper::message($project)
        );
    }

        if (
            PermissionHelper::hasPermission('Portal Credentials', 'view_own') &&
            !PermissionHelper::hasPermission('Portal Credentials', 'view_all')
        ) {
            $staffIds = $project->assigned_staff_ids ?? [];
        
            if (is_string($staffIds)) {
                $staffIds = json_decode($staffIds, true);
            }
        
            if (!in_array((string) auth()->id(), array_map('strval', $staffIds))) {
                return PermissionHelper::deny();
            }
        }

        $oldValue = [
        'portal_name' => $credential->portal_name,
        'login_id' => $credential->login_id,
        'registered_mobile' => $credential->registered_mobile,
    ];
    
    AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $credential->project_id,
        'action'      => 'portal_credential_deleted',
        'entity_type' => 'portal_credential',
        'entity_id'   => $credential->id,
    
        'old_value' => $oldValue,
        'new_value' => null,
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        $credential->delete();

        return back()->with('success', 'Portal credential deleted successfully.');
    }
}