<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DocumentApiController extends Controller
{
    
 public function getClientDocuments($clientId)
{
    // 1. Get all project IDs of this client
    $projectIds = Project::where('client_id', $clientId)
        ->pluck('id');

    if ($projectIds->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No projects found for this client'
        ], 404);
    }

    // 2. Get all documents of those projects
    $documents = Document::whereIn('project_id', $projectIds)
        ->whereNull('deleted_at')
        ->orderBy('id', 'desc')
        ->get();

    return response()->json([
        'status' => true,
        'message' => 'Client documents fetched successfully',
        'data' => [
            'client_id' => $clientId,
            'total_documents' => $documents->count(),
            'documents' => $documents
        ]
    ]);
}

public function verifyDocument($projectId, $docId)
{
    // 1. Check project exists
    $project = Project::find($projectId);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
    return response()->json([
        'status' => false,
        'message' => \App\Helpers\ProjectLockHelper::message($project),
    ], 422);
  }

    if (!$project) {
        return response()->json([
            'status' => false,
            'message' => 'Project not found'
        ], 404);
    }

    // 2. Check document exists under this project
    $document = Document::where('id', $docId)
        ->where('project_id', $projectId)
        ->first();

    if (!$document) {
        return response()->json([
            'status' => false,
            'message' => 'Document not found for this project'
        ], 404);
    }

    // 3. Only allow verification if uploaded
    if ($document->status !== 'uploaded') {
        return response()->json([
            'status' => false,
            'message' => 'Only uploaded documents can be verified'
        ], 400);
    }

    // 4. Update document
    $document->update([
        'status' => 'verified',
        'verified_by_user_id' => auth()->id(),
        'updated_at' => now()
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Document verified successfully',
        'data' => $document
    ]);
}

public function rejectDocument(Request $request, $projectId, $docId)
{
    $request->validate([
        'reason' => 'required|string|max:255'
    ]);

    $doc = Document::where('id', $docId)
        ->where('project_id', $projectId)
        ->first();

    if (!$doc) {
        return response()->json([
            'status' => false,
            'message' => 'Document not found'
        ], 404);
    }

    $project = Project::findOrFail($projectId);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return response()->json([
            'status' => false,
            'message' => \App\Helpers\ProjectLockHelper::message($project),
        ], 422);
    }

    $doc->update([
        'status' => 'rejected',
        'rejection_reason' => $request->reason,
        'verified_by_user_id' => auth()->id()
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Document rejected successfully',
        'data' => $doc
    ]);
}

public function uploadOnBehalf(Request $request, $projectId)
{
    $request->validate([
        'doc_id' => 'required|integer',
        'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120'
    ]);

    $doc = Document::where('id', $request->doc_id)
        ->where('project_id', $projectId)
        ->first();

    if (!$doc) {
        return response()->json([
            'status' => false,
            'message' => 'Document not found'
        ], 404);
    }

    $project = Project::findOrFail($projectId);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return response()->json([
            'status' => false,
            'message' => \App\Helpers\ProjectLockHelper::message($project),
        ], 422);
    }

    $file = $request->file('file');

    $fileName = time() . '_' . $file->getClientOriginalName();
    $fileSize = $file->getSize();

    $file->move(public_path('admin/uploads/documents'), $fileName);

    $filePath = 'admin/uploads/documents/' . $fileName;

    $doc->update([
        'file_url' => $filePath,
        'file_name' => $file->getClientOriginalName(),
        'file_size_bytes' => $fileSize,
        'status' => 'uploaded',
        'uploaded_by_user_id' => auth()->id()
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Document uploaded successfully',
        'data' => $doc
    ]);
}

