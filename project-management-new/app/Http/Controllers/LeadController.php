<?php

namespace App\Http\Controllers;
use App\Models\LeadQuotation;
use App\Models\LeadConverted;
use App\Models\LeadNegotiation;
use App\Models\Lead;
use App\Models\User;
use App\Models\Label;
use App\Models\LeadStatus;
use App\Models\LeadSource;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use DataTables;
use Illuminate\Support\Facades\DB;


class LeadController extends Controller
{
  public function index(Request $request)
{
    $authUser = Auth::user();
    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();
    $targetCompanyId = $activeCompanyId ?: 102;

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser, $targetCompanyId) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $targetCompanyId);
        })
        ->first();

    // =========================
    // SOURCES (PERMISSION FIXED)
    // =========================
    if ($authUser->is_admin == 'ADM' && $isGlobal) {
        $sources = LeadSource::all();
    } else {
        $sources = LeadSource::where('company_id', $targetCompanyId)->get();
    }

    // =========================
    // STATUSES (PERMISSION FIXED)
    // =========================
    if ($authUser->is_admin == 'ADM' && $isGlobal) {
        $statuses = LeadStatus::all();
    } else {
        $statuses = LeadStatus::where('company_id', $targetCompanyId)->get();
    }

    // =========================
    // OWNERS (UNCHANGED LOGIC + SAFE)
    // =========================
    if ($authUser->is_admin == 'ADM' && $isGlobal) {
        $owners = User::where('is_admin', 'EMP')->get();
    } else {
        $owners = User::where('company_id', $targetCompanyId)->where('is_admin', 'EMP')->get();
    }

    if ($request->ajax()) {
        try {

            $leads = Lead::with(['source', 'status', 'leadowner', 'label'])
                ->where('lead_status_id', '!=', 24)
                ->orderBy('updated_at', 'desc');

            // =========================
            // COMPANY FILTER (SAFE)
            // =========================
            if (!($authUser->is_admin == 'ADM' && $isGlobal)) {
                $leads->where(function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                    if ($targetCompanyId == 102) {
                        $q->orWhereNull('company_id');
                    }
                });
            }

            // Filters
            if ($request->source_id) {
                $leads->where('lead_source_id', $request->source_id);
            }

            if ($request->status_id) {
                $leads->where('lead_status_id', $request->status_id);
            }

            if ($request->lead_owner_id) {
                $leads->where('lead_owner_id', $request->lead_owner_id);
            }

            return DataTables::of($leads)
                ->addIndexColumn()

                ->addColumn('name', fn($row) => $row->name ?? '-')

                ->addColumn('company_name', fn($row) => $row->company_name ?? '-')

                ->addColumn('source_name', fn($row) => $row->source->source_name ?? '-')

                ->addColumn('status_name', function ($row) {
                    if (!$row->status) return '-';

                    $colorMap = [
                        1 => 'primary',
                        2 => 'success',
                        3 => 'warning',
                        4 => 'danger',
                        5 => 'info',
                        'default' => 'secondary'
                    ];

                    $colorClass = $colorMap[$row->lead_status_id] ?? $colorMap['default'];

                    return '<span class="btn btn-sm btn-' . $colorClass . '">'
                        . e($row->status->status_name) .
                        '</span>';
                })

                ->addColumn('lead_owner_name', fn($row) => $row->leadowner->name ?? '-')

                ->addColumn('label_name', function ($row) {
                    if (!$row->label) return '-';

                    $color = $row->label->color ?? '#6c757d';

                    return '<span class="btn btn-sm" style="background-color:' . $color . '; color: white;">'
                        . e($row->label->label_name) .
                        '</span>';
                })

                ->addColumn('actions', function ($row) use ($statuses, $permission, $authUser) {
                    return view('lead.partials.actions', compact('row', 'statuses', 'permission'))->render();
                })

                ->rawColumns(['status_name', 'label_name', 'actions'])

                ->make(true);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ]);
        }
    }

    return view('lead.index', compact('sources', 'statuses', 'owners'));
}

   public function create()
{
    $authUser = Auth::user();

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_add == 2))) {
        abort(403, 'Unauthorized');
    }

    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();
    $targetCompanyId = $activeCompanyId ?: 102;

    $statesData = json_decode(file_get_contents(storage_path('data/states_districts.json')), true);

    // =========================
    // USERS (EMP + COMPANY WISE + ADM ALL)
    // =========================
    $users = User::where('is_admin', 'EMP');

    if (!($authUser->is_admin == 'ADM' && $isGlobal)) {
        $users->where('company_id', $targetCompanyId);
    }

    $users = $users->get();

    // =========================
    // STATUS (COMPANY + ADM)
    // =========================
    if ($authUser->is_admin == 'ADM' && $isGlobal) {
        $statuses = LeadStatus::where('id','!=',24)->get();
    } else {
        $statuses = LeadStatus::where('id','!=',24)
            ->where('company_id', $targetCompanyId)
            ->get();
    }

    // =========================
    // SOURCES (COMPANY + ADM)
    // =========================
    if ($authUser->is_admin == 'ADM' && $isGlobal) {
        $sources = LeadSource::all();
    } else {
        $sources = LeadSource::where('company_id', $targetCompanyId)->get();
    }

    // =========================
    // LABELS (COMPANY SAFE)
    // =========================
    $labels = Label::where('table_name', 'leads');

    if (!($authUser->is_admin == 'ADM' && $isGlobal)) {
        $labels->where('company_id', $targetCompanyId);
    }

    $labels = $labels->get();

    return view('lead.create', compact('users', 'statuses', 'sources', 'labels', 'statesData'));
}

   public function store(Request $request)
{
    $authUser = Auth::user();

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    // 🔥 PERMISSION CHECK (CREATE ACCESS)
    if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->lead_add == 2))) {
        abort(403, 'Unauthorized');
    }

    $validated = $this->validateLead($request);
    $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;

    $lead = new Lead();

    $lead->company_id = $targetCompanyId; 

    $lead->fb_lead_id = $request->fb_lead_id;
    $lead->lead_type = $request->lead_type;
    $lead->company_name = $request->company_name;
    $lead->name = $request->name;
    $lead->lead_status_id = $request->lead_status_id;
    $lead->lead_owner_id = $request->lead_owner_id;
    $lead->auth_id = Auth::id();
    $lead->lead_source_id = $request->lead_source_id;
    $lead->address = $request->address;
    $lead->city = $request->city;
    $lead->state = $request->state;
    $lead->district = $request->district;
    $lead->country = $request->country;
    $lead->phone = $request->phone;
    $lead->website = $request->website;
    $lead->label_id = $request->label_id;
    $lead->description = $request->description;

    $lead->save();

    Activity::create([
        'auth_id' => Auth::id(),
        'company_id' => $targetCompanyId,
        'table_name' => 'leads',
        'table_id' => $lead->id,
        'operation' => 'create',
        'description' => 'Created a new lead: ' . $lead->name,
    ]);

    return redirect()->route('admin-leads.index')->with('success', 'Lead created successfully.');
}

