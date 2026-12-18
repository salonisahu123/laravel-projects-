<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Project;
use App\Models\ProjectDeliverable;
use App\Models\ProjectDevModule;
use App\Models\ProjectDmPlan;
use App\Models\ProjectGitLog;
use App\Models\ProjectMobileScreen;
use App\Models\ProjectTestCase;
use App\Models\Task;
use App\Models\User;
use App\Services\PerformanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectPlanningHubController extends Controller
{
    private function getUserPermission(User $authUser): ?Permission
    {
        return Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();
    }

    private function getAccessibleProjects(User $authUser, ?Permission $permission)
    {
        if ($authUser->is_admin === 'CLI') {
            abort(403, 'Internal planning hub is for team members and admins only.');
        }

        $isAdmin = $authUser->is_admin === 'ADM';
        $isCompany = $authUser->is_admin === 'COM';
        $hasAllView = $isAdmin || $isCompany || ($permission && (
            $permission->all_company_view == 2 ||
            $permission->all_project_view == 2 ||
            $permission->performance_view_all == 2
        ));

        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $isGlobal = \App\Services\TenantManager::isGlobalView();

        $query = Project::with(['client:id,name', 'members:id,name']);

        if (!$isGlobal) {
            $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
            $query->where(function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
                if ($targetCompanyId == 102) {
                    $q->orWhereNull('company_id');
                }
            });
        }

        if (!$hasAllView) {
            $uid = (int)$authUser->id;
            $query->where(function ($q) use ($uid) {
                $q->where('auth_id', $uid)
                  ->orWhereHas('members', fn($m) => $m->where('users.id', $uid));
            });
        }

        return $query->orderByDesc('id')->get();
    }

    /**
     * Resolve selected period + its immediate previous period for comparison.
     */
    private function resolvePeriods(string $mode, ?string $weekVal, ?int $monthVal, ?int $yearVal): array
    {
        $now = Carbon::now();

        if ($mode === 'last_week') {
            $start = $now->copy()->subWeek()->startOfWeek(Carbon::MONDAY)->startOfDay();
            $end   = $start->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();
            $prevStart = $start->copy()->subWeek()->startOfDay();
            $prevEnd   = $end->copy()->subWeek()->endOfDay();
            $periodType = 'weekly';
            $label = 'Last Week (' . $start->format('d M') . ' – ' . $end->format('d M Y') . ')';
            $prevLabel = 'Week Before (' . $prevStart->format('d M') . ' – ' . $prevEnd->format('d M') . ')';
        } elseif ($mode === 'custom_week' && $weekVal && preg_match('/^(\d{4})-W(\d{2})$/', $weekVal, $m)) {
            $start = Carbon::now()->setISODate((int)$m[1], (int)$m[2], 1)->startOfDay();
            $end   = $start->copy()->addDays(6)->endOfDay();
            $prevStart = $start->copy()->subWeek()->startOfDay();
            $prevEnd   = $end->copy()->subWeek()->endOfDay();
            $periodType = 'weekly';
            $label = 'Week ' . $m[2] . ' (' . $start->format('d M') . ' – ' . $end->format('d M Y') . ')';
            $prevLabel = 'Prev Week (' . $prevStart->format('d M') . ' – ' . $prevEnd->format('d M') . ')';
        } elseif ($mode === 'this_month') {
            $start = $now->copy()->startOfMonth()->startOfDay();
            $end   = $now->copy()->endOfMonth()->endOfDay();
            $prevStart = $start->copy()->subMonthNoOverflow()->startOfMonth()->startOfDay();
            $prevEnd   = $prevStart->copy()->endOfMonth()->endOfDay();
            $periodType = 'monthly';
            $label = 'This Month (' . $start->format('F Y') . ')';
            $prevLabel = 'Last Month (' . $prevStart->format('M Y') . ')';
        } elseif ($mode === 'last_month') {
            $start = $now->copy()->subMonthNoOverflow()->startOfMonth()->startOfDay();
            $end   = $start->copy()->endOfMonth()->endOfDay();
            $prevStart = $start->copy()->subMonthNoOverflow()->startOfMonth()->startOfDay();
            $prevEnd   = $prevStart->copy()->endOfMonth()->endOfDay();
            $periodType = 'monthly';
            $label = 'Last Month (' . $start->format('F Y') . ')';
            $prevLabel = 'Month Before (' . $prevStart->format('M Y') . ')';
        } elseif ($mode === 'custom_month') {
            $yr = ($yearVal && $yearVal >= 2020 && $yearVal <= 2035) ? $yearVal : $now->year;
            $mo = ($monthVal && $monthVal >= 1 && $monthVal <= 12) ? $monthVal : $now->month;
            $start = Carbon::create($yr, $mo, 1)->startOfDay();
            $end   = $start->copy()->endOfMonth()->endOfDay();
            $prevStart = $start->copy()->subMonthNoOverflow()->startOfMonth()->startOfDay();
            $prevEnd   = $prevStart->copy()->endOfMonth()->endOfDay();
            $periodType = 'monthly';
            $label = $start->format('F Y');
            $prevLabel = 'Prev Month (' . $prevStart->format('M Y') . ')';
        } else {
            // Default: this_week
            $mode = 'this_week';
            $start = $now->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
            $end   = $start->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();
            $prevStart = $start->copy()->subWeek()->startOfDay();
            $prevEnd   = $end->copy()->subWeek()->endOfDay();
            $periodType = 'weekly';
            $label = 'This Week (' . $start->format('d M') . ' – ' . $end->format('d M Y') . ')';
            $prevLabel = 'Last Week (' . $prevStart->format('d M') . ' – ' . $prevEnd->format('d M') . ')';
        }

        return [
            'mode'        => $mode,
            'period_type' => $periodType,
            'start'       => $start,
            'end'         => $end,
            'label'       => $label,
            'prev_start'  => $prevStart,
            'prev_end'    => $prevEnd,
            'prev_label'  => $prevLabel,
            'iso_week'    => $start->format('o-\WW'),
            'month'       => $start->month,
            'year'        => $start->year,
        ];
    }

    /**
     * Evaluate a single project's plan & execution metrics within any [start, end] date window.
     */
    private function evaluateProjectInWindow(
        Project $project,
        Carbon $start,
        Carbon $end,
        $plans,
        $deliverables,
        $modules,
        $screens,
        $testCases,
        $gitLogs,
        $standaloneTasks,
        bool $includeItemsList = true
    ): array {
        $today = Carbon::today();

        // 1. Overlapping Digital Marketing Plans
        $matchingPlans = $plans->filter(function ($pl) use ($start, $end) {
            $ps = $pl->start_date ? Carbon::parse($pl->start_date)->startOfDay() : null;
            $pe = $pl->end_date ? Carbon::parse($pl->end_date)->endOfDay() : null;
            if (!$ps || !$pe) return false;
            return $ps->lte($end) && $pe->gte($start);
        });
        $matchingPlanIds = $matchingPlans->pluck('id')->all();

        // 2. Deliverables scheduled/due in window
        $windowDeliverables = $deliverables->filter(function ($d) use ($start, $end, $matchingPlanIds) {
            $dDate = $d->deliverable_date ? Carbon::parse($d->deliverable_date) : null;
            $dDue  = $d->deadline ? Carbon::parse($d->deadline) : null;
            if ($dDate && $dDate->between($start, $end)) return true;
            if ($dDue && $dDue->between($start, $end)) return true;
            if ($d->plan_id && in_array($d->plan_id, $matchingPlanIds, true)) return true;
            return false;
        });

        // 3. Development Modules scheduled/due/in-progress in window
        $windowModules = $modules->filter(function ($m) use ($start, $end) {
            $due = $m->deadline ? Carbon::parse($m->deadline) : null;
            $crt = $m->created_at ? Carbon::parse($m->created_at) : null;
            $done = $m->completed_at ? Carbon::parse($m->completed_at) : null;
            if ($due && $due->between($start, $end)) return true;
            if ($done && $done->between($start, $end)) return true;
            if (!$due && $crt && $crt->between($start, $end)) return true;
            if ($m->status === 'in_progress' && $crt && $crt->lte($end) && (!$due || $due->gte($start))) return true;
            return false;
        });

        // 4. Mobile App Screens & APIs scheduled/due in window
        $windowScreens = $screens->filter(function ($s) use ($start, $end) {
            $appDue = $s->app_deadline ? Carbon::parse($s->app_deadline) : null;
            $apiDue = $s->api_deadline ? Carbon::parse($s->api_deadline) : null;
            $crt = $s->created_at ? Carbon::parse($s->created_at) : null;
            $done = $s->completed_at ? Carbon::parse($s->completed_at) : null;
            if ($appDue && $appDue->between($start, $end)) return true;
            if ($apiDue && $apiDue->between($start, $end)) return true;
            if ($done && $done->between($start, $end)) return true;
            if (!$appDue && !$apiDue && $crt && $crt->between($start, $end)) return true;
            if (in_array($s->screen_status, ['in_progress'], true) && $crt && $crt->lte($end)) return true;
            return false;
        });

        // 5. Standalone Synced Tasks overlapping window
        $windowTasks = $standaloneTasks->filter(function ($t) use ($start, $end) {
            $from = $t->from_date ? Carbon::parse($t->from_date)->startOfDay() : ($t->created_at ? Carbon::parse($t->created_at)->startOfDay() : null);
            $to   = $t->to_date ? Carbon::parse($t->to_date)->endOfDay() : $from;
            if (!$from) return false;
            return $from->lte($end) && ($to ? $to->gte($start) : true);
        });

        // 6. Git pushes & QA test cases in window
        $windowGit = $gitLogs->filter(function ($g) use ($start, $end) {
            $dt = $g->pushed_at ? Carbon::parse($g->pushed_at) : ($g->created_at ? Carbon::parse($g->created_at) : null);
            return $dt && $dt->between($start, $end);
        });
        $windowQA = $testCases->filter(function ($tc) use ($start, $end) {
            $dt = $tc->updated_at ? Carbon::parse($tc->updated_at) : ($tc->created_at ? Carbon::parse($tc->created_at) : null);
            return $dt && $dt->between($start, $end);
        });

        // Build unified items list & counts
        $items = [];
        $total = 0;
        $completed = 0;
        $onTime = 0;
        $overdue = 0;

        foreach ($windowDeliverables as $d) {
            $total++;
            $isDone = in_array($d->status, ['approved', 'completed'], true);
            $due = $d->deadline ? Carbon::parse($d->deadline)->endOfDay() : null;
            $doneAt = $isDone ? ($d->completed_at ? Carbon::parse($d->completed_at) : ($d->updated_at ? Carbon::parse($d->updated_at) : now())) : null;
            if ($isDone) {
                $completed++;
                if (!$due || ($doneAt && $doneAt->lte($due))) $onTime++;
            } elseif ($due && $today->gt($due)) {
                $overdue++;
            }
            if ($includeItemsList) {
                $items[] = [
                    'kind'     => ucfirst($d->category ?? 'Deliverable'),
                    'kind_cls' => 'bg-purple text-white',
                    'title'    => $d->title,
                    'assignee' => $d->assignee->name ?? 'Unassigned',
                    'due'      => $d->deadline ? Carbon::parse($d->deadline)->format('d M') : ($d->deliverable_date ? Carbon::parse($d->deliverable_date)->format('d M') : '-'),
                    'status'   => ucfirst(str_replace('_', ' ', $d->status ?? 'pending')),
                    'is_done'  => $isDone,
                    'is_late'  => !$isDone && $due && $today->gt($due),
                ];
            }
        }

        foreach ($windowModules as $m) {
            $total++;
            $isDone = $m->status === 'completed';
            $due = $m->deadline ? Carbon::parse($m->deadline)->endOfDay() : null;
            $doneAt = $isDone ? ($m->completed_at ? Carbon::parse($m->completed_at) : ($m->updated_at ? Carbon::parse($m->updated_at) : now())) : null;
            if ($isDone) {
                $completed++;
                if (!$due || ($doneAt && $doneAt->lte($due))) $onTime++;
            } elseif ($due && $today->gt($due)) {
                $overdue++;
            }
            if ($includeItemsList) {
                $items[] = [
                    'kind'     => 'Module: ' . ($m->module_name ?: 'Dev'),
                    'kind_cls' => 'bg-primary text-white',
                    'title'    => $m->functionality_title,
                    'assignee' => $m->assignee->name ?? 'Unassigned',
                    'due'      => $m->deadline ? Carbon::parse($m->deadline)->format('d M') : '-',
                    'status'   => ucfirst(str_replace('_', ' ', $m->status ?? 'pending')),
                    'is_done'  => $isDone,
                    'is_late'  => !$isDone && $due && $today->gt($due),
                ];
            }
        }

        foreach ($windowScreens as $s) {
            $total++;
            $isDone = $s->screen_status === 'completed';
            $due = $s->app_deadline ? Carbon::parse($s->app_deadline)->endOfDay() : null;
            $doneAt = $isDone ? ($s->completed_at ? Carbon::parse($s->completed_at) : ($s->updated_at ? Carbon::parse($s->updated_at) : now())) : null;
            if ($isDone) {
                $completed++;
                if (!$due || ($doneAt && $doneAt->lte($due))) $onTime++;
            } elseif ($due && $today->gt($due)) {
                $overdue++;
            }
            if ($includeItemsList) {
                $items[] = [
                    'kind'     => 'Mobile Screen ' . ($s->screen_code ?: ''),
                    'kind_cls' => 'bg-info text-dark',
                    'title'    => $s->screen_name . ($s->api_status ? ' (API: ' . ucfirst($s->api_status) . ')' : ''),
                    'assignee' => $s->appAssignee->name ?? 'Unassigned',
                    'due'      => $s->app_deadline ? Carbon::parse($s->app_deadline)->format('d M') : '-',
                    'status'   => ucfirst(str_replace('_', ' ', $s->screen_status ?? 'pending')),
                    'is_done'  => $isDone,
                    'is_late'  => !$isDone && $due && $today->gt($due),
                ];
            }
        }

        foreach ($windowTasks as $t) {
            $total++;
            $isDone = in_array($t->status, ['Complete', 'Closed'], true);
            $due = $t->to_date ? Carbon::parse($t->to_date)->endOfDay() : null;
            $doneAt = $isDone ? ($t->completed_at ? Carbon::parse($t->completed_at) : ($t->updated_at ? Carbon::parse($t->updated_at) : now())) : null;
            if ($isDone) {
                $completed++;
                if (!$due || ($doneAt && $doneAt->lte($due))) $onTime++;
            } elseif ($due && $today->gt($due)) {
                $overdue++;
            }
            if ($includeItemsList) {
                $items[] = [
                    'kind'     => 'Task',
                    'kind_cls' => 'bg-secondary text-white',
                    'title'    => $t->title,
                    'assignee' => $t->assignee->name ?? 'Unassigned',
                    'due'      => $t->to_date ? Carbon::parse($t->to_date)->format('d M') : '-',
                    'status'   => $t->status ?? 'Pending',
                    'is_done'  => $isDone,
                    'is_late'  => !$isDone && $due && $today->gt($due),
                ];
            }
        }

        // DM Targets summary for this window
        $dmTargets = [
            'plans_count'      => $matchingPlans->count(),
            'plan_labels'      => $matchingPlans->pluck('period_label')->values()->all(),
            'target_videos'    => (int)$matchingPlans->sum('target_videos'),
            'achieved_videos'  => $windowDeliverables->where('category', 'video')->whereIn('status', ['approved', 'completed'])->count(),
            'target_posters'   => (int)$matchingPlans->sum('target_posters'),
            'achieved_posters' => $windowDeliverables->where('category', 'poster')->whereIn('status', ['approved', 'completed'])->count(),
            'target_reels'     => (int)$matchingPlans->sum('target_reels'),
            'achieved_reels'   => $windowDeliverables->where('category', 'reel')->whereIn('status', ['approved', 'completed'])->count(),
            'target_other'     => (int)$matchingPlans->sum('target_other'),
            'achieved_other'   => $windowDeliverables->whereNotIn('category', ['video', 'poster', 'reel'])->whereIn('status', ['approved', 'completed'])->count(),
        ];

        $hasPlanning = ($matchingPlans->count() > 0 || $total > 0);
        $completionPct = $total > 0 ? round(($completed / $total) * 100, 1) : 0;
        $onTimePct     = $completed > 0 ? round(($onTime / $completed) * 100, 1) : 0;

        return [
            'has_planning'   => $hasPlanning,
            'total_items'    => $total,
            'completed'      => $completed,
            'overdue'        => $overdue,
            'completion_pct' => $completionPct,
            'on_time_pct'    => $onTimePct,
            'dm_targets'     => $dmTargets,
            'git_pushes'     => $windowGit->count(),
            'qa_passed'      => $windowQA->where('status', 'passed')->count(),
            'qa_total'       => $windowQA->count(),
            'items'          => $items,
        ];
    }

    /**
     * Build full Planning Hub JSON payload (Planned Projects, Unplanned Projects, Last Week/Month Comparison).
     */
    private function buildPlanningPayload(User $authUser, ?Permission $permission, Request $request): array
    {
        $mode     = $request->query('mode', 'this_week');
        $category = $request->query('category', 'all');
        $weekVal  = $request->query('week');
        $monthVal = $request->query('month') ? (int)$request->query('month') : null;
        $yearVal  = $request->query('year') ? (int)$request->query('year') : null;
        $includeCompleted = $request->boolean('include_completed', false);

        $periods = $this->resolvePeriods($mode, $weekVal, $monthVal, $yearVal);

        $allProjects = $this->getAccessibleProjects($authUser, $permission);
        $projects = $category === 'all'
            ? $allProjects
            : $allProjects->filter(fn($p) => ($p->project_category ?? 'other') === $category)->values();

        if (!$includeCompleted) {
            $projects = $projects->reject(fn($p) => in_array(strtolower((string)$p->project_status), ['completed', 'cancelled'], true))->values();
        }

        $projectIds = $projects->pluck('id')->all();

        // Batch load all work entities once (zero N+1 queries!)
        $plansByProj   = !empty($projectIds) ? ProjectDmPlan::whereIn('project_id', $projectIds)->get()->groupBy('project_id') : collect();
        $delivByProj   = !empty($projectIds) ? ProjectDeliverable::with('assignee:id,name')->whereIn('project_id', $projectIds)->get()->groupBy('project_id') : collect();
        $modByProj     = !empty($projectIds) ? ProjectDevModule::with('assignee:id,name')->whereIn('project_id', $projectIds)->get()->groupBy('project_id') : collect();
        $screenByProj  = !empty($projectIds) ? ProjectMobileScreen::with(['appAssignee:id,name', 'apiAssignee:id,name'])->whereIn('project_id', $projectIds)->get()->groupBy('project_id') : collect();
        $tcByProj      = !empty($projectIds) ? ProjectTestCase::whereIn('project_id', $projectIds)->get()->groupBy('project_id') : collect();
        $gitByProj     = !empty($projectIds) ? ProjectGitLog::whereIn('project_id', $projectIds)->get()->groupBy('project_id') : collect();
        $tasksByProj   = !empty($projectIds) ? Task::with('assignee:id,name')->whereIn('project_id', $projectIds)->get()->groupBy('project_id') : collect();

        $plannedProjects   = [];
        $unplannedProjects = [];
        $comparisonRows    = [];

        $grandCurTotal     = 0;
        $grandCurCompleted = 0;
        $grandCurOverdue   = 0;
        $grandPrevTotal    = 0;
        $grandPrevCompleted = 0;

        foreach ($projects as $proj) {
            $pid = $proj->id;
            $pPlans   = $plansByProj->get($pid, collect());
            $pDelivs  = $delivByProj->get($pid, collect());
            $pMods    = $modByProj->get($pid, collect());
            $pScreens = $screenByProj->get($pid, collect());
            $pTcs     = $tcByProj->get($pid, collect());
            $pGit     = $gitByProj->get($pid, collect());
            $pTasks   = $tasksByProj->get($pid, collect());

            $linkedTaskIds = $pDelivs->pluck('task_id')
                ->merge($pMods->pluck('task_id'))
                ->merge($pScreens->pluck('app_task_id'))
                ->merge($pScreens->pluck('api_task_id'))
                ->filter()
                ->unique()
                ->all();
            $standaloneTasks = $pTasks->reject(fn($t) => in_array($t->id, $linkedTaskIds));

            $cur = $this->evaluateProjectInWindow(
                $proj, $periods['start'], $periods['end'],
                $pPlans, $pDelivs, $pMods, $pScreens, $pTcs, $pGit, $standaloneTasks, true
            );

            $prev = $this->evaluateProjectInWindow(
                $proj, $periods['prev_start'], $periods['prev_end'],
                $pPlans, $pDelivs, $pMods, $pScreens, $pTcs, $pGit, $standaloneTasks, false
            );

            $overallPerf = PerformanceService::calculateProjectPerformance($proj);

            $grandCurTotal      += $cur['total_items'];
            $grandCurCompleted  += $cur['completed'];
            $grandCurOverdue    += $cur['overdue'];
            $grandPrevTotal     += $prev['total_items'];
            $grandPrevCompleted += $prev['completed'];

            $deltaPct = round($cur['completion_pct'] - $prev['completion_pct'], 1);

            $row = [
                'id'                   => $pid,
                'project_name'         => $proj->project_name,
                'category'             => $proj->project_category ?? 'other',
                'category_label'       => $proj->category_label,
                'category_badge_class' => $proj->category_badge_class,
                'dev_scope_label'      => $proj->development_type_label,
                'client_name'          => $proj->client->name ?? 'Internal',
                'project_status'       => ucfirst(str_replace('_', ' ', $proj->project_status ?? 'pending')),
                'deadline'             => $proj->deadline ? Carbon::parse($proj->deadline)->format('d M Y') : '-',
                'is_project_overdue'   => (bool)$overallPerf['is_project_overdue'],
                'project_overdue_days' => (int)$overallPerf['project_overdue_days'],
                'overall_score'        => (float)$overallPerf['overall_score'],
                'overall_grade'        => $overallPerf['grade'],
                'overall_badge'        => $overallPerf['badge_color'],
                'members_count'        => $proj->members->count(),
                'member_names'         => $proj->members->pluck('name')->implode(', ') ?: 'No members assigned',
                'current'              => $cur,
                'previous'             => [
                    'has_planning'   => $prev['has_planning'],
                    'total_items'    => $prev['total_items'],
                    'completed'      => $prev['completed'],
                    'completion_pct' => $prev['completion_pct'],
                    'on_time_pct'    => $prev['on_time_pct'],
                    'git_pushes'     => $prev['git_pushes'],
                ],
                'delta_pct'            => $deltaPct,
                'workspace_url'        => route('projects.workspace', $pid),
                'chat_url'             => route('project-chats.index', ['project_id' => $pid]),
            ];

            if ($cur['has_planning']) {
                $plannedProjects[] = $row;
            } else {
                $unplannedProjects[] = $row;
            }

            if ($cur['has_planning'] || $prev['has_planning']) {
                $comparisonRows[] = $row;
            }
        }

        // Sort planned projects by highest scheduled workload first
        usort($plannedProjects, fn($a, $b) => $b['current']['total_items'] <=> $a['current']['total_items']);
        // Sort unplanned projects by overdue risk first so urgent missing plans appear on top!
        usort($unplannedProjects, function ($a, $b) {
            if ($a['is_project_overdue'] !== $b['is_project_overdue']) {
                return $b['is_project_overdue'] <=> $a['is_project_overdue'];
            }
            return $b['project_overdue_days'] <=> $a['project_overdue_days'];
        });

        $curExecPct  = $grandCurTotal > 0 ? round(($grandCurCompleted / $grandCurTotal) * 100, 1) : 0;
        $prevExecPct = $grandPrevTotal > 0 ? round(($grandPrevCompleted / $grandPrevTotal) * 100, 1) : 0;

        return [
            'filters' => [
                'mode'              => $periods['mode'],
                'period_type'       => $periods['period_type'],
                'category'          => $category,
                'period_label'      => $periods['label'],
                'prev_label'        => $periods['prev_label'],
                'iso_week'          => $periods['iso_week'],
                'month'             => $periods['month'],
                'year'              => $periods['year'],
                'include_completed' => $includeCompleted,
            ],
            'summary' => [
                'total_projects'     => $projects->count(),
                'planned_count'      => count($plannedProjects),
                'unplanned_count'    => count($unplannedProjects),
                'planned_pct'        => $projects->count() > 0 ? round((count($plannedProjects) / $projects->count()) * 100, 1) : 0,
                'cur_total_items'    => $grandCurTotal,
                'cur_completed'      => $grandCurCompleted,
                'cur_overdue'        => $grandCurOverdue,
                'cur_exec_pct'       => $curExecPct,
                'prev_total_items'   => $grandPrevTotal,
                'prev_completed'     => $grandPrevCompleted,
                'prev_exec_pct'      => $prevExecPct,
                'exec_delta_pct'     => round($curExecPct - $prevExecPct, 1),
            ],
            'planned_projects'   => $plannedProjects,
            'unplanned_projects' => $unplannedProjects,
            'comparison_rows'    => $comparisonRows,
        ];
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission($authUser);
        $initialData = $this->buildPlanningPayload($authUser, $permission, $request);
        $availableYears = range(max(2023, now()->year - 2), now()->year + 1);

        return view('project.planning_hub', [
            'initialData'    => $initialData,
            'availableYears' => $availableYears,
        ]);
    }

    public function data(Request $request)
    {
        $authUser = Auth::user();
        $permission = $this->getUserPermission($authUser);
        $payload = $this->buildPlanningPayload($authUser, $permission, $request);

        return response()->json([
            'success' => true,
            'data'    => $payload,
        ]);
    }
}
