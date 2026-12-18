<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Activity;
use App\Models\Permission;
use App\Services\TenantManager;

class QuotationController extends Controller
{
    /* ================= INDEX ================= */
    public function index()
    {
        $authUser = Auth::user();

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $query = Quotation::latest();

        if ($authUser->is_admin == 'ADM') {
            if ($activeCompanyId) {
                $query->where(function ($q) use ($activeCompanyId) {
                    $q->where('company_id', $activeCompanyId);
                    if ($activeCompanyId == 102) {
                        $q->orWhereNull('company_id');
                    }
                });
            } elseif (!$isGlobal) {
                $query->where(function ($q) {
                    $q->where('company_id', 102)->orWhereNull('company_id');
                });
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->where('company_id', $authUser->id);
        } else {
            $permission = Permission::where('role_id', $authUser->role_id)
                ->where(function ($q) use ($authUser) {
                    $q->whereNull('company_id')
                      ->orWhere('company_id', $authUser->company_id ?: 102);
                })
                ->first();

            if (!($permission && $permission->quotation_view == 2)) {
                return view('quotations.index', ['quotations' => collect()]);
            }

            $query->where('company_id', $authUser->company_id ?: 102);
        }

        $quotations = $query->get();

        return view('quotations.index', compact('quotations'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->quotation_add == 2))) {
            abort(403);
        }

        return view('quotations.create');
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->quotation_add == 2))) {
            abort(403);
        }

        $request->validate([
            'client_name' => 'required|string',
            'phone' => 'required|digits:10',
            'quotation_value' => 'required|numeric',
            'type' => 'required|in:service,product',
        ]);

        $gst = ($request->quotation_value * 18) / 100;
        $total = $request->quotation_value + $gst;

        $targetCompanyId = TenantManager::getActiveCompanyId() ?: 102;

        $quotation = new Quotation();
        $quotation->company_id = $targetCompanyId;
        $quotation->auth_id = $authUser->id;
        $quotation->client_name = $request->client_name;
        $quotation->phone = $request->phone;
        $quotation->location = $request->location;
        $quotation->type = $request->type;
        $quotation->quotation_value = $request->quotation_value;
        $quotation->gst_amount = $gst;
        $quotation->total_amount = $total;

        if ($request->hasFile('quotation_file')) {
            $file = $request->file('quotation_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/quotations'), $filename);
            $quotation->quotation_file = $filename;
        }

        $quotation->save();

        Activity::create([
            'auth_id' => $authUser->id,
            'company_id' => $targetCompanyId,
            'table_name' => 'quotations',
            'table_id' => $quotation->id,
            'operation' => 'create',
            'description' => 'Created quotation for: ' . $quotation->client_name,
        ]);

        return redirect()->route('quotations.index')
            ->with('success', 'Quotation created successfully.');
    }

    /* ================= SHOW ================= */
    public function show($id)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->quotation_view == 2))) {
            abort(403);
        }

        $targetCompanyId = TenantManager::getActiveCompanyId();
        $query = Quotation::query();

        if ($authUser->is_admin == 'ADM') {
            if ($targetCompanyId) {
                $query->where('company_id', $targetCompanyId);
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->where('company_id', $authUser->id);
        } else {
            $query->where('company_id', $authUser->company_id ?: 102);
        }

        $quotation = $query->findOrFail($id);

        return view('quotations.show', compact('quotation'));
    }

    /* ================= EDIT ================= */
    public function edit($id)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->quotation_edit == 2))) {
            abort(403);
        }

        $targetCompanyId = TenantManager::getActiveCompanyId();
        $query = Quotation::query();

        if ($authUser->is_admin == 'ADM') {
            if ($targetCompanyId) {
                $query->where('company_id', $targetCompanyId);
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->where('company_id', $authUser->id);
        } else {
            $query->where('company_id', $authUser->company_id ?: 102);
        }

        $quotation = $query->findOrFail($id);

        return view('quotations.edit', compact('quotation'));
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->quotation_edit == 2))) {
            abort(403);
        }

        $targetCompanyId = TenantManager::getActiveCompanyId();
        $query = Quotation::query();

        if ($authUser->is_admin == 'ADM') {
            if ($targetCompanyId) {
                $query->where('company_id', $targetCompanyId);
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->where('company_id', $authUser->id);
        } else {
            $query->where('company_id', $authUser->company_id ?: 102);
        }

        $quotation = $query->findOrFail($id);

        $request->validate([
            'client_name' => 'required|string',
            'phone' => 'required|digits:10',
            'quotation_value' => 'required|numeric',
            'type' => 'required|in:service,product',
        ]);

        $gst = ($request->quotation_value * 18) / 100;
        $total = $request->quotation_value + $gst;

        $quotation->update([
            'client_name' => $request->client_name,
            'phone' => $request->phone,
            'location' => $request->location,
            'type' => $request->type,
            'quotation_value' => $request->quotation_value,
            'gst_amount' => $gst,
            'total_amount' => $total,
        ]);

        Activity::create([
            'auth_id' => $authUser->id,
            'company_id' => $quotation->company_id ?: ($targetCompanyId ?: 102),
            'table_name' => 'quotations',
            'table_id' => $quotation->id,
            'operation' => 'update',
            'description' => 'Updated quotation: ' . $quotation->client_name,
        ]);

        return redirect()->route('quotations.index')
            ->with('success', 'Quotation updated successfully.');
    }

    /* ================= DELETE ================= */
    public function destroy($id)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->quotation_delete == 2))) {
            abort(403);
        }

        $targetCompanyId = TenantManager::getActiveCompanyId();
        $query = Quotation::query();

        if ($authUser->is_admin == 'ADM') {
            if ($targetCompanyId) {
                $query->where('company_id', $targetCompanyId);
            }
        } elseif ($authUser->is_admin == 'COM') {
            $query->where('company_id', $authUser->id);
        } else {
            $query->where('company_id', $authUser->company_id ?: 102);
        }

        $quotation = $query->findOrFail($id);

        $clientName = $quotation->client_name;
        $companyId = $quotation->company_id ?: ($targetCompanyId ?: 102);

        $quotation->delete();

        Activity::create([
            'auth_id' => $authUser->id,
            'company_id' => $companyId,
            'table_name' => 'quotations',
            'table_id' => $id,
            'operation' => 'delete',
            'description' => 'Deleted quotation: ' . $clientName,
        ]);

        return redirect()->route('quotations.index')
            ->with('success', 'Quotation deleted successfully.');
    }
}