public function myDocuments()
{
    $user = auth('api')->user();

    $project = Project::where('client_id', $user->id)
        ->latest()
        ->first();

    if (!$project) {
        return response()->json([
            'status' => false,
            'message' => 'No project found'
        ], 404);
    }

    $documents = Document::select(
            'id',
            'project_id',
            'category',
            'document_name',
            'status',
            'file_url',
            'rejection_reason',
            'version',
            'is_mandatory'
        )
        ->where('project_id', $project->id)
        ->whereNull('deleted_at')
        ->orderBy('category')
        ->orderBy('document_name')
        ->get();

    $totalDocuments = $documents->count();

    $completedDocuments = $documents
        ->whereIn('status', ['uploaded', 'verified'])
        ->count();

    return response()->json([
        'status' => true,
        'message' => 'Documents fetched successfully',
        'project' => [
            'project_id' => $project->id,
            'project_name' => $project->project_name,
            'project_type' => $project->project_type,
        ],
        'summary' => [
            'total_documents' => $totalDocuments,
            'completed_documents' => $completedDocuments,
            'pending_documents' => $documents->where('status', 'not_uploaded')->count(),
            'uploaded_documents' => $documents->where('status', 'uploaded')->count(),
            'verified_documents' => $documents->where('status', 'verified')->count(),
            'rejected_documents' => $documents->where('status', 'rejected')->count(),
            'progress_text' => $completedDocuments . ' of ' . $totalDocuments . ' documents complete'
        ],
        'data' => $documents
    ]);
}

public function upload(Request $request, $docId)
{
    $request->validate([
        'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:25600'
    ]);

    $user = auth('api')->user();

    $doc = Document::where('id', $docId)
        ->whereNull('deleted_at')
        ->whereHas('project', function ($q) use ($user) {
            $q->where('client_id', $user->id);
        })
        ->first();

    if (!$doc) {
        return response()->json([
            'status' => false,
            'message' => 'Document not found or access denied'
        ], 404);
    }

    $project = $doc->project;

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return response()->json([
            'status' => false,
            'message' => \App\Helpers\ProjectLockHelper::message($project),
        ], 422);
    }

    if (!in_array($doc->status, ['not_uploaded', 'rejected'])) {
        return response()->json([
            'status' => false,
            'message' => 'You can upload only pending or rejected documents.'
        ], 422);
    }

    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $fileSize = $file->getSize();
    $newFileName = time() . '_' . $fileName;

    $file->move(public_path('admin/uploads/documents'), $newFileName);

    $filePath = 'admin/uploads/documents/' . $newFileName;

    $doc->update([
        'file_url' => $filePath,
        'file_name' => $fileName,
        'file_size_bytes' => $fileSize,
        'status' => 'uploaded',
        'uploaded_by_user_id' => $user->id,
        'rejection_reason' => null,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Document uploaded successfully.',
        'data' => $doc->fresh()
    ]);
}

public function reupload(Request $request, $docId)
{
    $request->validate([
        'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:25600'
    ]);

    $user = auth('api')->user();

    $doc = Document::where('id', $docId)
        ->whereNull('deleted_at')
        ->whereHas('project', function ($q) use ($user) {
            $q->where('client_id', $user->id);
        })
        ->first();

    if (!$doc) {
        return response()->json([
            'status' => false,
            'message' => 'Document not found or access denied'
        ], 404);
    }

    $project = $doc->project;

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return response()->json([
            'status' => false,
            'message' => \App\Helpers\ProjectLockHelper::message($project),
        ], 422);
    }

    if ($doc->status !== 'rejected') {
        return response()->json([
            'status' => false,
            'message' => 'Only rejected documents can be re-uploaded.'
        ], 422);
    }

    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $fileSize = $file->getSize();
    $newFileName = time() . '_' . $fileName;

    $file->move(public_path('admin/uploads/documents'), $newFileName);

    $filePath = 'admin/uploads/documents/' . $newFileName;

    $doc->update([
        'file_url' => $filePath,
        'file_name' => $fileName,
        'file_size_bytes' => $fileSize,
        'status' => 'uploaded',
        'uploaded_by_user_id' => $user->id,
        'verified_by_user_id' => null,
        'rejection_reason' => null,
        'version' => ($doc->version ?? 1) + 1,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Document re-uploaded successfully.',
        'data' => $doc->fresh()
    ]);
}

}