<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Permission;
use App\Models\Project;
use App\Models\ProjectDeliverable;
use App\Models\ProjectDevModule;
use App\Models\ProjectDmPlan;
use App\Models\ProjectGitLog;
use App\Models\ProjectMobileScreen;
use App\Models\ProjectTestCase;
use App\Models\Task;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PerformanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $isAdmin = $authUser->is_admin === 'ADM';

        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser, $activeCompanyId) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $activeCompanyId ?: $authUser->company_id);
            })
            ->first();

        $isGlobal = ($isAdmin || ($permission && $permission->all_company_view == 2)) && ($activeCompanyId === null);

        if (!($isAdmin || $authUser->is_admin === 'COM') && (!$permission || $permission->dash_show != 2)) {
            abort(403, 'No permission');
        }

        $userId = $authUser->id;

        return $this->dashboardData($activeCompanyId, $isGlobal, $userId, $request);
    }

    /**
     * Live AJAX JSON endpoint for Yearly / Monthly / Weekly & Category-wise Dashboard Analytics.
     */
    public function analytics(Request $request)
    {
        $authUser = Auth::user();
        $isAdmin = $authUser->is_admin === 'ADM';

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id);
            })
            ->first();

        if (!($isAdmin || $authUser->is_admin === 'COM') && (!$permission || $permission->dash_show != 2)) {
            return response()->json(['success' => false, 'message' => 'No permission'], 403);
        }

        $period   = in_array($request->query('period'), ['weekly', 'monthly', 'yearly'], true)
            ? $request->query('period')
            : 'monthly';
        $category = in_array($request->query('category'), ['all', 'digital_marketing', 'development', 'hr', 'other'], true)
            ? $request->query('category')
            : 'all';
        $year  = (int)$request->query('year', now()->year);
        $month = (int)$request->query('month', now()->month);
        $week  = $request->query('week', now()->format('o-\WW')); // ISO week e.g. 2026-W47

        if ($year < 2020 || $year > 2035) $year = now()->year;
        if ($month < 1 || $month > 12) $month = now()->month;

        $payload = $this->buildAnalyticsPayload($authUser, $permission, $period, $category, $year, $month, $week);

        return response()->json([
            'success' => true,
            'data'    => $payload,
        ]);
    }

    private function dashboardData($companyId, $isGlobal, $userId, Request $request)
    {
        $authUser = Auth::user();
        $isAdmin = $authUser->is_admin === 'ADM';
        $isCompany = $authUser->is_admin === 'COM';

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser, $companyId) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $companyId ?: $authUser->company_id);
            })
            ->first();

        // USERS (EMPLOYEES)
        $totalEmployee = User::where('is_admin', 'EMP')
            ->when(!$isGlobal, function ($q) use ($companyId, $userId) {
                $q->where(function($sub) use ($companyId) {
                    $sub->where('company_id', $companyId);
                    if ($companyId == 102) {
                        $sub->orWhereNull('company_id');
                    }
                })->where('id', '!=', $userId);
            })
            ->count();

        // CLIENTS
        $totalClient = User::where('is_admin', 'CLI')
            ->when(!$isGlobal, function ($q) use ($companyId) {
                $q->where(function($sub) use ($companyId) {
                    $sub->where('company_id', $companyId);
                    if ($companyId == 102) {
                        $sub->orWhereNull('company_id');
                    }
                });
            })
            ->count();

        // LEADS
        $totalLeads = Lead::when(!$isGlobal, function ($q) use ($companyId, $userId, $permission, $isAdmin, $isCompany) {
            $q->where(function($sub) use ($companyId) {
                $sub->where('company_id', $companyId);
                if ($companyId == 102) {
                    $sub->orWhereNull('company_id');
                }
            });
            if ($isAdmin || $isCompany || ($permission && $permission->all_lead_view == 2)) {
                // full view of this company's leads
            } elseif ($permission && $permission->lead_show == 2) {
                $q->where(function($x) use ($userId) {
                    $x->where('auth_id', $userId)
                      ->orWhere('lead_owner_id', $userId);
                });
            } else {
                $q->whereRaw('0 = 1');
            }
        })->count();

        // TASKS
        $totalTask = Task::when(!$isGlobal, function ($q) use ($companyId, $userId, $permission, $authUser, $isAdmin, $isCompany) {
            $q->where(function($sub) use ($companyId) {
                $sub->where('company_id', $companyId);
                if ($companyId == 102) {
                    $sub->orWhereNull('company_id');
                }
            });
            if ($isAdmin || $isCompany || ($permission && $permission->all_task_view == 2)) {
                // full view of company tasks
            } elseif ($permission && $permission->task_show == 2) {
                $q->where(function ($x) use ($userId, $authUser) {
                    $x->where('auth_id', $userId)
                      ->orWhere('assign_to', $userId)
                      ->orWhereJsonContains('collaborator', (string)$userId);

                    if ($authUser->is_admin === 'CLI') {
                        $x->orWhereHas('project', function ($p) use ($authUser) {
                            $p->where('client_id', $authUser->id);
                        });
                    }
                });
            } else {
                $q->whereRaw('0 = 1');
            }
        })->count();

        // TICKETS
        $totalTicket = Ticket::when(!$isGlobal, function ($q) use ($companyId, $userId, $permission, $isAdmin, $isCompany) {
            $q->where(function($sub) use ($companyId) {
                $sub->where('company_id', $companyId);
                if ($companyId == 102) {
                    $sub->orWhereNull('company_id');
                }
            });
            if ($isAdmin || $isCompany || ($permission && $permission->all_ticket_view == 2)) {
                // full view
            } elseif ($permission && $permission->ticket_show == 2) {
                $q->where(function($x) use ($userId) {
                    $x->where('auth_id', $userId)
                      ->orWhere('staff_id', $userId)
                      ->orWhereJsonContains('assigned_staff_ids', (int)$userId);
                });
            } else {
                $q->whereRaw('0 = 1');
            }
        })->count();

        // PROJECTS
        $totalProject = Project::when(!$isGlobal, function ($q) use ($companyId, $userId, $permission, $authUser, $isAdmin, $isCompany) {
            $q->where(function($sub) use ($companyId) {
                $sub->where('company_id', $companyId);
                if ($companyId == 102) {
                    $sub->orWhereNull('company_id');
                }
            });
            if ($isAdmin || $isCompany || ($permission && $permission->all_project_view == 2)) {
                // full view
            } elseif ($permission && $permission->project_show == 2) {
                $q->where(function ($x) use ($userId, $authUser) {
                    $x->where('auth_id', $userId)
                      ->orWhereHas('members', function ($m) use ($userId) {
                          $m->where('users.id', $userId);
                      });

                    if ($authUser->is_admin === 'CLI') {
                        $x->orWhere('client_id', $authUser->id);
                    }
                });
            } else {
                $q->whereRaw('0 = 1');
            }
        })->count();

        // MEETINGS
        $totalMeeting = Meeting::when(!$isGlobal, function ($q) use ($companyId, $userId, $permission, $isAdmin, $isCompany) {
            $q->where(function($sub) use ($companyId) {
                $sub->where('company_id', $companyId);
                if ($companyId == 102) {
                    $sub->orWhereNull('company_id');
                }
            });
            if ($isAdmin || $isCompany || ($permission && $permission->all_meeting_view == 2)) {
                // full view
            } elseif ($permission && $permission->meeting_show == 2) {
                $q->where(function ($x) use ($userId) {
                    $x->where('auth_id', $userId)
                      ->orWhereHas('attendees', function ($a) use ($userId) {
                          $a->where('user_id', $userId);
                      });
                });
            } else {
                $q->whereRaw('0 = 1');
            }
        })->count();

        // DEPARTMENTS
        $totalDepartment = Department::when(!$isGlobal, function ($q) use ($companyId, $permission, $isAdmin, $isCompany) {
            $q->where(function($sub) use ($companyId) {
                $sub->where('company_id', $companyId);
                if ($companyId == 102) {
                    $sub->orWhereNull('company_id');
                }
            });
            if ($isAdmin || $isCompany || ($permission && $permission->all_department_view == 2)) {
                // all
            } elseif ($permission && $permission->department_show == 2) {
                // show
            } else {
                $q->whereRaw('0 = 1');
            }
        })->count();

        // Initial dynamic analytics payload (default: Monthly, All Projects, current month/year)
        $initPeriod   = in_array($request->query('period'), ['weekly', 'monthly', 'yearly'], true) ? $request->query('period') : 'monthly';
        $initCategory = in_array($request->query('category'), ['all', 'digital_marketing', 'development', 'hr', 'other'], true) ? $request->query('category') : 'all';
        $initYear     = (int)$request->query('year', now()->year);
        $initMonth    = (int)$request->query('month', now()->month);
        $initWeek     = $request->query('week', now()->format('o-\WW'));

        $initialAnalytics = $this->buildAnalyticsPayload($authUser, $permission, $initPeriod, $initCategory, $initYear, $initMonth, $initWeek);

        $availableYears = range(max(2023, now()->year - 2), now()->year + 1);

        return view('dashboard.index', compact(
            'totalEmployee',
            'totalClient',
            'totalTicket',
            'totalLeads',
            'totalProject',
            'totalTask',
            'totalMeeting',
            'totalDepartment',
            'initialAnalytics',
            'initPeriod',
            'initCategory',
            'initYear',
            'initMonth',
            'initWeek',
            'availableYears'
        ));
    }

    /**
     * Resolve all projects accessible to this user for Dashboard Analytics.
     */
    private function getAccessibleProjectsForAnalytics(User $authUser, ?Permission $permission)
    {
        $isAdmin = $authUser->is_admin === 'ADM';
        $isCompany = $authUser->is_admin === 'COM';
        $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
        $isGlobal = ($isAdmin || ($permission && $permission->all_company_view == 2)) && ($activeCompanyId === null);
        $hasAllProjectView = $isGlobal || $isCompany || ($permission && ($permission->all_project_view == 2 || $permission->performance_view_all == 2));

        $query = Project::with(['client', 'members']);

        if (!$isGlobal) {
            $targetCompanyId = $activeCompanyId ?: ($authUser->company_id ?: 102);
            $query->where(function($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
                if ($targetCompanyId == 102) {
                    $q->orWhereNull('company_id');
                }
            });
        }

        if (!$hasAllProjectView) {
            $uid = (int)$authUser->id;
            if ($authUser->is_admin === 'CLI') {
                $query->where('client_id', $uid);
            } else {
                $query->where(function ($q) use ($uid) {
                    $q->where('auth_id', $uid)
                      ->orWhereHas('members', fn($m) => $m->where('users.id', $uid));
                });
            }
        }

        return $query->orderByDesc('id')->get();
    }

    /**
     * Resolve period date range & chart time-buckets for Yearly / Monthly / Weekly analytics.
     */
    private function resolvePeriodBuckets(string $period, int $year, int $month, string $week): array
    {
        $buckets = [];

        if ($period === 'yearly') {
            $start = Carbon::create($year, 1, 1)->startOfDay();
            $end   = Carbon::create($year, 12, 31)->endOfDay();
            $label = 'Year ' . $year;

            for ($m = 1; $m <= 12; $m++) {
                $bStart = Carbon::create($year, $m, 1)->startOfDay();
                $bEnd   = $bStart->copy()->endOfMonth()->endOfDay();
                $buckets[] = [
                    'label' => $bStart->format('M'),
                    'start' => $bStart,
                    'end'   => $bEnd,
                ];
            }
        } elseif ($period === 'weekly') {
            try {
                if (preg_match('/^(\d{4})-W(\d{2})$/', $week, $matches)) {
                    $start = Carbon::now()->setISODate((int)$matches[1], (int)$matches[2], 1)->startOfDay();
                } else {
                    $start = Carbon::now()->startOfWeek(Carbon::MONDAY)->startOfDay();
                }
            } catch (\Throwable $e) {
                $start = Carbon::now()->startOfWeek(Carbon::MONDAY)->startOfDay();
            }
            $end = $start->copy()->addDays(6)->endOfDay();
            $label = 'Week: ' . $start->format('d M') . ' – ' . $end->format('d M Y');

            for ($d = 0; $d < 7; $d++) {
                $day = $start->copy()->addDays($d);
                $buckets[] = [
                    'label' => $day->format('D d M'),
                    'start' => $day->copy()->startOfDay(),
                    'end'   => $day->copy()->endOfDay(),
                ];
            }
        } else {
            // Monthly (default): split month into Week 1..5 buckets
            $start = Carbon::create($year, $month, 1)->startOfDay();
            $end   = $start->copy()->endOfMonth()->endOfDay();
            $label = $start->format('F Y');

            $cursor = $start->copy();
            $wkNum = 1;
            while ($cursor->lte($end)) {
                $bStart = $cursor->copy()->startOfDay();
                $bEnd   = $cursor->copy()->addDays(6)->endOfDay();
                if ($bEnd->gt($end)) {
                    $bEnd = $end->copy();
                }
                $buckets[] = [
                    'label' => 'Wk ' . $wkNum . ' (' . $bStart->format('d') . '-' . $bEnd->format('d') . ')',
                    'start' => $bStart,
                    'end'   => $bEnd,
                ];
                $cursor = $bEnd->copy()->addDay()->startOfDay();
                $wkNum++;
            }
        }

        return [
            'start'   => $start,
            'end'     => $end,
            'label'   => $label,
            'buckets' => $buckets,
        ];
    }

    /**
     * Build complete dynamic analytics payload for Dashboard (Yearly/Monthly/Weekly + DM/Dev/All).
     */
    private function buildAnalyticsPayload(
        User $authUser,
        ?Permission $permission,
        string $period,
        string $category,
        int $year,
        int $month,
        string $week
    ): array {
        $allAccessibleProjects = $this->getAccessibleProjectsForAnalytics($authUser, $permission);
        $range = $this->resolvePeriodBuckets($period, $year, $month, $week);
        $rangeStart = $range['start'];
        $rangeEnd   = $range['end'];
        $buckets    = $range['buckets'];
        $today      = Carbon::today();

        // Filter projects by selected domain category
        $filteredProjects = $category === 'all'
            ? $allAccessibleProjects
            : $allAccessibleProjects->filter(fn($p) => ($p->project_category ?? 'other') === $category)->values();

        $allProjectIds      = $allAccessibleProjects->pluck('id')->all();
        $filteredProjectIds = $filteredProjects->pluck('id')->all();

        // Pre-compute PerformanceService metrics for every accessible project
        $perfByProjectId = [];
        foreach ($allAccessibleProjects as $proj) {
            $perfByProjectId[$proj->id] = PerformanceService::calculateProjectPerformance($proj);
        }

        // Load work entities for filtered projects (for period time-series + domain deep dives)
        $tasks = !empty($filteredProjectIds)
            ? Task::whereIn('project_id', $filteredProjectIds)->get()
            : collect();
        $deliverables = !empty($filteredProjectIds)
            ? ProjectDeliverable::whereIn('project_id', $filteredProjectIds)->get()
            : collect();
        $devModules = !empty($filteredProjectIds)
            ? ProjectDevModule::whereIn('project_id', $filteredProjectIds)->get()
            : collect();
        $mobileScreens = !empty($filteredProjectIds)
            ? ProjectMobileScreen::whereIn('project_id', $filteredProjectIds)->get()
            : collect();
        $testCases = !empty($filteredProjectIds)
            ? ProjectTestCase::whereIn('project_id', $filteredProjectIds)->get()
            : collect();
        $gitLogs = !empty($filteredProjectIds)
            ? ProjectGitLog::whereIn('project_id', $filteredProjectIds)->get()
            : collect();

        // Avoid double-counting linked tasks
        $linkedTaskIds = $deliverables->pluck('task_id')
            ->merge($devModules->pluck('task_id'))
            ->merge($mobileScreens->pluck('app_task_id'))
            ->merge($mobileScreens->pluck('api_task_id'))
            ->filter()
            ->unique()
            ->all();
        $standaloneTasks = $tasks->reject(fn($t) => in_array($t->id, $linkedTaskIds));

        // Normalize all trackable items into uniform events for accurate Yearly/Monthly/Weekly bucketing
        $normalizedItems = [];
        foreach ($deliverables as $d) {
            $isDone = in_array($d->status, ['approved', 'completed'], true);
            $refDate = $d->deliverable_date ? Carbon::parse($d->deliverable_date) : ($d->created_at ? Carbon::parse($d->created_at) : now());
            $doneDate = $isDone ? ($d->completed_at ? Carbon::parse($d->completed_at) : ($d->updated_at ? Carbon::parse($d->updated_at) : $refDate)) : null;
            $due = $d->deadline ? Carbon::parse($d->deadline)->endOfDay() : null;
            $normalizedItems[] = [
                'created_at' => $refDate,
                'done_at'    => $doneDate,
                'is_done'    => $isDone,
                'on_time'    => $isDone && (!$due || ($doneDate && $doneDate->lte($due))),
                'overdue'    => !$isDone && $due && $today->gt($due),
            ];
        }
        foreach ($devModules as $m) {
            $isDone = $m->status === 'completed';
            $refDate = $m->created_at ? Carbon::parse($m->created_at) : now();
            $doneDate = $isDone ? ($m->completed_at ? Carbon::parse($m->completed_at) : ($m->updated_at ? Carbon::parse($m->updated_at) : $refDate)) : null;
            $due = $m->deadline ? Carbon::parse($m->deadline)->endOfDay() : null;
            $normalizedItems[] = [
                'created_at' => $refDate,
                'done_at'    => $doneDate,
                'is_done'    => $isDone,
                'on_time'    => $isDone && (!$due || ($doneDate && $doneDate->lte($due))),
                'overdue'    => !$isDone && $due && $today->gt($due),
            ];
        }
        foreach ($mobileScreens as $s) {
            $isDone = $s->screen_status === 'completed';
            $refDate = $s->created_at ? Carbon::parse($s->created_at) : now();
            $doneDate = $isDone ? ($s->completed_at ? Carbon::parse($s->completed_at) : ($s->updated_at ? Carbon::parse($s->updated_at) : $refDate)) : null;
            $due = $s->app_deadline ? Carbon::parse($s->app_deadline)->endOfDay() : null;
            $normalizedItems[] = [
                'created_at' => $refDate,
                'done_at'    => $doneDate,
                'is_done'    => $isDone,
                'on_time'    => $isDone && (!$due || ($doneDate && $doneDate->lte($due))),
                'overdue'    => !$isDone && $due && $today->gt($due),
            ];
        }
        foreach ($standaloneTasks as $t) {
            $isDone = in_array($t->status, ['Complete', 'Closed'], true);
            $refDate = $t->from_date ? Carbon::parse($t->from_date) : ($t->created_at ? Carbon::parse($t->created_at) : now());
            $doneDate = $isDone ? ($t->completed_at ? Carbon::parse($t->completed_at) : ($t->updated_at ? Carbon::parse($t->updated_at) : $refDate)) : null;
            $due = $t->to_date ? Carbon::parse($t->to_date)->endOfDay() : null;
            $normalizedItems[] = [
                'created_at' => $refDate,
                'done_at'    => $doneDate,
                'is_done'    => $isDone,
                'on_time'    => $isDone && (!$due || ($doneDate && $doneDate->lte($due))),
                'overdue'    => !$isDone && $due && $today->gt($due),
            ];
        }

        // Build Time-Series Trend arrays across the selected Yearly / Monthly / Weekly buckets
        $trendLabels     = [];
        $trendAssigned   = [];
        $trendCompleted  = [];
        $trendPerfPct    = [];
        $trendGitPushes  = [];

        $periodAssignedTotal  = 0;
        $periodCompletedTotal = 0;
        $periodOnTimeTotal    = 0;
        $periodOverdueTotal   = 0;

        foreach ($buckets as $b) {
            $trendLabels[] = $b['label'];
            $bStart = $b['start'];
            $bEnd   = $b['end'];

            $bAssigned  = 0;
            $bCompleted = 0;
            $bOnTime    = 0;

            foreach ($normalizedItems as $it) {
                if ($it['created_at']->between($bStart, $bEnd)) {
                    $bAssigned++;
                }
                if ($it['is_done'] && $it['done_at'] && $it['done_at']->between($bStart, $bEnd)) {
                    $bCompleted++;
                    if ($it['on_time']) {
                        $bOnTime++;
                    }
                }
            }

            $bGit = $gitLogs->filter(function ($g) use ($bStart, $bEnd) {
                $dt = $g->pushed_at ? Carbon::parse($g->pushed_at) : ($g->created_at ? Carbon::parse($g->created_at) : null);
                return $dt && $dt->between($bStart, $bEnd);
            })->count();

            $denom = max($bAssigned, $bCompleted);
            $bPct = $denom > 0 ? round(($bCompleted / $denom) * 100, 1) : 0;

            $trendAssigned[]  = $bAssigned;
            $trendCompleted[] = $bCompleted;
            $trendPerfPct[]   = $bPct;
            $trendGitPushes[] = $bGit;

            $periodAssignedTotal  += $bAssigned;
            $periodCompletedTotal += $bCompleted;
            $periodOnTimeTotal    += $bOnTime;
        }

        foreach ($normalizedItems as $it) {
            if ($it['overdue'] && $it['created_at']->lte($rangeEnd)) {
                $periodOverdueTotal++;
            }
        }

        $periodGitPushesCount = array_sum($trendGitPushes);
        $periodCompletionRate = max($periodAssignedTotal, $periodCompletedTotal) > 0
            ? round(($periodCompletedTotal / max($periodAssignedTotal, $periodCompletedTotal)) * 100, 1)
            : 0;
        $periodOnTimeRate = $periodCompletedTotal > 0
            ? round(($periodOnTimeTotal / $periodCompletedTotal) * 100, 1)
            : 0;

        // Overall Project KPIs & Status Breakdown for filtered projects
        $statusBreakdown = [
            'pending'     => 0,
            'in_progress' => 0,
            'on_hold'     => 0,
            'completed'   => 0,
            'overdue'     => 0,
        ];

        $scoresSum = 0;
        $projectsProgressList = [];
        foreach ($filteredProjects as $proj) {
            $pf = $perfByProjectId[$proj->id];
            $scoresSum += $pf['overall_score'];

            $st = $proj->project_status ?? 'pending';
            if ($st === 'completed') {
                $statusBreakdown['completed']++;
            } elseif ($pf['is_project_overdue']) {
                $statusBreakdown['overdue']++;
            } elseif ($st === 'in_progress') {
                $statusBreakdown['in_progress']++;
            } elseif ($st === 'on_hold') {
                $statusBreakdown['on_hold']++;
            } else {
                $statusBreakdown['pending']++;
            }

            $projectsProgressList[] = [
                'id'                   => $proj->id,
                'project_name'         => $proj->project_name,
                'category'             => $proj->project_category ?? 'other',
                'category_label'       => $proj->category_label,
                'category_badge_class' => $proj->category_badge_class,
                'dev_scope_label'      => $proj->development_type_label,
                'client_name'          => $proj->client->name ?? 'Internal',
                'project_status'       => ucfirst(str_replace('_', ' ', $st)),
                'deadline'             => $proj->deadline ? Carbon::parse($proj->deadline)->format('d M Y') : '-',
                'is_overdue'           => (bool)$pf['is_project_overdue'],
                'overdue_days'         => (int)$pf['project_overdue_days'],
                'overall_score'        => (float)$pf['overall_score'],
                'completion_score'     => (float)$pf['completion_score'],
                'on_time_score'        => (float)$pf['on_time_score'],
                'completed_items'      => (int)$pf['completed_items'],
                'total_items'          => (int)$pf['total_items'],
                'grade'                => $pf['grade'],
                'badge_color'          => $pf['badge_color'],
                'members_count'        => $proj->members->count(),
                'workspace_url'        => route('projects.workspace', $proj->id),
                'chat_url'             => route('project-chats.index', ['project_id' => $proj->id]),
            ];
        }

        $avgPerformanceScore = $filteredProjects->count() > 0
            ? round($scoresSum / $filteredProjects->count(), 1)
            : 0;
        $avgGrade = $avgPerformanceScore >= 90 ? 'Excellent (A+)'
            : ($avgPerformanceScore >= 75 ? 'Good (A)'
            : ($avgPerformanceScore >= 60 ? 'Average (B)'
            : ($avgPerformanceScore >= 40 ? 'Needs Attention (C)' : 'Critical (D)')));
        $avgBadge = $avgPerformanceScore >= 80 ? 'success'
            : ($avgPerformanceScore >= 60 ? 'info'
            : ($avgPerformanceScore >= 40 ? 'warning' : 'danger'));

        // Category-wise Comparative Summary (always computed across ALL accessible projects for comparison!)
        $categorySummary = [];
        foreach (['digital_marketing', 'development', 'hr', 'other'] as $catKey) {
            $catProjs = $allAccessibleProjects->filter(fn($p) => ($p->project_category ?? 'other') === $catKey);
            $cnt = $catProjs->count();
            $catScoreAvg = $cnt > 0
                ? round($catProjs->avg(fn($p) => $perfByProjectId[$p->id]['overall_score']), 1)
                : 0;
            $catCompAvg = $cnt > 0
                ? round($catProjs->avg(fn($p) => $perfByProjectId[$p->id]['completion_score']), 1)
                : 0;
            $catOverdue = $catProjs->filter(fn($p) => $perfByProjectId[$p->id]['is_project_overdue'])->count();

            $categorySummary[$catKey] = [
                'label'            => Project::CATEGORIES[$catKey] ?? ucfirst($catKey),
                'count'            => $cnt,
                'avg_score'        => $catScoreAvg,
                'avg_completion'   => $catCompAvg,
                'overdue_projects' => $catOverdue,
            ];
        }

        // ================= DIGITAL MARKETING DEEP DIVE =================
        $dmProjects = $allAccessibleProjects->filter(fn($p) => ($p->project_category ?? 'other') === 'digital_marketing')->values();
        $dmProjectIds = $dmProjects->pluck('id')->all();

        $dmPlans = !empty($dmProjectIds)
            ? ProjectDmPlan::whereIn('project_id', $dmProjectIds)->get()
            : collect();
        $dmDeliverablesAll = !empty($dmProjectIds)
            ? ProjectDeliverable::whereIn('project_id', $dmProjectIds)->get()
            : collect();

        // Filter DM plans & deliverables relevant to selected period (overlapping plans / deliverables dated in range)
        $dmPlansInPeriod = $dmPlans->filter(function ($pl) use ($rangeStart, $rangeEnd) {
            $ps = $pl->start_date ? Carbon::parse($pl->start_date) : null;
            $pe = $pl->end_date ? Carbon::parse($pl->end_date) : null;
            if (!$ps || !$pe) return true;
            return $ps->lte($rangeEnd) && $pe->gte($rangeStart);
        });
        $dmDelivInPeriod = $dmDeliverablesAll->filter(function ($d) use ($rangeStart, $rangeEnd) {
            $dt = $d->deliverable_date ? Carbon::parse($d->deliverable_date) : ($d->created_at ? Carbon::parse($d->created_at) : null);
            return $dt && $dt->between($rangeStart, $rangeEnd);
        });

        // Fall back to all-time DM totals if selected period has 0 plans so dashboard still shows meaningful targets, while clearly tagging period counts
        $dmTargetVideos  = (int)$dmPlansInPeriod->sum('target_videos');
        $dmTargetPosters = (int)$dmPlansInPeriod->sum('target_posters');
        $dmTargetReels   = (int)$dmPlansInPeriod->sum('target_reels');
        $dmTargetOther   = (int)$dmPlansInPeriod->sum('target_other');

        $dmApprovedVideos  = $dmDelivInPeriod->where('category', 'video')->whereIn('status', ['approved', 'completed'])->count();
        $dmApprovedPosters = $dmDelivInPeriod->where('category', 'poster')->whereIn('status', ['approved', 'completed'])->count();
        $dmApprovedReels   = $dmDelivInPeriod->where('category', 'reel')->whereIn('status', ['approved', 'completed'])->count();
        $dmApprovedOther   = $dmDelivInPeriod->whereNotIn('category', ['video', 'poster', 'reel'])->whereIn('status', ['approved', 'completed'])->count();

        $dmTotalDelivPeriod    = $dmDelivInPeriod->count();
        $dmApprovedPeriod      = $dmDelivInPeriod->whereIn('status', ['approved', 'completed'])->count();
        $dmPendingReviewPeriod = $dmDelivInPeriod->whereIn('status', ['client_review', 'uploaded'])->count();
        $dmRejectedPeriod      = (int)$dmDelivInPeriod->sum('rejection_count');

        $dmProjectsDetail = [];
        foreach ($dmProjects as $dp) {
            $pf = $perfByProjectId[$dp->id];
            $pDelivs = $dmDeliverablesAll->where('project_id', $dp->id);
            $pPlans  = $dmPlans->where('project_id', $dp->id);
            $targetSum = (int)$pPlans->sum('target_videos') + (int)$pPlans->sum('target_posters') + (int)$pPlans->sum('target_reels') + (int)$pPlans->sum('target_other');
            $approvedSum = $pDelivs->whereIn('status', ['approved', 'completed'])->count();
            $rejSum = (int)$pDelivs->sum('rejection_count');

            $dmProjectsDetail[] = [
                'id'            => $dp->id,
                'project_name'  => $dp->project_name,
                'client_name'   => $dp->client->name ?? 'Internal',
                'target_total'  => $targetSum,
                'achieved'      => $approvedSum,
                'total_deliv'   => $pDelivs->count(),
                'rejections'    => $rejSum,
                'completion'    => (float)$pf['completion_score'],
                'overall_score' => (float)$pf['overall_score'],
                'badge_color'   => $pf['badge_color'],
                'grade'         => $pf['grade'],
                'is_overdue'    => (bool)$pf['is_project_overdue'],
                'workspace_url' => route('projects.workspace', $dp->id),
            ];
        }

        $dmMetrics = [
            'projects_count'       => $dmProjects->count(),
            'avg_score'            => $categorySummary['digital_marketing']['avg_score'],
            'targets'              => [
                'videos'  => $dmTargetVideos,
                'posters' => $dmTargetPosters,
                'reels'   => $dmTargetReels,
                'other'   => $dmTargetOther,
            ],
            'achieved'             => [
                'videos'  => $dmApprovedVideos,
                'posters' => $dmApprovedPosters,
                'reels'   => $dmApprovedReels,
                'other'   => $dmApprovedOther,
            ],
            'period_deliverables'  => $dmTotalDelivPeriod,
            'period_approved'      => $dmApprovedPeriod,
            'period_review'        => $dmPendingReviewPeriod,
            'period_rejections'    => $dmRejectedPeriod,
            'all_time_approved'    => $dmDeliverablesAll->whereIn('status', ['approved', 'completed'])->count(),
            'all_time_total'       => $dmDeliverablesAll->count(),
            'projects'             => $dmProjectsDetail,
        ];

        // ================= DEVELOPMENT DEEP DIVE =================
        $devProjects = $allAccessibleProjects->filter(fn($p) => ($p->project_category ?? 'other') === 'development')->values();
        $devProjectIds = $devProjects->pluck('id')->all();

        $allDevMods = !empty($devProjectIds) ? ProjectDevModule::whereIn('project_id', $devProjectIds)->get() : collect();
        $allDevScreens = !empty($devProjectIds) ? ProjectMobileScreen::whereIn('project_id', $devProjectIds)->get() : collect();
        $allDevTests = !empty($devProjectIds) ? ProjectTestCase::whereIn('project_id', $devProjectIds)->get() : collect();
        $allDevGitLogs = !empty($devProjectIds) ? ProjectGitLog::whereIn('project_id', $devProjectIds)->get() : collect();

        $devGitInPeriod = $allDevGitLogs->filter(function ($g) use ($rangeStart, $rangeEnd) {
            $dt = $g->pushed_at ? Carbon::parse($g->pushed_at) : ($g->created_at ? Carbon::parse($g->created_at) : null);
            return $dt && $dt->between($rangeStart, $rangeEnd);
        });

        $devModsTotal = $allDevMods->count();
        $devModsDone  = $allDevMods->where('status', 'completed')->count();
        $devScreensTotal = $allDevScreens->count();
        $devScreensDone  = $allDevScreens->where('screen_status', 'completed')->count();
        $devApisCollection = $allDevScreens->filter(fn($s) => !empty($s->required_apis) || !empty($s->api_endpoint) || !empty($s->api_assigned_to));
        $devApisTotal = $devApisCollection->count();
        $devApisDone  = $devApisCollection->whereIn('api_status', ['ready', 'integrated'])->count();

        $devTestsTotal  = $allDevTests->count();
        $devTestsPassed = $allDevTests->where('status', 'passed')->count();
        $devTestsFailed = $allDevTests->where('status', 'failed')->count();

        $devProjectsDetail = [];
        foreach ($devProjects as $dvp) {
            $pf = $perfByProjectId[$dvp->id];
            $pm = $allDevMods->where('project_id', $dvp->id);
            $ps = $allDevScreens->where('project_id', $dvp->id);
            $pt = $allDevTests->where('project_id', $dvp->id);
            $pg = $devGitInPeriod->where('project_id', $dvp->id);

            $devProjectsDetail[] = [
                'id'            => $dvp->id,
                'project_name'  => $dvp->project_name,
                'scope_label'   => $dvp->development_type_label ?: 'Development',
                'has_mobile'    => (bool)$dvp->has_mobile_app,
                'modules_done'  => $pm->where('status', 'completed')->count(),
                'modules_total' => $pm->count(),
                'screens_done'  => $ps->where('screen_status', 'completed')->count(),
                'screens_total' => $ps->count(),
                'qa_passed'     => $pt->where('status', 'passed')->count(),
                'qa_failed'     => $pt->where('status', 'failed')->count(),
                'qa_total'      => $pt->count(),
                'git_pushes'    => $pg->count(),
                'completion'    => (float)$pf['completion_score'],
                'overall_score' => (float)$pf['overall_score'],
                'badge_color'   => $pf['badge_color'],
                'grade'         => $pf['grade'],
                'is_overdue'    => (bool)$pf['is_project_overdue'],
                'workspace_url' => route('projects.workspace', $dvp->id),
            ];
        }

        $devMetrics = [
            'projects_count'   => $devProjects->count(),
            'avg_score'        => $categorySummary['development']['avg_score'],
            'modules_done'     => $devModsDone,
            'modules_total'    => $devModsTotal,
            'screens_done'     => $devScreensDone,
            'screens_total'    => $devScreensTotal,
            'apis_done'        => $devApisDone,
            'apis_total'       => $devApisTotal,
            'qa_passed'        => $devTestsPassed,
            'qa_failed'        => $devTestsFailed,
            'qa_total'         => $devTestsTotal,
            'git_pushes_period'=> $devGitInPeriod->count(),
            'git_pushes_total' => $allDevGitLogs->count(),
            'projects'         => $devProjectsDetail,
        ];

        // ================= TOP PERFORMING EMPLOYEES (TENANT & ROLE-SCOPED) =================
        $topEmployees = [];
        if ($authUser->is_admin !== 'CLI') {
            $canViewAllEmpPerf = $authUser->is_admin === 'ADM'
                || $authUser->is_admin === 'COM'
                || ($permission && ($permission->all_company_view == 2 || $permission->performance_view_all == 2 || $permission->all_employee_view == 2));

            $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
            $isGlobal = \App\Services\TenantManager::isGlobalView();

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

            if (!$canViewAllEmpPerf) {
                $empQuery->where('id', $authUser->id);
            }

            $emps = $empQuery->take(25)->get();
            foreach ($emps as $e) {
                $ep = PerformanceService::calculateEmployeePerformance($e);
                if ($canViewAllEmpPerf && $ep['total_assigned'] === 0 && count($emps) > 8) {
                    continue;
                }
                $topEmployees[] = [
                    'id'          => $e->id,
                    'name'        => $e->name,
                    'role'        => optional($e->role)->role_name ?? 'Employee',
                    'department'  => optional($e->department)->department_name ?? '-',
                    'score'       => (float)($ep['overall_score'] ?? 0),
                    'grade'       => $ep['grade'] ?? 'N/A',
                    'badge_color' => $ep['badge_color'] ?? 'secondary',
                    'completed'   => (int)($ep['total_completed'] ?? 0),
                    'assigned'    => (int)($ep['total_assigned'] ?? 0),
                    'on_time_pct' => (float)($ep['on_time_score'] ?? 0),
                    'overdue'     => (int)($ep['overdue_pending_count'] ?? 0),
                    'profile_url' => route('employees.show', $e->id),
                ];
            }

            usort($topEmployees, fn($a, $b) => $b['score'] <=> $a['score']);
            $topEmployees = array_slice($topEmployees, 0, 8);
        }

        return [
            'filters' => [
                'period'       => $period,
                'category'     => $category,
                'year'         => $year,
                'month'        => $month,
                'week'         => $week,
                'period_label' => $range['label'],
            ],
            'kpis' => [
                'avg_performance_score' => $avgPerformanceScore,
                'avg_grade'             => $avgGrade,
                'avg_badge'             => $avgBadge,
                'total_projects'        => $filteredProjects->count(),
                'completed_projects'    => $statusBreakdown['completed'],
                'overdue_projects'      => $statusBreakdown['overdue'],
                'period_assigned'       => $periodAssignedTotal,
                'period_completed'      => $periodCompletedTotal,
                'period_completion_pct' => $periodCompletionRate,
                'period_on_time_pct'    => $periodOnTimeRate,
                'period_overdue'        => $periodOverdueTotal,
                'period_git_pushes'     => $periodGitPushesCount,
            ],
            'trend' => [
                'labels'     => $trendLabels,
                'assigned'   => $trendAssigned,
                'completed'  => $trendCompleted,
                'perf_pct'   => $trendPerfPct,
                'git_pushes' => $trendGitPushes,
            ],
            'status_breakdown' => $statusBreakdown,
            'category_summary' => $categorySummary,
            'dm_metrics'       => $dmMetrics,
            'dev_metrics'      => $devMetrics,
            'projects_progress'=> $projectsProgressList,
            'top_employees'    => $topEmployees,
        ];
    }
}
