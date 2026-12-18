<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Label;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Permission;
use Carbon\Carbon;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
public function show($id)
{
   
    $authUser = Auth::user();

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)
        ->where(function ($q) use ($authUser) {
            $q->whereNull('company_id')
              ->orWhere('company_id', $authUser->company_id);
        })
        ->first();

    // 🔥 permission check (ADM + COM + permission)
    if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->all_task_view == 2) || ($permission && $permission->task_show == 2))) {
        abort(403, 'Unauthorized access');
    }

    $task = Task::with(['auth', 'project', 'assignee', 'label'])->findOrFail($id);

    // If company user, verify task belongs to their company
    if ($authUser->is_admin == 'COM' && (int)$task->company_id !== (int)$authUser->id) {
        abort(403, 'Unauthorized access');
    }

    $activities = Activity::where('table_name', 'tasks')
            ->where('table_id', $id)
            ->where('auth_id', $task->auth_id)  
            ->orderBy('id', 'desc')
            ->get();

    $totalSeconds = (int) ($task->total_time ?? 0);

    if ($task->status == 'In Progress' && $task->started_at) {
        $totalSeconds += Carbon::parse($task->started_at)->diffInSeconds(now());
    }

    $hours = floor($totalSeconds / 3600);
    $minutes = floor(($totalSeconds % 3600) / 60);

    return view('task.view', compact('task', 'activities', 'hours', 'minutes'));
}



