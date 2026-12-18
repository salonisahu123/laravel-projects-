<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Permission;
use App\Models\Project;
use App\Models\Task;
use App\Models\Timesheet;
use App\Models\User;
use App\Services\TenantManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TimesheetController extends Controller
{
    /**
     * Show calendar for specific member
     */
    public function show($id)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->timesheet_show == 2))) {
            abort(403, 'Unauthorized');
        }

        $tasks = Task::where('auth_id', auth()->id())
            ->whereBetween('created_at', [Carbon::today(), Carbon::tomorrow()])
            ->get(['id', 'title']);

        return view('timesheet.index', [
            'member_id' => $id,
            'tasks'     => $tasks,
        ]);
    }

    /**
     * Timesheet Main Page:
     * - Auto-Managed Employee Activity & Task Work Sessions
     * - Everyday Time Investment Analysis Breakdown (by Project & Category)
     * - Unified Chronological Workday Timeline
     * - Manual Work Log Entry Support
     */
    public function index(Request $request)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->timesheet_show == 2))) {
            abort(403, 'Unauthorized');
        }

        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $isSuperAdmin = ($authUser->is_admin === 'ADM');
        $isCompanyAdmin = ($authUser->is_admin === 'COM');
        $canViewAll = $isSuperAdmin || $isCompanyAdmin || ($permission && $permission->all_timesheet_view == 2);
        $canAdd = $isSuperAdmin || $isCompanyAdmin || ($permission && $permission->timesheet_add == 2);

        // 1. Fetch Authorized Employees for Manager / Admin Dropdown
        $employeesQuery = User::query()->whereIn('is_admin', ['EMP', 'COM', 'ADM']);
        if ($isSuperAdmin) {
            if ($activeCompanyId && $activeCompanyId !== 'all') {
                $employeesQuery->where(function ($q) use ($activeCompanyId) {
                    $q->where('company_id', $activeCompanyId)->orWhere('id', $activeCompanyId);
                });
            }
        } elseif ($isCompanyAdmin) {
            $myCompId = $authUser->id;
            $employeesQuery->where(function ($q) use ($myCompId) {
                $q->where('company_id', $myCompId)->orWhere('id', $myCompId);
            });
        } elseif ($canViewAll) {
            $myCompId = $authUser->company_id ?: 102;
            $employeesQuery->where(function ($q) use ($myCompId) {
                $q->where('company_id', $myCompId)->orWhere('id', $myCompId);
            });
        } else {
            $employeesQuery->where('id', $authUser->id);
        }
        $employees = $employeesQuery->orderBy('name')->get();

        // 2. Selected Employee for Day Timeline Breakdown
        $selectedEmployeeId = $request->query('auth_id');
        if (!$canViewAll) {
            $selectedEmployeeId = $authUser->id;
        } elseif (!$selectedEmployeeId) {
            $latestEntry = Timesheet::latest('date')->first();
            $selectedEmployeeId = $latestEntry ? $latestEntry->auth_id : $authUser->id;
        }
        $selectedEmployee = User::find($selectedEmployeeId) ?: $authUser;

        // 3. Selected Date for Day Timeline
        $latestDateForEmp = Timesheet::where('auth_id', $selectedEmployeeId)->max('date');
        $selectedDate = $request->query('date', $latestDateForEmp ?: Carbon::today()->format('Y-m-d'));

        // 4. Fetch Timesheet Logs for Selected Employee & Date
        $dayLogs = Timesheet::with(['task.project', 'user'])
            ->where('auth_id', $selectedEmployeeId)
            ->whereDate('date', $selectedDate)
            ->orderBy('start_time', 'asc')
            ->get();

        // 5. Fetch Real-time Software Activities for this Employee on this Date
        $dayActivities = Activity::where('auth_id', $selectedEmployeeId)
            ->whereDate('created_at', $selectedDate)
            ->orderBy('created_at', 'asc')
            ->get();

        // 6. Calculate Daily Timesheet Statistics
        $dayTotalSeconds = 0;
        $projectDistribution = [];
        $categoryDistribution = [
            'Development & Coding' => 0,
            'Bug Fixing & Testing' => 0,
            'Documentation & Reviews' => 0,
            'Meetings & Communication' => 0,
            'General & System Activity' => 0,
        ];

        foreach ($dayLogs as $log) {
            $sec = 0;
            if ($log->total_time_each) {
                $parts = explode(':', $log->total_time_each);
                $sec = ((int)($parts[0] ?? 0) * 3600) + ((int)($parts[1] ?? 0) * 60) + (int)($parts[2] ?? 0);
                $dayTotalSeconds += $sec;
            }

            // Project Distribution
            $projName = $log->task?->project?->project_name ?? 'General Work';
            if (!isset($projectDistribution[$projName])) {
                $projectDistribution[$projName] = 0;
            }
            $projectDistribution[$projName] += $sec;

            // Category Distribution
            $title = strtolower(($log->task?->title ?? '') . ' ' . ($log->description ?? ''));
            if (str_contains($title, 'bug') || str_contains($title, 'test') || str_contains($title, 'qa') || str_contains($title, 'fix')) {
                $categoryDistribution['Bug Fixing & Testing'] += $sec;
            } elseif (str_contains($title, 'review') || str_contains($title, 'doc') || str_contains($title, 'report') || str_contains($title, 'pr')) {
                $categoryDistribution['Documentation & Reviews'] += $sec;
            } elseif (str_contains($title, 'meet') || str_contains($title, 'chat') || str_contains($title, 'call') || str_contains($title, 'email')) {
                $categoryDistribution['Meetings & Communication'] += $sec;
            } elseif (str_contains($title, 'dev') || str_contains($title, 'code') || str_contains($title, 'build') || str_contains($title, 'api') || str_contains($title, 'docker') || str_contains($title, 'frontend') || str_contains($title, 'backend')) {
                $categoryDistribution['Development & Coding'] += $sec;
            } else {
                $categoryDistribution['General & System Activity'] += $sec;
            }
        }

        $dayHours = floor($dayTotalSeconds / 3600);
        $dayMinutes = floor(($dayTotalSeconds % 3600) / 60);
        $dayTotalFormatted = ($dayHours > 0 || $dayMinutes > 0) ? "{$dayHours}h {$dayMinutes}m" : "0h 0m";

        // Standard 8-hour workday target
        $targetWorkdaySeconds = 8 * 3600;
        $dayProgressPercent = min(100, round(($dayTotalSeconds / $targetWorkdaySeconds) * 100));

        // Format Project-wise Time Investment Analysis Breakdown
        $projectAnalysis = [];
        $palette = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#06b6d4', '#ec4899'];
        $pIdx = 0;
        foreach ($projectDistribution as $pName => $pSec) {
            $pct = ($dayTotalSeconds > 0) ? round(($pSec / $dayTotalSeconds) * 100) : 0;
            $h = floor($pSec / 3600);
            $m = floor(($pSec % 3600) / 60);
            $projectAnalysis[] = [
                'name'      => $pName,
                'seconds'   => $pSec,
                'formatted' => ($h > 0 || $m > 0) ? "{$h}h {$m}m" : "0m",
                'percent'   => $pct,
                'color'     => $palette[$pIdx % count($palette)],
            ];
            $pIdx++;
        }

        // Format Category Analysis Breakdown
        $categoryAnalysis = [];
        foreach ($categoryDistribution as $catName => $catSec) {
            if ($catSec > 0 || $dayTotalSeconds === 0) {
                $pct = ($dayTotalSeconds > 0) ? round(($catSec / $dayTotalSeconds) * 100) : 0;
                $h = floor($catSec / 3600);
                $m = floor(($catSec % 3600) / 60);
                $categoryAnalysis[] = [
                    'name'      => $catName,
                    'seconds'   => $catSec,
                    'formatted' => ($h > 0 || $m > 0) ? "{$h}h {$m}m" : "0m",
                    'percent'   => $pct,
                ];
            }
        }

        // 7. Determine Full Day Working Span (Earliest action to latest action)
        $allStartTimes = [];
        $allEndTimes = [];

        foreach ($dayLogs as $l) {
            if ($l->start_time) $allStartTimes[] = $l->start_time;
            if ($l->end_time) $allEndTimes[] = $l->end_time;
        }
        foreach ($dayActivities as $act) {
            $timeStr = $act->created_at->format('H:i:s');
            $allStartTimes[] = $timeStr;
            $allEndTimes[] = $timeStr;
        }

        $earliestStart = !empty($allStartTimes) ? min($allStartTimes) : null;
        $latestEnd = !empty($allEndTimes) ? max($allEndTimes) : null;
        $workingSpan = ($earliestStart && $latestEnd)
            ? date('h:i A', strtotime($earliestStart)) . ' - ' . date('h:i A', strtotime($latestEnd))
            : 'No activities logged';

        // 8. Build Unified Chronological Day Timeline (Timesheets + Auto Activities)
        $unifiedTimeline = collect();

        foreach ($dayLogs as $log) {
            $isAuto = str_starts_with($log->timesheet_id ?? '', 'AUTO_');
            $unifiedTimeline->push([
                'type'        => 'timesheet',
                'id'          => $log->id,
                'sort_time'   => $log->start_time ?? '00:00:00',
                'start_time'  => $log->start_time ? date('h:i A', strtotime($log->start_time)) : 'N/A',
                'end_time'    => $log->end_time ? date('h:i A', strtotime($log->end_time)) : 'N/A',
                'duration'    => $log->total_time_each,
                'title'       => $log->task->title ?? ($log->related_to ?? 'Task Activity'),
                'project'     => $log->task?->project?->project_name ?? null,
                'description' => $log->description,
                'document'    => $log->document,
                'status'      => $log->status ?? 'Completed',
                'source'      => $isAuto ? 'auto_task' : 'manual',
            ]);
        }

        // Add standalone system activities to timeline
        foreach ($dayActivities as $act) {
            // Avoid duplicate display if already logged in timesheet description
            $timeStr = $act->created_at->format('h:i A');
            $unifiedTimeline->push([
                'type'        => 'activity',
                'id'          => $act->id,
                'sort_time'   => $act->created_at->format('H:i:s'),
                'start_time'  => $timeStr,
                'end_time'    => null,
                'duration'    => null,
                'title'       => ucfirst(str_replace('_', ' ', $act->table_name ?? 'System')) . ': ' . ucfirst($act->operation ?? 'Action'),
                'project'     => null,
                'description' => $act->description ?? 'System activity recorded',
                'document'    => null,
                'status'      => 'Logged',
                'source'      => 'system_activity',
            ]);
        }

        $unifiedTimeline = $unifiedTimeline->sortBy('sort_time')->values();

        // 9. Navigation Dates
        $currentCarbonDate = Carbon::parse($selectedDate);
        $prevDate = $currentCarbonDate->copy()->subDay()->format('Y-m-d');
        $nextDate = $currentCarbonDate->copy()->addDay()->format('Y-m-d');

        // 10. Projects and Tasks strictly assigned to the selected employee
        $memberProjectIds = DB::table('project_members')
            ->where('member_id', $selectedEmployeeId)
            ->pluck('project_id')
            ->toArray();

        $taskProjectIds = Task::where(function ($q) use ($selectedEmployeeId) {
                $q->where('assign_to', $selectedEmployeeId)
                  ->orWhere('auth_id', $selectedEmployeeId)
                  ->orWhereJsonContains('collaborator', (string)$selectedEmployeeId);
            })
            ->whereNotNull('project_id')
            ->pluck('project_id')
            ->toArray();

        $authProjectIds = Project::where('auth_id', $selectedEmployeeId)
            ->pluck('id')
            ->toArray();

        $assignedProjectIds = array_unique(array_merge($memberProjectIds, $taskProjectIds, $authProjectIds));

        $projectsQuery = Project::where('project_status', '!=', 'cancelled');
        if ($selectedEmployee->is_admin !== 'ADM') {
            $projectsQuery->whereIn('id', $assignedProjectIds);
        }
        $projects = $projectsQuery->orderBy('project_name')->get();

        $tasks = Task::where(function ($q) use ($selectedEmployeeId) {
            $q->where('assign_to', $selectedEmployeeId)
              ->orWhere('auth_id', $selectedEmployeeId)
              ->orWhereJsonContains('collaborator', (string)$selectedEmployeeId);
        })
        ->latest()
        ->take(50)
        ->get(['id', 'title', 'project_id', 'status']);

        return view('timesheet.index2', compact(
            'employees',
            'selectedEmployee',
            'selectedDate',
            'dayLogs',
            'dayActivities',
            'unifiedTimeline',
            'dayTotalFormatted',
            'dayHours',
            'dayMinutes',
            'dayTotalSeconds',
            'dayProgressPercent',
            'workingSpan',
            'projectAnalysis',
            'categoryAnalysis',
            'prevDate',
            'nextDate',
            'projects',
            'tasks',
            'canViewAll',
            'canAdd',
            'permission',
            'isSuperAdmin',
            'isCompanyAdmin'
        ));
    }

    /**
     * Auto-Sync: Synchronize unlogged system activities and task sessions into official timesheets
     */
    public function autoSync(Request $request)
    {
        $authUser = Auth::user();
        $targetUserId = $request->input('auth_id', $authUser->id);
        $targetDate = $request->input('date', date('Y-m-d'));

        // Find active tasks updated on this date with positive total_time
        $tasks = Task::where(function ($q) use ($targetUserId) {
            $q->where('assign_to', $targetUserId)->orWhere('auth_id', $targetUserId);
        })
        ->where(function ($q) use ($targetDate) {
            $q->whereDate('updated_at', $targetDate)->orWhereDate('from_date', $targetDate);
        })
        ->get();

        $syncedCount = 0;
        foreach ($tasks as $task) {
            $exists = Timesheet::where('auth_id', $targetUserId)
                ->where('task_id', $task->id)
                ->whereDate('date', $targetDate)
                ->exists();

            if (!$exists) {
                $seconds = (int)($task->total_time ?? 3600); // default to task duration or 1h
                if ($seconds <= 0) $seconds = 3600;

                $startTime = Carbon::parse($task->started_at ?? '09:30:00');
                $endTime = $startTime->copy()->addSeconds($seconds);
                $duration = sprintf('%02d:%02d:%02d', floor($seconds / 3600), floor(($seconds % 3600) / 60), $seconds % 60);

                Timesheet::create([
                    'timesheet_id'    => 'AUTO_SYNC_' . $task->id . '_' . now()->format('YmdHis'),
                    'company_id'      => $task->company_id ?: ($authUser->company_id ?: 102),
                    'auth_id'         => $targetUserId,
                    'related_to'      => 'Task',
                    'task_id'         => $task->id,
                    'date'            => $targetDate,
                    'start_time'      => $startTime->format('H:i:s'),
                    'end_time'        => $endTime->format('H:i:s'),
                    'total_time_each' => $duration,
                    'description'     => "Auto-synchronized task activity: '{$task->title}' (Status: {$task->status})",
                    'status'          => $task->status === 'Complete' ? 'Completed' : 'In_progress',
                ]);
                $syncedCount++;
            }
        }

        return response()->json([
            'success'      => true,
            'message'      => $syncedCount > 0
                ? "Successfully synchronized {$syncedCount} task activity sessions into timesheet for {$targetDate}."
                : "All task activities for {$targetDate} are already synchronized.",
            'synced_count' => $syncedCount,
        ]);
    }

    /**
     * AJAX: Get projects strictly assigned to a specific employee
     */
    public function getEmployeeProjects($employeeId)
    {
        $user = User::findOrFail($employeeId);

        $memberProjectIds = DB::table('project_members')
            ->where('member_id', $employeeId)
            ->pluck('project_id')
            ->toArray();

        $taskProjectIds = Task::where(function ($q) use ($employeeId) {
                $q->where('assign_to', $employeeId)
                  ->orWhere('auth_id', $employeeId)
                  ->orWhereJsonContains('collaborator', (string)$employeeId);
            })
            ->whereNotNull('project_id')
            ->pluck('project_id')
            ->toArray();

        $authProjectIds = Project::where('auth_id', $employeeId)
            ->pluck('id')
            ->toArray();

        $allProjectIds = array_unique(array_merge($memberProjectIds, $taskProjectIds, $authProjectIds));

        $query = Project::where('project_status', '!=', 'cancelled');
        if ($user->is_admin !== 'ADM') {
            $query->whereIn('id', $allProjectIds);
        }
        $projects = $query->orderBy('project_name')->get(['id', 'project_name']);

        return response()->json([
            'success'  => true,
            'projects' => $projects,
        ]);
    }

    /**
     * AJAX: Get tasks strictly assigned to a specific employee (optionally filtered by project)
     */
    public function getEmployeeTasks(Request $request, $employeeId)
    {
        $projectId = $request->query('project_id');

        $query = Task::query()->where(function ($q) use ($employeeId) {
            $q->where('assign_to', $employeeId)
              ->orWhere('auth_id', $employeeId)
              ->orWhereJsonContains('collaborator', (string)$employeeId);
        });

        if ($projectId && $projectId !== 'all' && $projectId !== 'none') {
            $query->where('project_id', $projectId);
        } elseif ($projectId === 'none') {
            $query->whereNull('project_id');
        }

        $tasks = $query->latest()
            ->take(50)
            ->get(['id', 'title', 'project_id', 'status']);

        return response()->json([
            'success' => true,
            'tasks'   => $tasks,
        ]);
    }

    /**
     * DataTables AJAX Endpoint with Rich Filters & Formatted Columns
     */
    public function getData(Request $request)
    {
        try {
            $authUser = Auth::user();

            $permission = Permission::where('role_id', $authUser->role_id)
                ->where(function ($q) use ($authUser) {
                    $q->whereNull('company_id')
                      ->orWhere('company_id', $authUser->company_id ?: 102);
                })
                ->first();

            if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->timesheet_show == 2))) {
                abort(403);
            }

            $activeCompanyId = TenantManager::getActiveCompanyId();
            $isGlobal = TenantManager::isGlobalView();

            $query = Timesheet::with(['task.project', 'user']);

            // Multi-tenant Security Scoping
            if ($authUser->is_admin == 'ADM') {
                if ($activeCompanyId && $activeCompanyId !== 'all') {
                    $query->where('company_id', $activeCompanyId);
                } elseif (!$isGlobal) {
                    $query->where('company_id', 102);
                }
            } elseif ($authUser->is_admin == 'COM') {
                $query->where('company_id', $authUser->id);
            } elseif ($permission && $permission->all_timesheet_view == 2) {
                $query->where('company_id', $authUser->company_id ?: 102);
            } else {
                $query->where('auth_id', $authUser->id);
            }

            // Filters
            if ($request->filled('auth_id') && $request->auth_id !== 'all') {
                $query->where('auth_id', $request->auth_id);
            }

            if ($request->filled('date')) {
                $query->whereDate('date', $request->date);
            }

            if ($request->filled('from_date')) {
                $query->whereDate('date', '>=', $request->from_date);
            }

            if ($request->filled('to_date')) {
                $query->whereDate('date', '<=', $request->to_date);
            }

            if ($request->filled('project_id') && $request->project_id !== 'all') {
                $query->whereHas('task', function ($tq) use ($request) {
                    $tq->where('project_id', $request->project_id);
                });
            }

            $timesheets = $query->latest('date')->latest('start_time')->get();

            return DataTables::of($timesheets)
                ->addIndexColumn()
                ->addColumn('username', function ($row) {
                    if (!$row->user) return '<span class="text-muted">User #' . $row->auth_id . '</span>';
                    $name = htmlspecialchars($row->user->name);
                    $code = htmlspecialchars($row->user->employee_code ?? 'EMP');
                    $initial = strtoupper(substr($row->user->name, 0, 1));
                    return '
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:30px; height:30px; font-size:11px;">
                                ' . $initial . '
                            </div>
                            <div class="text-truncate" style="max-width: 150px;">
                                <div class="fw-semibold text-dark text-truncate">' . $name . '</div>
                                <div class="text-muted small" style="font-size:10.5px;">' . $code . '</div>
                            </div>
                        </div>
                    ';
                })
                ->addColumn('task_title', function ($row) {
                    $projectName = $row->task?->project?->project_name ?? null;
                    $projectBadge = $projectName
                        ? '<span class="badge bg-info-subtle text-info border border-info-subtle d-inline-block text-truncate mb-1" style="max-width: 160px; font-size:10px;"><i class="ri-folder-line me-0.5"></i>' . htmlspecialchars($projectName) . '</span><br>'
                        : '';
                    $isAuto = str_starts_with($row->timesheet_id ?? '', 'AUTO_');
                    $sourceBadge = $isAuto
                        ? '<span class="badge bg-success-subtle text-success border border-success-subtle mb-1" style="font-size: 9px;"><i class="ri-flashlight-line"></i> Auto-Tracked</span> '
                        : '';
                    $title = htmlspecialchars($row->task->title ?? ($row->related_to ?? 'General Work'));
                    return $projectBadge . $sourceBadge . '<span class="fw-semibold text-dark">' . $title . '</span>';
                })
                ->addColumn('description', function ($row) {
                    $desc = $row->description ?? '-';
                    $plain = strip_tags($desc);
                    $snippet = mb_strlen($plain) > 65 ? mb_substr($plain, 0, 65) . '...' : $plain;
                    $encoded = htmlspecialchars($desc, ENT_QUOTES);
                    $title = htmlspecialchars($row->task->title ?? 'Work Activity Details');

                    return '
                        <div class="d-flex align-items-center justify-content-between gap-1">
                            <span class="text-muted" style="font-size:12px; max-width: 280px; word-break: break-word;">' . htmlspecialchars($snippet) . '</span>
                            <button type="button"
                               class="btn btn-sm btn-light border py-0.5 px-1.5 text-primary view-description flex-shrink-0 ms-1"
                               data-title="' . $title . '"
                               data-description="' . $encoded . '"
                               title="View Full Description">
                               <i class="ri-eye-line"></i>
                            </button>
                        </div>
                    ';
                })
                ->addColumn('start_time', function ($row) {
                    return $row->start_time ? date('h:i A', strtotime($row->start_time)) : '-';
                })
                ->addColumn('end_time', function ($row) {
                    return $row->end_time ? date('h:i A', strtotime($row->end_time)) : '-';
                })
                ->addColumn('total_time_each', function ($row) {
                    if (!$row->total_time_each) return '-';
                    $parts = explode(':', $row->total_time_each);
                    $h = isset($parts[0]) ? (int)$parts[0] : 0;
                    $m = isset($parts[1]) ? (int)$parts[1] : 0;
                    $formatted = ($h > 0 || $m > 0) ? (($h > 0 ? "{$h}h " : "") . ($m > 0 ? "{$m}m" : "")) : $row->total_time_each;
                    return '<span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold px-2 py-1"><i class="ri-time-line me-0.5"></i>' . trim($formatted) . '</span>';
                })
                ->addColumn('date', function ($row) {
                    if (!$row->date) return '-';
                    $ts = strtotime($row->date);
                    return '<div class="fw-semibold text-dark">' . date('d M Y', $ts) . '</div><div class="text-muted small" style="font-size:10px;">' . date('l', $ts) . '</div>';
                })
                ->addColumn('document', function ($row) {
                    if (!$row->document) return '<span class="text-muted small">-</span>';

                    $url = asset('uploads/timesheets/' . $row->document);
                    $ext = strtolower(pathinfo($row->document, PATHINFO_EXTENSION));

                    $icon = match ($ext) {
                        'pdf' => 'ri-file-pdf-fill text-danger',
                        'doc', 'docx' => 'ri-file-word-fill text-primary',
                        'xls', 'xlsx' => 'ri-file-excel-fill text-success',
                        'png', 'jpg', 'jpeg' => 'ri-image-fill text-info',
                        default => 'ri-file-text-line text-secondary',
                    };

                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-light border py-0.5 px-2 text-decoration-none" title="Download Document"><i class="' . $icon . ' me-1"></i>Doc</a>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-sm btn-outline-danger py-0.5 px-1.5 btn-delete-timesheet" data-id="' . $row->id . '" title="Delete this entry">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        </div>
                    ';
                })
                ->rawColumns(['username', 'task_title', 'description', 'total_time_each', 'date', 'document', 'action'])
                ->make(true);

        } catch (\Exception $e) {
            return response()->json([
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Fetch Events for FullCalendar
     */
    public function fetchEvents()
    {
        $authUser = Auth::user();
        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $query = Timesheet::with(['task', 'user']);

        if ($authUser->is_admin == 'ADM') {
            if ($activeCompanyId) {
                $query->where('company_id', $activeCompanyId);
            } elseif (!$isGlobal) {
                $query->where('company_id', 102);
            }
            $timesheets = $query->get();
        } elseif ($authUser->is_admin == 'COM') {
            $timesheets = $query->where('company_id', $authUser->id)->get();
        } else {
            $permission = Permission::where('role_id', $authUser->role_id)
                ->where(function ($q) use ($authUser) {
                    $q->whereNull('company_id')
                      ->orWhere('company_id', $authUser->company_id ?: 102);
                })
                ->first();

            if ($permission && $permission->all_timesheet_view == 2) {
                $timesheets = $query->where('company_id', $authUser->company_id ?: 102)->get();
            } else {
                $timesheets = $query->where('auth_id', $authUser->id)->get();
            }
        }

        $events = $timesheets->map(function ($item) {
            return [
                'id'    => $item->id,
                'title' => ($item->user?->name ? $item->user->name . ': ' : '') . ($item->task->title ?? 'Work Log'),
                'start' => $item->date . 'T' . $item->start_time,
                'end'   => $item->date . 'T' . $item->end_time,
                'extendedProps' => [
                    'task_id'         => $item->task_id,
                    'related_to'      => $item->related_to,
                    'start_time'      => $item->start_time,
                    'end_time'        => $item->end_time,
                    'total_time_each' => $item->total_time_each,
                    'description'     => $item->description,
                    'document'        => $item->document,
                    'status'          => $item->status,
                ],
            ];
        });

        return response()->json($events);
    }

    /**
     * Fetch Summary
     */
    public function fetchSummary(Request $request)
    {
        $start = $request->start;
        $end   = $request->end;

        $authUser = Auth::user();
        $activeCompanyId = TenantManager::getActiveCompanyId();
        $isGlobal = TenantManager::isGlobalView();

        $baseQuery = Timesheet::query();

        if ($authUser->is_admin == 'ADM') {
            if ($activeCompanyId) {
                $baseQuery->where('company_id', $activeCompanyId);
            } elseif (!$isGlobal) {
                $baseQuery->where('company_id', 102);
            }
        } elseif ($authUser->is_admin == 'COM') {
            $baseQuery->where('company_id', $authUser->id);
        } else {
            $permission = Permission::where('role_id', $authUser->role_id)
                ->where(function ($q) use ($authUser) {
                    $q->whereNull('company_id')
                      ->orWhere('company_id', $authUser->company_id ?: 102);
                })
                ->first();

            if ($permission && $permission->all_timesheet_view == 2) {
                $baseQuery->where('company_id', $authUser->company_id ?: 102);
            } elseif ($permission && $permission->timesheet_show == 2) {
                $baseQuery->where('company_id', $authUser->company_id ?: 102)
                          ->where('auth_id', $authUser->id);
            } else {
                $baseQuery->whereRaw('1=0');
            }
        }

        $dailySummary = (clone $baseQuery)
            ->select(
                'date',
                DB::raw('SUM(TIME_TO_SEC(total_time_each)) as total_time')
            )
            ->whereBetween('date', [$start, $end])
            ->groupBy('date')
            ->get();

        $timesheets = (clone $baseQuery)
            ->with(['task', 'user'])
            ->whereBetween('date', [$start, $end])
            ->get();

        $events = $timesheets->map(function ($item) {
            return [
                'id'    => $item->id,
                'title' => ($item->user?->name ? $item->user->name . ': ' : '') . ($item->task->title ?? 'Timesheet'),
                'start' => $item->date . 'T' . $item->start_time,
                'end'   => $item->date . 'T' . $item->end_time,
                'extendedProps' => [
                    'task_id'         => $item->task_id,
                    'related_to'      => $item->related_to,
                    'start_time'      => $item->start_time,
                    'end_time'        => $item->end_time,
                    'total_time_each' => $item->total_time_each,
                    'description'     => $item->description,
                    'document'        => $item->document,
                    'status'          => $item->status,
                ],
            ];
        });

        return response()->json([
            'all'    => $dailySummary,
            'events' => $events,
        ]);
    }

    /**
     * Store new timesheet entry (manual or custom time)
     */
    public function store(Request $request)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->timesheet_add == 2))) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $request->validate([
            'date'       => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required',
        ]);

        $companyId = TenantManager::getActiveCompanyId() ?: 102;
        $targetUserId = ($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM') && $request->filled('auth_id')
            ? $request->auth_id
            : $authUser->id;

        $timesheetCode = 'TIME_' . $targetUserId . '_' . now()->format('YmdHis');

        // Calculate duration if not provided
        $totalTimeEach = $request->total_time_each;
        $diffSeconds = 0;
        if ($request->start_time && $request->end_time) {
            $start = Carbon::parse($request->start_time);
            $end = Carbon::parse($request->end_time);
            $diffSeconds = $end->greaterThanOrEqualTo($start)
                ? $start->diffInSeconds($end)
                : 0;
            if (!$totalTimeEach) {
                $hours = floor($diffSeconds / 3600);
                $mins = floor(($diffSeconds % 3600) / 60);
                $secs = $diffSeconds % 60;
                $totalTimeEach = sprintf('%02d:%02d:%02d', $hours, $mins, $secs);
            }
        }

        // Handle document/file upload
        $timesheetDoc = null;
        $taskFilePath = null;
        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());

            $tsDir = public_path('uploads/timesheets');
            if (!file_exists($tsDir)) {
                @mkdir($tsDir, 0777, true);
            }
            $taskDir = public_path('uploads/tasks');
            if (!file_exists($taskDir)) {
                @mkdir($taskDir, 0777, true);
            }

            $file->move($tsDir, $filename);
            $timesheetDoc = $filename;

            // Also copy to tasks uploads directory for Task list preview/download
            @copy($tsDir . '/' . $filename, $taskDir . '/' . $filename);
            $taskFilePath = 'uploads/tasks/' . $filename;
        }

        // Resolve Task: existing assigned task or newly entered custom task
        $taskId = $request->task_id;
        $createdNewTask = null;
        if (($taskId === 'custom' || !$taskId) && $request->filled('custom_task_title')) {
            $projectId = ($request->project_id && $request->project_id !== 'none') ? $request->project_id : null;
            $relatedTo = $projectId ? 'project' : 'other';

            $defaultLabel = \App\Models\Label::where('table_name', 'tasks')->where('label_name', 'High')->first()
                ?? \App\Models\Label::where('table_name', 'tasks')->first();
            $defaultLabelId = $defaultLabel ? $defaultLabel->id : 6;

            $descHtml = $request->description ? ('<p>' . nl2br(e($request->description)) . '</p>') : '<p>-</p>';

            $newTask = Task::create([
                'company_id'   => $companyId,
                'auth_id'      => $authUser->id,
                'assign_to'    => $targetUserId,
                'collaborator' => [(string)$targetUserId],
                'project_id'   => $projectId,
                'related_to'   => $relatedTo,
                'title'        => $request->custom_task_title,
                'status'       => 'Complete',
                'label_id'     => $defaultLabelId,
                'from_date'    => $request->date,
                'to_date'      => $request->date,
                'total_time'   => (int)$diffSeconds,
                'description'  => $descHtml,
                'file'         => $taskFilePath,
                'completed_at' => now(),
            ]);
            $taskId = $newTask->id;
            $createdNewTask = $newTask;
        } elseif ($taskId && $taskId !== 'custom') {
            // If logged against an existing task, add tracked time and file if attached
            $existingTask = Task::find($taskId);
            if ($existingTask) {
                if ($diffSeconds > 0) {
                    $existingTask->total_time = ((int)$existingTask->total_time) + (int)$diffSeconds;
                }
                if ($taskFilePath && empty($existingTask->file)) {
                    $existingTask->file = $taskFilePath;
                }
                $existingTask->save();
            }
        } elseif ($taskId === 'custom') {
            $taskId = null;
        }

        $formattedStartTime = $request->start_time;
        $formattedEndTime = $request->end_time;
        try {
            $formattedStartTime = Carbon::parse($request->start_time)->format('H:i:s');
            $formattedEndTime = Carbon::parse($request->end_time)->format('H:i:s');
        } catch (\Exception $e) {}

        $timesheet = new Timesheet();
        $timesheet->timesheet_id     = $timesheetCode;
        $timesheet->company_id       = $companyId;
        $timesheet->auth_id          = $targetUserId;
        $timesheet->related_to       = $request->related_to ?? 'Task';
        $timesheet->task_id          = $taskId;
        $timesheet->date             = $request->date;
        $timesheet->start_time       = $formattedStartTime;
        $timesheet->end_time         = $formattedEndTime;
        $timesheet->total_time_each  = $totalTimeEach;
        $timesheet->description      = $request->description;
        $timesheet->status           = $request->status ?? 'Completed';
        if ($timesheetDoc) {
            $timesheet->document     = $timesheetDoc;
        }

        $timesheet->save();

        if ($createdNewTask) {
            Activity::create([
                'auth_id'     => $authUser->id,
                'company_id'  => $companyId,
                'table_name'  => 'tasks',
                'table_id'    => $createdNewTask->id,
                'operation'   => 'create',
                'description' => 'Task Created via Timesheet: ' . $createdNewTask->title,
            ]);
        }

        Activity::create([
            'company_id'  => $companyId,
            'auth_id'     => $authUser->id,
            'table_name'  => 'timesheets',
            'table_id'    => $timesheet->id,
            'operation'   => 'create',
            'description' => 'Logged work on timesheet for date ' . $timesheet->date . ' (' . $totalTimeEach . ')',
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Timesheet work log saved successfully!',
                'timesheet' => $timesheet,
            ]);
        }

        return redirect()->back()->with('success', 'Timesheet work log saved successfully!');
    }

    /**
     * Update timesheet
     */
    public function update(Request $request, $id)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->timesheet_edit == 2))) {
            abort(403);
        }

        $request->validate([
            'date'       => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required',
        ]);

        $timesheet = Timesheet::findOrFail($id);
        $companyId = $timesheet->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);

        $totalTimeEach = $request->total_time_each;
        if (!$totalTimeEach && $request->start_time && $request->end_time) {
            $start = Carbon::parse($request->start_time);
            $end = Carbon::parse($request->end_time);
            $diffSeconds = $end->greaterThanOrEqualTo($start) ? $start->diffInSeconds($end) : 0;
            $totalTimeEach = sprintf('%02d:%02d:%02d', floor($diffSeconds / 3600), floor(($diffSeconds % 3600) / 60), $diffSeconds % 60);
        }

        $timesheet->company_id      = $companyId;
        if ($request->filled('auth_id') && ($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM')) {
            $timesheet->auth_id = $request->auth_id;
        }
        $timesheet->related_to      = $request->related_to ?? $timesheet->related_to;
        $timesheet->task_id         = $request->task_id ?: $timesheet->task_id;
        $timesheet->date            = $request->date;
        try {
            $timesheet->start_time = Carbon::parse($request->start_time)->format('H:i:s');
            $timesheet->end_time   = Carbon::parse($request->end_time)->format('H:i:s');
        } catch (\Exception $e) {
            $timesheet->start_time = $request->start_time;
            $timesheet->end_time   = $request->end_time;
        }
        $timesheet->total_time_each = $totalTimeEach;
        $timesheet->description     = $request->description;
        $timesheet->status          = $request->status ?? $timesheet->status;

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/timesheets'), $filename);
            $timesheet->document = $filename;
        }

        $timesheet->save();

        Activity::create([
            'company_id'  => $companyId,
            'auth_id'     => $authUser->id,
            'table_name'  => 'timesheets',
            'table_id'    => $timesheet->id,
            'operation'   => 'update',
            'description' => 'Updated timesheet for date ' . $timesheet->date,
        ]);

        return response()->json(['success' => true, 'message' => 'Timesheet updated successfully.']);
    }

    /**
     * Delete timesheet entry
     */
    public function destroy($id)
    {
        $authUser = Auth::user();

        $permission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $authUser->company_id ?: 102);
            })
            ->first();

        if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->timesheet_delete == 2))) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $timesheet = Timesheet::findOrFail($id);
        $companyId = $timesheet->company_id ?: (TenantManager::getActiveCompanyId() ?: 102);
        $deletedDate = $timesheet->date;

        $timesheet->delete();

        Activity::create([
            'company_id'  => $companyId,
            'auth_id'     => $authUser->id,
            'table_name'  => 'timesheets',
            'table_id'    => $id,
            'operation'   => 'delete',
            'description' => 'Deleted timesheet of date ' . $deletedDate,
        ]);

        return response()->json(['success' => true, 'message' => 'Timesheet log deleted successfully.']);
    }
}
