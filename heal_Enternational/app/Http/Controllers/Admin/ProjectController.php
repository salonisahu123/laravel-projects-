<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\PermissionHelper;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Company;
use App\Models\User;
use App\Models\Role;
use App\Models\AuditLog;
use App\Models\Task;
use App\Models\Message;
use App\Models\Stage;
use App\Models\Document;
use App\Models\ProjectCategory;
use Illuminate\Support\Facades\Auth;
use App\Services\ProjectStageService;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProjectCreatedMail;
use App\Models\FormData;
use App\Models\ProjectStageLog;
use App\Models\ProjectQuery;
use App\Models\PortalCredential;
use App\Models\ProjectCompletionReport;
use App\Models\Notification;
use App\Jobs\SendProjectCreatedEmailJob;
use App\Services\PortalStatusService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    
  public function index(Request $request)
{
   
    if (
        !PermissionHelper::hasPermission('Projects', 'view_all')
        &&
        !PermissionHelper::hasPermission('Projects', 'view_own')
    ) {
        return PermissionHelper::deny();
    }
    
    Project::whereNotIn('status', ['completed', 'cancelled', 'overdue'])
    ->whereNotNull('expected_completion_date')
    ->whereDate('expected_completion_date', '<', now()->toDateString())
    ->update(['status' => 'overdue']);

    $query = Project::with(['company', 'client', 'stageRelation', 'documents']);
    

    // -------------------------
    // VIEW OWN
    // -------------------------
   if (
    PermissionHelper::hasPermission('Projects', 'view_own')
    &&
    !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $user = auth()->user();
    
        if ($user->role_id == 4) {
            $query->where('client_id', $user->id);
        } else {
            $query->whereNotNull('assigned_staff_ids')
                  ->whereJsonContains('assigned_staff_ids', (string) $user->id);
        }
    }
    
    // TYPE
    if ($request->filled('project_type')) {
        $query->where('project_type', $request->project_type);
    }
    
    // STAGE
    if ($request->filled('stage_id')) {
        $query->where('stage_id', $request->stage_id);
    }
    
    // CLIENT
    if (
        $request->filled('client_id') &&
        PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $query->where('client_id', $request->client_id);
    }
    
    // STAFF (FIXED)
  if (
    $request->filled('staff_id') &&
    PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $query->whereNotNull('assigned_staff_ids')
              ->whereJsonContains('assigned_staff_ids', (string) $request->staff_id);
    }
    
    if ($request->status == 'overdue') {

        $query->whereNotIn('status', ['completed', 'cancelled'])
              ->whereNotNull('expected_completion_date')
              ->whereDate('expected_completion_date', '<', today());

    } elseif ($request->filled('status')) {

        $query->where('status', $request->status);

    }

    // -------------------------
    // GET DATA
    // -------------------------
    $projects = $query->latest()->get();

    foreach ($projects as $project) {
        $project->required_docs = $project->documents->count();
        $project->uploaded_docs = $project->documents->whereNotNull('file_url')->count();
        $project->last_updated = $project->updated_at;
    }

    // -------------------------
    // FILTER DROPDOWNS DATA
    // -------------------------
    $stages = \App\Models\Stage::all();

    $staffs = User::whereHas('role', function ($q) { $q->whereNotIn('slug', ['super-admin', 'client']); }) ->where('is_active', 1) ->get();
        

    return view('admin.projects.index', compact(
        'projects',
        'stages',
        'staffs'
    ));
}

    public function getClientCompanies($clientId)
    {
        if (
            !PermissionHelper::hasPermission('Projects', 'add')
            &&
            !PermissionHelper::hasPermission('Projects', 'edit')
        ) {
            return PermissionHelper::deny();
        }

        $companies = Company::where('client_user_id', $clientId)->get();

        return response()->json([
            'status' => true,
            'data' => $companies
        ]);
    }

    public function create()
    {
        if (!PermissionHelper::hasPermission('Projects', 'add')) {
            return PermissionHelper::deny();
        }

        $companies = Company::latest()->get();

        $clientRoleId = Role::where('slug', 'client')->value('id');

        $clients = User::where('role_id', $clientRoleId)->latest()->get();

        $staffs = User::whereHas('role', function ($q) { $q->whereNotIn('slug', ['super-admin', 'client']); }) ->where('is_active', 1) ->latest() ->get();

        $stages = Stage::all();

        $categories = ProjectCategory::where('status', 1)
            ->get()
            ->groupBy(['project_type', 'category_name']);

        return view('admin.projects.create', compact(
            'companies',
            'staffs',
            'clients',
            'stages',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        if (!PermissionHelper::hasPermission('Projects', 'add')) {
            return PermissionHelper::deny();
        }

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'project_type' => 'required|in:CTE,CTO,EC',
            'ec_project_classification' => 'nullable|required_if:project_type,EC|in:infrastructure,other',
            'project_name' => 'required|string|max:255',
            // 'stage_id' => 'required|exists:stages,id',
            'client_id' => 'required|exists:users,id',
            'expected_completion_date' => 'required|date',
            'assigned_staff_ids' => 'required|array',
            'assigned_staff_ids.*' => 'exists:users,id',
            'notes' => 'nullable|string',
            'documents' => 'nullable|array',
        ]);

        $project = Project::create([
            'client_id' => $request->client_id,
            'company_id' => $request->company_id,
            'project_type' => $request->project_type,
            'ec_project_classification' => $request->project_type === 'EC'
            ? $request->ec_project_classification
            : null,
            'project_name' => $request->project_name,
            'stage_id' => 1,
            'expected_completion_date' => $request->expected_completion_date,
            'assigned_staff_ids' => $request->assigned_staff_ids,
            'notes' => $request->notes,
        ]);

        // ✅ DOCUMENT INSERT FIXED HERE
        if ($request->filled('documents')) {

            $categories = ProjectCategory::whereIn('id', $request->documents)->get();

            foreach ($categories as $cat) {

                Document::create([
                    'project_id' => $project->id,
                    'category' => $cat->category_name,
                    'document_name' => $cat->document_name,
                    'is_mandatory' => 1,
                    'status' => 'not_uploaded',
                    'version' => 1,
                ]);
            }
        }

       AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $project->id,
        'action'      => 'project_created',
        'entity_type' => 'project',
        'entity_id'   => $project->id,
    
        'old_value'   => null,
    
        'new_value'   => [
            'project_name' => $project->project_name,
            'project_type' => $project->project_type,
            'ec_project_classification' => $project->ec_project_classification,
            'client_id'    => $project->client_id,
            'stage_id'     => $project->stage_id,
        ],
    
        'ip_address'  => request()->ip(),
        'user_agent'  => request()->userAgent(),
    ]);

        Mail::to($project->client->email)
        ->send(new ProjectCreatedMail($project));

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project created successfully');
    }

    public function show($id)
{
    if (
        !PermissionHelper::hasPermission('Projects', 'view_all')
        &&
        !PermissionHelper::hasPermission('Projects', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    // ================= PROJECT =================
    $project = Project::with([
        'company',
        'stageRelation',
        'client',
        'messages.sender'
    ])->findOrFail($id);
    
    if (
    PermissionHelper::hasPermission('Projects', 'view_own') &&
    !PermissionHelper::hasPermission('Projects', 'view_all')
) {
    $user = auth()->user();

    if ($user->role_id == 4 && $project->client_id != $user->id) {
        return PermissionHelper::deny();
    }

    if ($user->role_id != 4) {
        $staffIds = $project->assigned_staff_ids ?? [];

        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }

        if (!is_array($staffIds)) {
            $staffIds = [];
        }

        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }
}

    // ================= DOCUMENTS =================
    $documents = Document::where('project_id', $id)
        ->whereNull('deleted_at')
        ->latest()
        ->get();

    // ================= DOCUMENT SUMMARY =================
    $documentSummary = [
        'total'    => $documents->count(),
        'uploaded' => $documents->where('status', 'uploaded')->count(),
        'verified' => $documents->where('status', 'verified')->count(),
        'rejected' => $documents->where('status', 'rejected')->count(),
        'pending'  => $documents->where('status', 'not_uploaded')->count(),
    ];

    // ================= ASSIGNED STAFF =================
    $staffIds = $project->assigned_staff_ids ?? [];

    if (is_string($staffIds)) {
        $staffIds = json_decode($staffIds, true);
    }

    if (!is_array($staffIds)) {
        $staffIds = [];
    }

    $assignedStaffs = User::with('role')
        ->whereIn('id', $staffIds)
        ->get();

    // ================= WORKFLOW STAGES =================
    $stages = Stage::orderBy('id')->get();

    // ================= AUDIT LOGS =================
    $logs = AuditLog::with('user')
        ->where('project_id', $id)
        ->latest()
        ->get();
        
    $logs->transform(function ($log) {

    $data = $log->new_value ?? [];

    if (isset($data['assigned_to_user_id'])) {

        $user = User::find($data['assigned_to_user_id']);

        $data['assigned_to'] = $user->name ?? '-';

        unset($data['assigned_to_user_id']);
    }

    if (isset($data['assigned_by_user_id'])) {

        $user = User::find($data['assigned_by_user_id']);

        $data['assigned_by'] = $user->name ?? '-';

        unset($data['assigned_by_user_id']);
    }

    if (isset($data['uploaded_by_user_id'])) {

        $user = User::find($data['uploaded_by_user_id']);

        $data['uploaded_by'] = $user->name ?? '-';

        unset($data['uploaded_by_user_id']);
    }

    if (isset($data['verified_by_user_id'])) {

        $user = User::find($data['verified_by_user_id']);

        $data['verified_by'] = $user->name ?? '-';

        unset($data['verified_by_user_id']);
    }

    $log->display_data = $data;

    return $log;
});        
        
    $forms = FormData::where('project_id', $id)
    ->latest()
    ->get();
    
    $queries = \App\Models\ProjectQuery::where('project_id', $id)
    ->latest()
    ->get();
    
    $stageLogs = ProjectStageLog::with(['oldStage', 'newStage', 'user'])
    ->where('project_id', $id)
    ->latest()
    ->get();
    
    $credentials = PortalCredential::where('project_id', $id)->get();
    
    $projectTasks = Task::with(['assignedTo', 'assignedBy'])
    ->where('project_id', $id)
    ->latest()
    ->get();
        

    return view('admin.projects.show', compact(
        'project',
        'documents',
        'documentSummary',
        'assignedStaffs',
        'stages',
        'logs',
        'forms',
        'queries',
        'stageLogs',
        'credentials',
        'projectTasks'
    ));
}

public function storeQuery(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Query Management', 'add')) {
    return PermissionHelper::deny();
    }

    $request->validate([
        'query_title' => 'required',
        'query_text' => 'required',
    ]);

    $project = Project::findOrFail($id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return back()->with(
        'error',
        \App\Helpers\ProjectLockHelper::message($project)
    );
   }
    
    if (
    PermissionHelper::hasPermission('Projects', 'view_own') &&
    !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    $attachment = null;

    if ($request->hasFile('query_attachment')) {

        $file = $request->file('query_attachment');

        $fileName = time() . '_' . $file->getClientOriginalName();

        $file->move(
            public_path('admin/uploads/queries'),
            $fileName
        );

        $attachment = 'admin/uploads/queries/' . $fileName;
    }

    $query = ProjectQuery::create([
        'project_id' => $id,
        'query_title' => $request->query_title,
        'query_text' => $request->query_text,
        'query_attachment' => $attachment,
        'status' => 'open',
        'raised_by' => auth()->id(),
        'raised_at' => now(),
    ]);
    
    // Client notification
    Notification::create([
        'user_id' => $project->client_id,
        'project_id' => $project->id,
        'type' => 'query_raised',
        'title' => 'Urgent Query Raised',
        'body' => 'A government query has been raised for project: ' . $project->project_name,
        'is_read' => 0,
        'sent_via_sms' => 0,
        'sent_via_email' => 0,
    ]);

    app(\App\Services\SystemMessageService::class)->create(
    $project->id,
    'Urgent: A query has been raised by the authority for your project. Please check the query details and provide the required response/documents.'
   );

// Assigned staff notifications
$staffIds = $project->assigned_staff_ids ?? [];

foreach ($staffIds as $staffId) {

    Notification::create([
        'user_id' => $staffId,
        'project_id' => $project->id,
        'type' => 'query_raised',
        'title' => 'Urgent Query Raised',
        'body' => 'A government query has been raised for project: ' . $project->project_name,
        'is_read' => 0,
        'sent_via_sms' => 0,
        'sent_via_email' => 0,
    ]);
}

    // Auto move to Stage 7 (Query Raised)
    if ($project->stage_id == 6) {

        ProjectStageLog::create([
            'project_id'   => $project->id,
            'old_stage_id' => 6,
            'new_stage_id' => 7,
            'remarks'      => 'Stage changed automatically after authority query raised.',
            'changed_by'   => auth()->id(),
        ]);

        $project->update([
            'stage_id' => 7,
        ]);
    }
    
    AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => $project->id,
    'action'      => 'query_raised',
    'entity_type' => 'project_query',
    'entity_id'   => $query->id,

    'old_value' => null,

    'new_value' => [
        'query_title' => $query->query_title,
        'status'      => $query->status,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    return back()->with(
        'success',
        'Query raised successfully and workflow updated.'
    );
}

public function saveQueryStaffRemarks(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Query Management', 'respond_query')) {
        return PermissionHelper::deny();
    }

    $request->validate([
        'staff_remarks' => 'required|string',
    ]);

    $query = ProjectQuery::findOrFail($id);
    $project = Project::findOrFail($query->project_id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return back()->with(
        'error',
        \App\Helpers\ProjectLockHelper::message($project)
    );
   }

    if (
        PermissionHelper::hasPermission('Projects', 'view_own') &&
        !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $staffIds = $project->assigned_staff_ids ?? [];

        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true) ?? [];
        }

        if (!in_array((string) auth()->id(), array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    $oldValue = [
        'staff_remarks' => $query->staff_remarks,
        'staff_remarks_by' => $query->staff_remarks_by,
        'staff_remarks_at' => $query->staff_remarks_at,
        'status' => $query->status,
    ];

    $query->update([
        'staff_remarks' => $request->staff_remarks,
        'staff_remarks_by' => auth()->id(),
        'staff_remarks_at' => now(),
        'status' => 'response_in_progress',
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'project_id' => $project->id,
        'action' => 'query_staff_remarks_added',
        'entity_type' => 'project_query',
        'entity_id' => $query->id,
        'old_value' => $oldValue,
        'new_value' => [
            'staff_remarks' => $query->staff_remarks,
            'status' => $query->status,
        ],
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    return back()->with(
        'success',
        'Internal remarks saved successfully. Final portal response can now be prepared.'
    );
}


public function submitQueryResponse(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Query Management', 'respond_query')) {
        return PermissionHelper::deny();
    }

    $request->validate([
        'response_text' => 'required|string',
        'response_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
    ]);

    $query = ProjectQuery::findOrFail($id);
    $project = Project::findOrFail($query->project_id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return back()->with(
        'error',
        \App\Helpers\ProjectLockHelper::message($project)
    );
  }

    if (
        PermissionHelper::hasPermission('Projects', 'view_own') &&
        !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $staffIds = $project->assigned_staff_ids ?? [];

        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true) ?? [];
        }

        if (!in_array((string) auth()->id(), array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    // Client must provide required clarification first
    if (!$query->client_response_text) {
        return back()->with(
            'error',
            'Client response is required before final portal submission.'
        );
    }

    // Staff must review client response before portal submission
    if (!$query->staff_remarks) {
        return back()->with(
            'error',
            'Please add internal staff remarks before final portal submission.'
        );
    }

    $oldValue = [
        'response_text' => $query->response_text,
        'response_attachment' => $query->response_attachment,
        'status' => $query->status,
        'responded_by' => $query->responded_by,
        'responded_at' => $query->responded_at,
    ];

    $attachment = $query->response_attachment;

    if ($request->hasFile('response_attachment')) {

        $file = $request->file('response_attachment');

        $fileName = time() . '_' . preg_replace(
            '/\s+/',
            '_',
            $file->getClientOriginalName()
        );

        $uploadPath = public_path('admin/uploads/query-responses');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        $file->move($uploadPath, $fileName);

        $attachment = 'admin/uploads/query-responses/' . $fileName;
    }

    $query->update([
        'response_text' => $request->response_text,
        'response_attachment' => $attachment,
        'status' => 'submitted',
        'responded_by' => auth()->id(),
        'responded_at' => now(),
    ]);

    AuditLog::create([
        'user_id' => Auth::id(),
        'project_id' => $project->id,
        'action' => 'final_query_response_submitted_to_portal',
        'entity_type' => 'project_query',
        'entity_id' => $query->id,
        'old_value' => $oldValue,
        'new_value' => [
            'response_text' => $query->response_text,
            'response_attachment' => $query->response_attachment,
            'status' => $query->status,
            'responded_by' => $query->responded_by,
            'responded_at' => $query->responded_at,
        ],
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    Notification::create([
        'user_id' => $project->client_id,
        'project_id' => $project->id,
        'type' => 'compliance_submitted',
        'title' => 'Compliance Submitted',
        'body' => 'Response to government query has been submitted for project: ' . $project->project_name,
        'is_read' => 0,
        'sent_via_sms' => 0,
        'sent_via_email' => 0,
    ]);

    app(\App\Services\SystemMessageService::class)->create(
    $project->id,
    'Your response to the authority query has been submitted successfully.'
    );

    if ($project->stage_id == 7) {

        ProjectStageLog::create([
            'project_id' => $project->id,
            'old_stage_id' => 7,
            'new_stage_id' => 8,
            'remarks' => 'Stage changed automatically after final query response was submitted to the portal.',
            'changed_by' => auth()->id(),
        ]);

        $project->update([
            'stage_id' => 8,
        ]);
    }

    return redirect()
        ->route('admin.projects.queries.view', ['id' => $query->id])
        ->with('success', 'Final response submitted to portal successfully.');
}


public function viewQuery($id)
{
    if (
    !PermissionHelper::hasPermission('Query Management', 'view_all') &&
    !PermissionHelper::hasPermission('Query Management', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    $query = ProjectQuery::findOrFail($id);
    
    if (
    PermissionHelper::hasPermission('Query Management', 'view_own') &&
    !PermissionHelper::hasPermission('Query Management', 'view_all')
    ) {
        $project = Project::findOrFail($query->project_id);
    
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    return view('admin.projects.queries.view', compact('query'));
}

public function generateForm(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Forms', 'generate_form')) {
        return PermissionHelper::deny();
    }

    $request->validate([
        'form_type' => 'required|in:form_1,form_1a',
        'notes' => 'nullable|string',
    ]);

    $project = Project::with([
        'company',
        'client'
    ])->findOrFail($id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return redirect()
        ->route('admin.projects.show', $project->id)
        ->with('error', \App\Helpers\ProjectLockHelper::message($project));
    }

    // View own permission check
    if (
        PermissionHelper::hasPermission('Projects', 'view_own') &&
        !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $user = auth()->user();

        $staffIds = $project->assigned_staff_ids ?? [];

        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }

        if (!is_array($staffIds)) {
            $staffIds = [];
        }

        if (
            $user->role_id != 4 &&
            !in_array((string) $user->id, array_map('strval', $staffIds))
        ) {
            return PermissionHelper::deny();
        }

        if ($user->role_id == 4 && $project->client_id != $user->id) {
            return PermissionHelper::deny();
        }
    }

     
    /*
    |--------------------------------------------------------------------------
    | Form Rule
    |--------------------------------------------------------------------------
    | Form 1  → all EC projects
    | Form 1A → only EC Infrastructure Development projects
    */
    if ($project->project_type !== 'EC') {
        return redirect()
            ->route('admin.projects.show', $project->id)
            ->with('error', 'Form 1 and Form 1A are only applicable for EC projects.');
    }
    
    if (
        $request->form_type === 'form_1a' &&
        $project->ec_project_classification !== 'infrastructure'
    ) {
        return redirect()
            ->route('admin.projects.show', $project->id)
            ->with('error', 'Form 1A is only applicable for EC Infrastructure Development projects.');
    }
 
    $lastVersion = FormData::where('project_id', $project->id)
        ->where('form_type', $request->form_type)
        ->max('version');

    $formData = [
        'project_name' => $project->project_name,
        'project_type' => $project->project_type,
        'ec_project_classification' => $project->ec_project_classification,
        'company_name' => $project->company->name ?? '',
        'company_address' => $project->company->address ?? '',
        'company_district' => $project->company->district ?? '',
        'company_state' => $project->company->state ?? '',
        'company_cin' => $project->company->cin ?? '',
        'company_gstin' => $project->company->gstin ?? '',
        'industry_type' => $project->company->industry_type ?? '',
        'contact_person' => $project->company->contact_person ?? '',
        'contact_mobile' => $project->company->contact_mobile ?? '',
        'contact_email' => $project->company->contact_email ?? '',
        'client_name' => $project->client->name ?? '',
        'client_email' => $project->client->email ?? '',
        'client_mobile' => $project->client->mobile ?? '',
        'application_id_parivesh' => $project->application_id_parivesh ?? '',
        'application_id_mppcb' => $project->application_id_mppcb ?? '',
        'notes' => $request->notes ?? '',

        // Used in Form 1
        'developer_scope' => [],

        // Used in Form 1A
        'architect_scope' => [],
    ];

   $form = FormData::create([
    'project_id' => $project->id,
    'form_type' => $request->form_type,
    'form_data' => json_encode($formData),
    'generated_by_user_id' => auth()->id(),
    'generated_at' => now(),
    'version' => ($lastVersion ?? 0) + 1,
    ]);

    $pdf = Pdf::loadView('admin.forms.pdf.form', [
        'form' => $form,
        'data' => $formData,
    ]);
    
    $folderPath = public_path('admin/uploads/generate-form');

    if (!File::exists($folderPath)) {
        File::makeDirectory($folderPath, 0755, true);
    }

    $fileName = 'project_' . $project->id . '_' .
        $form->form_type . '_v' . $form->version . '.pdf';

    $pdf->save($folderPath . '/' . $fileName);

    $form->update([
        'generated_file_url' => 'admin/uploads/generate-form/' . $fileName,
    ]);

    AuditLog::create([
        'user_id' => Auth::id(),
        'project_id' => $project->id,
        'action' => 'form_generated',
        'entity_type' => 'form_data',
        'entity_id' => $form->id,
        'old_value' => null,
        'new_value' => [
            'form_type' => $form->form_type,
            'version' => $form->version,
            'project_type' => $project->project_type,
            'ec_project_classification' => $project->ec_project_classification,
        ],
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    return redirect()
        ->route('admin.projects.show', $project->id)
        ->with(
            'success',
            strtoupper(str_replace('_', ' ', $form->form_type)) .
            ' generated successfully.'
        );
}

public function viewForm($id)
{
    if (
    !PermissionHelper::hasPermission('Forms', 'view_all') &&
    !PermissionHelper::hasPermission('Forms', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    $form = FormData::with('project')->findOrFail($id);
    
    if (
    PermissionHelper::hasPermission('Forms', 'view_own') &&
    !PermissionHelper::hasPermission('Forms', 'view_all')
    ) {
        $project = $form->project;
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    return view('admin.projects.forms.view', compact('form'));
}

public function editForm($id)
{
    if (!PermissionHelper::hasPermission('Forms', 'edit_form')) {
    return PermissionHelper::deny();
    }

    $form = FormData::with('project')->findOrFail($id);

    $project = $form->project;

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return redirect()
            ->route('admin.projects.show', $project->id)
            ->with('error', \App\Helpers\ProjectLockHelper::message($project));
    }
    
    if (
    PermissionHelper::hasPermission('Forms', 'view_own') &&
    !PermissionHelper::hasPermission('Forms', 'view_all')
    ) {
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    return view('admin.projects.forms.edit', compact('form'));
}

public function updateForm(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Forms', 'edit_form')) {
        return PermissionHelper::deny();
    }

    $request->validate([
        'form_type' => 'required|in:form_1,form_1a',
        'project_name' => 'nullable|string|max:255',
        'project_type' => 'nullable|in:CTE,CTO,EC',
        'company_name' => 'nullable|string|max:255',
        'company_address' => 'nullable|string',
        'client_name' => 'nullable|string|max:255',
        'application_id_parivesh' => 'nullable|string|max:255',
        'application_id_mppcb' => 'nullable|string|max:255',
        'notes' => 'nullable|string',
    ]);

    $form = FormData::findOrFail($id);

    $project = Project::findOrFail($form->project_id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return redirect()
        ->route('admin.projects.show', $project->id)
        ->with('error', \App\Helpers\ProjectLockHelper::message($project));
    }

    /*
    |--------------------------------------------------------------------------
    | Permission: View Own
    |--------------------------------------------------------------------------
    */
    if (
        PermissionHelper::hasPermission('Forms', 'view_own') &&
        !PermissionHelper::hasPermission('Forms', 'view_all')
    ) {
        $user = auth()->user();

        $staffIds = $project->assigned_staff_ids ?? [];

        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }

        if (!is_array($staffIds)) {
            $staffIds = [];
        }

        if ($user->role_id == 4 && $project->client_id != $user->id) {
            return PermissionHelper::deny();
        }

        if (
            $user->role_id != 4 &&
            !in_array((string) $user->id, array_map('strval', $staffIds))
        ) {
            return PermissionHelper::deny();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Form Type and EC Project Protection
    |--------------------------------------------------------------------------
    */
    if ($request->form_type !== $form->form_type) {
        return redirect()
            ->route('admin.projects.forms.edit', $form->id)
            ->with('error', 'Form type cannot be changed after generation.');
    }
    
    if ($project->project_type !== 'EC') {
        return redirect()
            ->route('admin.projects.forms.edit', $form->id)
            ->with('error', 'Form 1 and Form 1A are only applicable for EC projects.');
    }
    
    if (
    $form->form_type === 'form_1a' &&
    $project->ec_project_classification !== 'infrastructure'
    ) {
        return redirect()
            ->route('admin.projects.forms.edit', $form->id)
            ->with('error', 'Form 1A is only applicable for EC Infrastructure Development projects.');
    }
      

    $oldFormData = $form->form_data;
    $oldVersion = $form->version;

    $oldData = is_array($form->form_data)
        ? $form->form_data
        : json_decode($form->form_data, true);

    $oldData = $oldData ?? [];

    /*
    |--------------------------------------------------------------------------
    | Scope Data
    |--------------------------------------------------------------------------
    */
    $developerScope = $request->developer_scope ?? [];
    $architectScope = $request->architect_scope ?? [];

    /*
    |--------------------------------------------------------------------------
    | Developer Scope Files
    |--------------------------------------------------------------------------
    */
    if ($request->hasFile('developer_scope_file')) {
        foreach ($request->file('developer_scope_file') as $index => $file) {
            if ($file) {
                $fileName = time() . '_developer_' . $index . '_' .
                    preg_replace('/\s+/', '_', $file->getClientOriginalName());

                $uploadPath = public_path('admin/uploads/forms');

                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0775, true);
                }

                $file->move($uploadPath, $fileName);

                $developerScope[$index]['file'] =
                    'admin/uploads/forms/' . $fileName;
            }
        }
    }

    foreach ($developerScope as $index => $item) {
        if (empty($developerScope[$index]['file'])) {
            $developerScope[$index]['file'] =
                $item['old_file']
                ?? $oldData['developer_scope'][$index]['file']
                ?? null;
        }

        unset($developerScope[$index]['old_file']);
    }

    /*
    |--------------------------------------------------------------------------
    | Architect Scope Files
    |--------------------------------------------------------------------------
    */
    if ($request->hasFile('architect_scope_file')) {
        foreach ($request->file('architect_scope_file') as $index => $file) {
            if ($file) {
                $fileName = time() . '_architect_' . $index . '_' .
                    preg_replace('/\s+/', '_', $file->getClientOriginalName());

                $uploadPath = public_path('admin/uploads/forms');

                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0775, true);
                }

                $file->move($uploadPath, $fileName);

                $architectScope[$index]['file'] =
                    'admin/uploads/forms/' . $fileName;
            }
        }
    }

    foreach ($architectScope as $index => $item) {
        if (empty($architectScope[$index]['file'])) {
            $architectScope[$index]['file'] =
                $item['old_file']
                ?? $oldData['architect_scope'][$index]['file']
                ?? null;
        }

        unset($architectScope[$index]['old_file']);
    }

    /*
    |--------------------------------------------------------------------------
    | Final Form Data
    |--------------------------------------------------------------------------
    */
    $formData = [
        'project_name' => $request->project_name
            ?? ($oldData['project_name'] ?? ''),

        'project_type' => $project->project_type,
        'ec_project_classification' => $project->ec_project_classification,
        'company_name' => $request->company_name
            ?? ($oldData['company_name'] ?? ''),

        'company_address' => $request->company_address
            ?? ($oldData['company_address'] ?? ''),

        'company_district' => $oldData['company_district'] ?? '',
        'company_state' => $oldData['company_state'] ?? '',
        'company_cin' => $oldData['company_cin'] ?? '',
        'company_gstin' => $oldData['company_gstin'] ?? '',
        'industry_type' => $oldData['industry_type'] ?? '',
        'contact_person' => $oldData['contact_person'] ?? '',
        'contact_mobile' => $oldData['contact_mobile'] ?? '',
        'contact_email' => $oldData['contact_email'] ?? '',

        'client_name' => $request->client_name
            ?? ($oldData['client_name'] ?? ''),

        'client_email' => $oldData['client_email'] ?? '',
        'client_mobile' => $oldData['client_mobile'] ?? '',

        'application_id_parivesh' => $request->application_id_parivesh
            ?? ($oldData['application_id_parivesh'] ?? ''),

        'application_id_mppcb' => $request->application_id_mppcb
            ?? ($oldData['application_id_mppcb'] ?? ''),

        'notes' => $request->notes
            ?? ($oldData['notes'] ?? ''),

        'developer_scope' => $developerScope,
        'architect_scope' => $architectScope,
    ];

    $form->update([
        'form_type' => $form->form_type,
        'form_data' => json_encode($formData),
        'version' => $oldVersion + 1,
    ]);

    AuditLog::create([
        'user_id' => Auth::id(),
        'project_id' => $form->project_id,
        'action' => 'form_updated',
        'entity_type' => 'form_data',
        'entity_id' => $form->id,

        'old_value' => [
            'form_type' => $form->form_type,
            'form_data' => $oldFormData,
            'version' => $oldVersion,
        ],

        'new_value' => [
            'form_type' => $form->form_type,
            'form_data' => $formData,
            'version' => $oldVersion + 1,
        ],

        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    return redirect()
        ->route('admin.projects.forms.view', $form->id)
        ->with('success', 'Form updated successfully.');
}

public function generateFormPdf($id)
{
    if (!PermissionHelper::hasPermission('Forms', 'download_form')) {
    return PermissionHelper::deny();
    }

    $form = FormData::with('project')->findOrFail($id);
    
    if (
    PermissionHelper::hasPermission('Forms', 'view_own') &&
    !PermissionHelper::hasPermission('Forms', 'view_all')
    ) {
        $project = $form->project;
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    $data = is_array($form->form_data)
        ? $form->form_data
        : json_decode($form->form_data, true);

    $data = $data ?? [];

    return view('admin.projects.forms.print', compact('form', 'data'));
}

    public function edit($id)
    {
        if (!PermissionHelper::hasPermission('Projects', 'edit')) {
            return PermissionHelper::deny();
        }

        $project = Project::findOrFail($id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return redirect()
        ->route('admin.projects.show', $project->id)
        ->with('error', \App\Helpers\ProjectLockHelper::message($project));
    }
        
        if (
    PermissionHelper::hasPermission('Projects', 'view_own') &&
    !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

        $companies = Company::where('client_user_id', $project->client_id)
        ->latest()
        ->get();

        $clients = User::where('role_id', Role::where('slug', 'client')->value('id'))
            ->latest()->get();

        $staffs = User::whereHas('role', function ($q) {
            $q->whereNotIn('slug', ['super-admin', 'client']);
        })
        ->where('is_active', 1)
        ->latest()
        ->get();

        $stages = Stage::all();

        $categories = ProjectCategory::where('status', 1)
            ->get()
            ->groupBy('project_type')
            ->map(
                fn($types) =>
                $types->groupBy('category_name')->map(fn($items) => $items->values())
            );

        $selectedDocs = \DB::table('documents as d')
    ->join('project_categories as pc', 'd.document_name', '=', 'pc.document_name')
    ->where('d.project_id', $project->id)
    ->whereNull('d.deleted_at')
    ->pluck('pc.id')
    ->toArray();

        return view('admin.projects.edit', compact(
            'project',
            'companies',
            'clients',
            'staffs',
            'stages',
            'categories',
            'selectedDocs'
        ));
    }

    public function update(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Projects', 'edit')) {
        return PermissionHelper::deny();
    }

    $project = Project::findOrFail($id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return redirect()
        ->route('admin.projects.show', $project->id)
        ->with('error', \App\Helpers\ProjectLockHelper::message($project));
    }
    
    if (
    PermissionHelper::hasPermission('Projects', 'view_own') &&
    !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    // OLD VALUES
    $oldValue = [
        'company_id' => $project->company_id,
        'client_id' => $project->client_id,
        'project_type' => $project->project_type,
        'ec_project_classification' => $project->ec_project_classification,
        'project_name' => $project->project_name,
        // 'stage_id' => $project->stage_id,
        'expected_completion_date' => $project->expected_completion_date,
        'assigned_staff_ids' => $project->assigned_staff_ids,
        'notes' => $project->notes,
    ];

    $request->validate([
        'company_id' => 'required|exists:companies,id',
        'project_type' => 'required|in:CTE,CTO,EC',
        'ec_project_classification' => 'nullable|required_if:project_type,EC|in:infrastructure,other',
        'project_name' => 'required|string|max:255',
        // 'stage_id' => 'required',
        'documents' => 'nullable|array',
    ]);

    $project->update([
        'company_id' => $request->company_id,
        'client_id' => $request->client_id,
        'project_type' => $request->project_type,
        'ec_project_classification' => $request->project_type === 'EC'
        ? $request->ec_project_classification
        : null,
        'project_name' => $request->project_name,
        // 'stage_id' => $request->stage_id,
        'expected_completion_date' => $request->expected_completion_date,
        'assigned_staff_ids' => $request->assigned_staff_ids,
        'notes' => $request->notes,
    ]);

    // NEW VALUES
    $newValue = [
        'company_id' => $project->company_id,
        'client_id' => $project->client_id,
        'project_type' => $project->project_type,
        'ec_project_classification' => $project->ec_project_classification,
        'project_name' => $project->project_name,
        // 'stage_id' => $project->stage_id,
        'expected_completion_date' => $project->expected_completion_date,
        'assigned_staff_ids' => $project->assigned_staff_ids,
        'notes' => $project->notes,
    ];

    // ✅ FIXED DOCUMENT SYNC (wrong delete removed)
    if ($request->filled('documents')) {

        Document::where('project_id', $project->id)->delete();

        $categories = ProjectCategory::whereIn('id', $request->documents)->get();

        foreach ($categories as $cat) {

            Document::create([
                'project_id' => $project->id,
                'category' => $cat->category_name,
                'document_name' => $cat->document_name,
                'is_mandatory' => 1,
                'status' => 'not_uploaded',
                'version' => 1,
            ]);
        }
    }

    AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $project->id,
        'action'      => 'project_updated',
        'entity_type' => 'project',
        'entity_id'   => $project->id,
        'old_value'   => $oldValue,
        'new_value'   => $newValue,
        'ip_address'  => request()->ip(),
        'user_agent'  => request()->userAgent(),
    ]);

    return redirect()->route('admin.projects.index')
        ->with('success', 'Project updated successfully');
}

    public function destroy($id)
    {
        if (!PermissionHelper::hasPermission('Projects', 'delete')) {
            return PermissionHelper::deny();
        }

        $project = Project::findOrFail($id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return back()->with(
            'error',
            \App\Helpers\ProjectLockHelper::message($project)
        );
    }
        
        if (
     PermissionHelper::hasPermission('Projects', 'view_own') &&
    !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

       AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $project->id,
        'action'      => 'project_deleted',
        'entity_type' => 'project',
        'entity_id'   => $project->id,
    
        'old_value' => [
            'project_name' => $project->project_name,
            'project_type' => $project->project_type,
            'client_id'    => $project->client_id,
            'stage_id'     => $project->stage_id,
            'status'       => $project->status,
        ],
    
        'new_value' => null,
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        $project->delete();

        return redirect()->back()
            ->with('success', 'Project deleted successfully');
    }

    public function updateStatus(Request $request, $id)
    {
        if (!PermissionHelper::hasPermission('Projects', 'edit')) {
            return PermissionHelper::deny();
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,hold,overdue,completed,cancelled'
        ]);

        $project = Project::findOrFail($id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return back()->with(
            'error',
            \App\Helpers\ProjectLockHelper::message($project)
        );
    }
        
        if (
     PermissionHelper::hasPermission('Projects', 'view_own') &&
    !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

        $oldStatus = $project->status;

        $project->update([
            'status' => $request->status
        ]);

      AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $project->id,
        'action'      => 'project_status_changed',
        'entity_type' => 'project',
        'entity_id'   => $project->id,
    
        'old_value' => [
            'status' => $oldStatus,
        ],
    
        'new_value' => [
            'status' => $request->status,
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return back()->with('success', 'Status updated');
    }

    public function canChangeStage($project, $newStage)
    {
        $current = $project->stage_id;

        if ($newStage < $current) {
            return false;
        }

        // Stage 2 → 3 rule
        if ($newStage == 3) {
            $total = $project->documents()->where('is_mandatory', 1)->count();

            $uploaded = $project->documents()
                ->where('is_mandatory', 1)
                ->whereIn('status', ['uploaded', 'verified'])
                ->count();

            if ($total == 0) return false;

            $percent = ($uploaded / $total) * 100;

            if ($percent < 80) return false;
        }

        return true;
    }

    
        public function projectMessage($id)
    {
        if (
        !PermissionHelper::hasPermission('Projects', 'view_all') &&
        !PermissionHelper::hasPermission('Projects', 'view_own')
        ) {
            return PermissionHelper::deny();
        }
    
        $project = Project::findOrFail($id);
    
        return view('admin.projects.message', compact('project'));
    }
    
        public function sendMessage(Request $request, $id)
    {
        if (
        !PermissionHelper::hasPermission('Projects', 'view_all') &&
        !PermissionHelper::hasPermission('Projects', 'view_own')
        ) {
            return PermissionHelper::deny();
        }
    
        $request->validate([
            'message' => 'required|string'
        ]);
        
        $project = Project::findOrFail($id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return back()->with(
            'error',
            \App\Helpers\ProjectLockHelper::message($project)
        );
    }
        
        if (
            PermissionHelper::hasPermission('Projects', 'view_own') &&
            !PermissionHelper::hasPermission('Projects', 'view_all')
        ) {
            $user = auth()->user();
        
            $staffIds = $project->assigned_staff_ids ?? [];
        
            if (is_string($staffIds)) {
                $staffIds = json_decode($staffIds, true);
            }
        
            if ($user->role_id == 4 && $project->client_id != $user->id) {
                return PermissionHelper::deny();
            }
        
            if (
                $user->role_id != 4 &&
                !in_array((string) $user->id, array_map('strval', $staffIds))
            ) {
                return PermissionHelper::deny();
            }
        }
    
        $messageId = \DB::table('project_messages')->insertGetId([
            'project_id' => $id,
            'message' => $request->message,
            'sent_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        AuditLog::create([
            'user_id'     => Auth::id(),
            'project_id'  => $id,
            'action'      => 'message_sent',
            'entity_type' => 'project_message',
            'entity_id'   => $messageId,
        
            'old_value' => null,
        
            'new_value' => [
                'message' => $request->message,
            ],
        
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
        
    
        return back()->with('success', 'Message sent successfully');
    }
    
public function reassignStaff(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Projects', 'assign_project')) {
    return PermissionHelper::deny();
    }

    $request->validate([
        'staff_ids' => 'required|array',
        'staff_ids.*' => 'exists:users,id',
    ]);

    $project = Project::findOrFail($id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return back()->with(
        'error',
        \App\Helpers\ProjectLockHelper::message($project)
    );
   }
    
    if (
    PermissionHelper::hasPermission('Projects', 'view_own') &&
    !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    $oldStaffIds = $project->assigned_staff_ids;

    $project->assigned_staff_ids = $request->staff_ids;
    $project->save();

    AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $project->id,
        'action'      => 'project_staff_reassigned',
        'entity_type' => 'project',
        'entity_id'   => $project->id,

        'old_value' => [
            'assigned_staff_ids' => $oldStaffIds,
        ],

        'new_value' => [
            'assigned_staff_ids' => $request->staff_ids,
        ],

        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    return redirect()
        ->route('admin.projects.index')
        ->with('success', 'Staff reassigned successfully');
}

public function saveStageUpdate(Request $request)
{
    if (!PermissionHelper::hasPermission('Projects', 'change_stage')) {
    return PermissionHelper::deny();
    }

    $request->validate([
        'project_id' => 'required|exists:projects,id',
        'stage_id'   => 'required|exists:stages,id',
        'remarks'    => 'nullable|string|max:1000',
        'portal_reference_id' => 'nullable|string|max:255',
        'submission_portal' => 'nullable|string|max:255',
        'application_id_parivesh' => 'nullable|string|max:255',
        'application_id_mppcb' => 'nullable|string|max:255',
        'mppcb_pcb_id' => 'nullable|string|max:100',
        'submitted_at' => 'nullable|date',
        'submission_receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',

        'portal_status' => 'nullable|string|max:255',
        'portal_remarks' => 'nullable|string',

        'final_decision' => 'nullable|in:approved,rejected',
        'decision_date' => 'nullable|date',
        'decision_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        'decision_remarks' => 'nullable|string',
    ]);

    $project = Project::with(['documents'])->findOrFail($request->project_id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return back()->with(
        'error',
        \App\Helpers\ProjectLockHelper::message($project)
    );
    }
    
    if (
    PermissionHelper::hasPermission('Projects', 'view_own') &&
    !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $user = auth()->user();
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) $user->id, array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    $oldStageId = (int) $project->stage_id;
    $newStageId = (int) $request->stage_id;

    if ($oldStageId == $newStageId) {
        return back()->with('error', 'Project is already on this stage.');
    }

    if ($newStageId < $oldStageId) {
        return back()->with('error', 'Backward stage movement is not allowed.');
    }

    if ($newStageId != $oldStageId + 1 && $newStageId != 9) {
        return back()->with('error', 'Stage skipping is not allowed.');
    }

    // Stage 3 rule: 80% mandatory documents uploaded
    if ($newStageId == 3) {

        $totalMandatory = $project->documents()
            ->where('is_mandatory', 1)
            ->count();

        $uploadedMandatory = $project->documents()
            ->where('is_mandatory', 1)
            ->whereIn('status', ['uploaded', 'verified'])
            ->count();

        if ($totalMandatory == 0) {
            return back()->with('error', 'Mandatory document checklist is not generated.');
        }

        $uploadedPercent = ($uploadedMandatory / $totalMandatory) * 100;

        if ($uploadedPercent < 80) {
            return back()->with('error', 'At least 80% mandatory documents must be uploaded before Verification stage.');
        }
    }

    // Stage 5 rule: all mandatory documents verified + form generated + review completed
    if ($newStageId == 5) {

        $pendingDocs = $project->documents()
            ->where('is_mandatory', 1)
            ->where('status', '!=', 'verified')
            ->count();

        if ($pendingDocs > 0) {
            return back()->with('error', 'All mandatory documents must be verified before portal submission.');
        }

    if ($project->project_type === 'EC') {

        $formGenerated = FormData::where('project_id', $project->id)->exists();

        if (!$formGenerated) {
            return back()->with(
                'error',
                'Form 1 / Form 1A must be generated before portal submission.'
            );
        }

        $reviewCompleted = Task::where('project_id', $project->id)
            ->where('task_type', 'final_review')
            ->where('status', 'completed')
            ->exists();

        if (!$reviewCompleted) {
            return back()->with(
                'error',
                'Final review must be completed before portal submission.'
            );
        }
    }
    ////////////////////
    
    // // CTE / CTO: MPPCB required fields and numeric validation
    // if (in_array($project->project_type, ['CTE', 'CTO'])) {

    //     if (!$request->filled('application_id_mppcb')) {
    //         return back()->with(
    //             'error',
    //             'MPPCB XGN Application ID is required for CTE/CTO project submission.'
    //         );
    //     }

    //     if (!$request->filled('mppcb_pcb_id')) {
    //         return back()->with(
    //             'error',
    //             'MPPCB PCB ID is required for CTE/CTO project submission.'
    //         );
    //     }

    //     if (!preg_match('/^\d+$/', (string) $request->application_id_mppcb)) {
    //         return back()->with(
    //             'error',
    //             'MPPCB XGN Application ID must contain numbers only.'
    //         );
    //     }

    //     if (!preg_match('/^\d+$/', (string) $request->mppcb_pcb_id)) {
    //         return back()->with(
    //             'error',
    //             'MPPCB PCB ID must contain numbers only.'
    //         );
    //     }
    // }

    // // EC required field
    // if (
    //     $project->project_type === 'EC' &&
    //     !$request->filled('application_id_parivesh')
    // ) {
    //     return back()->with(
    //         'error',
    //         'PARIVESH / MPSEIAA Application ID is required for EC project submission.'
    //     );
    // }
    
    // MPPCB XGN required fields
if ($request->submission_portal === 'MPPCB XGN') {

    if (!$request->filled('application_id_mppcb')) {
        return back()->with(
            'error',
            'MPPCB XGN Application ID is required.'
        );
    }

    if (!$request->filled('mppcb_pcb_id')) {
        return back()->with(
            'error',
            'MPPCB PCB ID is required.'
        );
    }

    if (!preg_match('/^\d+$/', (string) $request->application_id_mppcb)) {
        return back()->with(
            'error',
            'MPPCB XGN Application ID must contain numbers only.'
        );
    }

    if (!preg_match('/^\d+$/', (string) $request->mppcb_pcb_id)) {
        return back()->with(
            'error',
            'MPPCB PCB ID must contain numbers only.'
        );
    }
}

// PARIVESH / MPSEIAA required field
if (
    in_array(
        $request->submission_portal,
        ['PARIVESH', 'MPSEIAA'],
        true
    ) &&
    !$request->filled('application_id_parivesh')
) {
    return back()->with(
        'error',
        'PARIVESH / MPSEIAA Application ID is required.'
    );
}

    // Common Stage 5 fields
    if (!$request->filled('submission_portal')) {
        return back()->with(
            'error',
            'Portal name is required for Submitted to Portal stage.'
        );
    }
    
    $manualPortals = [
    'Punjab PCB',
    'Rajasthan PCB',
    'Gujarat PCB',
    'Maharashtra PCB',
    'CPCB',
    'Other State PCB',
];

if (
    in_array($request->submission_portal, $manualPortals, true) &&
    !$request->filled('portal_reference_id')
) {
    return back()->with(
        'error',
        'Portal Application / Reference ID is required.'
    );
}

    if (!$request->filled('submitted_at')) {
        return back()->with(
            'error',
            'Submitted date is required for Submitted to Portal stage.'
        );
    }

    ///////////////////

    }

    // Stage 6 rule: portal status required
    if ($newStageId == 6) {
        if (!$request->filled('portal_status')) {
            return back()->with('error', 'Portal status is required for Under Review stage.');
        }
    }

    // Stage 7 rule: only after Under Review
    if ($newStageId == 7 && $oldStageId != 6) {
        return back()->with('error', 'Query Raised stage can only come after Under Review.');
    }

    // Stage 8 rule: query response required
    if ($newStageId == 8) {

        $respondedQuery = ProjectQuery::where('project_id', $project->id)
            ->where('status', 'submitted')
            ->exists();

        if (!$respondedQuery) {
            return back()->with('error', 'Query response must be submitted before Compliance Submitted stage.');
        }
    }

    // Stage 9 rule: final decision required
    if ($newStageId == 9) {
        if (!$request->filled('final_decision') || !$request->filled('decision_date')) {
            return back()->with('error', 'Final decision and decision date are required.');
        }
    }

    $updateData = [
        'stage_id' => $newStageId,
    ];

    // Stage 5 data
    if ($newStageId == 5) {

        $updateData['submission_portal'] = $request->submission_portal;
        $updateData['submitted_at'] = $request->submitted_at;
        $updateData['submitted_by'] = auth()->id();
        
       if (in_array($request->submission_portal, $manualPortals, true)) {

        $updateData['portal_reference_id'] = $request->portal_reference_id;
    
        $updateData['application_id_parivesh'] = null;
        $updateData['application_id_mppcb'] = null;
        $updateData['mppcb_pcb_id'] = null;
    
    } elseif ($request->submission_portal === 'MPPCB XGN') {
    
        $updateData['application_id_mppcb'] = $request->application_id_mppcb;
        $updateData['mppcb_pcb_id'] = $request->mppcb_pcb_id;
    
        $updateData['application_id_parivesh'] = null;
        $updateData['portal_reference_id'] = null;
    
    } else {
    
        $updateData['application_id_parivesh'] = $request->application_id_parivesh;
    
        $updateData['application_id_mppcb'] = null;
        $updateData['mppcb_pcb_id'] = null;
        $updateData['portal_reference_id'] = null;
    }

        if ($request->hasFile('submission_receipt')) {

            $file = $request->file('submission_receipt');
            $fileName = time() . '_submission_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

            $uploadPath = public_path('admin/uploads/submissions');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $file->move($uploadPath, $fileName);

            $updateData['submission_receipt'] = 'admin/uploads/submissions/' . $fileName;
        }
    }

    // Stage 6 data
    if ($newStageId == 6) {

        $updateData['portal_status'] = $request->portal_status;
        $updateData['portal_status_updated_at'] = now();
        $updateData['portal_remarks'] = $request->portal_remarks;
    }

    // Stage 9 data
    if ($newStageId == 9) {

        $updateData['final_decision'] = $request->final_decision;
        $updateData['decision_date'] = $request->decision_date;
        $updateData['decision_remarks'] = $request->decision_remarks;

        if ($request->hasFile('decision_file')) {

            $file = $request->file('decision_file');
            $fileName = time() . '_decision_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

            $uploadPath = public_path('admin/uploads/decisions');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $file->move($uploadPath, $fileName);

            $updateData['decision_file'] = 'admin/uploads/decisions/' . $fileName;
        }

        $updateData['status'] = $request->final_decision === 'approved'
            ? 'completed'
            : 'rejected';

        $updateData['closed_at'] = now();
        $updateData['closed_by'] = auth()->id();
    }

    ProjectStageLog::create([
        'project_id'   => $project->id,
        'old_stage_id' => $oldStageId,
        'new_stage_id' => $newStageId,
        'remarks'      => $request->remarks,
        'changed_by'   => auth()->id(),
    ]);

    $project->update($updateData);
    
    AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => $project->id,
    'action'      => 'project_stage_changed',
    'entity_type' => 'project',
    'entity_id'   => $project->id,

    'old_value' => [
        'stage_id' => $oldStageId,
    ],

    'new_value' => $updateData,

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);
    
    if ($newStageId == 9) {

    Notification::create([
        'user_id' => $project->client_id,
        'project_id' => $project->id,
        'type' => 'final_decision',
        'title' => $request->final_decision == 'approved'
            ? 'Project Approved'
            : 'Project Rejected',

        'body' => $request->final_decision == 'approved'
            ? 'Your project has been approved by the authority.'
            : 'Your project has been rejected by the authority.',

        'is_read' => 0,
        'sent_via_sms' => 0,
        'sent_via_email' => 0,
    ]);

    app(\App\Services\SystemMessageService::class)->create(
    $project->id,
    $request->final_decision == 'approved'
        ? 'Your project has been approved by the authority.'
        : 'Your project has been rejected by the authority. Please contact the assigned staff for next steps.'
    );
}

if (
    $newStageId == 9 &&
    $request->final_decision == 'approved'
) {

    $exists = ProjectCompletionReport::where(
        'project_id',
        $project->id
    )->exists();

    if (!$exists) {

        ProjectCompletionReport::create([
            'project_id' => $project->id,
            'generated_by' => auth()->id(),
            'report_no' => 'CR-' . date('Y') . '-' . $project->id,
            'remarks' => 'Project completed successfully.',
        ]);
    }
}
    
    if ($newStageId == 5) {

    $applicationId = in_array(
    $request->submission_portal,
    $manualPortals,
    true
    )
        ? $project->portal_reference_id
        : (
            $project->project_type == 'EC'
                ? $project->application_id_parivesh
                : $project->application_id_mppcb
        );

    Notification::create([
        'user_id' => $project->client_id,
        'project_id' => $project->id,
        'type' => 'application_submitted',
        'title' => 'Application Submitted',
        'body' => 'Your application has been submitted on ' .
                    $request->submission_portal .
                    '. Application ID: ' . $applicationId,
        'is_read' => 0,
        'sent_via_sms' => 0,
        'sent_via_email' => 0,
    ]);

    app(\App\Services\SystemMessageService::class)->create(
    $project->id,
    'Your application has been submitted on ' .
    $request->submission_portal .
    '. Application ID: ' . $applicationId
   );
}

    return back()->with('success', 'Project stage updated successfully.');
}

public function reopenProject(Request $request, Project $project)
{
    if (!PermissionHelper::hasPermission('Projects', 'reopen_project')) {
        return PermissionHelper::deny();
    }

    $request->validate([
        'reopen_reason' => 'required|string|max:1000',
        'reopened_stage_id' => 'required|integer|exists:stages,id|between:1,8',
    ]);

    if (
        PermissionHelper::hasPermission('Projects', 'view_own') &&
        !PermissionHelper::hasPermission('Projects', 'view_all')
    ) {
        $staffIds = $project->assigned_staff_ids ?? [];

        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true) ?? [];
        }

        if (!in_array((string) auth()->id(), array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

    if (
        $project->stage_id != 9 ||
        $project->status !== 'rejected' ||
        $project->final_decision !== 'rejected'
    ) {
        return back()->with('error', 'Only rejected projects can be reopened.');
    }

    $oldStageId = $project->stage_id;

    $project->update([
        'stage_id' => $request->reopened_stage_id,
        'status' => 'in_progress',

        'reopened_at' => now(),
        'reopened_by' => auth()->id(),
        'reopen_reason' => $request->reopen_reason,
        'reopened_stage_id' => $request->reopened_stage_id,

        // Final decision record remains saved for history
    ]);

    ProjectStageLog::create([
        'project_id' => $project->id,
        'old_stage_id' => $oldStageId,
        'new_stage_id' => $request->reopened_stage_id,
        'remarks' => 'Project reopened. Reason: ' . $request->reopen_reason,
        'changed_by' => auth()->id(),
    ]);

    AuditLog::create([
        'user_id' => auth()->id(),
        'project_id' => $project->id,
        'action' => 'project_reopened',
        'entity_type' => 'project',
        'entity_id' => $project->id,
        'old_value' => [
            'stage_id' => $oldStageId,
            'status' => 'rejected',
        ],
        'new_value' => [
            'stage_id' => $request->reopened_stage_id,
            'status' => 'in_progress',
            'reopen_reason' => $request->reopen_reason,
        ],
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    return back()->with('success', 'Project reopened successfully.');
}

public function changeStatus(Request $request, $id)
{
    if (
        !\App\Helpers\PermissionHelper::hasPermission('Projects', 'change_status')
    ) {
        abort(403);
    }

    $request->validate([
        'status' => 'required|in:pending,in_progress,completed,hold,cancelled'
    ]);

    $project = Project::findOrFail($id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return back()->with(
        'error',
        \App\Helpers\ProjectLockHelper::message($project)
    );
   }

    $project->status = $request->status;
    $project->save();

    return redirect()->back()->with(
        'success',
        'Project status updated successfully.'
    );
}

public function updateManualPortalStatus(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Projects', 'edit')) {
        return PermissionHelper::deny();
    }

    $request->validate([
        'portal_status' => 'required|string|max:255',
        'portal_remarks' => 'nullable|string|max:2000',
    ]);

    $project = Project::findOrFail($id);

    $manualPortals = [
        'Punjab PCB',
        'Rajasthan PCB',
        'Gujarat PCB',
        'Maharashtra PCB',
        'CPCB',
        'Other State PCB',
    ];

    if (!in_array($project->submission_portal, $manualPortals, true)) {
        return back()->with(
            'error',
            'Manual status update is only available for Other State portals.'
        );
    }

    if (!in_array((int) $project->stage_id, [5, 6, 7, 8], true)) {
        return back()->with(
            'error',
            'Portal status can only be updated from Stage 5 to Stage 8.'
        );
    }

    $oldStatus = $project->portal_status;

    $project->update([
        'portal_status' => $request->portal_status,
        'portal_remarks' => $request->portal_remarks,
        'portal_status_updated_at' => now(),
    ]);
    
    $statusChanged = $oldStatus !== $project->portal_status;

    if ($statusChanged && $project->client_id) {
        Notification::create([
            'user_id' => $project->client_id,
            'project_id' => $project->id,
            'type' => 'status_update',
            'title' => 'Portal Status Updated',
            'body' => 'Portal status for project "' .
                $project->project_name .
                '" changed from "' .
                ($oldStatus ?: 'Not Available') .
                '" to "' .
                $project->portal_status .
                '".',
            'is_read' => 0,
            'sent_via_sms' => 0,
            'sent_via_email' => 0,
        ]);
    }
    
    if ($statusChanged) {

    $staffIds = $project->assigned_staff_ids ?? [];

    if (is_string($staffIds)) {
        $staffIds = json_decode($staffIds, true) ?? [];
    }
    
    if (!is_array($staffIds)) {
    $staffIds = [];
    }

    foreach ($staffIds as $staffId) {

        if ((int) $staffId === (int) auth()->id()) {
            continue;
        }

        Notification::create([
            'user_id' => $staffId,
            'project_id' => $project->id,
            'type' => 'status_update',
            'title' => 'Portal Status Updated',
            'body' => 'Portal status for project "' .
                $project->project_name .
                '" changed to "' .
                $project->portal_status .
                '".',
            'is_read' => 0,
            'sent_via_sms' => 0,
            'sent_via_email' => 0,
        ]);
    }
}
    
    if ($statusChanged) {
    app(\App\Services\SystemMessageService::class)->create(
        $project->id,
        'Portal status updated from "' .
        ($oldStatus ?: 'Not Available') .
        '" to "' .
        $project->portal_status .
        '".'
    );
}

    AuditLog::create([
        'user_id' => auth()->id(),
        'project_id' => $project->id,
        'action' => 'manual_portal_status_updated',
        'entity_type' => 'project',
        'entity_id' => $project->id,
        'old_value' => [
            'portal_status' => $oldStatus,
        ],
        'new_value' => [
            'portal_status' => $project->portal_status,
            'portal_remarks' => $project->portal_remarks,
            'submission_portal' => $project->submission_portal,
        ],
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    return back()->with(
        'success',
        'Manual portal status updated successfully.'
    );
}

public function syncPortalStatus($id)
{
    if (!PermissionHelper::hasPermission('Projects', 'edit')) {
        return PermissionHelper::deny();
    }

    $project = Project::findOrFail($id);

    if (
        !in_array((int) $project->stage_id, [5, 6, 7, 8], true)
    ) {
        return back()->with(
            'error',
            'Portal status sync is available only from Stage 5 to Stage 8.'
        );
    }

    if (
        in_array($project->status, [
            'completed',
            'rejected',
            'cancelled',
        ], true)
    ) {
        return back()->with(
            'error',
            'Closed or cancelled projects cannot be synced.'
        );
    }

    $validation = app(
        \App\Services\PortalStatusService::class
    )->validateProjectForSync($project);

    if (!$validation['status']) {
        return back()->with(
            'error',
            $validation['message']
        );
    }

    $config = config('services.github_portal_sync');

    if (
        empty($config['token']) ||
        empty($config['owner']) ||
        empty($config['repo']) ||
        empty($config['workflow']) ||
        empty($config['branch'])
    ) {
        return back()->with(
            'error',
            'GitHub portal sync configuration is incomplete.'
        );
    }

    try {
        $url = sprintf(
            'https://api.github.com/repos/%s/%s/actions/workflows/%s/dispatches',
            $config['owner'],
            $config['repo'],
            $config['workflow']
        );

        $response = \Illuminate\Support\Facades\Http::withToken(
            $config['token']
        )
        ->acceptJson()
        ->withHeaders([
            'X-GitHub-Api-Version' => '2022-11-28',
        ])
        ->post($url, [
            'ref' => $config['branch'],
            'inputs' => [
                'project_id' => (string) $project->id,
            ],
        ]);

        if (!$response->successful()) {
            \Log::error('GitHub portal sync trigger failed', [
                'project_id' => $project->id,
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return back()->with(
                'error',
                'Unable to start portal status sync. Please try again.'
            );
        }

        return back()->with(
            'success',
            'Portal status check started. Refresh this page after a few minutes.'
        );

    } catch (\Throwable $exception) {
        \Log::error('GitHub portal sync trigger exception', [
            'project_id' => $project->id,
            'error' => $exception->getMessage(),
        ]);

        return back()->with(
            'error',
            'Portal status sync could not be started: ' .
            $exception->getMessage()
        );
    }
}
    
}