public function updateStatus(Request $request, $id)
{
    $authUser = Auth::user();

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)->first();

    $task = Task::findOrFail($id);

    $isCompany = $authUser->is_admin == 'COM' && (int)$task->company_id === (int)$authUser->id;
    if (!($authUser->is_admin == 'ADM' || $isCompany || ($permission && $permission->task_edit == 2))) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized access'
        ], 403);
    }

    // 🔥 company safety check for non-admin
    if ($authUser->is_admin != 'ADM' && !$isCompany) {
        if ($task->company_id != $authUser->company_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }
    }

    $oldStatus = trim($task->status);
    $newStatus = trim($request->status);
    $remark = $request->remark ?? null;

    if ($oldStatus === $newStatus) {
        return response()->json(['success' => true, 'message' => 'No change']);
    }

    $flow = [
        'Pending' => ['In Progress'],
        'In Progress' => ['Hold', 'Complete'],
        'Hold' => ['In Progress'],
        'Complete' => ['Closed', 'Reassign'],
        'Closed' => [],
    ];

    if (!empty($flow[$oldStatus]) && !in_array($newStatus, $flow[$oldStatus])) {
        return response()->json(['success' => false, 'message' => 'Invalid flow'], 422);
    }
     // 🔥 SAFE TIME ADD & AUTO-TIMESHEET SYNC FUNCTION
    $addTime = function($task) use ($remark, $authUser, $newStatus) {
        if ($task->started_at) {
            $task->total_time = (int) $task->total_time;

            $startTime = Carbon::parse($task->started_at);
            $endTime = now();
            $seconds = $startTime->diffInSeconds($endTime);

            $task->total_time += $seconds;

            // Auto-generate Timesheet entry for this task work session if > 30 seconds
            if ($seconds >= 30) {
                try {
                    $h = floor($seconds / 3600);
                    $m = floor(($seconds % 3600) / 60);
                    $s = $seconds % 60;
                    $formattedDuration = sprintf('%02d:%02d:%02d', $h, $m, $s);

                    \App\Models\Timesheet::create([
                        'timesheet_id'    => 'AUTO_' . $task->id . '_' . now()->format('YmdHis'),
                        'company_id'      => $task->company_id ?: ($authUser->company_id ?: 102),
                        'auth_id'         => $authUser->id,
                        'related_to'      => 'Task',
                        'task_id'         => $task->id,
                        'date'            => now()->format('Y-m-d'),
                        'start_time'      => $startTime->format('H:i:s'),
                        'end_time'        => $endTime->format('H:i:s'),
                        'total_time_each' => $formattedDuration,
                        'description'     => "Auto-tracked work session on Task: '{$task->title}' (Status: {$newStatus})" . ($remark ? " - Note: {$remark}" : ""),
                        'status'          => ($newStatus === 'Complete' || $newStatus === 'Closed') ? 'Completed' : 'In_progress',
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Auto-timesheet creation error: ' . $e->getMessage());
                }
            }
        }
    };
    
    // 🚀 START / RESUME
if ($newStatus == 'In Progress') {

    // Fresh working session start
    $task->started_at = now();

    // Hold remove
    $task->paused_at = null;
}

    // 🚀 START / RESUME
// if ($newStatus == 'In Progress') {

//     // Resume → add last session time BEFORE starting again
//     if ($task->paused_at) {
//         $seconds = Carbon::parse($task->paused_at)->diffInSeconds(now());

//         $task->total_time = (int) $task->total_time + $seconds;
//     }

//     $task->started_at = now();   // new session start
//     $task->paused_at = null;
// }

  

    // ⏸ HOLD (PAUSE)
  if ($newStatus == 'Hold') {
    $addTime($task);

    $task->total_time = (int) $task->total_time;

    $task->started_at = null;
    $task->paused_at = now();
    $task->hold_remark = $remark;

    $task->save(); 
}

    // ✅ COMPLETE
  if ($newStatus == 'Complete') {
    $addTime($task);

    $task->total_time = (int) $task->total_time;

    $task->started_at = null;
    $task->complete_remark = $remark;
    $task->completed_at = now();

    $task->save(); 
}

    // 🔁 REASSIGN
    // if ($newStatus == 'Reassign') {
    //     $task->reassign_remark = $remark;

    //     // Continue time
    //     if (!$task->started_at) {
    //         $task->started_at = now();
    //     }

    //     $task->status = 'In Progress';
    //     $task->save();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Task reassigned'
    //     ]);
    // }
    
    if ($newStatus == 'Reassign') {

    $task->reassign_remark = $remark;

    if (!$task->started_at) {
        $task->started_at = now();
    }

    // Reassign → In Progress convert
    $newStatus = 'In Progress';
}

    // 🛑 CLOSE (FINAL)
  if ($newStatus == 'Closed') {
    $addTime($task);

    $task->total_time = (int) $task->total_time;

    $task->started_at = null;

    $task->save(); // 🔥 IMPORTANT
}

 $activityRemark = $remark;

    $task->status = $newStatus;
    $task->save();

    // 🔄 Automatic two-way sync with Project Deliverables & Development Modules
    if ($task->source_type === 'deliverable' && $task->source_id) {
        $deliv = \App\Models\ProjectDeliverable::find($task->source_id);
        if ($deliv) {
            if ($newStatus === 'In Progress' && $deliv->status === 'pending') {
                $deliv->status = 'in_progress';
                $deliv->save();
            } elseif (in_array($newStatus, ['Complete', 'Closed'])) {
                $deliv->status = $deliv->client_status === 'approved' ? 'approved' : 'completed';
                $deliv->completed_at = $deliv->completed_at ?? now();
                $deliv->save();
            }
        }
    } elseif ($task->source_type === 'dev_module' && $task->source_id) {
        $mod = \App\Models\ProjectDevModule::find($task->source_id);
        if ($mod) {
            if ($newStatus === 'In Progress') {
                $mod->status = 'in_progress';
                if ((int)$mod->progress_percent === 0) $mod->progress_percent = 25;
                $mod->save();
            } elseif ($newStatus === 'Hold') {
                $mod->status = 'blocked';
                $mod->save();
            } elseif (in_array($newStatus, ['Complete', 'Closed'])) {
                $mod->status = 'completed';
                $mod->progress_percent = 100;
                $mod->completed_at = $mod->completed_at ?? now();
                $mod->save();
            }
        }
    } elseif ($task->source_type === 'mobile_screen_app' && $task->source_id) {
        $scr = \App\Models\ProjectMobileScreen::find($task->source_id);
        if ($scr) {
            if ($newStatus === 'In Progress' && $scr->screen_status === 'pending') {
                $scr->screen_status = 'ui_in_progress';
                $scr->save();
            } elseif (in_array($newStatus, ['Complete', 'Closed'])) {
                $scr->screen_status = 'completed';
                $scr->completed_at = $scr->completed_at ?? now();
                $scr->save();
            }
        }
    } elseif ($task->source_type === 'mobile_screen_api' && $task->source_id) {
        $scr = \App\Models\ProjectMobileScreen::find($task->source_id);
        if ($scr) {
            if ($newStatus === 'In Progress' && $scr->api_status === 'pending') {
                $scr->api_status = 'in_progress';
                $scr->save();
            } elseif (in_array($newStatus, ['Complete', 'Closed'])) {
                $scr->api_status = 'ready';
                $scr->save();
            }
        }
    }
    Activity::create([
    'auth_id' => Auth::id(),
    'company_id' => Auth::user()->company_id ?? null,
    'table_name' => 'tasks',
    'table_id' => $task->id,
    'operation' => 'status_update',
    'description' => 'Task status changed from ' . $oldStatus . ' to ' . $newStatus,
    'remark' => $activityRemark,
]);

    return response()->json([
        'success' => true,
        'message' => 'Status updated'
    ]);

}

public function index()
{
    $authUser = Auth::user();
    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();

    $userPermission = Permission::where('role_id', $authUser->role_id)->first();

    // Base task query
    $query = Task::with(['assignee', 'label', 'project'])
            ->orderBy('from_date', 'desc');

    $baseCountQuery = Task::query();

    // 🔥 ADMIN Global View → Full access across all companies
    if ($authUser->is_admin == 'ADM' && $isGlobal) {

        // no restriction

    }
    // 🔥 ADMIN Scoped or COMPANY or ALL TASK VIEW
    elseif ($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($userPermission && $userPermission->all_task_view == 2)) {

        $targetCompanyId = $activeCompanyId ?: 102;
        $query->where('company_id', $targetCompanyId);
        $baseCountQuery->where('company_id', $targetCompanyId);

    }
    elseif ($userPermission && $userPermission->task_show == 2) {

        $targetCompanyId = $activeCompanyId ?: 102;
        $query->where('company_id', $targetCompanyId)
              ->where(function ($q) use ($authUser) {

                  $q->where('auth_id', $authUser->id)
                    ->orWhere('assign_to', $authUser->id)
                    ->orWhereJsonContains('collaborator', (string)$authUser->id);

              });

        $baseCountQuery->where('company_id', $targetCompanyId)
                   ->where(function ($q) use ($authUser) {

                       $q->where('auth_id', $authUser->id)
                         ->orWhere('assign_to', $authUser->id)
                         ->orWhereJsonContains('collaborator', (string) $authUser->id);

                   });
    }
    else {

        // ❌ NO ACCESS
        $query->whereRaw('1=0');
        $baseCountQuery->whereRaw('1=0');
    }

    // Get task list
    $tasks = $query->get();

    // Counts
    $totaltaskcount = (clone $baseCountQuery)->count();

    $pendingcount = (clone $baseCountQuery)
        ->where('status', 'Pending')
        ->count();

    $inprogresscount = (clone $baseCountQuery)
        ->where('status', 'In Progress')
        ->count();

    $holdcount = (clone $baseCountQuery)
        ->where('status', 'Hold')
        ->count();

    $completecount = (clone $baseCountQuery)
        ->whereIn('status', ['Complete'])
        ->count();

    // Employees list (COMPANY SAFE)
    $employees = User::where('is_admin', 'EMP');

    if (!($authUser->is_admin == 'ADM' && $isGlobal)) {
        $targetCompanyId = $activeCompanyId ?: 102;
        $employees->where('company_id', $targetCompanyId);
    }

    $employees = $employees->get();

    return view('task.index', compact(
        'tasks',
        'totaltaskcount',
        'pendingcount',
        'inprogresscount',
        'holdcount',
        'completecount',
        'employees'
    ));
}

public function fetchTasks(Request $request)
{
    $authUser = Auth::user();
    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();

    $query = Task::with(['project', 'auth'])->orderBy('from_date', 'desc')->latest();

    // COMPANY FILTER
    if (!($authUser->is_admin == 'ADM' && $isGlobal)) {
        $targetCompanyId = $activeCompanyId ?: 102;
        $query->where('company_id', $targetCompanyId);
    }

    $permission = DB::table('permissions')
                    ->where('role_id', $authUser->role_id)
                    ->first();

    if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM')) {

        if (!($permission && $permission->all_task_view == 2)) {

           if ($permission && $permission->task_show == 2) {

                $query->where(function ($q) use ($authUser) {

                    $q->where('auth_id', $authUser->id)
                      ->orWhere('assign_to', $authUser->id)
                      ->orWhereJsonContains('collaborator', (string)$authUser->id);

                });
            } else {
                $query->whereRaw('1=0');
            }
        }
    }

    // Filters (unchanged)
    if ($request->employee_id) {
        $query->where('assign_to', $request->employee_id);
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    return DataTables::of($query)
        ->addIndexColumn()

        ->addColumn('actions', function ($task) use ($permission) {
            $html = '';

            if (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && $permission->task_show == 2)) {
                $html .= '<a href="' . route('tasks.show', $task->id) . '" class="btn btn-sm btn-info"><i class="ri-eye-line"></i></a> ';
            }

            if (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && $permission->task_edit == 2)) {
                $html .= '<a href="' . route('tasks.edit', $task->id) . '" class="btn btn-sm btn-warning"><i class="ri-pencil-line"></i></a> ';
            }

            if (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && $permission->task_delete == 2)) {
                $html .= '
                    <form action="' . route('tasks.destroy', $task->id) . '" method="POST" class="d-inline">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </form>';
            }

            return $html;
        })
        
        ->editColumn('title', function ($task) {
                return \Illuminate\Support\Str::limit($task->title, 20, '...');
            })
            
