<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\Project;
use App\Helpers\PermissionHelper;


class AuditLogController extends Controller
{
   public function index(Request $request)
{
    if (!PermissionHelper::hasPermission('Audit Logs', 'view_all')) {
    return PermissionHelper::deny();
    }

    $query = AuditLog::with(['user', 'project']);

    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    if ($request->filled('project_id')) {
        $query->where('project_id', $request->project_id);
    }

    if ($request->filled('action')) {
        $query->where('action', $request->action);
    }

    if ($request->filled('entity_type')) {
        $query->where('entity_type', $request->entity_type);
    }

    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }

    $logs = $query->latest()->paginate(50)->withQueryString();

    $users = User::orderBy('name')->get();
    $projects = Project::orderBy('project_name')->get();
    $actions = AuditLog::select('action')->distinct()->pluck('action');
    $entityTypes = AuditLog::select('entity_type')->distinct()->pluck('entity_type');

    return view('admin.audit-logs.index', compact(
        'logs',
        'users',
        'projects',
        'actions',
        'entityTypes'
    ));
}

}