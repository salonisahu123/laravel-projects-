<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Permission;
use App\Models\User;
use App\Services\TenantManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    /**
     * Get authorization details and permissions for the current user.
     */
    private function getAccessInfo()
    {
        $authUser = Auth::user();
        $isSuperAdmin = ($authUser->is_admin === 'ADM');
        $isCompanyAdmin = ($authUser->is_admin === 'COM');

        $permission = null;
        if ($authUser->role_id) {
            $targetCompanyId = $isCompanyAdmin ? $authUser->id : ($authUser->company_id ?: 102);
            $permission = Permission::where('role_id', $authUser->role_id)
                ->where(function ($q) use ($targetCompanyId) {
                    $q->whereNull('company_id')->orWhere('company_id', $targetCompanyId);
                })
                ->first();
        }

        // Super Admin has full view & delete access.
        // Company Admin or other roles require activity_log_view or activity_log_delete granted.
        $canView = $isSuperAdmin || ($permission && ($permission->activity_log_view == 2 || $permission->activity_log_delete == 2));
        $canDelete = $isSuperAdmin || ($permission && $permission->activity_log_delete == 2);

        return [
            'authUser' => $authUser,
            'isSuperAdmin' => $isSuperAdmin,
            'isCompanyAdmin' => $isCompanyAdmin,
            'permission' => $permission,
            'canView' => $canView,
            'canDelete' => $canDelete,
        ];
    }

    /**
     * Apply strict multi-tenant scoping to the query.
     */
    private function applyTenantScope($query, $access, $filterCompanyId = null)
    {
        $authUser = $access['authUser'];
        $isSuperAdmin = $access['isSuperAdmin'];
        $isCompanyAdmin = $access['isCompanyAdmin'];

        if ($isSuperAdmin) {
            if ($filterCompanyId && $filterCompanyId !== 'all') {
                if ($filterCompanyId === 'legacy_system') {
                    $query->whereNull('activities.company_id');
                } else {
                    $query->where('activities.company_id', $filterCompanyId);
                }
            }
        } elseif ($isCompanyAdmin) {
            $myCompanyId = $authUser->id;
            $companyUserIds = User::where('company_id', $myCompanyId)->orWhere('id', $myCompanyId)->pluck('id')->toArray();
            $query->where(function ($q) use ($myCompanyId, $companyUserIds) {
                $q->where('activities.company_id', $myCompanyId)
                    ->orWhere(function ($sub) use ($companyUserIds) {
                        $sub->whereNull('activities.company_id')->whereIn('activities.auth_id', $companyUserIds);
                    });
            });
        } else {
            $targetCompanyId = $authUser->company_id ?: 102;
            $companyUserIds = User::where('company_id', $targetCompanyId)->orWhere('id', $targetCompanyId)->pluck('id')->toArray();
            $query->where(function ($q) use ($targetCompanyId, $companyUserIds) {
                $q->where('activities.company_id', $targetCompanyId)
                    ->orWhere(function ($sub) use ($companyUserIds) {
                        $sub->whereNull('activities.company_id')->whereIn('activities.auth_id', $companyUserIds);
                    });
            });
        }
    }

    /**
     * Display activity logs list with filters and DB Space Management statistics.
     */
    public function index(Request $request)
    {
        $access = $this->getAccessInfo();
        if (!$access['canView']) {
            abort(403, 'Unauthorized. You do not have permission to view activity logs.');
        }

        $authUser = $access['authUser'];
        $isSuperAdmin = $access['isSuperAdmin'];
        $isCompanyAdmin = $access['isCompanyAdmin'];
        $canDelete = $access['canDelete'];

        $filterCompanyId = $request->query('company_id', ($isSuperAdmin ? 'all' : $authUser->id));
        $filterAuthId = $request->query('auth_id');
        $filterOperation = $request->query('operation');
        $filterTable = $request->query('table_name');
        $search = $request->query('search');
        $fromDate = $request->query('from_date');
        $toDate = $request->query('to_date');
        $perPage = min((int) $request->query('per_page', 25), 100);

        // Base query with relations
        $query = Activity::query()
            ->with(['user', 'company'])
            ->latest('activities.id');

        // Apply multi-tenant security scope
        $this->applyTenantScope($query, $access, $filterCompanyId);

        // Filter: Specific User / Employee
        if ($filterAuthId && $filterAuthId !== 'all') {
            $query->where('activities.auth_id', $filterAuthId);
        }

        // Filter: Operation
        if ($filterOperation && $filterOperation !== 'all') {
            $query->where('activities.operation', $filterOperation);
        }

        // Filter: Table Name / Module
        if ($filterTable && $filterTable !== 'all') {
            $query->where('activities.table_name', $filterTable);
        }

        // Filter: Date Range
        if ($fromDate) {
            $query->whereDate('activities.created_at', '>=', Carbon::parse($fromDate)->startOfDay());
        }
        if ($toDate) {
            $query->whereDate('activities.created_at', '<=', Carbon::parse($toDate)->endOfDay());
        }

        // Filter: Search Keyword
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('activities.description', 'like', "%{$search}%")
                    ->orWhere('activities.remark', 'like', "%{$search}%")
                    ->orWhere('activities.table_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $activities = $query->paginate($perPage)->withQueryString();

        // Scope-based KPI Metrics for DB Space Management
        $statsQuery = Activity::query();
        $this->applyTenantScope($statsQuery, $access, ($isSuperAdmin ? 'all' : $authUser->id));
        $totalLogsCount = (clone $statsQuery)->count();

        $monthLogsCount = (clone $statsQuery)
            ->where('activities.created_at', '>=', Carbon::now()->startOfMonth())
            ->count();

        $todayLogsCount = (clone $statsQuery)
            ->whereDate('activities.created_at', Carbon::today())
            ->count();

        // Estimated Database Storage (Avg ~450 bytes per row + index overhead)
        $estStorageBytes = $totalLogsCount * 450;
        $estStorageFormatted = $this->formatBytes($estStorageBytes);

        // Fetch distinct modules/tables and operations for filter dropdowns
        $distinctTables = Activity::distinct()->whereNotNull('table_name')->pluck('table_name')->sort()->values();
        $distinctOperations = Activity::distinct()->whereNotNull('operation')->pluck('operation')->sort()->values();

        // Fetch Companies list (Super Admin only)
        $companies = $isSuperAdmin
            ? User::where('is_admin', 'COM')->orderBy('name')->get()
            : collect();

        // Fetch Users list within current scope for filter dropdown
        $usersQuery = User::query();
        if ($isSuperAdmin) {
            if ($filterCompanyId && $filterCompanyId !== 'all' && $filterCompanyId !== 'legacy_system') {
                $usersQuery->where(function ($q) use ($filterCompanyId) {
                    $q->where('company_id', $filterCompanyId)->orWhere('id', $filterCompanyId);
                });
            }
        } elseif ($isCompanyAdmin) {
            $myCompanyId = $authUser->id;
            $usersQuery->where(function ($q) use ($myCompanyId) {
                $q->where('company_id', $myCompanyId)->orWhere('id', $myCompanyId);
            });
        } else {
            $targetCompanyId = $authUser->company_id ?: 102;
            $usersQuery->where(function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId)->orWhere('id', $targetCompanyId);
            });
        }
        $users = $usersQuery->orderBy('name')->get();

        return view('activity.index', compact(
            'activities',
            'totalLogsCount',
            'monthLogsCount',
            'todayLogsCount',
            'estStorageFormatted',
            'distinctTables',
            'distinctOperations',
            'companies',
            'users',
            'filterCompanyId',
            'filterAuthId',
            'filterOperation',
            'filterTable',
            'search',
            'fromDate',
            'toDate',
            'perPage',
            'canDelete',
            'isSuperAdmin',
            'isCompanyAdmin'
        ));
    }

    /**
     * Delete a single activity log record.
     */
    public function destroy($id)
    {
        $access = $this->getAccessInfo();
        if (!$access['canDelete']) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You do not have permission to delete activity logs.',
            ], 403);
        }

        $authUser = $access['authUser'];
        $activity = Activity::findOrFail($id);

        // Strict Multi-tenant ownership check
        if (!$access['isSuperAdmin']) {
            $myCompanyId = $access['isCompanyAdmin'] ? $authUser->id : ($authUser->company_id ?: 102);
            $belongsToCompany = ((int) $activity->company_id === (int) $myCompanyId);

            if (!$belongsToCompany) {
                // Check if the user who created it belongs to this company
                $creator = User::find($activity->auth_id);
                $belongsToCompany = ($creator && ((int) $creator->company_id === (int) $myCompanyId || (int) $creator->id === (int) $myCompanyId));
            }

            if (!$belongsToCompany) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. You can only delete logs belonging to your own company.',
                ], 403);
            }
        }

        $activity->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Activity log deleted successfully.',
            ]);
        }

        return redirect()->back()->with('success', 'Activity log deleted successfully.');
    }

    /**
     * Bulk delete selected activity logs.
     */
    public function bulkDestroy(Request $request)
    {
        $access = $this->getAccessInfo();
        if (!$access['canDelete']) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You do not have permission to delete activity logs.',
            ], 403);
        }

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No logs selected.'], 400);
        }

        $query = Activity::whereIn('id', $ids);
        $this->applyTenantScope($query, $access);

        $deletedCount = $query->delete();

        return response()->json([
            'success' => true,
            'message' => "Successfully deleted {$deletedCount} selected activity logs.",
            'deleted_count' => $deletedCount,
        ]);
    }

    /**
     * Preview count and storage size for purge operation before executing.
     */
    public function purgePreview(Request $request)
    {
        $access = $this->getAccessInfo();
        if (!$access['canDelete']) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $query = $this->buildPurgeQuery($request, $access);
        $count = $query->count();
        $bytes = $count * 450;

        return response()->json([
            'success' => true,
            'count' => $count,
            'count_formatted' => number_format($count),
            'est_bytes' => $bytes,
            'est_size' => $this->formatBytes($bytes),
        ]);
    }

    /**
     * Execute Purge / Cleanup to reclaim DB space.
     */
    public function purge(Request $request)
    {
        $access = $this->getAccessInfo();
        if (!$access['canDelete']) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $authUser = $access['authUser'];
        $query = $this->buildPurgeQuery($request, $access);

        $timeframe = $request->input('timeframe', '30_days');
        $timeframeLabel = match ($timeframe) {
            '7_days' => 'older than 7 days (Weekly)',
            '30_days' => 'older than 30 days (Monthly)',
            '90_days' => 'older than 90 days (Quarterly)',
            'custom' => 'custom date range',
            'all' => 'all historical records',
            default => 'selected criteria',
        };

        $count = $query->count();
        if ($count === 0) {
            return response()->json([
                'success' => false,
                'message' => 'No activity logs match the selected cleanup criteria.',
            ], 422);
        }

        // Execute bulk deletion
        $deleted = $query->delete();

        // Record the cleanup activity
        $companyScopeId = $access['isCompanyAdmin'] ? $authUser->id : ($authUser->company_id ?: 102);
        Activity::create([
            'company_id' => $companyScopeId,
            'auth_id' => $authUser->id,
            'table_name' => 'activities',
            'table_id' => 0,
            'operation' => 'delete',
            'description' => "DB Space Manager: Purged {$deleted} activity logs ({$timeframeLabel}) to optimize database storage.",
        ]);

        return response()->json([
            'success' => true,
            'message' => "DB Space Cleaned! Successfully removed {$deleted} logs ({$this->formatBytes($deleted * 450)} space reclaimed).",
            'deleted_count' => $deleted,
            'reclaimed_space' => $this->formatBytes($deleted * 450),
        ]);
    }

    /**
     * Build the query for purging based on user request and strict security scopes.
     */
    private function buildPurgeQuery(Request $request, array $access)
    {
        $authUser = $access['authUser'];
        $isSuperAdmin = $access['isSuperAdmin'];
        $isCompanyAdmin = $access['isCompanyAdmin'];

        $query = Activity::query();

        // 1. Company Scope
        if ($isSuperAdmin) {
            $companyId = $request->input('company_id', 'all');
            if ($companyId && $companyId !== 'all') {
                if ($companyId === 'legacy_system') {
                    $query->whereNull('activities.company_id');
                } else {
                    $query->where('activities.company_id', $companyId);
                }
            }
        } elseif ($isCompanyAdmin) {
            // Company Admin is STRICTLY locked to their own company logs!
            $myCompanyId = $authUser->id;
            $companyUserIds = User::where('company_id', $myCompanyId)->orWhere('id', $myCompanyId)->pluck('id')->toArray();
            $query->where(function ($q) use ($myCompanyId, $companyUserIds) {
                $q->where('activities.company_id', $myCompanyId)
                    ->orWhere(function ($sub) use ($companyUserIds) {
                        $sub->whereNull('activities.company_id')->whereIn('activities.auth_id', $companyUserIds);
                    });
            });
        } else {
            $targetCompanyId = $authUser->company_id ?: 102;
            $companyUserIds = User::where('company_id', $targetCompanyId)->orWhere('id', $targetCompanyId)->pluck('id')->toArray();
            $query->where(function ($q) use ($targetCompanyId, $companyUserIds) {
                $q->where('activities.company_id', $targetCompanyId)
                    ->orWhere(function ($sub) use ($companyUserIds) {
                        $sub->whereNull('activities.company_id')->whereIn('activities.auth_id', $companyUserIds);
                    });
            });
        }

        // 2. Employee / User Filter
        $authId = $request->input('auth_id');
        if ($authId && $authId !== 'all') {
            $query->where('activities.auth_id', $authId);
        }

        // 3. Module / Table Filter
        $tableName = $request->input('table_name');
        if ($tableName && $tableName !== 'all') {
            $query->where('activities.table_name', $tableName);
        }

        // 4. Operation Filter
        $operation = $request->input('operation');
        if ($operation && $operation !== 'all') {
            $query->where('activities.operation', $operation);
        }

        // 5. Timeframe / Date Range
        $timeframe = $request->input('timeframe', '30_days');
        switch ($timeframe) {
            case '7_days': // Weekly purge: older than 7 days
                $query->where('activities.created_at', '<', Carbon::now()->subDays(7));
                break;
            case '30_days': // Monthly purge: older than 30 days
                $query->where('activities.created_at', '<', Carbon::now()->subDays(30));
                break;
            case '90_days': // Quarterly purge: older than 90 days
                $query->where('activities.created_at', '<', Carbon::now()->subDays(90));
                break;
            case 'custom':
                if ($request->filled('from_date')) {
                    $query->whereDate('activities.created_at', '>=', Carbon::parse($request->input('from_date'))->startOfDay());
                }
                if ($request->filled('to_date')) {
                    $query->whereDate('activities.created_at', '<=', Carbon::parse($request->input('to_date'))->endOfDay());
                }
                break;
            case 'all':
                // No date restriction: all logs matching company & employee filter
                break;
        }

        return $query;
    }

    /**
     * Helper to format bytes to human-readable size.
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