->addColumn('file', function ($task) {

    if (!$task->file) {
        return '—';
    }

    return '<button class="btn btn-sm btn-primary view-files"
                data-files="'.$task->file.'"
                data-bs-toggle="modal"
                data-bs-target="#fileModal">
                View Files
            </button>';
})

        
        ->addColumn('action_btn', function ($task) use ($permission) {

            if ($task->status == 'Pending') {
    return '<button class="btn btn-sm start-task" data-id="'.$task->id.'"
            style="background-color:#0b5d3b; color:#fff; border:none;">
            Start
        </button>';
}

            if ($task->status == 'In Progress') {
                return '
                    <button class="btn btn-warning btn-sm hold-task" data-id="'.$task->id.'">Pause</button>
                    <button class="btn btn-success btn-sm complete-task" data-id="'.$task->id.'">Complete</button>
                ';
            }

            if ($task->status == 'Hold') {
                return '<button class="btn btn-info btn-sm resume-task" data-id="'.$task->id.'">Resume</button>';
            }
            
             if ($task->status == 'Complete' || $task->status == 'Completed') {

        $html = '';

        // ✅ Only task_assign permission user can see Reassign button
        if (Auth::user()->is_admin == 'ADM' || ($permission && $permission->task_assign == 2)) {
            $html .= '<button class="btn btn-secondary btn-sm reassign-task" data-id="'.$task->id.'">Reassign</button> ';
        }

        $html .= '<button class="btn btn-danger btn-sm close-task" data-id="'.$task->id.'">Close</button>';

        return $html;
    }

            if ($task->status == 'Closed') {
                 return '
        <span class="badge bg-dark">
            <i class="ri-lock-line me-1"></i> Closed
        </span>
        
    ';
            }

            return '—';
        })

        ->addColumn('project', fn($task) => $task->project->project_name ?? '_')
