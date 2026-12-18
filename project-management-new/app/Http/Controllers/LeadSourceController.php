<?php

namespace App\Http\Controllers;

use App\Models\LeadSource;
use App\Models\Activity;
use App\Models\Permission;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadSourceController extends Controller
{
    public function index()
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();
        $query = LeadSource::query();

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
            $sources = $query->get();
        } elseif ($authUser->is_admin == 'COM') {
            $sources = $query->where('company_id', $authUser->id)->get();
        } else {
            $targetCompanyId = $authUser->company_id ?: 102;
            if ($permission && $permission->all_lead_source_view == 2) {
                $sources = $query->where('company_id', $targetCompanyId)->get();
            } elseif ($permission && $permission->lead_source_show == 2) {
                $sources = $query->where('company_id', $targetCompanyId)
                                     ->where('auth_id', $authUser->id)
                                     ->get();
            } else {
                $sources = collect();
            }
        }

        return view('lead.Source.index', compact('sources'));
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_source_add == 2))) {
            abort(403);
        }

        $validated = $request->validate([
            'source_name' => 'required|string|max:255',
        ]);

        $targetCompanyId = TenantManager::getActiveCompanyId() ?: 102;

        $lead = LeadSource::create([
            'source_name' => $validated['source_name'],
            'auth_id' => Auth::id(),
            'company_id' => $targetCompanyId,
        ]);

        if ($lead) {
            Activity::create([
                'auth_id' => Auth::id(),
                'company_id' => $targetCompanyId,
                'table_name' => 'lead_sources',
                'table_id' => $lead->id,
                'operation' => 'create',
                'description' => 'Created a new lead Source: ' . $lead->source_name,
            ]);
        }

        return redirect()->route('lead-sources.index')->with('success', 'Source added successfully.');
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, LeadSource $leadSource)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_source_edit == 2))) {
            abort(403);
        }

        $validated = $request->validate([
            'source_name' => 'required|string|max:255',
        ]);

        $companyId = $leadSource->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        $leadSource->update([
            'source_name' => $validated['source_name'],
            'auth_id' => Auth::id(),
            'company_id' => $companyId,
        ]);

        Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => $companyId,
            'table_name' => 'lead_sources',
            'table_id' => $leadSource->id,
            'operation' => 'update',
            'description' => 'Updated lead Source: ' . $leadSource->source_name,
        ]);

        return redirect()->route('lead-sources.index')->with('success', 'Source updated successfully.');
    }

    /* ================= DELETE ================= */
    public function destroy(LeadSource $leadSource)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_source_delete == 2))) {
            abort(403);
        }

        $companyId = $leadSource->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => $companyId,
            'table_name' => 'lead_sources',
            'table_id' => $leadSource->id,
            'operation' => 'delete',
            'description' => 'Deleted lead Source: ' . $leadSource->source_name,
        ]);

        $leadSource->delete();

        return redirect()->route('lead-sources.index')->with('success', 'Source deleted successfully.');
    }
}
