<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Project;
use App\Models\ProjectMemberHistory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProjectAssignmentService
{
    /**
     * Sync active project members while maintaining full immutable assignment history.
     * IMPORTANT: Never deletes any old tasks, deliverables, uploads, or modules of removed members!
     */
    public static function syncMembers(
        Project $project,
        array $newMemberIds,
        ?int $actorId = null,
        ?string $remarks = null
    ): void {
        $actorId = $actorId ?? Auth::id();
        $newIds  = array_values(array_unique(array_filter(array_map('intval', $newMemberIds))));

        // Current active member IDs before sync
        $oldIds = $project->members()->pluck('users.id')->map(fn($id) => (int)$id)->toArray();

        $addedIds   = array_values(array_diff($newIds, $oldIds));
        $removedIds = array_values(array_diff($oldIds, $newIds));

        // Perform active membership sync (controls who can currently access/view the project)
        $project->members()->sync($newIds);

        $now = now();

        // Build readable reassignment note when someone is replaced
        $addedNames = !empty($addedIds)
            ? User::whereIn('id', $addedIds)->pluck('name')->implode(', ')
            : '';

        // 1. Close active history rows for removed members (preserve ALL their past work & performance!)
        if (!empty($removedIds)) {
            $removeNote = $remarks ?: ($addedNames
                ? "Unassigned from project (Reassigned to: {$addedNames})"
                : 'Unassigned from project');

            foreach ($removedIds as $remId) {
                $updated = ProjectMemberHistory::where('project_id', $project->id)
                    ->where('user_id', $remId)
                    ->where('status', 'active')
                    ->update([
                        'status'        => 'unassigned',
                        'unassigned_at' => $now,
                        'unassigned_by' => $actorId,
                        'remarks'       => $removeNote,
                        'updated_at'    => $now,
                    ]);

                // Safety fallback if member had no open history row before removal
                if ($updated === 0) {
                    ProjectMemberHistory::create([
                        'project_id'    => $project->id,
                        'user_id'       => $remId,
                        'assigned_by'   => $project->auth_id,
                        'unassigned_by' => $actorId,
                        'assigned_at'   => $project->created_at ?? $now,
                        'unassigned_at' => $now,
                        'status'        => 'unassigned',
                        'remarks'       => $removeNote,
                    ]);
                }
            }

            $removedNames = User::whereIn('id', $removedIds)->pluck('name')->implode(', ');
            Activity::create([
                'auth_id'     => $actorId,
                'company_id'  => Auth::user()->company_id ?? $project->company_id,
                'table_name'  => 'projects',
                'table_id'    => $project->id,
                'operation'   => 'member_unassigned',
                'description' => "Removed {$removedNames} from {$project->project_name}" . ($addedNames ? " (Assigned to: {$addedNames})" : '') . " — historical work & performance preserved.",
            ]);
        }

        // 2. Open new active history rows for newly added / re-added members
        if (!empty($addedIds)) {
            $addNote = $remarks ?: (!empty($removedIds)
                ? 'Assigned to project (Reassignment)'
                : 'Assigned to project');

            foreach ($addedIds as $addId) {
                $alreadyOpen = ProjectMemberHistory::where('project_id', $project->id)
                    ->where('user_id', $addId)
                    ->where('status', 'active')
                    ->exists();

                if (!$alreadyOpen) {
                    ProjectMemberHistory::create([
                        'project_id'    => $project->id,
                        'user_id'       => $addId,
                        'assigned_by'   => $actorId,
                        'unassigned_by' => null,
                        'assigned_at'   => $now,
                        'unassigned_at' => null,
                        'status'        => 'active',
                        'remarks'       => $addNote,
                    ]);
                }
            }

            Activity::create([
                'auth_id'     => $actorId,
                'company_id'  => Auth::user()->company_id ?? $project->company_id,
                'table_name'  => 'projects',
                'table_id'    => $project->id,
                'operation'   => 'member_assigned',
                'description' => "Assigned {$addedNames} to {$project->project_name}",
            ]);
        }
    }

    /**
     * Attach a single member (e.g., when assigning a deliverable/module task) and record history.
     */
    public static function attachMember(
        Project $project,
        int $userId,
        ?int $actorId = null,
        ?string $remarks = 'Assigned via project task'
    ): void {
        $actorId = $actorId ?? Auth::id();

        if (!$project->members()->where('users.id', $userId)->exists()) {
            $project->members()->attach($userId);
        }

        $alreadyOpen = ProjectMemberHistory::where('project_id', $project->id)
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->exists();

        if (!$alreadyOpen) {
            ProjectMemberHistory::create([
                'project_id'    => $project->id,
                'user_id'       => $userId,
                'assigned_by'   => $actorId,
                'unassigned_by' => null,
                'assigned_at'   => now(),
                'unassigned_at' => null,
                'status'        => 'active',
                'remarks'       => $remarks,
            ]);
        }
    }
}
