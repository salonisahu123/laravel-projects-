<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SystemMessageService;
use App\Helpers\PermissionHelper;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Project;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;
use ZipArchive;
use File;


class DocumentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. DOCUMENT LIST (S-05 STYLE)
    |--------------------------------------------------------------------------
    */
    public function index(Request $request, $projectId = null)
{
    if (
        !PermissionHelper::hasPermission('Document Management', 'view_all') &&
        !PermissionHelper::hasPermission('Document Management', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    $project = null;

    if ($projectId) {
        $project = Project::with(['company', 'stageRelation'])
            ->findOrFail($projectId);
    }
    
    if (
    $project &&
    PermissionHelper::hasPermission('Document Management', 'view_own') &&
    !PermissionHelper::hasPermission('Document Management', 'view_all')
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

    $query = Document::with(['project.company', 'uploadedBy', 'verifiedBy'])
        ->whereNull('deleted_at');
        
    if (
    PermissionHelper::hasPermission('Document Management', 'view_own') &&
    !PermissionHelper::hasPermission('Document Management', 'view_all')
    ) {
        $user = auth()->user();
    
        if ($user->role_id == 4) {
            $query->whereHas('project', function ($q) use ($user) {
                $q->where('client_id', $user->id);
            });
        } else {
            $query->whereHas('project', function ($q) use ($user) {
                $q->whereNotNull('assigned_staff_ids')
                  ->whereJsonContains('assigned_staff_ids', (string) $user->id);
            });
        }
    }        

    if ($projectId) {
        $query->where('project_id', $projectId);
    }
    
    // CLIENT DOCUMENTS
    if (
        $request->filled('client_id') &&
        PermissionHelper::hasPermission('Document Management', 'view_all')
    ) {
        $query->whereHas('project', function ($q) use ($request) {
            $q->where('client_id', $request->client_id);
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    if ($request->filled('search')) {
        $query->where('document_name', 'like', '%' . $request->search . '%');
    }

    $allDocs = $query->latest()->get();

    $documents = $allDocs->groupBy(['project_id', 'category']);

    $total = $allDocs->count();
    $uploaded = $allDocs->where('status', 'uploaded')->count();
    $verified = $allDocs->where('status', 'verified')->count();
    $rejected = $allDocs->where('status', 'rejected')->count();
    $pending = $allDocs->where('status', 'not_uploaded')->count();

    $percent = $total > 0 ? round(($verified / $total) * 100) : 0;
    
    $documentIds = $allDocs
    ->pluck('id')
    ->unique()
    ->values();

    $allCategories = Document::whereNull('deleted_at')
        ->select('category')
        ->whereNotNull('category')
        ->distinct()
        ->pluck('category');
    
    $actionLabels = [
        'document_uploaded'   => 'Document Uploaded',
        'document_rejected'   => 'Document Rejected',
        'document_reuploaded' => 'Document Re-uploaded',
        'document_verified'   => 'Document Verified',
        'document_reset'      => 'Document Reset',
    ];
    
    $documentHistories = AuditLog::with('user')
    ->where('entity_type', 'document')
    ->whereIn('entity_id', $documentIds)
    ->orderBy('created_at', 'asc')
    ->get()
    ->groupBy('entity_id')
    ->map(function ($logs) use ($actionLabels) {
        return $logs->map(function ($log) use ($actionLabels) {

            $newValue = is_array($log->new_value)
                ? $log->new_value
                : (json_decode($log->new_value, true) ?? []);

            return [
                'action' => $actionLabels[$log->action]
                    ?? ucwords(str_replace('_', ' ', $log->action)),

                'status' => $newValue['status'] ?? '-',

                'version' => $newValue['version'] ?? '-',

                'performed_by' => $log->user->name ?? '-',

                'remarks' => $newValue['rejection_reason'] ?? '-',

                'date' => $log->created_at
                    ? $log->created_at->format('d M Y h:i A')
                    : '-',
            ];
        })->values();
    });


    return view('admin.documents.index', compact(
        'project',
        'documents',
        'allDocs',
        'allCategories',
        'total',
        'uploaded',
        'verified',
        'rejected',
        'pending',
        'percent',
        'projectId',
        'documentHistories',
    ));
}

    /*
|--------------------------------------------------------------------------
| VERIFY DOCUMENT (S-05)
|--------------------------------------------------------------------------
*/
    public function verify($id)
    {
        if (!PermissionHelper::hasPermission('Document Management', 'verify_documents')) {
            return PermissionHelper::deny();
        }

        $doc = Document::findOrFail($id);
        
        $project = Project::findOrFail($doc->project_id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return response()->json([
            'status' => false,
            'message' => \App\Helpers\ProjectLockHelper::message($project),
        ], 422);
    }

        if (
            PermissionHelper::hasPermission('Document Management', 'view_own') &&
            !PermissionHelper::hasPermission('Document Management', 'view_all')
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
        
        $oldValue = [
        'status' => $doc->status,
        'verified_by_user_id' => $doc->verified_by_user_id,
        'rejection_reason' => $doc->rejection_reason,
    ];

        // ❌ Guard: only uploaded docs can be verified
        if ($doc->status !== 'uploaded') {
            return response()->json([
                'status' => false,
                'message' => 'Only uploaded documents can be verified'
            ], 422);
        }

        $doc->update([
            'status' => 'verified',
            'verified_by_user_id' => Auth::id(),
            'rejection_reason' => null
        ]);

        Notification::create([
        'user_id' => $doc->project->client_id,
        'project_id' => $doc->project_id,
        'type' => 'document_verified',
        'title' => 'Document Verified',
        'body' => 'Your document "' . $doc->document_name . '" has been verified successfully.',
        'is_read' => 0,
        'sent_via_sms' => 0,
        'sent_via_email' => 0,
    ]);

    app(SystemMessageService::class)->create(
        $doc->project_id,
        'Document "' . $doc->document_name . '" has been verified successfully.'
    );

        AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $doc->project_id,
        'action'      => 'document_verified',
        'entity_type' => 'document',
        'entity_id'   => $doc->id,

        'old_value' => $oldValue,

        'new_value' => [
            'document_name' => $doc->document_name,
            'status' => $doc->status,
            'verified_by_user_id' => $doc->verified_by_user_id,
            'rejection_reason' => $doc->rejection_reason,
        ],

        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return response()->json([
            'status' => true,
            'message' => 'Document verified successfully'
        ]);
    }

    /*
|--------------------------------------------------------------------------
| REJECT DOCUMENT WITH REASON (S-05)
|--------------------------------------------------------------------------
*/
    public function reject(Request $request, $id)
    {
        if (!PermissionHelper::hasPermission('Document Management', 'reject_documents')) {
            return PermissionHelper::deny();
        }

        $doc = Document::findOrFail($id);
        
        $project = Project::findOrFail($doc->project_id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return response()->json([
            'status' => false,
            'message' => \App\Helpers\ProjectLockHelper::message($project),
        ], 422);
    }

        if (
            PermissionHelper::hasPermission('Document Management', 'view_own') &&
            !PermissionHelper::hasPermission('Document Management', 'view_all')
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
        
        $oldValue = [
        'status' => $doc->status,
        'rejection_reason' => $doc->rejection_reason,
        'verified_by_user_id' => $doc->verified_by_user_id,
        ];

        // ❌ Guard: only uploaded docs can be rejected
        if ($doc->status !== 'uploaded') {
            return response()->json([
                'status' => false,
                'message' => 'Only uploaded documents can be rejected'
            ], 422);
        }

        // ✅ validation
        $request->validate([
            'rejection_reason' => 'required|string|max:255'
        ]);

        $doc->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);
        
        // ✅ CREATE NOTIFICATION FOR CLIENT
        Notification::create([
            'user_id' => $doc->project->client_id,   
            'project_id' => $doc->project_id,
            'type' => 'document_missing',
            'title' => 'Document Rejected',
            'body' => 'Your document "' . $doc->document_name . '" was rejected. Reason: ' . $request->rejection_reason,
            'is_read' => 0,
            'sent_via_sms' => 0,
            'sent_via_email' => 0,
        ]);

        app(SystemMessageService::class)->create(
        $doc->project_id,
        'Document "' . $doc->document_name . '" was rejected. Reason: ' .
        $request->rejection_reason
    );

          AuditLog::create([
            'user_id'     => Auth::id(),
            'project_id'  => $doc->project_id,
            'action'      => 'document_rejected',
            'entity_type' => 'document',
            'entity_id'   => $doc->id,
    
            'old_value' => $oldValue,
    
            'new_value' => [
                'document_name' => $doc->document_name,
                'status' => $doc->status,
                'rejection_reason' => $doc->rejection_reason,
                'verified_by_user_id' => $doc->verified_by_user_id,
            ],
    
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Document rejected successfully'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 4. UPLOAD ON BEHALF (REUPLOAD)
    |--------------------------------------------------------------------------
    */
   public function reupload(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Document Management', 'upload_documents')) {
        return PermissionHelper::deny();
    }

    $request->validate([
        'file' => 'required|mimes:pdf,jpg,jpeg,png|max:25600',
    ]);

    $doc = Document::findOrFail($id);
    
    $project = Project::findOrFail($doc->project_id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return response()->json([
        'status' => false,
        'message' => \App\Helpers\ProjectLockHelper::message($project),
    ], 422);
   }

    if (
        PermissionHelper::hasPermission('Document Management', 'view_own') &&
        !PermissionHelper::hasPermission('Document Management', 'view_all')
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

    $oldStatus = $doc->status;
    
    $oldValue = [
    'status' => $doc->status,
    'file_url' => $doc->file_url,
    'file_name' => $doc->file_name,
    'file_size_bytes' => $doc->file_size_bytes,
    'uploaded_by_user_id' => $doc->uploaded_by_user_id,
    'verified_by_user_id' => $doc->verified_by_user_id,
    'rejection_reason' => $doc->rejection_reason,
    'version' => $doc->version,
];

    $file = $request->file('file');

    $originalName = $file->getClientOriginalName();
    $fileSize = $file->getSize();

    $filename = time() . '_' . str_replace(' ', '_', $originalName);

    $path = 'admin/uploads/documents/';

    if (!file_exists(public_path($path))) {
        mkdir(public_path($path), 0777, true);
    }

    $file->move(public_path($path), $filename);

    $filePath = $path . $filename;

    $doc->file_url = $filePath;
    $doc->file_name = $originalName;
    $doc->file_size_bytes = $fileSize;
    $doc->status = 'uploaded';
    $doc->uploaded_by_user_id = Auth::id();

    // Important
    $doc->verified_by_user_id = null;
    $doc->rejection_reason = null;

    // Version increase only if previously rejected
    if ($oldStatus === 'rejected') {
        $doc->version = ($doc->version ?? 1) + 1;
    }

    $doc->save();

    AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => $doc->project_id,
    'action'      => 'document_reuploaded',
    'entity_type' => 'document',
    'entity_id'   => $doc->id,

    'old_value' => $oldValue,

    'new_value' => [
        'document_name' => $doc->document_name,
        'status' => $doc->status,
        'file_url' => $doc->file_url,
        'file_name' => $doc->file_name,
        'file_size_bytes' => $doc->file_size_bytes,
        'uploaded_by_user_id' => $doc->uploaded_by_user_id,
        'verified_by_user_id' => $doc->verified_by_user_id,
        'rejection_reason' => $doc->rejection_reason,
        'version' => $doc->version,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    return response()->json([
        'status'  => true,
        'message' => 'Document re-uploaded successfully'
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | 5. DOWNLOAD ALL VERIFIED (ZIP)
    |--------------------------------------------------------------------------
    */
    public function downloadZip($projectId)
    {
        if (!PermissionHelper::hasPermission('Document Management', 'download_documents')) {
            return PermissionHelper::deny();
        }
        
        $project = Project::findOrFail($projectId);

        if (
            PermissionHelper::hasPermission('Document Management', 'view_own') &&
            !PermissionHelper::hasPermission('Document Management', 'view_all')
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

        $docs = Document::where('project_id', $projectId)
            ->where('status', 'verified')
            ->get();

        $zip = new ZipArchive;
        $fileName = 'verified_documents_' . time() . '.zip';
        $zipPath = public_path($fileName);

        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {

            foreach ($docs as $doc) {
                $file = public_path($doc->file_url);

                if (file_exists($file)) {
                    $zip->addFile($file, $doc->file_name);
                }
            }

            $zip->close();
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

/*
|--------------------------------------------------------------------------
| 6. DELETE / RESET DOCUMENT
|--------------------------------------------------------------------------
*/
public function destroy($id)
{
    if (!PermissionHelper::hasPermission('Document Management', 'delete')) {
        return PermissionHelper::deny();
    }

    $doc = Document::findOrFail($id);
    
    $project = Project::findOrFail($doc->project_id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return response()->json([
        'status' => false,
        'message' => \App\Helpers\ProjectLockHelper::message($project),
    ], 422);
   }

    if (
        PermissionHelper::hasPermission('Document Management', 'view_own') &&
        !PermissionHelper::hasPermission('Document Management', 'view_all')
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
    
    $oldValue = [
    'document_name' => $doc->document_name,
    'status' => $doc->status,
    'file_url' => $doc->file_url,
    'file_name' => $doc->file_name,
    'file_size_bytes' => $doc->file_size_bytes,
    'uploaded_by_user_id' => $doc->uploaded_by_user_id,
    'verified_by_user_id' => $doc->verified_by_user_id,
    'rejection_reason' => $doc->rejection_reason,
    'version' => $doc->version,
];

    DB::beginTransaction();

    try {

        $doc->update([
            'status' => 'not_uploaded',
            'file_url' => null,
            'file_name' => null,
            'file_size_bytes' => null,
            'uploaded_by_user_id' => null,
            'verified_by_user_id' => null,
            'rejection_reason' => null,
            'version' => 1,
        ]);
        
        $doc->delete(); 
        
       AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $doc->project_id,
        'action'      => 'document_reset_and_deleted',
        'entity_type' => 'document',
        'entity_id'   => $doc->id,
    
        'old_value' => $oldValue,
    
        'new_value' => [
            'status' => 'not_uploaded',
            'file_url' => null,
            'file_name' => null,
            'file_size_bytes' => null,
            'uploaded_by_user_id' => null,
            'verified_by_user_id' => null,
            'rejection_reason' => null,
            'version' => 1,
            'deleted_at' => $doc->deleted_at,
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Document reset and deleted successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}

    
public function uploadOnBehalfPage()
{
    if (!PermissionHelper::hasPermission('Document Management', 'upload_on_behalf')) {
        return PermissionHelper::deny();
    }

    $projects = Project::query()
        ->whereNotIn('status', ['completed', 'rejected'])
        ->orderBy('project_name');

    if (
        PermissionHelper::hasPermission('Document Management', 'view_own') &&
        !PermissionHelper::hasPermission('Document Management', 'view_all')
    ) {
        $projects->whereNotNull('assigned_staff_ids')
            ->whereJsonContains('assigned_staff_ids', (string) auth()->id());
    }

    $projects = $projects->get();

    return view(
        'admin.documents.upload-on-behalf',
        compact('projects')
    );
}

public function uploadOnBehalfStore(Request $request)
{
   if (!PermissionHelper::hasPermission('Document Management', 'upload_on_behalf')) {
    return PermissionHelper::deny();
   }

    $request->validate([
        'project_id'  => 'required|exists:projects,id',
        'document_id' => 'required|exists:documents,id',
        'file'        => 'required|mimes:pdf,jpg,jpeg,png|max:25600',
        'remarks'     => 'nullable|string|max:500',
    ]);
    
    $project = Project::findOrFail($request->project_id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return back()->with(
        'error',
        \App\Helpers\ProjectLockHelper::message($project)
    );
   }

    if (
        PermissionHelper::hasPermission('Document Management', 'view_own') &&
        !PermissionHelper::hasPermission('Document Management', 'view_all')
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

    $document = Document::where('id', $request->document_id)
        ->where('project_id', $request->project_id)
        ->whereIn('status', ['not_uploaded', 'rejected'])
        ->whereNull('deleted_at')
        ->firstOrFail();

    $oldStatus = $document->status;
    
    $oldValue = [
    'status' => $document->status,
    'file_url' => $document->file_url,
    'file_name' => $document->file_name,
    'file_size_bytes' => $document->file_size_bytes,
    'uploaded_by_user_id' => $document->uploaded_by_user_id,
    'verified_by_user_id' => $document->verified_by_user_id,
    'rejection_reason' => $document->rejection_reason,
    'version' => $document->version,
];

     if ($request->hasFile('file')) {
    
        $file = $request->file('file');
    
        $originalName = $file->getClientOriginalName();
        $fileSize = $file->getSize();
        $filename = time() . '_' . str_replace(' ', '_', $originalName);
    
        $file->move(public_path('admin/uploads/documents'), $filename);
    
        $document->file_url = 'admin/uploads/documents/' . $filename;
        $document->file_name = $originalName;
        $document->file_size_bytes = $fileSize;
    }

    $document->uploaded_by_user_id = Auth::id();
    $document->verified_by_user_id = null;
    $document->status = 'uploaded';
    $document->rejection_reason = null;

    if ($oldStatus === 'rejected') {
        $document->version = ($document->version ?? 1) + 1;
    }

    $document->save();

 AuditLog::create([
    'user_id'     => Auth::id(),
    'project_id'  => $document->project_id,
    'action'      => 'document_uploaded_on_behalf',
    'entity_type' => 'document',
    'entity_id'   => $document->id,

    'old_value' => $oldValue,

    'new_value' => [
        'document_name' => $document->document_name,
        'status' => $document->status,
        'file_url' => $document->file_url,
        'file_name' => $document->file_name,
        'file_size_bytes' => $document->file_size_bytes,
        'uploaded_by_user_id' => $document->uploaded_by_user_id,
        'verified_by_user_id' => $document->verified_by_user_id,
        'rejection_reason' => $document->rejection_reason,
        'version' => $document->version,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    return redirect()
        ->route('admin.documents.project', $request->project_id)
        ->with('success', 'Document uploaded successfully.');
}

public function getProjectDocuments(Project $project)
{
    if (
    !PermissionHelper::hasPermission('Document Management', 'view_all') &&
    !PermissionHelper::hasPermission('Document Management', 'view_own')
    ) {
        return PermissionHelper::deny();
    }
    
    if (
    PermissionHelper::hasPermission('Document Management', 'view_own') &&
    !PermissionHelper::hasPermission('Document Management', 'view_all')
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

    $documents = Document::where('project_id', $project->id)
        ->whereIn('status', ['not_uploaded', 'rejected'])
        ->whereNull('deleted_at')
        ->select(
            'id',
            'document_name',
            'category',
            'status'
        )
        ->orderBy('document_name')
        ->get();

    return response()->json($documents);
}

    public function clientDocuments($clientId)
{
    if (
    !PermissionHelper::hasPermission('Document Management', 'view_all') &&
    !PermissionHelper::hasPermission('Document Management', 'view_own')
    ) {
        return PermissionHelper::deny();
    }
    
    if (
    PermissionHelper::hasPermission('Document Management', 'view_own') &&
    !PermissionHelper::hasPermission('Document Management', 'view_all')
    ) {
        $user = auth()->user();
    
        if ($user->role_id == 4 && $user->id != $clientId) {
            return PermissionHelper::deny();
        }
    
        if ($user->role_id != 4) {
            $allowedProjectExists = Project::where('client_id', $clientId)
                ->whereNotNull('assigned_staff_ids')
                ->whereJsonContains('assigned_staff_ids', (string) $user->id)
                ->exists();
    
            if (!$allowedProjectExists) {
                return PermissionHelper::deny();
            }
        }
    }

    $projects = Project::where('client_id', $clientId)->pluck('id');
    $documents = Document::whereIn('project_id', $projects)
        ->latest()
        ->get();

    return view('admin.documents.client-documents', compact('documents'));
}
}
