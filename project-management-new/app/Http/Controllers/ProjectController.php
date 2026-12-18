<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use App\Models\Permission;
use App\Models\User;
use App\Models\Team;
use App\Models\Label;
use App\Models\Activity;
use App\Services\PerformanceService;
use App\Services\ProjectAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{

public function index()
{
    $authUser = Auth::user();
    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();

    if ($authUser->is_admin == 'ADM' && $isGlobal) {

        $projects = Project::with('label', 'client', 'members')
            ->orderBy('updated_at', 'desc')
            ->get();

    } else {

        $targetCompanyId = $activeCompanyId ?: 102;
        $userPermission = Permission::where('role_id', $authUser->role_id)
            ->where(function ($q) use ($authUser, $targetCompanyId) {
                $q->whereNull('company_id')
                  ->orWhere('company_id', $targetCompanyId);
            })
            ->first();

        if ($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($userPermission && $userPermission->all_project_view == 2)) {

            $projects = Project::where(function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                    if ($targetCompanyId == 102) {
                        $q->orWhereNull('company_id');
                    }
                })
                ->with('label', 'client', 'members')
                ->orderBy('updated_at', 'desc')
                ->get();

        } elseif (
            ($userPermission && $userPermission->project_show == 2)
            || $authUser->is_admin == 'CLI'
        ) {

            // Own + Assigned + Client Projects (Company safe)
            $projects = Project::where(function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                    if ($targetCompanyId == 102) {
                        $q->orWhereNull('company_id');
                    }
                })
                ->with('label', 'client', 'members')
                ->where(function ($q) use ($authUser) {

                    // Own created projects
                    $q->where('auth_id', $authUser->id)

                      // Assigned member projects
                      ->orWhereHas('members', function ($m) use ($authUser) {
                          $m->where('users.id', $authUser->id);
                      })

                      // Client own projects
                      ->orWhere('client_id', $authUser->id);

                })
                ->orderBy('updated_at', 'desc')
                ->get();
        } else {

            $projects = collect();
        }
    }

    $projectPerformances = [];
    foreach ($projects as $proj) {
        $projectPerformances[$proj->id] = PerformanceService::calculateProjectPerformance($proj);
    }

    return view('project.index', compact('projects', 'projectPerformances'));
}


/* ================= CREATE ================= */
public function create()
{
    $authUser = Auth::user();

    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->project_add == 2))) {
        abort(403);
    }

    $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;

    $clients = User::where('company_id', $targetCompanyId)
        ->where('is_admin', 'CLI')
        ->get();

    $members = User::where('company_id', $targetCompanyId)
        ->where('is_admin', 'EMP')
        ->get();

    $labels = Label::where(function ($q) use ($targetCompanyId) {
            $q->whereNull('company_id')->orWhere('company_id', $targetCompanyId);
        })
        ->where('table_name', 'projects')
        ->get();
        
    $teams = Team::where(function ($q) use ($targetCompanyId) {
            $q->whereNull('company_id')->orWhere('company_id', $targetCompanyId);
        })->get();

    return view('project.create', compact('clients', 'members', 'labels','teams'));
}

