<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectDeliverable;
use App\Models\ProjectDevModule;
use App\Models\ProjectDmPlan;
use App\Models\ProjectMemberHistory;
use App\Models\ProjectMobileScreen;
use App\Models\ProjectTestCase;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class PerformanceService
{
    /**
     * Calculate comprehensive automatic performance metrics for a single Project.
     */
    public static function calculateProjectPerformance(Project $project): array
    {
        $today = Carbon::today();
        $category = $project->project_category ?? 'other';

        // Load related entities
        $deliverables = ProjectDeliverable::where('project_id', $project->id)->get();
        $dmPlans      = ProjectDmPlan::where('project_id', $project->id)->get();
        $devModules    = ProjectDevModule::where('project_id', $project->id)->get();
        $mobileScreens = ProjectMobileScreen::where('project_id', $project->id)->get();
        $testCases     = ProjectTestCase::where('project_id', $project->id)->get();
        $allTasks      = Task::where('project_id', $project->id)->get();

        // Collect task IDs already represented by a deliverable, dev module, or mobile screen so we don't double-count
        $linkedTaskIds = $deliverables->pluck('task_id')
            ->merge($devModules->pluck('task_id'))
            ->merge($mobileScreens->pluck('app_task_id'))
            ->merge($mobileScreens->pluck('api_task_id'))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $standaloneTasks = $allTasks->reject(fn($t) => in_array($t->id, $linkedTaskIds));

        $totalItems       = 0;
        $completedItems   = 0;
        $onTimeItems      = 0;
        $lateCompleted    = 0;
        $overduePending   = 0;
        $totalRejections  = 0;
        $uploadedAssets   = 0;

        // Track deliverables (DM / HR / Other)
        foreach ($deliverables as $d) {
            $totalItems++;
            $totalRejections += (int)$d->rejection_count;
            if (!empty($d->uploaded_file) || !empty($d->uploaded_link)) {
                $uploadedAssets++;
            }

            $isDone = in_array($d->status, ['approved', 'completed']);
            $due = $d->deadline ? Carbon::parse($d->deadline)->endOfDay() : null;

            if ($isDone) {
                $completedItems++;
                $doneAt = $d->completed_at ? Carbon::parse($d->completed_at) : ($d->updated_at ? Carbon::parse($d->updated_at) : now());
                if (!$due || $doneAt->lte($due)) {
                    $onTimeItems++;
                } else {
                    $lateCompleted++;
                }
            } else {
                if ($due && $today->gt($due)) {
                    $overduePending++;
                }
            }
        }

        // Track development modules
        foreach ($devModules as $m) {
            $totalItems++;
            $isDone = ($m->status === 'completed');
            $due = $m->deadline ? Carbon::parse($m->deadline)->endOfDay() : null;

            if ($isDone) {
                $completedItems++;
                $doneAt = $m->completed_at ? Carbon::parse($m->completed_at) : ($m->updated_at ? Carbon::parse($m->updated_at) : now());
                if (!$due || $doneAt->lte($due)) {
                    $onTimeItems++;
                } else {
                    $lateCompleted++;
                }
            } else {
                if ($due && $today->gt($due)) {
                    $overduePending++;
                }
            }
        }

        // Track Mobile App Screens & Required APIs
        foreach ($mobileScreens as $s) {
            // 1. Mobile Screen item
            $totalItems++;
            $screenDone = ($s->screen_status === 'completed');
            $appDue = $s->app_deadline ? Carbon::parse($s->app_deadline)->endOfDay() : null;
            if ($screenDone) {
                $completedItems++;
                $doneAt = $s->completed_at ? Carbon::parse($s->completed_at) : ($s->updated_at ? Carbon::parse($s->updated_at) : now());
                if (!$appDue || $doneAt->lte($appDue)) $onTimeItems++; else $lateCompleted++;
            } elseif ($appDue && $today->gt($appDue)) {
                $overduePending++;
            }

            // 2. Required API item (if API endpoint/list or API dev assigned)
            if (!empty($s->required_apis) || !empty($s->api_endpoint) || !empty($s->api_assigned_to)) {
                $totalItems++;
                $apiDone = in_array($s->api_status, ['ready', 'integrated']);
                $apiDue = $s->api_deadline ? Carbon::parse($s->api_deadline)->endOfDay() : null;
                if ($apiDone) {
                    $completedItems++;
                    $doneAt = $s->updated_at ? Carbon::parse($s->updated_at) : now();
                    if (!$apiDue || $doneAt->lte($apiDue)) $onTimeItems++; else $lateCompleted++;
                } elseif ($apiDue && $today->gt($apiDue)) {
                    $overduePending++;
                }
            }
        }

        // Track standalone project tasks (created directly in Task module)
        foreach ($standaloneTasks as $t) {
            $totalItems++;
            $isDone = in_array($t->status, ['Complete', 'Closed']);
            $due = $t->to_date ? Carbon::parse($t->to_date)->endOfDay() : null;

            if ($isDone) {
                $completedItems++;
                $doneAt = $t->completed_at ? Carbon::parse($t->completed_at) : ($t->updated_at ? Carbon::parse($t->updated_at) : now());
                if (!$due || $doneAt->lte($due)) {
                    $onTimeItems++;
                } else {
                    $lateCompleted++;
                }
            } else {
                if ($due && $today->gt($due)) {
                    $overduePending++;
                }
            }
        }

        // Project-level deadline cross detection
        $projectDeadline = $project->deadline ? Carbon::parse($project->deadline) : null;
        $isProjectOverdue = false;
        $projectOverdueDays = 0;

        if ($projectDeadline && $project->project_status !== 'completed' && $today->gt($projectDeadline)) {
            $isProjectOverdue = true;
            $projectOverdueDays = (int)$projectDeadline->diffInDays($today);
        }

        // Digital Marketing Target vs Achievement
        $dmStats = [
            'target_videos'    => (int)$dmPlans->sum('target_videos'),
            'target_posters'   => (int)$dmPlans->sum('target_posters'),
            'target_reels'     => (int)$dmPlans->sum('target_reels'),
            'target_other'     => (int)$dmPlans->sum('target_other'),
            'achieved_videos'  => $deliverables->where('category', 'video')->whereIn('status', ['approved', 'completed'])->count(),
            'achieved_posters' => $deliverables->where('category', 'poster')->whereIn('status', ['approved', 'completed'])->count(),
            'achieved_reels'   => $deliverables->where('category', 'reel')->whereIn('status', ['approved', 'completed'])->count(),
            'achieved_other'   => $deliverables->whereNotIn('category', ['video', 'poster', 'reel'])->whereIn('status', ['approved', 'completed'])->count(),
            'rejected_items'   => $deliverables->where('client_status', 'rejected')->count(),
            'total_rejections' => $totalRejections,
            'uploaded_assets'  => $uploadedAssets,
        ];
        $dmStats['total_target'] = $dmStats['target_videos'] + $dmStats['target_posters'] + $dmStats['target_reels'] + $dmStats['target_other'];
        $dmStats['total_achieved'] = $dmStats['achieved_videos'] + $dmStats['achieved_posters'] + $dmStats['achieved_reels'] + $dmStats['achieved_other'];
        $dmStats['target_achievement_pct'] = $dmStats['total_target'] > 0
            ? min(100, round(($dmStats['total_achieved'] / $dmStats['total_target']) * 100))
            : ($totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0);

        // Development Test Case Stats
        $tcTotal   = $testCases->count();
        $tcPassed  = $testCases->where('status', 'passed')->count();
        $tcFailed  = $testCases->where('status', 'failed')->count();
        $tcBlocked = $testCases->where('status', 'blocked')->count();
        $tcPending = $testCases->where('status', 'pending')->count();
        $tcExecuted = $tcPassed + $tcFailed + $tcBlocked;
        $tcPassRate = $tcExecuted > 0 ? round(($tcPassed / $tcExecuted) * 100) : 100;

        $devStats = [
            'total_modules'     => $devModules->count(),
            'completed_modules' => $devModules->where('status', 'completed')->count(),
            'total_screens'     => $mobileScreens->count(),
            'completed_screens' => $mobileScreens->where('screen_status', 'completed')->count(),
            'apis_total'        => $mobileScreens->filter(fn($s) => !empty($s->required_apis) || !empty($s->api_endpoint) || !empty($s->api_assigned_to))->count(),
            'apis_ready'        => $mobileScreens->whereIn('api_status', ['ready', 'integrated'])->count(),
            'tc_total'          => $tcTotal,
            'tc_passed'         => $tcPassed,
            'tc_failed'         => $tcFailed,
            'tc_blocked'        => $tcBlocked,
            'tc_pending'        => $tcPending,
            'tc_pass_rate'      => $tcPassRate,
        ];

        // 1. Completion Score (50% weight)
        if ($category === 'digital_marketing' && $dmStats['total_target'] > 0) {
            $completionScore = $dmStats['target_achievement_pct'];
        } else {
            $completionScore = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;
        }

        // 2. On-Time / Deadline Score (30% weight)
        $evaluatedForDeadline = $onTimeItems + $lateCompleted + $overduePending;
        if ($evaluatedForDeadline > 0) {
            $onTimeScore = round(($onTimeItems / $evaluatedForDeadline) * 100);
        } else {
            $onTimeScore = $isProjectOverdue ? max(0, 100 - min(60, $projectOverdueDays * 5)) : 100;
        }

        // 3. Quality Score (20% weight)
        if ($category === 'digital_marketing') {
            $baseCount = max(1, $deliverables->count());
            $rejectionPenalty = min(100, round(($totalRejections / $baseCount) * 40));
            $qualityScore = max(0, 100 - $rejectionPenalty);
        } elseif ($category === 'development') {
            $qualityScore = $tcPassRate;
        } else {
            $baseCount = max(1, $deliverables->count());
            $rejectionPenalty = min(100, round(($totalRejections / $baseCount) * 40));
            $qualityScore = max(0, 100 - $rejectionPenalty);
        }

        // Project Deadline Cross Penalty (max 25 pts deduction if project deadline is crossed and not completed)
        $deadlinePenalty = $isProjectOverdue ? min(25, $projectOverdueDays * 2) : 0;

        // Overall Score
        if ($totalItems === 0 && $dmStats['total_target'] === 0 && !$isProjectOverdue) {
            $overallScore = 0;
            $hasData = false;
        } else {
            $rawScore = ($completionScore * 0.50) + ($onTimeScore * 0.30) + ($qualityScore * 0.20);
            $overallScore = max(0, min(100, (int)round($rawScore - $deadlinePenalty)));
            $hasData = true;
        }

        [$grade, $badgeColor] = self::gradeFromScore($overallScore, $hasData);

        return [
            'has_data'             => $hasData,
            'overall_score'        => $overallScore,
            'grade'                => $grade,
            'badge_color'          => $badgeColor,
            'completion_score'     => (int)$completionScore,
            'on_time_score'        => (int)$onTimeScore,
            'quality_score'        => (int)$qualityScore,
            'deadline_penalty'     => (int)$deadlinePenalty,
            'total_items'          => $totalItems,
            'completed_items'      => $completedItems,
            'pending_items'        => max(0, $totalItems - $completedItems),
            'on_time_items'        => $onTimeItems,
            'late_completed'       => $lateCompleted,
            'overdue_pending'      => $overduePending,
            'deadline_crossed_cnt' => $lateCompleted + $overduePending,
            'is_project_overdue'   => $isProjectOverdue,
            'project_overdue_days' => $projectOverdueDays,
            'dm_stats'             => $dmStats,
            'dev_stats'            => $devStats,
            'total_tasks'          => $allTasks->count(),
            'completed_tasks'      => $allTasks->whereIn('status', ['Complete', 'Closed'])->count(),
        ];
    }

    /**
     * Calculate performance of every team member inside a specific project.
     */
    public static function calculateProjectTeamPerformance(Project $project): array
    {
        $today = Carbon::today();

        // Active members currently assigned to this project
        $activeMemberIds = $project->members()->pluck('users.id')->map(fn($id) => (int)$id)->toArray();

        // Historical assignment records for this project
        $histories = ProjectMemberHistory::where('project_id', $project->id)
            ->orderByDesc('assigned_at')
            ->orderByDesc('id')
            ->get()
            ->groupBy('user_id');

        // Collect ALL user IDs ever involved in this project (active + former + historical work contributors)
        $mobileScreens = ProjectMobileScreen::where('project_id', $project->id)->get();

        $memberIds = collect($activeMemberIds)
            ->merge($histories->keys())
            ->merge(ProjectDeliverable::where('project_id', $project->id)->pluck('assigned_to'))
            ->merge(ProjectDevModule::where('project_id', $project->id)->pluck('assigned_to'))
            ->merge($mobileScreens->pluck('app_assigned_to'))
            ->merge($mobileScreens->pluck('api_assigned_to'))
            ->merge(Task::where('project_id', $project->id)->pluck('assign_to'))
            ->filter()
            ->map(fn($id) => (int)$id)
            ->unique()
            ->values();

        $users = User::with(['role', 'department'])->whereIn('id', $memberIds)->get();

        $deliverables = ProjectDeliverable::where('project_id', $project->id)->get();
        $devModules   = ProjectDevModule::where('project_id', $project->id)->get();
        $allTasks     = Task::where('project_id', $project->id)->get();

        $linkedTaskIds = $deliverables->pluck('task_id')
            ->merge($devModules->pluck('task_id'))
            ->merge($mobileScreens->pluck('app_task_id'))
            ->merge($mobileScreens->pluck('api_task_id'))
            ->filter()
            ->unique()
            ->all();

        $results = [];

        foreach ($users as $user) {
            $uDeliverables = $deliverables->where('assigned_to', $user->id);
            $uModules      = $devModules->where('assigned_to', $user->id);
            $uTasks        = $allTasks->where('assign_to', $user->id)->reject(fn($t) => in_array($t->id, $linkedTaskIds));

            $assigned = 0;
            $completed = 0;
            $onTime = 0;
            $late = 0;
            $overdue = 0;
            $rejections = 0;
            $uploads = 0;

            foreach ($uDeliverables as $d) {
                $assigned++;
                $rejections += (int)$d->rejection_count;
                if (!empty($d->uploaded_file) || !empty($d->uploaded_link)) {
                    $uploads++;
                }
                $due = $d->deadline ? Carbon::parse($d->deadline)->endOfDay() : null;
                if (in_array($d->status, ['approved', 'completed'])) {
                    $completed++;
                    $doneAt = $d->completed_at ? Carbon::parse($d->completed_at) : Carbon::parse($d->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            foreach ($uModules as $m) {
                $assigned++;
                $due = $m->deadline ? Carbon::parse($m->deadline)->endOfDay() : null;
                if ($m->status === 'completed') {
                    $completed++;
                    $doneAt = $m->completed_at ? Carbon::parse($m->completed_at) : Carbon::parse($m->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            foreach ($mobileScreens->where('app_assigned_to', $user->id) as $s) {
                $assigned++;
                $due = $s->app_deadline ? Carbon::parse($s->app_deadline)->endOfDay() : null;
                if ($s->screen_status === 'completed') {
                    $completed++;
                    $doneAt = $s->completed_at ? Carbon::parse($s->completed_at) : Carbon::parse($s->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            foreach ($mobileScreens->where('api_assigned_to', $user->id) as $s) {
                $assigned++;
                $due = $s->api_deadline ? Carbon::parse($s->api_deadline)->endOfDay() : null;
                if (in_array($s->api_status, ['ready', 'integrated'])) {
                    $completed++;
                    $doneAt = Carbon::parse($s->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            foreach ($uTasks as $t) {
                $assigned++;
                $due = $t->to_date ? Carbon::parse($t->to_date)->endOfDay() : null;
                if (in_array($t->status, ['Complete', 'Closed'])) {
                    $completed++;
                    $doneAt = $t->completed_at ? Carbon::parse($t->completed_at) : Carbon::parse($t->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            $compScore = $assigned > 0 ? round(($completed / $assigned) * 100) : 0;
            $eval = $onTime + $late + $overdue;
            $timeScore = $eval > 0 ? round(($onTime / $eval) * 100) : ($assigned > 0 ? 100 : 0);
            $qualScore = $assigned > 0 ? max(0, 100 - min(100, round(($rejections / $assigned) * 40))) : 100;

            $score = $assigned > 0 ? (int)round(($compScore * 0.50) + ($timeScore * 0.30) + ($qualScore * 0.20)) : 0;
            [$grade, $color] = self::gradeFromScore($score, $assigned > 0);

            $userHist = $histories->get($user->id, collect());
            $latestHist = $userHist->first();
            $isActiveMember = in_array((int)$user->id, $activeMemberIds, true);

            $results[] = [
                'user'             => $user,
                'is_active_member' => $isActiveMember,
                'assigned_at'      => $latestHist?->assigned_at,
                'unassigned_at'    => $isActiveMember ? null : $latestHist?->unassigned_at,
                'duration_label'   => $latestHist?->duration_label ?? '-',
                'stint_count'      => $userHist->count(),
                'assigned'         => $assigned,
                'completed'        => $completed,
                'pending'          => max(0, $assigned - $completed),
                'on_time'          => $onTime,
                'late'             => $late,
                'overdue'          => $overdue,
                'deadline_crossed' => $late + $overdue,
                'rejections'       => $rejections,
                'uploads'          => $uploads,
                'score'            => $score,
                'grade'            => $grade,
                'badge_color'      => $color,
            ];
        }

        // Active members first (highest score first), then former contributors (highest score first)
        usort($results, function ($a, $b) {
            if ($a['is_active_member'] !== $b['is_active_member']) {
                return $b['is_active_member'] <=> $a['is_active_member'];
            }
            return $b['score'] <=> $a['score'];
        });

        return $results;
    }

    /**
     * Calculate overall & project-wise performance for a particular Employee.
     */
    public static function calculateEmployeePerformance(User $employee): array
    {
        $today = Carbon::today();

        // Active projects where employee is currently a member
        $activeProjectIds = Project::whereHas('members', fn($q) => $q->where('users.id', $employee->id))
            ->pluck('id')
            ->map(fn($id) => (int)$id)
            ->toArray();

        // Full assignment history for this employee across all projects (active + former)
        $empHistories = ProjectMemberHistory::where('user_id', $employee->id)
            ->orderByDesc('assigned_at')
            ->orderByDesc('id')
            ->get()
            ->groupBy('project_id');

        // Find ALL projects ever connected to this employee (active + history + historical tasks/deliverables/modules/mobile screens)
        $empAppScreens = ProjectMobileScreen::where('app_assigned_to', $employee->id)->get();
        $empApiScreens = ProjectMobileScreen::where('api_assigned_to', $employee->id)->get();

        $projectIds = collect($activeProjectIds)
            ->merge($empHistories->keys())
            ->merge(ProjectDeliverable::where('assigned_to', $employee->id)->pluck('project_id'))
            ->merge(ProjectDevModule::where('assigned_to', $employee->id)->pluck('project_id'))
            ->merge($empAppScreens->pluck('project_id'))
            ->merge($empApiScreens->pluck('project_id'))
            ->merge(Task::where('assign_to', $employee->id)->whereNotNull('project_id')->pluck('project_id'))
            ->filter()
            ->map(fn($id) => (int)$id)
            ->unique()
            ->values();

        $projects = Project::with('client')->whereIn('id', $projectIds)->orderByDesc('updated_at')->get();

        $deliverablesByProj = ProjectDeliverable::where('assigned_to', $employee->id)->get()->groupBy('project_id');
        $modulesByProj      = ProjectDevModule::where('assigned_to', $employee->id)->get()->groupBy('project_id');
        $appScreensByProj   = $empAppScreens->groupBy('project_id');
        $apiScreensByProj   = $empApiScreens->groupBy('project_id');
        $allEmpTasks        = Task::where('assign_to', $employee->id)->get();

        $linkedTaskIds = ProjectDeliverable::where('assigned_to', $employee->id)->pluck('task_id')
            ->merge(ProjectDevModule::where('assigned_to', $employee->id)->pluck('task_id'))
            ->merge($empAppScreens->pluck('app_task_id'))
            ->merge($empApiScreens->pluck('api_task_id'))
            ->filter()
            ->unique()
            ->all();

        $standaloneTasksByProj = $allEmpTasks
            ->reject(fn($t) => in_array($t->id, $linkedTaskIds))
            ->groupBy(fn($t) => $t->project_id ?? 0);

        $projectBreakdown = [];

        $grandAssigned = 0;
        $grandCompleted = 0;
        $grandOnTime = 0;
        $grandLate = 0;
        $grandOverdue = 0;
        $grandRejections = 0;
        $grandUploads = 0;
        $overdueProjectsCount = 0;

        foreach ($projects as $project) {
            $pDelivs  = $deliverablesByProj->get($project->id, collect());
            $pMods    = $modulesByProj->get($project->id, collect());
            $pTasks   = $standaloneTasksByProj->get($project->id, collect());

            $assigned = 0;
            $completed = 0;
            $onTime = 0;
            $late = 0;
            $overdue = 0;
            $rejections = 0;
            $uploads = 0;

            foreach ($pDelivs as $d) {
                $assigned++;
                $rejections += (int)$d->rejection_count;
                if (!empty($d->uploaded_file) || !empty($d->uploaded_link)) $uploads++;
                $due = $d->deadline ? Carbon::parse($d->deadline)->endOfDay() : null;
                if (in_array($d->status, ['approved', 'completed'])) {
                    $completed++;
                    $doneAt = $d->completed_at ? Carbon::parse($d->completed_at) : Carbon::parse($d->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            foreach ($pMods as $m) {
                $assigned++;
                $due = $m->deadline ? Carbon::parse($m->deadline)->endOfDay() : null;
                if ($m->status === 'completed') {
                    $completed++;
                    $doneAt = $m->completed_at ? Carbon::parse($m->completed_at) : Carbon::parse($m->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            foreach ($appScreensByProj->get($project->id, collect()) as $s) {
                $assigned++;
                $due = $s->app_deadline ? Carbon::parse($s->app_deadline)->endOfDay() : null;
                if ($s->screen_status === 'completed') {
                    $completed++;
                    $doneAt = $s->completed_at ? Carbon::parse($s->completed_at) : Carbon::parse($s->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            foreach ($apiScreensByProj->get($project->id, collect()) as $s) {
                $assigned++;
                $due = $s->api_deadline ? Carbon::parse($s->api_deadline)->endOfDay() : null;
                if (in_array($s->api_status, ['ready', 'integrated'])) {
                    $completed++;
                    $doneAt = Carbon::parse($s->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            foreach ($pTasks as $t) {
                $assigned++;
                $due = $t->to_date ? Carbon::parse($t->to_date)->endOfDay() : null;
                if (in_array($t->status, ['Complete', 'Closed'])) {
                    $completed++;
                    $doneAt = $t->completed_at ? Carbon::parse($t->completed_at) : Carbon::parse($t->updated_at);
                    if (!$due || $doneAt->lte($due)) $onTime++; else $late++;
                } elseif ($due && $today->gt($due)) {
                    $overdue++;
                }
            }

            // Project deadline cross check
            $projDeadline = $project->deadline ? Carbon::parse($project->deadline) : null;
            $isProjOverdue = $projDeadline && $project->project_status !== 'completed' && $today->gt($projDeadline);
            $projOverdueDays = $isProjOverdue ? (int)$projDeadline->diffInDays($today) : 0;
            if ($isProjOverdue) $overdueProjectsCount++;

            $compScore = $assigned > 0 ? round(($completed / $assigned) * 100) : 0;
            $eval = $onTime + $late + $overdue;
            $timeScore = $eval > 0 ? round(($onTime / $eval) * 100) : ($assigned > 0 ? 100 : 0);
            $qualScore = $assigned > 0 ? max(0, 100 - min(100, round(($rejections / $assigned) * 40))) : 100;
            $projPenalty = ($isProjOverdue && $completed < $assigned) ? min(15, $projOverdueDays) : 0;

            $projScore = $assigned > 0
                ? max(0, min(100, (int)round(($compScore * 0.50) + ($timeScore * 0.30) + ($qualScore * 0.20) - $projPenalty)))
                : 0;

            [$pGrade, $pColor] = self::gradeFromScore($projScore, $assigned > 0);

            $pHistList = $empHistories->get($project->id, collect());
            $latestPHist = $pHistList->first();
            $isActiveOnProj = in_array((int)$project->id, $activeProjectIds, true) || (int)$project->auth_id === (int)$employee->id;

            $projectBreakdown[] = [
                'project'              => $project,
                'is_active_member'     => $isActiveOnProj,
                'assigned_at'          => $latestPHist?->assigned_at,
                'unassigned_at'        => $isActiveOnProj ? null : $latestPHist?->unassigned_at,
                'duration_label'       => $latestPHist?->duration_label ?? '-',
                'history_remarks'      => $latestPHist?->remarks,
                'assigned'             => $assigned,
                'completed'            => $completed,
                'pending'              => max(0, $assigned - $completed),
                'on_time'              => $onTime,
                'late'                 => $late,
                'overdue'              => $overdue,
                'deadline_crossed'     => $late + $overdue,
                'rejections'           => $rejections,
                'uploads'              => $uploads,
                'is_project_overdue'   => $isProjOverdue,
                'project_overdue_days' => $projOverdueDays,
                'score'                => $projScore,
                'grade'                => $pGrade,
                'badge_color'          => $pColor,
            ];

            $grandAssigned   += $assigned;
            $grandCompleted  += $completed;
            $grandOnTime     += $onTime;
            $grandLate       += $late;
            $grandOverdue    += $overdue;
            $grandRejections += $rejections;
            $grandUploads    += $uploads;
        }

        // Also include non-project general tasks
        $nonProjectTasks = $standaloneTasksByProj->get(0, collect());
        foreach ($nonProjectTasks as $t) {
            $grandAssigned++;
            $due = $t->to_date ? Carbon::parse($t->to_date)->endOfDay() : null;
            if (in_array($t->status, ['Complete', 'Closed'])) {
                $grandCompleted++;
                $doneAt = $t->completed_at ? Carbon::parse($t->completed_at) : Carbon::parse($t->updated_at);
                if (!$due || $doneAt->lte($due)) $grandOnTime++; else $grandLate++;
            } elseif ($due && $today->gt($due)) {
                $grandOverdue++;
            }
        }

        $compScore = $grandAssigned > 0 ? round(($grandCompleted / $grandAssigned) * 100) : 0;
        $eval = $grandOnTime + $grandLate + $grandOverdue;
        $timeScore = $eval > 0 ? round(($grandOnTime / $eval) * 100) : ($grandAssigned > 0 ? 100 : 0);
        $qualScore = $grandAssigned > 0 ? max(0, 100 - min(100, round(($grandRejections / $grandAssigned) * 40))) : 100;

        $overallScore = $grandAssigned > 0
            ? max(0, min(100, (int)round(($compScore * 0.50) + ($timeScore * 0.30) + ($qualScore * 0.20))))
            : 0;

        [$grade, $badgeColor] = self::gradeFromScore($overallScore, $grandAssigned > 0);

        return [
            'has_data'               => $grandAssigned > 0,
            'overall_score'          => $overallScore,
            'grade'                  => $grade,
            'badge_color'            => $badgeColor,
            'completion_score'       => (int)$compScore,
            'on_time_score'          => (int)$timeScore,
            'quality_score'          => (int)$qualScore,
            'total_projects'         => $projects->count(),
            'overdue_projects_count' => $overdueProjectsCount,
            'total_assigned'         => $grandAssigned,
            'total_completed'        => $grandCompleted,
            'total_pending'          => max(0, $grandAssigned - $grandCompleted),
            'on_time_count'          => $grandOnTime,
            'late_completed_count'   => $grandLate,
            'overdue_pending_count'  => $grandOverdue,
            'deadline_crossed_count' => $grandLate + $grandOverdue,
            'total_rejections'       => $grandRejections,
            'total_uploads'          => $grandUploads,
            'projects'               => $projectBreakdown,
        ];
    }

    public static function gradeFromScore(int $score, bool $hasData): array
    {
        if (!$hasData) {
            return ['N/A', 'secondary'];
        }
        if ($score >= 90) return ['A+ Excellent', 'success'];
        if ($score >= 75) return ['A Good', 'primary'];
        if ($score >= 60) return ['B Average', 'info'];
        if ($score >= 40) return ['C Needs Attention', 'warning'];
        return ['D Critical', 'danger'];
    }
}
