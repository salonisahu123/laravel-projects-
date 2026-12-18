<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Project;
use App\Models\User;
use App\Services\PerformanceService;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformanceController extends Controller
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $isAdminOrManager = $authUser->is_admin === 'ADM'
            || $authUser->is_admin === 'COM'
            || ($permission && ($permission->all_project_view == 2 || $permission->all_employee_view == 2 || $permission->performance_view_all == 2));

        // Projects list scoped by role & active company
        $projectsQuery = Project::with(['client', 'members'])->orderByDesc('updated_at');

        if (!$isGlobal) {
            $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
            $projectsQuery->where(function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
                if ($targetCompanyId == 102) {
                    $q->orWhereNull('company_id');
                }
            });
        }

        if ($request->filled('category')) {
            $projectsQuery->where('project_category', $request->category);
        }

        if (!$isAdminOrManager) {
            $projectsQuery->where(function ($q) use ($authUser) {
                $q->where('auth_id', $authUser->id)
                  ->orWhere('client_id', $authUser->id)
                  ->orWhereHas('members', fn($m) => $m->where('users.id', $authUser->id));
            });
        }

        $projects = $projectsQuery->get();
        $projectPerformances = [];
        $overdueProjects = 0;
        $totalScoreSum = 0;
        $scoredProjectsCount = 0;

        foreach ($projects as $project) {
            $perf = PerformanceService::calculateProjectPerformance($project);
            if ($perf['is_project_overdue']) {
                $overdueProjects++;
            }
            if ($perf['has_data']) {
                $totalScoreSum += $perf['overall_score'];
                $scoredProjectsCount++;
            }
            $projectPerformances[] = [
                'project' => $project,
                'perf'    => $perf,
            ];
        }

        usort($projectPerformances, fn($a, $b) => $b['perf']['overall_score'] <=> $a['perf']['overall_score']);

        // Employees performance list scoped to active company
        if ($isAdminOrManager) {
            $empQuery = User::with(['role', 'department'])->where('is_admin', 'EMP');
            if (!$isGlobal) {
                $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
                $empQuery->where(function ($sub) use ($targetCompanyId) {
                    $sub->where('company_id', $targetCompanyId);
                    if ($targetCompanyId == 102) {
                        $sub->orWhereNull('company_id');
                    }
                });
            }
            $employees = $empQuery->orderBy('name')->get();
        } else {
            $employees = User::with(['role', 'department'])->where('id', $authUser->id)->get();
        }

        $employeePerformances = [];
        $empScoreSum = 0;
        $scoredEmpCount = 0;
        $totalDeadlineCrossed = 0;

        foreach ($employees as $emp) {
            $perf = PerformanceService::calculateEmployeePerformance($emp);
            if ($perf['has_data']) {
                $empScoreSum += $perf['overall_score'];
                $scoredEmpCount++;
            }
            $totalDeadlineCrossed += $perf['deadline_crossed_count'];
            $employeePerformances[] = [
                'employee' => $emp,
                'perf'     => $perf,
            ];
        }

        usort($employeePerformances, fn($a, $b) => $b['perf']['overall_score'] <=> $a['perf']['overall_score']);

        $summary = [
            'total_projects'          => $projects->count(),
            'overdue_projects'        => $overdueProjects,
            'avg_project_score'       => $scoredProjectsCount > 0 ? round($totalScoreSum / $scoredProjectsCount) : 0,
            'total_employees'         => $employees->count(),
            'avg_employee_score'      => $scoredEmpCount > 0 ? round($empScoreSum / $scoredEmpCount) : 0,
            'total_deadline_crossed'  => $totalDeadlineCrossed,
            'top_employee'            => !empty($employeePerformances) && $employeePerformances[0]['perf']['has_data']
                ? $employeePerformances[0]
                : null,
        ];

        $selectedCategory = $request->category ?? '';

        return view('performance.index', compact(
            'projectPerformances',
            'employeePerformances',
            'summary',
            'selectedCategory',
            'isAdminOrManager'
        ));
    }
}