/* ================= STORE ================= */
public function store(Request $request)
{
    $authUser = Auth::user();

    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->project_add == 2))) {
        abort(403);
    }

    /* ================= VALIDATION ================= */
    $validated = $request->validate([
        'project_name' => 'required|string',
        'project_type' => 'required|in:internal,client',
        'project_category' => 'required|in:digital_marketing,development,hr,other',
        'development_scopes' => 'nullable|array',
        'development_scopes.*' => 'in:static_website,dynamic_website,website_mobile_app,only_mobile_app,only_software,web,mobile_app,admin_api,other',
        'development_type' => 'nullable|string|max:150',
        'git_repo_url' => 'nullable|string|max:500',
        'git_mobile_repo_url' => 'nullable|string|max:500',
        'client_id' => 'nullable|exists:users,id|required_if:project_type,client',
        'start_date' => 'required|date',
        'deadline' => 'required|date|after_or_equal:start_date',
        'label_id' => 'nullable|exists:labels,id',
        'description' => 'nullable|string',
        
        'assign_type' => 'required|in:members,team',

        'member_ids' => 'nullable|array',
        'member_ids.*' => 'exists:users,id',

        'team_id' => 'nullable|exists:teams,id',

        'project_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png,zip|max:20480',
    ]);

    /* ================= FILE UPLOAD ================= */
    if ($request->hasFile('project_file')) {

        $file = $request->file('project_file');
        $filename = time() . '_' . $file->getClientOriginalName();

        $path = public_path('uploads/projects_file');

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $file->move($path, $filename);

        $validated['project_file'] = 'uploads/projects_file/' . $filename;
    }

    /* ================= FINAL MEMBER LOGIC (FIXED) ================= */
    $memberIds = [];

    if ($request->assign_type === 'team') {

        $memberIds = DB::table('team_members')
            ->where('team_id', $request->team_id)
            ->pluck('employee_id')
            ->toArray();

        // ✅ TEAM SELECT HAI → TEAM ID SAVE
        $validated['team_id'] = $request->team_id;

    } elseif ($request->assign_type === 'members') {

        $memberIds = $request->input('member_ids', []);

        // ✅ MEMBERS SELECT HAI → TEAM NULL
        $validated['team_id'] = null;
    }

    // CLEAN DATA (IMPORTANT)
    $memberIds = array_values(array_unique(array_filter($memberIds)));

    /* ================= PROJECT DATA ================= */
    $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;
    $validated['auth_id'] = Auth::id();
    $validated['company_id'] = $targetCompanyId;
    $validated['assign_type'] = $request->assign_type;
    $validated['development_type'] = ($request->project_category === 'development' && $request->filled('development_scopes'))
        ? implode(',', array_values(array_unique($request->input('development_scopes', []))))
        : ($request->project_category === 'development' ? ($request->input('development_type') ?: null) : null);
    if ($request->project_category !== 'development') {
        $validated['git_repo_url'] = null;
        $validated['git_mobile_repo_url'] = null;
    }
    unset($validated['development_scopes']);

    /* ================= CREATE PROJECT ================= */
    $project = Project::create($validated);

    /* ================= SYNC MEMBERS & LOG HISTORY ================= */
    ProjectAssignmentService::syncMembers($project, $memberIds, Auth::id(), 'Initial project assignment');

    /* ================= ACTIVITY LOG ================= */
    Activity::create([
        'auth_id' => Auth::id(),
        'company_id' => $targetCompanyId,
        'table_name' => 'projects',
        'table_id' => $project->id,
        'operation' => 'create',
        'description' => 'Created project: ' . $project->project_name,
    ]);

    return redirect()->route('projects.index')->with('success', 'Project created successfully.');
}


/* ================= EDIT ================= */
public function edit(Project $project)
{
    $authUser = Auth::user();

    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$project->company_id === (int)$authUser->id;
    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->project_edit == 2))) {
        abort(403);
    }

    $targetCompanyId = $project->company_id ?: (\App\Services\TenantManager::getActiveCompanyId() ?: 102);

    $clients = User::where('company_id', $targetCompanyId)
        ->where('is_admin', 'CLI')
        ->get();

    $members = User::where('company_id', $targetCompanyId)
        ->where('is_admin', 'EMP')
        ->get();

    $labels = Label::where(function ($q) use ($targetCompanyId) {
            $q->whereNull('company_id')->orWhere('company_id', $targetCompanyId);
        })
        ->where('table_name', 'projects')
        ->get();

    $teams = Team::where(function ($q) use ($targetCompanyId) {
            $q->whereNull('company_id')->orWhere('company_id', $targetCompanyId);
        })->get();
    
    $teamId = DB::table('project_members')
    ->where('project_id', $project->id)
    ->whereNotNull('team_id')
    ->value('team_id');

    $project->load('members');

    return view('project.edit', compact('project', 'clients', 'members', 'labels', 'teams', 'teamId'));

   
}


/* ================= SHOW (permission added) ================= */
// public function show(Project $project)
// {
//     $authUser = Auth::user();

//     $permission = Permission::where('role_id', $authUser->role_id)
//         ->where(function ($q) use ($authUser) {
//             $q->whereNull('company_id')
//               ->orWhere('company_id', $authUser->company_id);
//         })
//         ->first();

//     if (!($authUser->is_admin == 'ADM' || ($permission && $permission->project_show == 2))) {
//         abort(403);
//     }

//      $project->load('auth', 'client', 'label', 'members');

