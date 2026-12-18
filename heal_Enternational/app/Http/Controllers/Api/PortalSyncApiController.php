<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use App\Models\PortalStatusSyncLog;
use Illuminate\Http\Request;

class PortalSyncApiController extends Controller
{
    public function projects(Request $request): JsonResponse
{
    $limit = (int) $request->query('limit', 50);

    if ($limit < 1) {
        $limit = 50;
    }

    if ($limit > 100) {
        $limit = 100;
    }

    $page = (int) $request->query('page', 1);

    if ($page < 1) {
        $page = 1;
    }

   $query = Project::query()
    ->whereIn('stage_id', [5, 6, 7, 8])
    ->whereNotIn('status', ['completed', 'rejected', 'cancelled'])
    ->whereIn('submission_portal', [
        'PARIVESH',
        'MPSEIAA',
        'MPPCB XGN',
    ]);

    if ($request->filled('project_id')) {
        $query->where('id', $request->project_id);
    } else {
        $query->where(function ($q) {
            $q->whereNull('portal_sync_attempted_at')
                ->orWhere(
                    'portal_sync_attempted_at',
                    '<=',
                    now()->subHours(24)
                );
        });
    }

    $query->orderBy('id');

    $total = (clone $query)->count();

    $projects = $query
        ->forPage($page, $limit)
        ->get([
            'id',
            'project_type',
            'submission_portal',
            'application_id_parivesh',
            'application_id_mppcb',
            'mppcb_pcb_id',
            'portal_status',
            'portal_status_updated_at',
        ]);

    $totalPages = $total > 0
        ? (int) ceil($total / $limit)
        : 0;

    return response()->json([
        'success' => true,
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => $totalPages,
        'count' => $projects->count(),
        'projects' => $projects,
    ]);
}

public function storeResult(Request $request): JsonResponse
{
    $data = $request->validate([
        'project_id' => ['required', 'exists:projects,id'],
        'success' => ['required', 'boolean'],
        'sync_type' => ['nullable', 'in:scheduled,on_demand'],
        'portal_name' => ['required', 'string', 'max:100'],
        'portal_status' => ['nullable', 'string', 'max:255'],
        'portal_remarks' => ['nullable', 'string'],
        'raw_response' => ['nullable'],
        'error_message' => ['nullable', 'string'],
    ]);

    $project = Project::findOrFail($data['project_id']);

    $oldStatus = $project->portal_status;

    $syncType = $data['sync_type'] ?? 'scheduled';

    // Success ya failure, dono cases me sync attempt time save hoga
    $project->update([
        'portal_sync_attempted_at' => now(),
    ]);

    if (!$data['success']) {
        PortalStatusSyncLog::create([
            'project_id' => $project->id,
            'portal_name' => $data['portal_name'],
            'sync_type' => $syncType,
            'sync_status' => 'failed',
            'raw_response' => $data['raw_response'] ?? null,
            'error_message' => $data['error_message']
                ?? 'Portal sync failed.',
            'synced_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'sync_type' => $syncType,
            'message' => 'Failure logged successfully.',
        ]);
    }

    $project->update([
        'portal_status' => $data['portal_status'],
        'portal_remarks' => $data['portal_remarks'] ?? null,
        'portal_status_updated_at' => now(),
    ]);

    $statusChanged = $oldStatus !== $data['portal_status'];

    if ($statusChanged) {
        $notificationBody =
            'Portal status for project "' .
            $project->project_name .
            '" has changed from "' .
            ($oldStatus ?: 'Not Available') .
            '" to "' .
            $data['portal_status'] .
            '".';

        if ($project->client_id) {
            Notification::create([
                'user_id' => $project->client_id,
                'project_id' => $project->id,
                'type' => 'status_update',
                'title' => 'Portal Status Updated',
                'body' => $notificationBody,
                'is_read' => 0,
                'sent_via_sms' => 0,
                'sent_via_email' => 0,
            ]);

            \App\Services\FirebaseService::sendPush(
                $project->client_id,
                'Portal Status Updated',
                $notificationBody,
                ['project_id' => (string) $project->id, 'type' => 'portal_status_update']
            );
        }

        $staffIds = $project->assigned_staff_ids ?? [];

        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true) ?? [];
        }

        if (!is_array($staffIds)) {
            $staffIds = [];
        }

        foreach (array_unique($staffIds) as $staffId) {
            Notification::create([
                'user_id' => $staffId,
                'project_id' => $project->id,
                'type' => 'status_update',
                'title' => 'Portal Status Updated',
                'body' => $notificationBody,
                'is_read' => 0,
                'sent_via_sms' => 0,
                'sent_via_email' => 0,
            ]);
        }

        app(\App\Services\SystemMessageService::class)->create(
            $project->id,
            $notificationBody
        );
    }

    PortalStatusSyncLog::create([
        'project_id' => $project->id,
        'portal_name' => $data['portal_name'],
        'sync_type' => $syncType,
        'sync_status' => 'success',
        'portal_status' => $data['portal_status'],
        'portal_remarks' => $data['portal_remarks'] ?? null,
        'raw_response' => $data['raw_response'] ?? null,
        'synced_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'status_changed' => $statusChanged,
        'sync_type' => $syncType,
        'message' => 'Portal status updated successfully.',
    ]);
}


}