->addColumn('created_by', function ($task) {
    return $task->auth->name ?? '—';
})

        ->addColumn('collaborators', function ($task) {

    $collabData = $task->collaborator;
    if (empty($collabData) && $task->assign_to) {
        $collabData = [(string)$task->assign_to];
    }

    if (!$collabData) return '—';

    $ids = is_array($collabData) ? $collabData : json_decode($collabData, true);

    if (!is_array($ids) || empty($ids)) return '—';

    $html = '<div class="avatar-group d-flex">';

    foreach ($ids as $id) {

        $user = User::find($id);

        if ($user) {

            // safe image check
            if ($user->image) {
                $img = asset('uploads/employees/' . $user->image);
            } else {
                $img = asset('assets/images/dummy-user.png');
            }

            $html .= '
                <img src="'.$img.'" 
                     class="avatar rounded-circle me-1" 
                     width="30" height="30"
                     title="'.$user->name.'">
            ';
        }
    }

    return $html . '</div>';
})

        ->addColumn('startdate', fn($task) => $task->from_date ? Carbon::parse($task->from_date)->format('d/m/Y') : '—')
        ->addColumn('enddate', fn($task) => $task->to_date ? Carbon::parse($task->to_date)->format('d/m/Y') : '—')

        ->addColumn('description', function ($task) {
            $desc = htmlspecialchars($task->description ?: '—', ENT_QUOTES);
            return '<a href="#" class="view-description" data-description="'.$desc.'" data-bs-toggle="modal" data-bs-target="#descriptionModal">
                        <i class="fas fa-eye text-primary"></i>
                    </a>';
        })

        ->addColumn('label', function ($task) {
            $label = Label::find($task->label_id);
            if (!$label) {
                $label = Label::where('table_name', 'tasks')->where('label_name', 'High')->first()
                    ?? Label::where('table_name', 'tasks')->first();
            }
            return $label ? '<span class="badge" style="background-color:'.$label->color.'">'.$label->label_name.'</span>' : '—';
        })

        ->addColumn('status', function ($task) {
            $statusName = ($task->status == 'Completed') ? 'Complete' : $task->status;
            $color = match ($statusName) {
                'Pending' => 'warning',
                'To do' => 'secondary',
                'In Progress' => 'primary',
                'Hold' => 'dark',
                'Review' => 'info',
                'Complete' => 'success',
                'Reassign' => 'info',
                'Closed' => 'danger',
                default => 'light'
            };

            return '<span class="badge bg-'.$color.'">'.$statusName.'</span>';
        })

        ->editColumn('related_to', function ($task) {
            return $task->related_to ?: ($task->project_id ? 'project' : 'other');
        })

        ->rawColumns(['actions','action_btn','collaborators','label','status','description','created_by','file','related_to'])
        ->make(true);
}

