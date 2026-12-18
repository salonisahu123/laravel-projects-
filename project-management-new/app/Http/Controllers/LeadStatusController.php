<?php 
namespace App\Http\Controllers;

use App\Models\LeadStatus;
use App\Models\Activity;
use App\Models\Permission;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadStatusController extends Controller
{
    public function index()
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();
        $query = LeadStatus::query();

        if ($authUser->is_admin == 'ADM') {
            if ($activeCompanyId) {
                $query->where(function($q) use ($activeCompanyId) {
                    $q->where('company_id', $activeCompanyId);
                    if ($activeCompanyId == 102) {
                        $q->orWhereNull('company_id');
                    }
                });
            } elseif (!$isGlobal) {
                $query->where('company_id', 102);
            }
            $statuses = $query->get();
        } elseif ($authUser->is_admin == 'COM') {
            $statuses = $query->where('company_id', $authUser->id)->get();
        } else {
            $targetCompanyId = $authUser->company_id ?: 102;
            if ($permission && $permission->all_lead_status_view == 2) {
                $statuses = $query->where('company_id', $targetCompanyId)->get();
            } elseif ($permission && $permission->lead_status_show == 2) {
                $statuses = $query->where('company_id', $targetCompanyId)
                                      ->where('auth_id', $authUser->id)
                                      ->get();
            } else {
                $statuses = collect();
            }
        }

        return view('lead.Status.index', compact('statuses'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_status_add == 2))) {
            abort(403);
        }

        return view('lead.Status.create');
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_status_add == 2))) {
            abort(403);
        }

        $validated = $request->validate([
            'status_name' => 'required|string|max:255',
        ]);

        $targetCompanyId = TenantManager::getActiveCompanyId() ?: 102;

        $lead = LeadStatus::create([
            'status_name' => $validated['status_name'],
            'auth_id' => Auth::id(),
            'company_id' => $targetCompanyId,
        ]);

        Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => $targetCompanyId,
            'table_name' => 'lead_status',
            'table_id' => $lead->id,
            'operation' => 'create',
            'description' => 'Created a new lead Status: ' . $lead->status_name,
        ]);

        return redirect()->route('lead-statuses.index')->with('success', 'Status added successfully.');
    }

    /* ================= EDIT ================= */
    public function edit(LeadStatus $leadStatus)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_status_edit == 2))) {
            abort(403);
        }

        return view('lead.Status.edit', compact('leadStatus'));
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, LeadStatus $leadStatus)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_status_edit == 2))) {
            abort(403);
        }

        $validated = $request->validate([
            'status_name' => 'required|string|max:255',
        ]);

        $companyId = $leadStatus->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        $leadStatus->update([
            'status_name' => $validated['status_name'],
            'auth_id' => Auth::id(),
            'company_id' => $companyId,
        ]);

        Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => $companyId,
            'table_name' => 'lead_status',
            'table_id' => $leadStatus->id,
            'operation' => 'update',
            'description' => 'Updated lead Status: ' . $leadStatus->status_name,
        ]);

        return redirect()->route('lead-statuses.index')->with('success', 'Status updated successfully.');
    }

    /* ================= DELETE ================= */
    public function destroy(LeadStatus $leadStatus)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_status_delete == 2))) {
            abort(403);
        }

        $companyId = $leadStatus->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => $companyId,
            'table_name' => 'lead_status',
            'table_id' => $leadStatus->id,
            'operation' => 'delete',
            'description' => 'Deleted lead Status: ' . $leadStatus->status_name,
        ]);

        $leadStatus->delete();

        return redirect()->route('lead-statuses.index')->with('success', 'Status deleted successfully.');
    }
}