public function edit($id)
{
    $authUser = Auth::user();
    $lead = Lead::findOrFail($id);

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$lead->company_id === (int)$authUser->id;
    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser, $lead) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $lead->company_id);
        })
        ->first();

    // 🔥 EDIT PERMISSION CHECK
    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->lead_edit == 2))) {
        abort(403, 'Unauthorized');
    }

    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();
    $targetCompanyId = $lead->company_id ?: ($activeCompanyId ?: 102);

    $statesData = json_decode(file_get_contents(storage_path('data/states_districts.json')), true);

    if ($authUser->is_admin == 'ADM' && $isGlobal) {
        $users = User::where('is_admin', 'EMP')->get();
        $statuses = LeadStatus::all();
        $sources = LeadSource::all();
        $labels = Label::where('table_name', 'leads')->get();
    } else {
        $users = User::where('company_id', $targetCompanyId)->where('is_admin', 'EMP')->get();
        $statuses = LeadStatus::where('company_id', $targetCompanyId)->get();
        $sources = LeadSource::where('company_id', $targetCompanyId)->get();
        $labels = Label::where('company_id', $targetCompanyId)->where('table_name', 'leads')->get();
    }

    return view('lead.edit', compact('lead', 'users', 'statuses', 'sources', 'labels', 'statesData'));
}

public function update(Request $request, $id)
{
    $authUser = Auth::user();
    $lead = Lead::findOrFail($id);

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$lead->company_id === (int)$authUser->id;
    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser, $lead) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $lead->company_id);
        })
        ->first();

    // 🔥 UPDATE PERMISSION CHECK
    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->lead_edit == 2))) {
        abort(403, 'Unauthorized');
    }

    $validated = $this->validateLead($request);

    $lead->update([
        'fb_lead_id'      => $request->fb_lead_id,
        'lead_type'       => $request->lead_type,
        'company_name'    => $request->company_name,
        'name'            => $request->name,
        'lead_status_id'  => $request->lead_status_id,
        'lead_owner_id'   => $request->lead_owner_id,
        'lead_source_id'  => $request->lead_source_id,
        'address'         => $request->address,
        'city'            => $request->city,
        'state'           => $request->state,
        'district'        => $request->district,
        'country'         => $request->country,
        'phone'           => $request->phone,
        'website'         => $request->website,
        'label_id'        => $request->label_id,
        'description'     => $request->description,
    ]);

    Activity::create([
        'auth_id'     => $authUser->id,
        'company_id'  => $lead->company_id ?: 102,
        'table_name'  => 'leads',
        'table_id'    => $lead->id,
        'operation'   => 'update',
        'description' => 'Updated lead details: ' . $lead->name,
    ]);

    return redirect()->route('admin-leads.index')
        ->with('success', 'Lead updated successfully.');
}

 public function show($id)
{
    $authUser = Auth::user();
    $lead = Lead::with(['status', 'leadowner.role', 'source', 'label', 'follows'])->findOrFail($id);

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$lead->company_id === (int)$authUser->id;
    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser, $lead) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $lead->company_id);
        })
        ->first();

    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->lead_show == 2) || (int)$lead->lead_owner_id === (int)$authUser->id)) {
        abort(403, 'Unauthorized access to this lead.');
    }

    $activity = Activity::with('user')
        ->where('table_name', 'leads')
        ->where('table_id', $id)
        ->latest()
        ->get();

    return view('lead.view', compact('lead', 'activity'));
}