//     $tasks = Task::where('project_id', $project->id)
//         ->where('related_to', 'project')
//         ->with('assignee')
//         ->paginate(5)
//         ->through(function ($task) {

//             $seconds = is_numeric($task->total_time) ? (int)$task->total_time : 0;

//             $task->time_formatted =
//                 floor($seconds / 3600) . 'h ' .
//                 floor(($seconds % 3600) / 60) . 'm';

//             return $task;
//         });

//     $allTasks = Task::where('project_id', $project->id)
//         ->where('related_to', 'project')
//         ->get();

//     $projectDeadline = Carbon::parse($project->deadline);
//     $today = Carbon::today();

//     $todayTasks = $allTasks->filter(function ($task) use ($today) {
//         return Carbon::parse($task->to_date)->eq($today);
//     })->count();

//     $memberStatusData = Task::where('project_id', $project->id)
//         ->where('related_to', 'project')
//         ->join('users', 'tasks.assign_to', '=', 'users.id')
//         ->select('users.name', 'tasks.status', DB::raw('count(*) as total'))
//         ->groupBy('users.name', 'tasks.status')
//         ->get();

//     $members = [];

//     foreach ($memberStatusData as $data) {
//         $members[$data->name][$data->status] = $data->total;
//     }

//     $memberNames = array_keys($members);

//     $statusesList = ['Pending','To do','In Progress','Review','Hold','Complete','Closed'];

//     $datasets = [];

//     foreach ($statusesList as $status) {
//         $data = [];

//         foreach ($memberNames as $member) {
//             $data[] = $members[$member][$status] ?? 0;
//         }

//         $datasets[] = [
//             'label' => $status,
//             'data' => $data,
//         ];
//     }

//     $overdueCount = $allTasks->filter(function ($task) use ($today) {
//         return !in_array($task->status, ['Complete', 'Closed'])
//             && Carbon::parse($task->to_date)->lt($today);
//     })->count();

//     $onTime = $allTasks->filter(function ($task) {
//         return $task->status == 'Complete'
//             && $task->completed_at
//             && Carbon::parse($task->completed_at)->toDateString()
//                 <= Carbon::parse($task->to_date)->toDateString();
//     })->count();

//     $lateCompleted = $allTasks->filter(function ($task) {
//         return $task->status == 'Complete'
//             && $task->completed_at
//             && Carbon::parse($task->completed_at)->toDateString()
//                 > Carbon::parse($task->to_date)->toDateString();
//     })->count();

//     $pendingLate = $overdueCount;

//     $postDeadlineTasks = $allTasks->filter(function ($task) use ($projectDeadline) {
//         return Carbon::parse($task->created_at)->toDateString() >
//               $projectDeadline->toDateString();
//     })->count();

//     $permission = DB::table('permissions')
//         ->where('role_id', Auth::user()->role_id)
//         ->first();

//     $totalTasks = $allTasks->count();
//     $completedTasks = $allTasks->where('status', 'Complete')->count();

//     $completedPercent = $totalTasks > 0 
//         ? round(($completedTasks / $totalTasks) * 100) 
//         : 0;

//     $pendingPercent = 100 - $completedPercent;

//     return view('project.show', compact(
//         'project','tasks','permission','memberNames','datasets',
//         'overdueCount','todayTasks','onTime','lateCompleted',
//         'pendingLate','postDeadlineTasks','completedPercent',
//         'pendingPercent','completedTasks','totalTasks'
//     ));
// }

