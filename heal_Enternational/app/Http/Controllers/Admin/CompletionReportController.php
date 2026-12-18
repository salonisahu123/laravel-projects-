<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\PermissionHelper;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCompletionReport;
use Illuminate\Support\Facades\Auth;

class CompletionReportController extends Controller
{
    public function index()
    {
        if (
            !PermissionHelper::hasPermission('Completion Reports', 'view_all') &&
            !PermissionHelper::hasPermission('Completion Reports', 'view_own')
        ) {
            return PermissionHelper::deny();
        }

        $query = ProjectCompletionReport::with([
            'project.company',
            'project.client',
            'generatedBy',
        ]);

        /*
        |--------------------------------------------------------------------------
        | View Own Reports
        |--------------------------------------------------------------------------
        | Client → own project reports
        | Staff → assigned project reports
        */
        if (
            PermissionHelper::hasPermission('Completion Reports', 'view_own') &&
            !PermissionHelper::hasPermission('Completion Reports', 'view_all')
        ) {
            $user = auth()->user();

            $query->whereHas('project', function ($projectQuery) use ($user) {
                if ($user->role_id == 4) {
                    $projectQuery->where('client_id', $user->id);
                } else {
                    $projectQuery
                        ->whereNotNull('assigned_staff_ids')
                        ->whereJsonContains(
                            'assigned_staff_ids',
                            (string) $user->id
                        );
                }
            });
        }

        $reports = $query->latest()->get();

        return view('admin.completion-reports.index', compact('reports'));
    }

    public function show($id)
    {
        if (
            !PermissionHelper::hasPermission('Completion Reports', 'view_all') &&
            !PermissionHelper::hasPermission('Completion Reports', 'view_own')
        ) {
            return PermissionHelper::deny();
        }

        $report = ProjectCompletionReport::with([
            'project.company',
            'project.client',
            'generatedBy',
        ])->findOrFail($id);

        if (!$this->canAccessProject($report->project)) {
            return PermissionHelper::deny();
        }

        return view('admin.completion-reports.show', compact('report'));
    }

    public function printReport($id)
    {
        if (!PermissionHelper::hasPermission('Completion Reports', 'download_report')) {
            return PermissionHelper::deny();
        }

        $report = ProjectCompletionReport::with([
            'project.company',
            'project.client',
            'generatedBy',
        ])->findOrFail($id);

        if (!$this->canAccessProject($report->project)) {
            return PermissionHelper::deny();
        }

        return view('admin.completion-reports.print', compact('report'));
    }

    public function generate($projectId)
    {
        if (!PermissionHelper::hasPermission('Completion Reports', 'generate_report')) {
            return PermissionHelper::deny();
        }

        $project = Project::findOrFail($projectId);

        if (!$this->canAccessProject($project)) {
            return PermissionHelper::deny();
        }

        if (
            $project->stage_id != 9 ||
            $project->final_decision !== 'approved'
        ) {
            return back()->with(
                'error',
                'Completion report can only be generated after project approval.'
            );
        }

        $report = ProjectCompletionReport::firstOrCreate(
            [
                'project_id' => $project->id,
            ],
            [
                'generated_by' => Auth::id(),
                'report_no' => 'CR-' . now()->year . '-' . $project->id,
                'remarks' => 'Project completed successfully.',
            ]
        );

        return redirect()
            ->route('admin.completion-reports.show', $report->id)
            ->with('success', 'Completion report generated successfully.');
    }

    private function canAccessProject(Project $project): bool
    {
        if (PermissionHelper::hasPermission('Completion Reports', 'view_all')) {
            return true;
        }

        if (!PermissionHelper::hasPermission('Completion Reports', 'view_own')) {
            return false;
        }

        $user = auth()->user();

        // Client can access only own project report
        if ($user->role_id == 4) {
            return (int) $project->client_id === (int) $user->id;
        }

        // Staff can access reports only for assigned projects
        $staffIds = $project->assigned_staff_ids ?? [];

        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }

        if (!is_array($staffIds)) {
            $staffIds = [];
        }

        return in_array(
            (string) $user->id,
            array_map('strval', $staffIds)
        );
    }
}

