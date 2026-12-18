<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;


class ProjectApiController extends Controller
{
    /**
     * GET /clients/me/project
     */

public function myProject()
{
    $user = auth('api')->user();

    $project = Project::with([
        'company',
        'documents'
    ])
    ->where('client_id', $user->id)
    ->latest()
    ->first();

    if (!$project) {
        return response()->json([
            'status' => false,
            'message' => 'No project found'
        ], 404);
    }

    $totalDocuments = $project->documents->count();

    $pendingDocuments = $project->documents
        ->whereIn('status', ['not_uploaded', 'rejected'])
        ->count();

    $uploadedDocuments = $project->documents
        ->whereIn('status', ['uploaded', 'verified'])
        ->count();

    return response()->json([
        'status' => true,
        'message' => 'Project fetched successfully',
        'data' => [

            'project_id' => $project->id,
            'project_name' => $project->project_name,
            'project_type' => $project->project_type,

            'company' => [
                'name' => $project->company->name ?? null,
                'industry_type' => $project->company->industry_type ?? null,
            ],

            'current_stage' => [
                'stage_id' => $project->stage_id,
                'stage_name' => $this->getStageName($project->stage_id),
            ],

            'application_ids' => [
                'parivesh' => $project->application_id_parivesh,
                'mppcb' => $project->application_id_mppcb,
            ],

            'documents_summary' => [
                'total_documents' => $totalDocuments,
                'uploaded_documents' => $uploadedDocuments,
                'pending_documents' => $pendingDocuments,
            ],

            'quick_actions' => [
                'upload_documents' => true,
                'view_forms' => true,
                'message_staff' => true,
            ]
        ]
    ]);
}

    /**
     * GET /clients/me/status
     */
/**
 * GET /clients/me/status
 */
public function status(Request $request)
{
    $user = auth('api')->user();

    if (!$user || $user->role_id != 4) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized access'
        ], 403);
    }

    $projectQuery = Project::where('client_id', $user->id);

    if ($request->filled('project_id')) {
        $projectQuery->where('id', $request->project_id);
    }

    $project = $projectQuery
        ->latest()
        ->first();

    if (!$project) {
        return response()->json([
            'status' => false,
            'message' => 'Project not found'
        ], 404);
    }

    $documents = Document::where('project_id', $project->id);

    $timeline = [];

    for ($i = 1; $i <= 9; $i++) {

        if ($project->stage_id > $i) {
            $status = 'completed';
        } elseif ($project->stage_id == $i) {
            $status = 'active';
        } else {
            $status = 'pending';
        }

        $timeline[] = [
            'stage_id' => $i,
            'stage_name' => $this->getStageName($i),
            'status' => $status,
        ];
    }

    return response()->json([
        'status' => true,
        'message' => 'Application status fetched successfully',
        'data' => [

            'project_id' => $project->id,
            'project_name' => $project->project_name,
            'project_type' => $project->project_type,

            'current_stage' => [
                'stage_id' => $project->stage_id,
                'stage_name' => $this->getStageName($project->stage_id),
            ],

            'timeline' => $timeline,

            'compliance_status' => $project->stage_id >= 8
                ? 'submitted'
                : 'pending',

            'application_status' => [
                'status' => $project->status,
                'application_id_parivesh' => $project->application_id_parivesh,
                'application_id_mppcb' => $project->application_id_mppcb,
                'submitted_at' => $project->submitted_at,
                'submission_portal' => $project->submission_portal,
            ],

            'portal_status' => [
                'status' => $project->portal_status,
                'last_updated_at' => $project->portal_status_updated_at,
                'last_synced' => $project->portal_status_updated_at,
                'remarks' => $project->portal_remarks,
            ],

            'query_status' => [
                'status' => $project->query_status,
                'query_text' => $project->query_text,
                'query_response' => $project->query_response,
                'responded_at' => $project->query_responded_at,
            ],

            'download_receipt' => [
                'url' => !empty($project->acknowledgement_file)
                    ? asset($project->acknowledgement_file)
                    : null,
            ],

            'final_decision' => [
                'decision' => $project->final_decision,
                'decision_date' => $project->decision_date,
                'remarks' => $project->decision_remarks,
                'file' => $project->decision_file
                    ? asset($project->decision_file)
                    : null,
            ],

            'documents_summary' => [
                'total' => (clone $documents)->count(),
                'pending' => (clone $documents)->where('status', 'not_uploaded')->count(),
                'uploaded' => (clone $documents)->where('status', 'uploaded')->count(),
                'verified' => (clone $documents)->where('status', 'verified')->count(),
                'rejected' => (clone $documents)->where('status', 'rejected')->count(),
            ],

        ]
    ]);
}

private function getStageName($stageId)
{
    $stages = [
        1 => 'Client Onboarded',
        2 => 'Document Collection',
        3 => 'Verification',
        4 => 'Application Drafting',
        5 => 'Submitted to Portal',
        6 => 'Under Review',
        7 => 'Query Raised',
        8 => 'Compliance Submitted',
        9 => 'Approved / Rejected',
    ];

    return $stages[$stageId] ?? 'Unknown Stage';
}


}