public function show(Project $project)
{
    $authUser = Auth::user();

    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    $isAdmin = $authUser->is_admin == 'ADM';
    $isCompany = $authUser->is_admin == 'COM' && (int)$project->company_id === (int)$authUser->id;
    $hasAllView = $permission && $permission->all_project_view == 2;
    $isClient = $authUser->is_admin == 'CLI' && (int)$project->client_id === (int)$authUser->id;
    $isActiveMember = $project->members()->where('users.id', $authUser->id)->exists()
        || (int)$project->auth_id === (int)$authUser->id;

    if (!($isAdmin || $isCompany || $hasAllView || $isClient || $isActiveMember)) {
        abort(403, 'You are not authorized to view this project.');
    }

    $project->load('auth', 'client', 'label', 'members');

    // ================= TASK LIST =================
    $tasks = Task::where('project_id', $project->id)
        ->where('related_to', 'project')
        ->with('assignee')
        ->paginate(5)
        ->through(function ($task) {

            $seconds = is_numeric($task->total_time) ? (int)$task->total_time : 0;

            $task->time_formatted =
                floor($seconds / 3600) . 'h ' .
                floor(($seconds % 3600) / 60) . 'm';

            return $task;
        });

    // ================= ALL TASKS =================
    $allTasks = Task::where('project_id', $project->id)
        ->where('related_to', 'project')
        ->get();

    $projectDeadline = Carbon::parse($project->deadline);
    $today = Carbon::today();

    // ================= TODAY TASKS =================
    $todayTasks = $allTasks->filter(function ($task) use ($today) {
        return Carbon::parse($task->to_date)->isSameDay($today);
    })->count();

    // ================= GRAPH DATA (FIXED STATUS MATCH) =================
    $memberStatusData = Task::where('project_id', $project->id)
        ->where('related_to', 'project')
        ->join('users', 'tasks.assign_to', '=', 'users.id')
        ->select('users.id','users.name','tasks.status', DB::raw('count(*) as total'))
        ->groupBy('users.id','users.name','tasks.status')
        ->get();

    $members = [];

    foreach ($memberStatusData as $data) {
        $members[$data->name][$data->status] = $data->total;
    }

    $memberNames = array_keys($members);

    // 🔥 FIX: status match DB values (Complete vs Closed issue handled)
    $statusesList = ['Pending','To do','In Progress','Review','Hold','Complete','Closed'];

    $datasets = [];

    foreach ($statusesList as $status) {
        $data = [];

        foreach ($memberNames as $member) {
            $data[] = $members[$member][$status] ?? 0;
        }

        $datasets[] = [
            'label' => $status,
            'data' => $data,
        ];
    }

    // ================= OVERDUE =================
    $overdueCount = $allTasks->filter(function ($task) use ($today) {
        return !in_array($task->status, ['Complete', 'Closed'])
            && Carbon::parse($task->to_date)->lt($today);
    })->count();

    // ================= ON TIME (FIXED STATUS) =================
    $onTime = $allTasks->filter(function ($task) {
        return in_array($task->status, ['Complete','Closed'])
            && $task->completed_at
            && Carbon::parse($task->completed_at)->toDateString()
                <= Carbon::parse($task->to_date)->toDateString();
    })->count();

    // ================= LATE COMPLETED =================
    $lateCompleted = $allTasks->filter(function ($task) {
        return in_array($task->status, ['Complete','Closed'])
            && $task->completed_at
            && Carbon::parse($task->completed_at)->toDateString()
                > Carbon::parse($task->to_date)->toDateString();
    })->count();

    $pendingLate = $overdueCount;

    // ================= POST DEADLINE =================
    $postDeadlineTasks = $allTasks->filter(function ($task) use ($projectDeadline) {
        return Carbon::parse($task->created_at)->toDateString() >
              $projectDeadline->toDateString();
    })->count();

    // ================= PERMISSION =================
    $permission = DB::table('permissions')
        ->where('role_id', Auth::user()->role_id)
        ->first();

    // ================= PROGRESS (FIXED STATUS ISSUE) =================
    $totalTasks = $allTasks->count();

    $completedTasks = $allTasks->whereIn('status', ['Complete','Closed'])->count();

    $completedPercent = $totalTasks > 0
        ? round(($completedTasks / $totalTasks) * 100)
        : 0;

    $pendingPercent = 100 - $completedPercent;

    $performance = PerformanceService::calculateProjectPerformance($project);
    $teamPerformance = PerformanceService::calculateProjectTeamPerformance($project);

    // ================= RETURN =================
    return view('project.show', compact(
        'project','tasks','permission','memberNames','datasets',
        'overdueCount','todayTasks','onTime','lateCompleted',
        'pendingLate','postDeadlineTasks','completedPercent',
        'pendingPercent','completedTasks','totalTasks',
        'performance','teamPerformance'
    ));
}

/* ================= UPDATE STATUS (RESTORED + permission added) ================= */
public function updateStatus(Request $request, Project $project)
{
    $authUser = Auth::user();

    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$project->company_id === (int)$authUser->id;
    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->project_status_change == 2))) {
        abort(403);
    }

    $validated = $request->validate([
        'status' => 'required|in:pending,in_progress,completed,on_hold,cancelled'
    ]);

    $project->project_status = $validated['status'];
    $project->save();

    Activity::create([
        'auth_id' => Auth::id(),
        'company_id' => $project->company_id ?: 102,
        'table_name' => 'projects',
        'table_id' => $project->id,
        'operation' => 'updated_status',
        'description' => 'Updated project status: ' . $project->project_status,
    ]);

    return response()->json(['message' => 'Status updated successfully']);
}