public function create()
{
    $authUser = Auth::user();

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)->first();

    // 🔥 Permission check
    if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->task_add == 2))) {
        abort(403, 'Unauthorized access');
    }

    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();
    $targetCompanyId = $activeCompanyId ?: 102;

    // PROJECTS
    if ($authUser->is_admin == 'ADM' && $isGlobal) {

        $projects = Project::latest()->get();

    } elseif ($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM') {

        $projects = Project::where('company_id', $targetCompanyId)->latest()->get();

    } else {

        $projects = Project::where('company_id', $targetCompanyId)
            ->whereHas('members', function ($q) use ($authUser) {
                $q->where('member_id', $authUser->id);
            })
            ->latest()
            ->get();
    }

    // TEAM USERS (EMPLOYEES)
    if ($authUser->is_admin == 'ADM' && $isGlobal) {

        $teams = User::where('is_admin', 'EMP')->get();

    } else {

        $teams = User::where('is_admin', 'EMP')
            ->where('company_id', $targetCompanyId)
            ->get();
    }

    $labels = Label::where('table_name', 'tasks')
        ->where(function ($q) use ($targetCompanyId) {
            $q->whereNull('company_id') 
              ->orWhere('company_id', $targetCompanyId);
        })
        ->get();

    return view('task.create', compact('projects', 'teams', 'labels'));
}


