<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\Employee;
use App\Models\EmployeeActivityLog;
use App\Models\SystemEmailLog;
use App\Models\SystemNotificationLog;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OtherReportController extends Controller
{
    protected function getActiveBusinessId()
    {
        return session('active_business_id') 
            ?: (Auth::check() ? (Auth::user()->active_business_id ?? Auth::user()->business_id) : 7);
    }

    /**
     * Activity Logs Report
     */
    public function activityLogs(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $query = EmployeeActivityLog::with(['employee.currentWorkProfile.department', 'employee.currentWorkProfile.designation'])
            ->whereHas('employee', function($q) use ($businessId) {
                $q->where('business_id', $businessId);
            });

        // Filter: Action Type
        if ($request->filled('action') && $request->action !== 'All') {
            $query->where('action', $request->action);
        }

        // Filter: Date Range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter: Employee Search
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('description', 'like', "%{$s}%")
                  ->orWhere('action', 'like', "%{$s}%")
                  ->orWhere('performed_by', 'like', "%{$s}%")
                  ->orWhereHas('employee', function($sub) use ($s) {
                      $sub->where('first_name', 'like', "%{$s}%")
                          ->orWhere('last_name', 'like', "%{$s}%")
                          ->orWhere('employee_code', 'like', "%{$s}%");
                  });
            });
        }

        // Distinct actions for dropdown
        $actionTypes = EmployeeActivityLog::select('action')->distinct()->pluck('action');

        // Excel Export
        if ($request->has('export') && $request->export === 'excel') {
            $logs = $query->orderBy('created_at', 'desc')->get();
            $filename = "Activity_Logs_" . date('Y_m_d_His') . ".xls";

            return response()->view('admin.report.activity_logs.excel', compact('logs', 'business'))
                ->header('Content-Type', 'application/vnd.ms-excel')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(50)->withQueryString();

        // KPI Metrics
        $totalActivities = (clone $query)->count();
        $todayActivities = (clone $query)->whereDate('created_at', Carbon::today())->count();
        $distinctEmployees = (clone $query)->distinct('employee_id')->count('employee_id');

        return view('admin.report.activity_logs.index', compact(
            'logs',
            'actionTypes',
            'totalActivities',
            'todayActivities',
            'distinctEmployees'
        ));
    }

    /**
     * E-Mail Logs Report
     */
    public function emailLogs(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $query = SystemEmailLog::where('business_id', $businessId);

        // Filter: Category
        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('template_category', $request->category);
        }

        // Filter: Status
        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        // Filter: Date Range
        if ($request->filled('date_from')) {
            $query->whereDate('sent_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sent_at', '<=', $request->date_to);
        }

        // Filter: Search
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('recipient_email', 'like', "%{$s}%")
                  ->orWhere('recipient_name', 'like', "%{$s}%")
                  ->orWhere('subject', 'like', "%{$s}%");
            });
        }

        $categories = [
            'Payroll / Payslip',
            'Statutory & Tax',
            'Performance',
            'Attendance & Leave',
            'Onboarding',
            'System Alert',
            'HR Management'
        ];

        // Excel Export
        if ($request->has('export') && $request->export === 'excel') {
            $logs = $query->orderBy('sent_at', 'desc')->get();
            $filename = "Email_Logs_" . date('Y_m_d_His') . ".xls";

            return response()->view('admin.report.email_logs.excel', compact('logs', 'business'))
                ->header('Content-Type', 'application/vnd.ms-excel')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        $logs = $query->orderBy('sent_at', 'desc')->paginate(50)->withQueryString();

        // KPI Metrics
        $allLogs = (clone $query)->get();
        $totalSent = $allLogs->count();
        $deliveredCount = $allLogs->whereIn('status', ['Delivered', 'Opened'])->count();
        $deliveryRate = $totalSent > 0 ? round(($deliveredCount / $totalSent) * 100, 1) : 100;
        $openedCount = $allLogs->where('status', 'Opened')->count();
        $failedCount = $allLogs->where('status', 'Failed')->count();

        return view('admin.report.email_logs.index', compact(
            'logs',
            'categories',
            'totalSent',
            'deliveryRate',
            'openedCount',
            'failedCount'
        ));
    }

    /**
     * Notification Logs Report
     */
    public function notificationLogs(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $query = SystemNotificationLog::where('business_id', $businessId);

        // Filter: Channel
        if ($request->filled('channel') && $request->channel !== 'All') {
            $query->where('channel', $request->channel);
        }

        // Filter: Status
        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        // Filter: Date Range
        if ($request->filled('date_from')) {
            $query->whereDate('sent_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sent_at', '<=', $request->date_to);
        }

        // Filter: Search
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('message', 'like', "%{$s}%")
                  ->orWhere('target_audience', 'like', "%{$s}%");
            });
        }

        $channels = [
            'Mobile App Push',
            'In-App Alert',
            'SMS Broadcast',
            'WhatsApp Broadcast'
        ];

        // Excel Export
        if ($request->has('export') && $request->export === 'excel') {
            $logs = $query->orderBy('sent_at', 'desc')->get();
            $filename = "Notification_Logs_" . date('Y_m_d_His') . ".xls";

            return response()->view('admin.report.notification_logs.excel', compact('logs', 'business'))
                ->header('Content-Type', 'application/vnd.ms-excel')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        $logs = $query->orderBy('sent_at', 'desc')->paginate(50)->withQueryString();

        // KPI Metrics
        $allLogs = (clone $query)->get();
        $totalBroadcasts = $allLogs->count();
        $totalRecipients = $allLogs->sum('recipient_count');
        $deliveredBroadcasts = $allLogs->where('status', 'Delivered')->count();
        $deliveryRate = $totalBroadcasts > 0 ? round(($deliveredBroadcasts / $totalBroadcasts) * 100, 1) : 100;
        $topChannel = $allLogs->groupBy('channel')->sortDesc()->keys()->first() ?? 'Mobile App Push';

        return view('admin.report.notification_logs.index', compact(
            'logs',
            'channels',
            'totalBroadcasts',
            'totalRecipients',
            'deliveryRate',
            'topChannel'
        ));
    }
}
