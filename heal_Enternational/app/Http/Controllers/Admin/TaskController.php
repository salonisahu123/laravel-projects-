<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Helpers\PermissionHelper;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\AuditLog;
use App\Models\Project;
use App\Models\User;
use App\Models\Notification;
use App\Models\Role;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        if (
            !PermissionHelper::hasPermission('Task Management', 'view_all') &&
            !PermissionHelper::hasPermission('Task Management', 'view_own')
        ) {
            return PermissionHelper::deny();
        }

        $query = Task::with(['project', 'assignedTo', 'assignedBy']);

        if (
            PermissionHelper::hasPermission('Task Management', 'view_own') &&
            !PermissionHelper::hasPermission('Task Management', 'view_all')
        ) {
            $query->where('assigned_to_user_id', auth()->id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('staff_id')) {
          $query->where('assigned_to_user_id', $request->staff_id);
         }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->latest()->get();

        return view('admin.tasks.index', compact('tasks'));
    }

    public function create()
    {
        if (!PermissionHelper::hasPermission('Task Management', 'add')) {
            return PermissionHelper::deny();
        }

        $projects = Project::query()
        ->whereNotIn('status', ['completed', 'rejected']);

        if (
            PermissionHelper::hasPermission('Task Management', 'view_own') &&
            !PermissionHelper::hasPermission('Task Management', 'view_all')
        ) {
            $projects->whereNotNull('assigned_staff_ids')
                ->whereJsonContains('assigned_staff_ids', (string) auth()->id());
        }
        
        $projects = $projects->latest()->get();

        $staffs = User::whereHas('role', function ($query) {
            $query->whereNotIn('slug', ['super-admin', 'client']);
        })
        ->where('is_active', 1)
        ->latest()
        ->get();

        $projectStaffs = [];

        foreach ($projects as $project) {
            $assignedIds = $project->assigned_staff_ids ?? [];

            if (is_string($assignedIds)) {
                $assignedIds = json_decode($assignedIds, true) ?? [];
            }

            $projectStaffs[$project->id] = $staffs
                ->whereIn('id', $assignedIds)
                ->values()
                ->map(function ($staff) {
                    return [
                        'id' => $staff->id,
                        'name' => $staff->name,
                    ];
                });
        }

        return view('admin.tasks.create', compact('projects', 'staffs', 'projectStaffs'));
    }

    public function store(Request $request)
    {
        if (!PermissionHelper::hasPermission('Task Management', 'add')) {
            return PermissionHelper::deny();
        }

        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'assigned_to_user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'task_type' => 'nullable|in:normal,final_review',
            'form_data_id' => 'nullable|exists:form_data,id',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);
        
        $project = Project::findOrFail($request->project_id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return back()->with(
            'error',
            \App\Helpers\ProjectLockHelper::message($project)
        );
     }

        if (
            PermissionHelper::hasPermission('Task Management', 'view_own') &&
            !PermissionHelper::hasPermission('Task Management', 'view_all')
        ) {
            $staffIds = $project->assigned_staff_ids ?? [];
        
            if (is_string($staffIds)) {
                $staffIds = json_decode($staffIds, true);
            }
        
            if (!in_array((string) auth()->id(), array_map('strval', $staffIds))) {
                return PermissionHelper::deny();
            }
        }

        $task = Task::create([
            'project_id' => $request->project_id,
            'assigned_to_user_id' => $request->assigned_to_user_id,
            'assigned_by_user_id' => auth()->id(),
            'title' => $request->title,
            'task_type' => $request->input('task_type', 'normal'),
            'form_data_id' => $request->form_data_id,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status' => $request->status,
        ]);
        
      Notification::create([
        'user_id' => $request->assigned_to_user_id,
        'project_id' => $request->project_id,
        'type' => 'message',
        'title' => 'Task Assigned',
        'body' => 'A new task "' . $request->title . '" has been assigned to you.',
        'is_read' => 0,
        'sent_via_sms' => 0,
        'sent_via_email' => 0,
    ]);
        
        AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $task->project_id,
        'action'      => 'task_created',
        'entity_type' => 'task',
        'entity_id'   => $task->id,
    
        'old_value' => null,
    
        'new_value' => [
            'title' => $task->title,
            'task_type' => $task->task_type,
            'assigned_to_user_id' => $task->assigned_to_user_id,
            'assigned_by_user_id' => $task->assigned_by_user_id,
            'priority' => $task->priority,
            'status' => $task->status,
            'due_date' => $task->due_date,
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function edit($id)
    {
        if (!PermissionHelper::hasPermission('Task Management', 'edit')) {
            return PermissionHelper::deny();
        }

        $task = Task::findOrFail($id);

        $project = Project::findOrFail($task->project_id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
            return redirect()
                ->route('admin.tasks.index')
                ->with('error', \App\Helpers\ProjectLockHelper::message($project));
        }
        
        if (
        PermissionHelper::hasPermission('Task Management', 'view_own') &&
        !PermissionHelper::hasPermission('Task Management', 'view_all')
        ) {
            if ($task->assigned_to_user_id != auth()->id()) {
                return PermissionHelper::deny();
            }
        }

        $projects = Project::query()
        ->whereNotIn('status', ['completed', 'rejected']);

        if (
            PermissionHelper::hasPermission('Task Management', 'view_own') &&
            !PermissionHelper::hasPermission('Task Management', 'view_all')
        ) {
            $projects->whereNotNull('assigned_staff_ids')
                ->whereJsonContains('assigned_staff_ids', (string) auth()->id());
        }
        
        $projects = $projects->latest()->get();

        $staffs = User::whereHas('role', function ($query) {
            $query->whereNotIn('slug', ['super-admin', 'client']);
        })
        ->where('is_active', 1)
        ->latest()
        ->get();

        $projectStaffs = [];

        foreach ($projects as $project) {
            $assignedIds = $project->assigned_staff_ids ?? [];

            if (is_string($assignedIds)) {
                $assignedIds = json_decode($assignedIds, true) ?? [];
            }

            $projectStaffs[$project->id] = $staffs
                ->whereIn('id', $assignedIds)
                ->values()
                ->map(function ($staff) {
                    return [
                        'id' => $staff->id,
                        'name' => $staff->name,
                    ];
                });
        }
      
        return view('admin.tasks.edit', compact('task', 'projects', 'staffs','projectStaffs'));
    }

    public function update(Request $request, $id)
    {
        if (!PermissionHelper::hasPermission('Task Management', 'edit')) {
            return PermissionHelper::deny();
        }

        $task = Task::findOrFail($id);

        $oldProject = Project::findOrFail($task->project_id);

        if (\App\Helpers\ProjectLockHelper::isLocked($oldProject)) {
            return back()->with(
                'error',
                \App\Helpers\ProjectLockHelper::message($oldProject)
            );
        }
        
        $oldValue = [
        'project_id' => $task->project_id,
        'assigned_to_user_id' => $task->assigned_to_user_id,
        'title' => $task->title,
        'description' => $task->description,
        'due_date' => $task->due_date,
        'priority' => $task->priority,
        'status' => $task->status,
    ];

        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'assigned_to_user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $newProject = Project::findOrFail($request->project_id);

        if (\App\Helpers\ProjectLockHelper::isLocked($newProject)) {
            return back()->with(
                'error',
                \App\Helpers\ProjectLockHelper::message($newProject)
            );
        }
                
    if (
        PermissionHelper::hasPermission('Task Management', 'view_own') &&
        !PermissionHelper::hasPermission('Task Management', 'view_all')
        ) {
        if ($task->assigned_to_user_id != auth()->id()) {
            return PermissionHelper::deny();
        }
    
        $project = Project::findOrFail($request->project_id);
    
        $staffIds = $project->assigned_staff_ids ?? [];
    
        if (is_string($staffIds)) {
            $staffIds = json_decode($staffIds, true);
        }
    
        if (!in_array((string) auth()->id(), array_map('strval', $staffIds))) {
            return PermissionHelper::deny();
        }
    }

        $task->update([
            'project_id' => $request->project_id,
            'assigned_to_user_id' => $request->assigned_to_user_id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status' => $request->status,
        ]);
        
        AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $task->project_id,
        'action'      => 'task_updated',
        'entity_type' => 'task',
        'entity_id'   => $task->id,
    
        'old_value' => $oldValue,
    
        'new_value' => [
            'project_id' => $task->project_id,
            'assigned_to_user_id' => $task->assigned_to_user_id,
            'title' => $task->title,
            'description' => $task->description,
            'due_date' => $task->due_date,
            'priority' => $task->priority,
            'status' => $task->status,
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Task updated successfully.');
    }
    
    public function show($id)
{
    if (
        !PermissionHelper::hasPermission('Task Management', 'view_all') &&
        !PermissionHelper::hasPermission('Task Management', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    $task = Task::with([
        'project',
        'assignedTo',
        'assignedBy'
    ])->findOrFail($id);

    // If user only has view_own permission
  if (
    PermissionHelper::hasPermission('Task Management', 'view_own') &&
    !PermissionHelper::hasPermission('Task Management', 'view_all')
    ) {
        if ($task->assigned_to_user_id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }

    return view('admin.tasks.show', compact('task'));
}

public function changeStatus(Request $request, $id)
{
    if (!PermissionHelper::hasPermission('Task Management', 'change_status')) {
    return PermissionHelper::deny();
    }

    $task = Task::findOrFail($id);

    $project = Project::findOrFail($task->project_id);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return back()->with(
            'error',
            \App\Helpers\ProjectLockHelper::message($project)
        );
    }
    
    if (
    PermissionHelper::hasPermission('Task Management', 'view_own') &&
    !PermissionHelper::hasPermission('Task Management', 'view_all')
    ) {
        if ($task->assigned_to_user_id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }

    $oldStatus = $task->status;

    if ($task->status == 'pending') {

        $task->update([
            'status' => 'in_progress'
        ]);
        
        AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $task->project_id,
        'action'      => 'task_status_changed',
        'entity_type' => 'task',
        'entity_id'   => $task->id,
    
        'old_value' => [
            'status' => $oldStatus,
        ],
    
        'new_value' => [
            'status' => 'in_progress',
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return back()->with(
            'success',
            'Task moved to In Progress.'
        );
    }

    if ($task->status == 'in_progress') {

        $task->update([
            'status' => 'completed'
        ]);
        
        AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $task->project_id,
        'action'      => 'task_completed',
        'entity_type' => 'task',
        'entity_id'   => $task->id,
    
        'old_value' => [
            'status' => $oldStatus,
        ],
    
        'new_value' => [
            'status' => 'completed',
        ],
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        return back()->with(
            'success',
            'Task marked as Completed.'
        );
    }

    return back()->with(
        'error',
        'Status cannot be changed.'
    );
}

    public function destroy($id)
    {
        if (!PermissionHelper::hasPermission('Task Management', 'delete')) {
            return PermissionHelper::deny();
        }

        $task = Task::findOrFail($id);

        $project = Project::findOrFail($task->project_id);

        if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
            return back()->with(
                'error',
                \App\Helpers\ProjectLockHelper::message($project)
            );
        }
        
        if (
    PermissionHelper::hasPermission('Task Management', 'view_own') &&
    !PermissionHelper::hasPermission('Task Management', 'view_all')
    ) {
        if ($task->assigned_to_user_id != auth()->id()) {
            return PermissionHelper::deny();
        }
    }
        
        $oldValue = [
            'project_id' => $task->project_id,
            'assigned_to_user_id' => $task->assigned_to_user_id,
            'assigned_by_user_id' => $task->assigned_by_user_id,
            'title' => $task->title,
            'description' => $task->description,
            'due_date' => $task->due_date,
            'priority' => $task->priority,
            'status' => $task->status,
        ];
        
        AuditLog::create([
        'user_id'     => Auth::id(),
        'project_id'  => $task->project_id,
        'action'      => 'task_deleted',
        'entity_type' => 'task',
        'entity_id'   => $task->id,
    
        'old_value' => $oldValue,
    
        'new_value' => null,
    
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }

    private function checkProjectLock($projectId)
{
    $project = Project::findOrFail($projectId);

    if (\App\Helpers\ProjectLockHelper::isLocked($project)) {
        return back()->with(
            'error',
            \App\Helpers\ProjectLockHelper::message($project)
        );
    }

    return null;
}
    
    
}