public function store(Request $request)
{
    // dd($request->all());
    $authUser = Auth::user();

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)->first();

    // 🔥 Permission check
    if (!($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM' || ($permission && $permission->task_add == 2))) {
        abort(403, 'Unauthorized access');
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'related_to' => 'required|in:project,other',
        'project_id' => 'required_if:related_to,project|nullable|exists:projects,id',
        'assign_to' => 'required|exists:users,id',
        'collaborator' => 'required|array',
        'status' => 'nullable|string',
        'label_id' => 'required|exists:labels,id',
        'from_date' => 'required|date|after_or_equal:today',
        'to_date' => 'required|date|after_or_equal:from_date',
        'description' => 'required|string',
        // 'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,xls,json|max:2048',
        'file' => 'nullable',
        'file.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,xls,json|max:2048',
    ]);

    $targetCompanyId = \App\Services\TenantManager::getActiveCompanyId() ?: 102;

    $task = new Task();
    $task->auth_id = auth()->id(); 
    $task->title = $request->title;
    $task->related_to = $request->related_to;
    $task->company_id = $targetCompanyId;
    $task->project_id = $request->related_to == 'project' ? $request->project_id : null;
    $task->assign_to = $request->assign_to;
    $task->collaborator = json_encode($request->collaborator);
    $task->status = 'Pending';
    $task->label_id = $request->label_id;
    $task->from_date = $request->from_date;
    $task->to_date = $request->to_date;
    $task->description = $request->description;

    $filePaths = [];

    if ($request->hasFile('file')) {
    
        foreach ($request->file('file') as $file) {
    
            $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tasks'), $filename);
    
            $filePaths[] = 'uploads/tasks/' . $filename;
        }
    }

    // store comma separated
    $task->file = !empty($filePaths) ? implode(',', $filePaths) : null;

    $task->save();

    Activity::create([
        'auth_id' => Auth::id(),
        'company_id' => $targetCompanyId,
        'table_name' => 'tasks',
        'table_id' => $task->id,
        'operation' => 'create',
        'description' => 'Task Added: ' . $task->title,
    ]);

    if ($request->status === 'Complete') {
        Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => $targetCompanyId,
            'table_name' => 'tasks',
            'table_id' => $task->id,
            'operation' => 'update',
            'description' => 'Task completed at creation',
        ]);
    }

    return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
}

public function edit($id)
{
    $task = Task::findOrFail($id);

    $authUser = Auth::user();

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)->first();

    $isCompany = $authUser->is_admin == 'COM' && (int)$task->company_id === (int)$authUser->id;
    if (!($authUser->is_admin == 'ADM' || $isCompany || ($permission && $permission->task_edit == 2))) {
        abort(403, 'Unauthorized access');
    }

    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();
    $targetCompanyId = $task->company_id ?: ($activeCompanyId ?: 102);

    if ($authUser->is_admin == 'ADM' && $isGlobal) {

        $projects = Project::all();
        $teams = User::where('is_admin', 'EMP')->get();

    } elseif ($authUser->is_admin == 'ADM' || $authUser->is_admin == 'COM') {

        $projects = Project::where('company_id', $targetCompanyId)->get();
        $teams = User::where('is_admin', 'EMP')
            ->where('company_id', $targetCompanyId)
            ->get();

    } else {

        $memberProjectIds = ProjectMember::where('member_id', $authUser->id)
            ->pluck('project_id')
            ->toArray();

        // 🔥 current selected project bhi include karo
        if ($task->project_id) {
            $memberProjectIds[] = $task->project_id;
        }

        $projects = Project::whereIn('id', $memberProjectIds)->get();
        $teams = User::where('is_admin', 'EMP')
            ->where('company_id', $targetCompanyId)
            ->get();
    }

    $labels = Label::where('table_name', 'tasks')
        ->where(function ($q) use ($targetCompanyId) {
            $q->whereNull('company_id') 
              ->orWhere('company_id', $targetCompanyId);
        })
        ->get();

    return view('task.edit', compact('task', 'projects', 'teams', 'labels'));
}

public function kanban_board()
{
    $statuses = ['Pending', 'In Progress', 'Hold', 'Complete', 'Closed'];
    $tasksByStatus = [];

    $user = Auth::user();

    $permission = Permission::where('role_id', $user->role_id)->first();
    $activeCompanyId = \App\Services\TenantManager::getActiveCompanyId();
    $isGlobal = \App\Services\TenantManager::isGlobalView();
    $targetCompanyId = $activeCompanyId ?: 102;

    foreach ($statuses as $status) {

        $query = Task::where('status', $status);

        // 🟢 ADMIN Global View → FULL ACCESS
        if ($user->is_admin == 'ADM' && $isGlobal) {

            // no filter

        }
        // 🟡 ADMIN Scoped / COMPANY / ALL TASK VIEW
        elseif ($user->is_admin == 'ADM' || $user->is_admin == 'COM' || ($permission && $permission->all_task_view == 2)) {

            $query->where('company_id', $targetCompanyId);

        }
        // 🟠 OWN TASK ONLY
        elseif ($permission && $permission->task_show == 2) {

            $query->where('company_id', $targetCompanyId)
                  ->where(function ($q) use ($user) {
                      $q->where('auth_id', $user->id)
                        ->orWhere('assign_to', $user->id)
                        ->orWhereJsonContains('collaborator', (string)$user->id);
                  });

        }
        // 🔴 NO ACCESS
        else {
            $query->whereRaw('1=0');
        }

        $tasksByStatus[$status] = $query->get();
    }

    return view('task.kanban_board', compact('tasksByStatus', 'statuses'));
}