/* ================= UPDATE ================= */
public function update(Request $request, Project $project)
{
    $authUser = Auth::user();

    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$project->company_id === (int)$authUser->id;
    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->project_edit == 2))) {
        abort(403);
    }

    /* ================= VALIDATION ================= */
    $validated = $request->validate([
        'project_name' => 'required|string',
        'project_type' => 'required|in:internal,client',
        'project_category' => 'required|in:digital_marketing,development,hr,other',
        'development_scopes' => 'nullable|array',
        'development_scopes.*' => 'in:static_website,dynamic_website,website_mobile_app,only_mobile_app,only_software,web,mobile_app,admin_api,other',
        'development_type' => 'nullable|string|max:150',
        'git_repo_url' => 'nullable|string|max:500',
        'git_mobile_repo_url' => 'nullable|string|max:500',
        'client_id' => 'nullable|exists:users,id|required_if:project_type,client',
        'start_date' => 'required|date',
        'deadline' => 'required|date|after_or_equal:start_date',
        'label_id' => 'nullable|exists:labels,id',
        'description' => 'nullable|string',

        /* IMPORTANT FIX */
        'assign_type' => 'required|in:members,team',

        'member_ids' => 'nullable|array',
        'member_ids.*' => 'exists:users,id',

        'team_id' => 'nullable|exists:teams,id',

        'project_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png,zip|max:20480',
    ]);

    /* ================= FILE UPLOAD ================= */
    if ($request->hasFile('project_file')) {

        $file = $request->file('project_file');
        $filename = time() . '_' . $file->getClientOriginalName();

        $path = public_path('uploads/projects_file');

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $file->move($path, $filename);

        $validated['project_file'] = 'uploads/projects_file/' . $filename;
    }

    /* ================= MEMBER / TEAM LOGIC ================= */
    $memberIds = [];

    if ($request->assign_type === 'team' && $request->team_id) {

        $memberIds = DB::table('team_members')
            ->where('team_id', $request->team_id)
            ->pluck('employee_id')
            ->toArray();

    } elseif ($request->assign_type === 'members') {

        $memberIds = $request->member_ids ?? [];
    }

    /* CLEAN DATA */
    $memberIds = array_values(array_unique(array_filter($memberIds)));

    /* ================= UPDATE PROJECT ================= */
    $validated['development_type'] = ($request->project_category === 'development')
        ? (!empty($request->input('development_scopes'))
            ? implode(',', array_values(array_unique($request->input('development_scopes', []))))
            : null)
        : null;
    if ($request->project_category !== 'development') {
        $validated['git_repo_url'] = null;
        $validated['git_mobile_repo_url'] = null;
    }
    unset($validated['development_scopes']);
    $project->update($validated);

    /* ================= SYNC MEMBERS & LOG HISTORY (PRESERVE OLD WORK) ================= */
    ProjectAssignmentService::syncMembers($project, $memberIds, Auth::id());

    /* ================= ACTIVITY LOG ================= */
    Activity::create([
        'auth_id' => Auth::id(),
        'company_id' => $project->company_id ?: 102,
        'table_name' => 'projects',
        'table_id' => $project->id,
        'operation' => 'update',
        'description' => 'Updated project: ' . $project->project_name,
    ]);

    return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
}


/* ================= DELETE ================= */
public function destroy(Project $project)
{
    $authUser = Auth::user();

    $permission = Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    $isOwnerCompany = $authUser->is_admin == 'COM' && (int)$project->company_id === (int)$authUser->id;
    if (!($authUser->is_admin == 'ADM' || $isOwnerCompany || ($permission && $permission->project_delete == 2))) {
        abort(403);
    }

    Activity::create([
        'auth_id' => Auth::id(),
        'company_id' => $project->company_id ?: 102,
        'table_name' => 'projects',
        'table_id' => $project->id,
        'operation' => 'delete',
        'description' => 'Deleted project: ' . $project->project_name,
    ]);

    $project->delete();

    return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
}

}