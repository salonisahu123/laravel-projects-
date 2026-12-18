<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\PortalStatusSyncLog;
use App\Services\PortalStatusService;
use Illuminate\Console\Command;

class SyncPortalStatuses extends Command
{
    protected $signature = 'portal:sync-statuses';

    protected $description = 'Sync portal status for active projects';

    public function handle(PortalStatusService $portalStatusService): int
    {
        $projects = Project::whereIn('stage_id', [5, 6, 7, 8])
            ->whereNotIn('status', ['completed', 'rejected'])
            ->get();

        if ($projects->isEmpty()) {
            $this->info('No eligible projects found for portal sync.');

            return self::SUCCESS;
        }

        foreach ($projects as $project) {
            $validation = $portalStatusService->validateProjectForSync($project);

            if (!$validation['status']) {
                PortalStatusSyncLog::create([
                    'project_id' => $project->id,
                    'portal_name' => $project->submission_portal ?? 'unknown',
                    'sync_type' => 'scheduled',
                    'sync_status' => 'skipped',
                    'error_message' => $validation['message'],
                    'synced_at' => now(),
                ]);

                $this->warn(
                    "Project {$project->id} skipped: {$validation['message']}"
                );

                continue;
            }

            $syncResult = $portalStatusService->fetchPortalStatus($project);

            if (!$syncResult['status']) {
                PortalStatusSyncLog::create([
                    'project_id' => $project->id,
                    'portal_name' => $validation['portal_name'],
                    'sync_type' => 'scheduled',
                    'sync_status' => 'failed',
                    'raw_response' => $syncResult['raw_response'] ?? null,
                    'error_message' => $syncResult['message'],
                    'synced_at' => now(),
                ]);

                $this->error(
                    "Project {$project->id} failed: {$syncResult['message']}"
                );

                continue;
            }

            $project->update([
                'portal_status' => $syncResult['portal_status'] ?? null,
                'portal_remarks' => $syncResult['portal_remarks'] ?? null,
                'portal_status_updated_at' => now(),
            ]);

            PortalStatusSyncLog::create([
                'project_id' => $project->id,
                'portal_name' => $syncResult['portal_name'],
                'sync_type' => 'scheduled',
                'sync_status' => 'success',
                'portal_status' => $syncResult['portal_status'] ?? null,
                'portal_remarks' => $syncResult['portal_remarks'] ?? null,
                'raw_response' => $syncResult['raw_response'] ?? null,
                'synced_at' => now(),
            ]);

            $this->info(
                "Project {$project->id} portal status synced successfully."
            );
        }

        return self::SUCCESS;
    }
}