public function update(Request $request, $id)
{
    $authUser = Auth::user();
    $task = Task::findOrFail($id);

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)->first();

    $isCompany = $authUser->is_admin == 'COM' && (int)$task->company_id === (int)$authUser->id;
    if (!($authUser->is_admin == 'ADM' || $isCompany || ($permission && $permission->task_edit == 2))) {
        abort(403, 'Unauthorized access');
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'related_to' => 'required|in:project,other',
        'project_id' => 'nullable|required_if:related_to,project|exists:projects,id',
        'assign_to' => 'required|exists:users,id',
        'collaborator' => 'required|array',
        // 'status' => 'required|string',
        'label_id' => 'required|exists:labels,id',
        'from_date' => 'required|date',
        'to_date' => 'required|date',
        'description' => 'required|string',
        // 'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,xls,json|max:2048',
        'file' => 'nullable',
        'file.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,xls,json|max:2048',
    ]);

    $task->title = $request->title;
    $task->related_to = $request->related_to;
    $task->project_id = $request->related_to == 'project' ? $request->project_id : null;
    $task->assign_to = $request->assign_to;
    $task->collaborator = json_encode($request->collaborator);

    if ($request->status === 'Complete' && $task->status !== 'Complete') {
        $task->completed_at = Carbon::now();
    }

    $task->label_id = $request->label_id;
    $task->from_date = $request->from_date;
    $task->to_date = $request->to_date;
    $task->description = $request->description;

    $filePaths = [];

    if ($request->hasFile('file')) {

        // delete old files
        if ($task->file) {
            foreach (explode(',', $task->file) as $oldFile) {
                if (file_exists(public_path($oldFile))) {
                    unlink(public_path($oldFile));
                }
            }
        }

        foreach ($request->file('file') as $file) {
            $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tasks'), $filename);

            $filePaths[] = 'uploads/tasks/' . $filename;
        }

        $task->file = implode(',', $filePaths);
    }

    $task->save();

    Activity::create([
        'auth_id' => Auth::id(),
        'company_id' => $task->company_id ?: 102,
        'table_name' => 'tasks',
        'table_id' => $task->id,
        'operation' => 'update',
        'description' => 'Task Updated: ' . $task->title,
    ]);

    if ($request->status === 'Complete' && $task->status !== 'Complete') {
        Activity::create([
            'auth_id' => Auth::id(),
            'company_id' => $task->company_id ?: 102,
            'table_name' => 'tasks',
            'table_id' => $task->id,
            'operation' => 'update',
            'description' => 'Task marked as Complete',
        ]);
    }

    return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
}


public function destroy($id)
{
    $authUser = Auth::user();
    $task = Task::findOrFail($id);

    $permission = \App\Models\Permission::where('role_id', $authUser->role_id)->first();

    $isCompany = $authUser->is_admin == 'COM' && (int)$task->company_id === (int)$authUser->id;
    if (!($authUser->is_admin == 'ADM' || $isCompany || ($permission && $permission->task_delete == 2))) {
        abort(403, 'Unauthorized access');
    }

    Activity::create([
        'auth_id' => $authUser->id,
        'company_id' => $task->company_id ?: 102,
        'table_name' => 'tasks',
        'table_id' => $task->id,
        'operation' => 'delete',
        'description' => 'Task deleted: ' . $task->title,
    ]);

    $task->delete();

    return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
}




}
