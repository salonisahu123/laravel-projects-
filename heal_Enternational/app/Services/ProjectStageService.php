<?php
namespace App\Services;

use App\Models\Project;

class ProjectStageService
{
    public function canMove(Project $project, int $newStage): array
    {
        $oldStage = $project->stage_id;

        if ($newStage < $oldStage) {
            return [false, 'Backward movement not allowed'];
        }

        if ($oldStage == 2 && $newStage == 3) {
            if (!$this->has80PercentDocs($project)) {
                return [false, '80% documents required'];
            }
        }

        if ($oldStage == 4 && $newStage == 5) {
            if (!$this->allDocsVerified($project)) {
                return [false, 'All documents must be verified'];
            }
        }

        if ($oldStage == 7 && $newStage == 8) {
            if (empty($project->query_response)) {
                return [false, 'Query response required'];
            }
        }

        return [true, 'OK'];
    }

    public function has80PercentDocs($project)
    {
        $total = $project->documents()->where('is_mandatory', 1)->count();

        $uploaded = $project->documents()
            ->where('is_mandatory', 1)
            ->whereIn('status', ['uploaded','verified'])
            ->count();

        if ($total == 0) return false;

        return (($uploaded / $total) * 100) >= 80;
    }

    public function allDocsVerified($project)
    {
        return $project->documents()
            ->where('status', '!=', 'verified')
            ->count() === 0;
    }

    public function updateStage(Project $project, int $newStage): void
{
    $project->stage_id = $newStage;
    $project->save();
}
}