public function updateStatus(Request $request, $leadId)
{
    $authUser = Auth::user();
    $lead = Lead::findOrFail($leadId);

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$lead->company_id === (int)$authUser->id;
    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser, $lead) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $lead->company_id);
        })
        ->first();

    // 🔥 permission check
    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->lead_edit == 2))) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized access'
        ], 403);
    }

    $lead->lead_status_id = $request->status_id;
    $lead->save();

    // Upload quotation file if present
    if ($request->hasFile('quotation_file')) {
        $file = $request->file('quotation_file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $destinationPath = public_path('assets/lead_quotation');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $fileName);
        $filePath = 'assets/lead_quotation/' . $fileName;

        LeadQuotation::create([
            'lead_id' => $lead->id,
            'user_id' => Auth::id(),
            'lead_quotation_file' => $filePath,
        ]);

        // Create or update lead conversion status
        $leadcoverted = LeadConverted::updateOrCreate(
            ['lead_id' => $lead->id],
            [
                'auth_id' => Auth::id(),
                'user_id' => $lead->lead_owner_id,
                'status' => 'pending',
            ]
        );

        Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => $authUser->company_id,
            'table_name' => 'lead_converteds',
            'table_id' => $leadcoverted->id,
            'operation' => 'update',
            'description' => 'lead Quotation Send for: ' . $lead->name,
        ]);
    }

    // Log activity
    Activity::create([
        'auth_id' => Auth::id(),
        'company_id' => $authUser->company_id,
        'table_name' => 'leads',
        'table_id' => $lead->id,
        'operation' => 'update',
        'description' => 'Updated lead status: ' . $lead->name,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Status updated successfully.'
    ]);
}

    /**
     * Validate lead request
     */
    private function validateLead(Request $request)
    {
        return $request->validate([
            'lead_type' => 'required|in:individual,organizational',
            'company_name' => 'required_if:lead_type,organizational',
            'name' => 'required|string',
            'lead_status_id' => 'required|exists:lead_statuses,id',
            'lead_owner_id' => 'required|exists:users,id',
            'lead_source_id' => 'required|exists:lead_sources,id',
            'address' => 'required|string',
            'district' => 'required|string',
            'state' => 'required|string',
            'phone' => 'required|numeric|digits:10',
            'website' => 'nullable|url',
            'label_id' => 'required|exists:labels,id',
            'description' => 'nullable|string',
            'country' => 'required|string',
        ]);
    }

    
    
public function destroy($id)
{
    $authUser = Auth::user();
    $lead = Lead::findOrFail($id);

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$lead->company_id === (int)$authUser->id;
    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser, $lead) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $lead->company_id);
        })
        ->first();

    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->lead_delete == 2))) {
        abort(403, 'Unauthorized action');
    }

    Activity::create([
        'auth_id'     => $authUser->id,
        'company_id'  => $lead->company_id ?: 102,
        'table_name'  => 'leads',
        'table_id'    => $lead->id,
        'operation'   => 'delete',
        'description' => 'Deleted lead: ' . $lead->name,
    ]);

    $lead->delete();

    return redirect()->route('admin-leads.index')
        ->with('success', 'Lead deleted successfully');
}

    public function downloadQuotation($id)
{
    $leadQuotation = LeadQuotation::where('lead_id', $id)->firstOrFail();

    $filePath = public_path($leadQuotation->lead_quotation_file);

    if (!file_exists($filePath)) {
        abort(404, 'File not found.');
    }

    // OPTION 1: Open in new tab with browser PDF viewer
    return response()->file($filePath);

    // OPTION 2: Force download instead
    // return response()->download($filePath);
}

public function storeNegotiation(Request $request, $leadId)
{
    $request->validate([
        'note' => 'required|string',
        'negotiation_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:2048',
    ]);

    $filePath = null;
   
    if ($request->hasFile('negotiation_file')) {
        $file = $request->file('negotiation_file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $destinationPath = public_path('assets/lead_negotiation_two');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $fileName);
        $filePath = 'assets/lead_negotiation_two/' . $fileName;
    }

    $negotiation = LeadNegotiation::create([
        'lead_id' => $leadId,
        'opportunity_id' => $request->opportunity_id,
        'user_id' => auth()->id(),
        'lead_negotiation_file' => $filePath,
        'note' => $request->note,
    ]);
    Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => Auth::user()->company_id,
            'table_name' => 'lead_converteds',
            'table_id' => $request->opportunity_id,
            'operation' => 'update',
            'description' => 'Opportunity Negotiation quotation upload with note'.$request->note,
        ]);

    return response()->json([
        'success' => true,
        'message' => 'Negotiation saved successfully!',
        'negotiation' => $negotiation
    ]);
}



}
