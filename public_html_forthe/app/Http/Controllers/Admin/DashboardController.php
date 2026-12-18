<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\PermissionHelper;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Project;
use App\Models\Document;
use App\Models\Task;
use App\Models\Notification;
use App\Models\AuditLog;

class DashboardController extends Controller
{
   public function index()
{
    if (
        !PermissionHelper::hasPermission('Dashboard', 'view_all') &&
        !PermissionHelper::hasPermission('Dashboard', 'view_own')
    ) {
        return PermissionHelper::deny();
    }

    $user = auth()->user();

    $canViewAll = PermissionHelper::hasPermission('Dashboard', 'view_all');

  
    if ($user->role_id == 1 || $canViewAll) {
        $allowedUserIds = User::pluck('id')->toArray();
    
        $projectQuery = Project::query();
    } else {
        // Dashboard view_own: only logged-in user's assigned projects
        $allowedUserIds = [$user->id];
    
        $projectQuery = Project::whereJsonContains(
            'assigned_staff_ids',
            (string) $user->id
        );
    }

    ////////////////////////// Filter ///////////////////////////
    
    if (request()->filled('project_type')) {
    $projectQuery->where('project_type', request('project_type'));
    }
    
    if (request()->filled('stage_id')) {
        $projectQuery->where('stage_id', request('stage_id'));
    }
    
    
    if (request()->filled('filter_date')) {
        $filterDate = request('filter_date');
        $filterBy = request('filter_by', 'day');
    
        if ($filterBy === 'month') {
            $projectQuery->whereYear('created_at', \Carbon\Carbon::parse($filterDate)->year)
                ->whereMonth('created_at', \Carbon\Carbon::parse($filterDate)->month);
        } elseif ($filterBy === 'year') {
            $projectQuery->whereYear('created_at', \Carbon\Carbon::parse($filterDate)->year);
        } else {
            $projectQuery->whereDate('created_at', $filterDate);
        }
    }

    $projectIds = (clone $projectQuery)->pluck('id');
    
    ////////////////////////// Project name + type show on chart hover ///////////////////////////
    
    $typeProjects = [];
    
    $stageProjects = [];

    $stageNames = [
        1 => 'Client Onboarded',
        2 => 'Document Collection',
        3 => 'Verification',
        4 => 'Application Drafting',
        5 => 'Submitted to Portal',
        6 => 'Under Review',
        7 => 'Query Raised',
        8 => 'Compliance Submitted',
        9 => 'Approved / Rejected',
    ];
    
    foreach ((clone $projectQuery)->get() as $project) {
        $stageLabel = $stageNames[$project->stage_id] ?? 'Stage ' . $project->stage_id;
        $stageProjects[$stageLabel][] = $project->project_name;
    }

    foreach ((clone $projectQuery)->get() as $project) {
        $typeProjects[$project->project_type][] = $project->project_name;
    }
    
        
    $staffQuery = User::whereIn('id', $allowedUserIds)
        ->whereIn('role_id', [2, 3]); // Admin Staff + Consultant Staff only
    
    if (request()->filled('filter_date')) {
        $filterDate = request('filter_date');
        $filterBy = request('filter_by', 'day');
    
        if ($filterBy === 'month') {
            $staffQuery->whereYear('created_at', \Carbon\Carbon::parse($filterDate)->year)
                ->whereMonth('created_at', \Carbon\Carbon::parse($filterDate)->month);
        } elseif ($filterBy === 'year') {
            $staffQuery->whereYear('created_at', \Carbon\Carbon::parse($filterDate)->year);
        } else {
            $staffQuery->whereDate('created_at', $filterDate);
        }
    }
     
    //////////////// Cards + Chart /////////////////////////

    $dashboard = [
        
    // Total Projects
    'totalProjects' => (clone $projectQuery)->count(),
       
     // Card 1
    'totalActiveProjects' => (clone $projectQuery)
        ->whereIn('status', ['in_progress'])
        ->count(),

    // Card 2
    'userCount' => (clone $staffQuery)->count(),

    // Card 3
    'clientCount' => Project::whereIn('id', $projectIds)
        ->distinct('client_id')
        ->count('client_id'),

    // Card 4
    'pendingDocuments' => Document::whereIn('project_id', $projectIds)
        ->where('status', 'uploaded')
        ->count(),
      
    // Card 5  
    'delayedCases' => (clone $projectQuery)
    ->whereNotIn('status', ['completed', 'cancelled'])
    ->whereNotNull('expected_completion_date')
    ->whereDate('expected_completion_date', '<', now())
    ->count(),
    
    // Total Tasks
   'totalTasks' => Task::whereIn('assigned_to_user_id', $allowedUserIds) ->whereIn('project_id', $projectIds) ->count(),
    
    // Card 6  
   'pendingTasks' => Task::whereIn('assigned_to_user_id', $allowedUserIds)
    ->whereIn('project_id', $projectIds)
    ->where('status', 'pending')
    ->count(),
    
    // Card 7  
    'completedTasks' => Task::whereIn('assigned_to_user_id', $allowedUserIds)
    ->whereIn('project_id', $projectIds)
    ->where('status', 'completed')
    ->count(),
    
    // Stage chart
    'projectsByStage' => (clone $projectQuery)
    ->selectRaw('stage_id, COUNT(*) as total')
    ->groupBy('stage_id')
    ->pluck('total', 'stage_id'),
    
    'projectsByType' => (clone $projectQuery)
    ->selectRaw('project_type, COUNT(*) as total')
    ->groupBy('project_type')
    ->pluck('total', 'project_type'),

    ];
    
    //////////////// Task list /////////////////////////

    $taskList = Task::whereIn('assigned_to_user_id', $allowedUserIds)
    ->whereIn('project_id', $projectIds)
    ->latest()
    ->take(5)
    ->get();

    ///////////////// Recent activity ////////////////// 
    $recentActivities = AuditLog::latest()
    ->take(5)
    ->get();
    

    $notifications = [
        'unread' => Notification::whereIn('user_id', $allowedUserIds)
            ->where('is_read', 0)
            ->latest()
            ->get(),

        'read' => Notification::whereIn('user_id', $allowedUserIds)
            ->where('is_read', 1)
            ->latest()
            ->take(20)
            ->get(),
    ];
    
    $typeLabels = [];
    $typeValues = [];
    
    foreach ($dashboard['projectsByType'] as $type => $count) {
        $typeLabels[] = $type;
        $typeValues[] = $count;
    }
 

    return view('admin.dashboard.index', [
        'authUser' => $user,
        'dashboard' => $dashboard,

        'unreadNotifications' => $notifications['unread'],
        'readNotifications' => $notifications['read'],
        'unreadCount' => $notifications['unread']->count(),
        'taskList' => $taskList,
        'typeLabels' => $typeLabels,
        'typeValues' => $typeValues,
        'typeProjects' => $typeProjects,
        'stageProjects' => $stageProjects,
        'recentActivities' => $recentActivities,
    ]);
}

    private function getAllowedUserIds($userId)
    {
        $childUserIds = User::where('user_id', $userId)
            ->pluck('id')
            ->toArray();

        return array_unique(array_merge([$userId], $childUserIds));
    }

    public function markAsRead($id)
    {
        if (!PermissionHelper::hasPermission('Notifications', 'mark_read')) {
        return PermissionHelper::deny();
        }

        $user = auth()->user();

        if (PermissionHelper::hasPermission('Notifications', 'view_all')) {
        $notification = Notification::find($id);
        } else {
            $notification = Notification::where('id', $id)
                ->where('user_id', $user->id)
                ->first();
        }

        if ($notification) {

            $oldValue = [
                'is_read' => $notification->is_read,
            ];

            $notification->is_read = 1;
            $notification->save();

            AuditLog::create([
                'user_id'     => auth()->id(),
                'project_id'  => $notification->project_id,
                'action'      => 'notification_read',
                'entity_type' => 'notification',
                'entity_id'   => $notification->id,

                'old_value' => $oldValue,

                'new_value' => [
                    'is_read' => $notification->is_read,
                ],

                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }
}