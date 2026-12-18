<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MissingPunchRequest;
use App\Models\LeaveRequest;
use App\Models\HelpdeskPermissionRequest;
use App\Models\AttendanceDaily;
use App\Models\AttendanceDailyDetail;
use App\Models\LeaveBalance;
use App\Models\LeaveBalanceHistory;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Workflow;
use App\Models\WorkflowRequest;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class RequestController extends Controller
{
    public function index()
    {
        return view('admin.hr.requests.index');
    }

    // === Attendance Requests (Missing Punch) ===
    public function attendance(Request $request)
    {
        $business_id = session('business_id') ?: (auth()->check() ? auth()->user()->active_business_id : null);
        $query = MissingPunchRequest::with(['employee.employee.profile', 'employee.employee.workProfiles', 'approver']);
        
        // Fetch masters for filters
        $locations = \App\Models\Location::all();
        $employees = \App\Models\Employee::select('id', 'first_name', 'last_name', 'employee_code')->get();

        // Location Filter
        if ($request->filled('location_id')) {
            $query->whereHas('employee.employee.workProfiles', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        // Status Filter - Default to 'Open' matching screenshot
        $status = $request->input('status', 'Open');
        if ($status && strtolower($status) !== 'all') {
            if (in_array(strtolower($status), ['open', 'pending'])) {
                $query->whereIn(DB::raw('LOWER(status)'), ['open', 'pending']);
            } else {
                $query->where(DB::raw('LOWER(status)'), strtolower($status));
            }
        }

        // Date Range Filter
        if ($request->filled('start_date') && $request->filled('end_date')) {
            try {
                $startDate = Carbon::parse($request->start_date)->format('Y-m-d');
                $endDate = Carbon::parse($request->end_date)->format('Y-m-d');
                $query->whereBetween('attendance_date', [$startDate, $endDate]);
            } catch (\Exception $e) {}
        } elseif ($request->filled('start_date')) {
            try {
                $startDate = Carbon::parse($request->start_date)->format('Y-m-d');
                $query->where('attendance_date', '>=', $startDate);
            } catch (\Exception $e) {}
        } elseif ($request->filled('end_date')) {
            try {
                $endDate = Carbon::parse($request->end_date)->format('Y-m-d');
                $query->where('attendance_date', '<=', $endDate);
            } catch (\Exception $e) {}
        }

        // Search Filter (Name, Employee Code, Biometric Code, ID)
        if ($request->filled('search')) {
            $search = trim($request->search);
            if (preg_match('/\((.*?)\)/', $search, $match)) {
                $search = trim($match[1]);
            }
            $query->where(function($q) use ($search) {
                $q->whereHas('employee', function($qUser) use ($search) {
                    $qUser->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('employee.employee', function($qEmp) use ($search) {
                    $qEmp->where('employee_code', 'like', "%{$search}%")
                         ->orWhere('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                })->orWhereHas('employee.employee.profile', function($qProf) use ($search) {
                    $qProf->where('biometric_code', 'like', "%{$search}%");
                })->orWhere('id', 'like', "%{$search}%");
            });
        }

        // Per page records (default 5 like screenshot)
        $perPage = (int) $request->input('per_page', 5);
        if (!in_array($perPage, [5, 10, 20, 25, 50, 100])) {
            $perPage = 5;
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->all());

        // Quick status counts for tabs/badges
        $totalOpen = MissingPunchRequest::whereIn(DB::raw('LOWER(status)'), ['open', 'pending'])->count();
        $totalApproved = MissingPunchRequest::where(DB::raw('LOWER(status)'), 'approved')->count();
        $totalRejected = MissingPunchRequest::where(DB::raw('LOWER(status)'), 'rejected')->count();
        $totalAll = MissingPunchRequest::count();
        
        return view('admin.hr.requests.attendance', compact(
            'requests', 'locations', 'employees', 'perPage',
            'totalOpen', 'totalApproved', 'totalRejected', 'totalAll'
        ));
    }

    public function attendanceExport(Request $request)
    {
        $query = MissingPunchRequest::with(['employee.employee.profile', 'employee.employee.workProfiles']);

        if ($request->filled('location_id')) {
            $query->whereHas('employee.employee.workProfiles', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        $status = $request->input('status', 'Open');
        if ($status && strtolower($status) !== 'all') {
            if (in_array(strtolower($status), ['open', 'pending'])) {
                $query->whereIn(DB::raw('LOWER(status)'), ['open', 'pending']);
            } else {
                $query->where(DB::raw('LOWER(status)'), strtolower($status));
            }
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            try {
                $startDate = Carbon::parse($request->start_date)->format('Y-m-d');
                $endDate = Carbon::parse($request->end_date)->format('Y-m-d');
                $query->whereBetween('attendance_date', [$startDate, $endDate]);
            } catch (\Exception $e) {}
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            if (preg_match('/\((.*?)\)/', $search, $match)) {
                $search = trim($match[1]);
            }
            $query->where(function($q) use ($search) {
                $q->whereHas('employee', function($qUser) use ($search) {
                    $qUser->where('name', 'like', "%{$search}%");
                })->orWhereHas('employee.employee', function($qEmp) use ($search) {
                    $qEmp->where('employee_code', 'like', "%{$search}%")
                         ->orWhere('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                })->orWhere('id', 'like', "%{$search}%");
            });
        }

        $filteredData = $query->orderBy('created_at', 'desc')->get();
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\MissedPunchExport($filteredData), 'missed_punch_requests.xlsx');
    }

    public function attendanceAction(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
        ]);

        $punchRequest = MissingPunchRequest::findOrFail($id);
        $adminRemark = $request->input('admin_remark') ?: ($request->action == 'approve' ? 'Approved by Admin' : 'Rejected by Admin');

        if ($request->action == 'approve') {
            DB::transaction(function () use ($punchRequest, $request, $adminRemark) {
                $punchRequest->update([
                    'status' => 'Approved',
                    'admin_remark' => $adminRemark,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);

                // Determine punch times safely
                $rawIn = $request->input('punch_in') ?: ($punchRequest->requested_punch_in ? Carbon::parse($punchRequest->requested_punch_in)->format('H:i') : '09:30');
                $rawOut = $request->input('punch_out') ?: ($punchRequest->requested_punch_out ? Carbon::parse($punchRequest->requested_punch_out)->format('H:i') : '18:30');

                $dateStr = Carbon::parse($punchRequest->attendance_date)->format('Y-m-d');
                $punchInDateTime = Carbon::parse($dateStr . ' ' . $rawIn);
                $punchOutDateTime = Carbon::parse($dateStr . ' ' . $rawOut);

                $diffMinutes = $punchInDateTime->diffInMinutes($punchOutDateTime);
                $hours = floor($diffMinutes / 60);
                $mins = $diffMinutes % 60;
                $workingTime = sprintf('%02d:%02d:00', $hours, $mins);

                $attendance = AttendanceDaily::updateOrCreate(
                    [
                        'business_id' => $punchRequest->business_id,
                        'employee_id' => $punchRequest->employee_id,
                        'attendance_date' => $punchRequest->attendance_date,
                    ],
                    [
                        'status' => 'Present',
                        'day' => Carbon::parse($punchRequest->attendance_date)->format('l'),
                        'working_time_for_day' => $workingTime,
                        'total_working_time' => $workingTime,
                        'remark' => $adminRemark,
                    ]
                );

                AttendanceDailyDetail::create([
                    'attendance_daily_id' => $attendance->id,
                    'business_id' => $punchRequest->business_id,
                    'employee_id' => $punchRequest->employee_id,
                    'punch_in_time' => $punchInDateTime,
                    'punch_out_time' => $punchOutDateTime,
                    'total_working_time' => $workingTime,
                    'punch_in_type' => 'Manual Approval',
                    'punch_out_type' => 'Manual Approval',
                    'device_name' => 'Web Admin (Missed Punch)',
                    'remark' => $adminRemark,
                ]);

                $emp = Employee::find($punchRequest->employee_id) ?: Employee::where('user_id', $punchRequest->employee_id)->first();
                $targetUserId = $emp ? $emp->user_id : $punchRequest->employee_id;

                \App\Models\AppNotification::create([
                    'business_id' => $punchRequest->business_id,
                    'user_id' => $targetUserId,
                    'title' => 'Missing Punch Approved',
                    'message' => 'Your missing punch request for ' . Carbon::parse($punchRequest->attendance_date)->format('d-M-Y') . ' has been approved. Remark: ' . $adminRemark,
                    'type' => 'attendance_request',
                    'is_read' => 0
                ]);
            });

            return redirect()->back()->with('success', 'Missed punch request #' . $id . ' approved and attendance marked Present.');
        } else {
            $punchRequest->update([
                'status' => 'Rejected',
                'admin_remark' => $adminRemark,
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            $emp = Employee::find($punchRequest->employee_id) ?: Employee::where('user_id', $punchRequest->employee_id)->first();
            $targetUserId = $emp ? $emp->user_id : $punchRequest->employee_id;

            \App\Models\AppNotification::create([
                'business_id' => $punchRequest->business_id,
                'user_id' => $targetUserId,
                'title' => 'Missing Punch Rejected',
                'message' => 'Your missing punch request for ' . Carbon::parse($punchRequest->attendance_date)->format('d-M-Y') . ' has been rejected. Remark: ' . $adminRemark,
                'type' => 'attendance_request',
                'is_read' => 0
            ]);

            return redirect()->back()->with('success', 'Missed punch request #' . $id . ' rejected.');
        }
    }

    public function attendanceDelete($id)
    {
        try {
            $punchRequest = MissingPunchRequest::findOrFail($id);
            $punchRequest->delete();

            return redirect()->back()->with('success', 'Missed punch request #' . $id . ' deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete attendance request: ' . $e->getMessage());
        }
    }

    // === Leave Requests ===
    public function leave(Request $request)
    {
        $business_id = session('business_id');
        $query = LeaveRequest::with(['leaveType', 'employee']);
        
        // Fetch masters for filters
        $locations = \App\Models\Location::all();
        $leaveTypes = \App\Models\LeaveType::all();
        $employees = \App\Models\Employee::select('id', 'first_name', 'last_name', 'employee_code')->get();

        // Apply filters
        if ($request->filled('location_id')) {
            $query->whereHas('employee.employee.currentWorkProfile', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }
        
        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        if ($request->filled('status') && strtolower($request->status) != 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('from_date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->where('from_date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->where('to_date', '<=', $request->end_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            // extract code from "Name (Code)" if selected from datalist
            preg_match('/\((.*?)\)/', $search, $match);
            if (isset($match[1])) {
                $search = $match[1];
            }
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhereHas('employee', function($q2) use ($search) {
                      $q2->where('employee_code', 'like', "%$search%");
                  });
            });
        }

        $requests = $query->orderBy('created_at', 'desc')->get();
        $pendingRequests = $requests->filter(function($r) { return strtolower($r->status) == 'pending'; });
        $approvedRequests = $requests->filter(function($r) { return strtolower($r->status) == 'approved'; });
        $rejectedRequests = $requests->filter(function($r) { return strtolower($r->status) == 'rejected'; });
        
        return view('admin.hr.requests.leave', compact(
            'pendingRequests', 'approvedRequests', 'rejectedRequests', 'requests', 
            'locations', 'leaveTypes', 'employees'
        ));
    }

    public function leaveExport(Request $request)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\LeaveRequestExport, 'leave_requests.xlsx');
    }

    public function leaveAction(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_remark' => 'required|string|max:255',
        ]);

        $leaveRequest = LeaveRequest::findOrFail($id);
        $emp = Employee::find($leaveRequest->employee_id) ?: Employee::where('user_id', $leaveRequest->employee_id)->first();
        $targetUserId = $emp ? $emp->user_id : $leaveRequest->employee_id;
        $targetEmpId = $emp ? $emp->id : $leaveRequest->employee_id;

        if ($request->action == 'approve') {
            // Check balance using target user_id (LeaveBalance stores user_id in employee_id column)
            $balance = LeaveBalance::where(function($q) use ($targetUserId, $targetEmpId) {
                                        $q->where('employee_id', $targetUserId)
                                          ->orWhere('employee_id', $targetEmpId);
                                    })
                                    ->where('leave_type_id', $leaveRequest->leave_type_id)
                                    ->first();
            
            if (!$balance || $balance->balance < $leaveRequest->total_days) {
                return redirect()->back()->with('error', 'Insufficient leave balance.');
            }

            DB::transaction(function () use ($leaveRequest, $request, $balance, $targetUserId) {
                // Deduct balance
                $balance->balance -= $leaveRequest->total_days;
                $balance->save();

                // Log History
                LeaveBalanceHistory::create([
                    'business_id' => $leaveRequest->business_id,
                    'employee_id' => $targetUserId,
                    'leave_type_id' => $leaveRequest->leave_type_id,
                    'action' => 'deduct',
                    'days' => $leaveRequest->total_days,
                    'reason' => 'Leave Approved. Remark: ' . $request->admin_remark,
                ]);

                // Update Request Status
                $leaveRequest->update([
                    'status' => 'Approved',
                    'remarks' => $request->admin_remark,
                ]);

                \App\Models\AppNotification::create([
                    'business_id' => $leaveRequest->business_id,
                    'user_id' => $targetUserId,
                    'title' => 'Leave Request Approved',
                    'message' => 'Your leave request for ' . $leaveRequest->total_days . ' day(s) from ' . $leaveRequest->from_date . ' to ' . $leaveRequest->to_date . ' has been approved.',
                    'type' => 'leave_request',
                    'is_read' => 0
                ]);
            });

            return redirect()->back()->with('success', 'Leave Request Approved and Balance Deducted');
        } else {
            $leaveRequest->update([
                'status' => 'Rejected',
                'remarks' => $request->admin_remark,
            ]);

            \App\Models\AppNotification::create([
                'business_id' => $leaveRequest->business_id,
                'user_id' => $targetUserId,
                'title' => 'Leave Request Rejected',
                'message' => 'Your leave request from ' . $leaveRequest->from_date . ' to ' . $leaveRequest->to_date . ' has been rejected. Remark: ' . $request->admin_remark,
                'type' => 'leave_request',
                'is_read' => 0
            ]);

            return redirect()->back()->with('success', 'Leave Request Rejected');
        }
    }

    public function leaveDelete(Request $request, $id)
    {
        try {
            $leaveRequest = LeaveRequest::findOrFail($id);
            $leaveRequest->delete();
            return redirect()->back()->with('success', 'Leave request deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete leave request: ' . $e->getMessage());
        }
    }

    // === Helpdesk Requests (Tickets) ===
    public function helpdesk(Request $request)
    {
        $business_id = session('business_id');
        
        $query = \App\Models\Ticket::with(['creator', 'department', 'assignee']);
        if ($business_id) {
            $query->where('business_id', $business_id);
        }

        // Fetch masters for filters
        $locations = \App\Models\Location::all();
        $employees = \App\Models\Employee::select('id', 'first_name', 'last_name', 'employee_code')->get();

        // Apply filters
        if ($request->filled('location_id')) {
            $query->whereHas('creator.currentWorkProfile', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        if ($request->filled('status') && strtolower($request->status) != 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        } elseif ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date . ' 00:00:00');
        } elseif ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            preg_match('/\((.*?)\)/', $search, $match);
            if (isset($match[1])) {
                $search = $match[1];
            }
            $query->whereHas('creator', function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('employee_code', 'like', "%$search%");
            });
        }
        
        $tickets = $query->orderBy('created_at', 'desc')->get();
        
        $pendingRequests = $tickets->filter(function($t) { return strtolower($t->status) == 'open' || strtolower($t->status) == 'pending'; });
        $approvedRequests = $tickets->filter(function($t) { return strtolower($t->status) == 'resolved' || strtolower($t->status) == 'closed'; });
        $rejectedRequests = collect(); // Tickets don't usually have 'rejected', but keeping variable for compatibility if view needs it.

        return view('admin.hr.requests.helpdesk', compact('pendingRequests', 'approvedRequests', 'rejectedRequests', 'tickets', 'locations', 'employees'));
    }

    public function helpdeskAction(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_remark' => 'required|string|max:255',
        ]);

        $helpdeskReq = HelpdeskPermissionRequest::findOrFail($id);
        $employee = Employee::find($helpdeskReq->employee_id) ?: Employee::where('user_id', $helpdeskReq->employee_id)->first();
        $targetUserId = $employee ? $employee->user_id : $helpdeskReq->employee_id;

        if ($request->action == 'approve') {
            DB::transaction(function () use ($helpdeskReq, $request, $employee, $targetUserId) {
                if ($employee) {
                    $employee->allow_cross_department_tickets = 1;
                    $employee->save();
                }

                $helpdeskReq->update([
                    'status' => 'Approved',
                ]);

                \App\Models\AppNotification::create([
                    'business_id' => session('business_id'),
                    'user_id' => $targetUserId,
                    'title' => 'Helpdesk Request Approved',
                    'message' => 'Your request to raise cross-department tickets has been approved.',
                    'type' => 'helpdesk_request',
                    'is_read' => 0
                ]);
            });
            return redirect()->back()->with('success', 'Helpdesk Request Approved');
        } else {
            $helpdeskReq->update([
                'status' => 'Rejected',
            ]);

            \App\Models\AppNotification::create([
                'business_id' => session('business_id'),
                'user_id' => $targetUserId,
                'title' => 'Helpdesk Request Rejected',
                'message' => 'Your request to raise cross-department tickets has been rejected.',
                'type' => 'helpdesk_request',
                'is_read' => 0
            ]);
            return redirect()->back()->with('success', 'Helpdesk Request Rejected');
        }
    }

    // === Face Registration Requests ===
    public function faceRegistration(Request $request)
    {
        $business_id = session('business_id');
        
        // Use Employee model and filter by face_registered = 1
        $query = \App\Models\Employee::where('face_registered', 1);
        if ($business_id) {
            $query->where('business_id', $business_id);
        }

        // Fetch masters for filters
        $locations = \App\Models\Location::all();
        $employees = \App\Models\Employee::select('id', 'first_name', 'last_name', 'employee_code')->get();

        // Apply filters
        if ($request->filled('location_id')) {
            $query->whereHas('currentWorkProfile', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        if ($request->filled('status') && strtolower($request->status) != 'all') {
            if (strtolower($request->status) == 'pending') {
                $query->where('is_face_verified', 0);
            } elseif (strtolower($request->status) == 'approved') {
                $query->where('is_face_verified', 1);
            }
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('updated_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        } elseif ($request->filled('start_date')) {
            $query->where('updated_at', '>=', $request->start_date . ' 00:00:00');
        } elseif ($request->filled('end_date')) {
            $query->where('updated_at', '<=', $request->end_date . ' 23:59:59');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            preg_match('/\((.*?)\)/', $search, $match);
            if (isset($match[1])) {
                $search = $match[1];
            }
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('employee_code', 'like', "%$search%");
            });
        }
        
        $requests = $query->orderBy('updated_at', 'desc')->get();
        
        $pendingRequests = $requests->filter(function($t) { return $t->is_face_verified == 0; });
        $approvedRequests = $requests->filter(function($t) { return $t->is_face_verified == 1; });
        $rejectedRequests = collect(); // If rejected, we'll just clear the face_registered flag

        return view('admin.hr.requests.face_registration', compact('pendingRequests', 'approvedRequests', 'rejectedRequests', 'requests', 'locations', 'employees'));
    }

    public function faceRegistrationAction(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
        ]);

        $employee = \App\Models\Employee::findOrFail($id);

        if ($request->action == 'approve') {
            DB::transaction(function () use ($employee) {
                $employee->is_face_verified = 1;
                $employee->face_verified_at = now();
                $employee->face_verified_by = auth()->id();
                $employee->save();
                
                \Illuminate\Support\Facades\DB::table('employees')
                    ->where('id', $employee->id)
                    ->update(['is_face_verified' => 1, 'face_verified_at' => now(), 'face_verified_by' => auth()->id()]);

                \Illuminate\Support\Facades\Cache::forget('employee_profile_' . $employee->user_id);
                \Illuminate\Support\Facades\Cache::forget('user_' . $employee->user_id);

                \App\Models\AppNotification::create([
                    'business_id' => $employee->business_id,
                    'user_id' => $employee->user_id,
                    'title' => 'Face Registration Approved',
                    'message' => 'Your face registration has been approved. You can now punch in/out using facial recognition.',
                    'type' => 'face_registration',
                    'is_read' => 0
                ]);
            });
            return redirect()->back()->with('success', 'Face Registration Approved');
        } else {
            // If rejected, we clear the face registration
            $employee->update([
                'face_registered' => 0,
                'is_face_verified' => 0,
                'face_image' => null
            ]);
            \Illuminate\Support\Facades\DB::table('employees')
                ->where('id', $employee->id)
                ->update(['face_registered' => 0, 'is_face_verified' => 0, 'face_image' => null]);
                
            \App\Models\AppNotification::create([
                'business_id' => $employee->business_id,
                'user_id' => $employee->user_id,
                'title' => 'Face Registration Rejected',
                'message' => 'Your face registration was rejected. Please try registering your face again.',
                'type' => 'face_registration',
                'is_read' => 0
            ]);
                
            return redirect()->back()->with('success', 'Face Registration Rejected');
        }
    }

    // ==========================================
    // === WORKFLOW REQUESTS MODULE =============
    // ==========================================

    public function workflows(Request $request)
    {
        // Safe self-healing table check
        try {
            if (!Schema::hasTable('workflow_requests')) {
                Schema::create('workflow_requests', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('business_id')->index();
                    $table->unsignedBigInteger('workflow_id')->nullable()->index();
                    $table->string('workflow_name')->nullable();
                    $table->string('request_no', 50)->nullable()->index();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->unsignedBigInteger('employee_id')->nullable()->index();
                    $table->string('subject')->nullable();
                    $table->text('description')->nullable();
                    $table->json('details')->nullable();
                    $table->date('start_date')->nullable();
                    $table->date('end_date')->nullable();
                    $table->decimal('amount', 12, 2)->nullable();
                    $table->string('attachment')->nullable();
                    $table->string('status', 30)->default('Open')->index();
                    $table->unsignedBigInteger('approved_by')->nullable();
                    $table->timestamp('approved_at')->nullable();
                    $table->text('admin_remark')->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Exception $e) {}

        $business_id = session('business_id') ?: (auth()->check() ? auth()->user()->active_business_id : null);

        // Fetch dropdown masters
        $locations = \App\Models\Location::all();
        $workflows = \App\Models\Workflow::where('is_active', 1)->get();
        if ($workflows->isEmpty()) {
            if ($business_id) {
                $defaultWfs = ['General Request', 'Expense Reimbursement', 'Travel & Advance Request', 'Asset Requisition', 'Address / Bank Update'];
                foreach ($defaultWfs as $wName) {
                    try {
                        \App\Models\Workflow::create([
                            'business_id' => $business_id,
                            'user_id' => auth()->id() ?: 1,
                            'workflow_name' => $wName,
                            'description' => "Standard {$wName} workflow",
                            'is_active' => 1
                        ]);
                    } catch (\Exception $e) {}
                }
                $workflows = \App\Models\Workflow::where('business_id', $business_id)->get();
            } else {
                $workflows = \App\Models\Workflow::all();
            }
        }

        $employees = \App\Models\Employee::select('id', 'first_name', 'last_name', 'employee_code', 'department', 'designation')->get();

        // Build main query
        $query = WorkflowRequest::with(['workflow', 'employee.profile', 'employee.workProfiles', 'user', 'approver']);

        if ($business_id) {
            $query->where('business_id', $business_id);
        }

        // Location Filter
        if ($request->filled('location_id') && $request->location_id != '0' && strtolower($request->location_id) != 'all') {
            $locId = $request->location_id;
            $query->where(function($q) use ($locId) {
                $q->whereHas('employee.workProfiles', function($qw) use ($locId) {
                    $qw->where('location_id', $locId);
                })->orWhereHas('user.employee.workProfiles', function($qw) use ($locId) {
                    $qw->where('location_id', $locId);
                });
            });
        }

        // Workflow Filter (supports workflow_id or workflowid)
        $wfId = $request->input('workflow_id', $request->input('workflowid'));
        if ($wfId && $wfId != '0' && strtolower($wfId) != 'all') {
            $query->where('workflow_id', $wfId);
        }

        // Status Filter - Default to 'Open' matching screenshot
        $status = $request->input('status', 'Open');
        if ($status && strtolower($status) !== 'all') {
            $st = strtolower($status);
            if ($st === 'open' || $st === 'o' || $st === 'pending') {
                $query->whereIn(DB::raw('LOWER(status)'), ['open', 'pending', 'o']);
            } elseif ($st === 'approved' || $st === 'a') {
                $query->whereIn(DB::raw('LOWER(status)'), ['approved', 'a']);
            } elseif ($st === 'rejected' || $st === 'r') {
                $query->whereIn(DB::raw('LOWER(status)'), ['rejected', 'r']);
            } else {
                $query->where(DB::raw('LOWER(status)'), $st);
            }
        }

        // Date Range Filter (supports start_date/end_date and date_from/date_to)
        $dateFrom = $request->input('start_date', $request->input('date_from'));
        $dateTo = $request->input('end_date', $request->input('date_to'));
        if ($dateFrom && $dateTo) {
            try {
                $from = Carbon::parse($dateFrom)->format('Y-m-d');
                $to = Carbon::parse($dateTo)->format('Y-m-d');
                $query->where(function($q) use ($from, $to) {
                    $q->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                      ->orWhereBetween('start_date', [$from, $to]);
                });
            } catch (\Exception $e) {}
        } elseif ($dateFrom) {
            try {
                $from = Carbon::parse($dateFrom)->format('Y-m-d');
                $query->where(function($q) use ($from) {
                    $q->where('created_at', '>=', $from . ' 00:00:00')
                      ->orWhere('start_date', '>=', $from);
                });
            } catch (\Exception $e) {}
        } elseif ($dateTo) {
            try {
                $to = Carbon::parse($dateTo)->format('Y-m-d');
                $query->where(function($q) use ($to) {
                    $q->where('created_at', '<=', $to . ' 23:59:59')
                      ->orWhere('start_date', '<=', $to);
                });
            } catch (\Exception $e) {}
        }

        // Search Filter (Employee Name, Code, Request No, Subject)
        if ($request->filled('search')) {
            $search = trim($request->search);
            if (preg_match('/\((.*?)\)/', $search, $match)) {
                $search = trim($match[1]);
            }
            $query->where(function($q) use ($search) {
                $q->where('request_no', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('workflow_name', 'like', "%{$search}%")
                  ->orWhereHas('employee', function($qEmp) use ($search) {
                      $qEmp->where('employee_code', 'like', "%{$search}%")
                           ->orWhere('first_name', 'like', "%{$search}%")
                           ->orWhere('last_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function($qUser) use ($search) {
                      $qUser->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Per page records (default 5 like screenshot)
        $perPage = (int) $request->input('per_page', 5);
        if (!in_array($perPage, [5, 10, 20, 25, 50, 100])) {
            $perPage = 5;
        }

        // View Type (summary vs detailed)
        $viewType = $request->input('view_type', 'summary');

        // Status counts for filters/badges
        $baseCountQuery = WorkflowRequest::query();
        if ($business_id) {
            $baseCountQuery->where('business_id', $business_id);
        }
        $totalOpen = (clone $baseCountQuery)->whereIn(DB::raw('LOWER(status)'), ['open', 'pending', 'o'])->count();
        $totalApproved = (clone $baseCountQuery)->whereIn(DB::raw('LOWER(status)'), ['approved', 'a'])->count();
        $totalRejected = (clone $baseCountQuery)->whereIn(DB::raw('LOWER(status)'), ['rejected', 'r'])->count();
        $totalAll = (clone $baseCountQuery)->count();

        $requests = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->all());

        return view('admin.hr.requests.workflows', compact(
            'requests',
            'locations',
            'workflows',
            'employees',
            'perPage',
            'viewType',
            'totalOpen',
            'totalApproved',
            'totalRejected',
            'totalAll'
        ));
    }

    public function workflowAction(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_remark' => 'nullable|string|max:1000',
        ]);

        $wfRequest = WorkflowRequest::findOrFail($id);
        $status = ($request->action === 'approve') ? 'Approved' : 'Rejected';

        $wfRequest->update([
            'status' => $status,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_remark' => $request->admin_remark,
        ]);

        // Send AppNotification to employee
        try {
            $empId = $wfRequest->employee_id ?: ($wfRequest->employeeRecord ? $wfRequest->employeeRecord->id : null);
            if ($empId) {
                \App\Models\AppNotification::create([
                    'business_id' => $wfRequest->business_id ?: session('business_id'),
                    'employee_id' => $empId,
                    'title' => 'Workflow Request ' . $status,
                    'message' => "Your workflow request #{$wfRequest->display_request_no} ({$wfRequest->workflow_name}) has been {$status}.",
                    'type' => 'workflow_request',
                    'is_read' => 0
                ]);
            }
        } catch (\Exception $e) {}

        return redirect()->back()->with('success', "Workflow Request #{$wfRequest->display_request_no} has been {$status} successfully.");
    }

    public function workflowDelete($id)
    {
        try {
            $wfRequest = WorkflowRequest::findOrFail($id);
            $reqNo = $wfRequest->display_request_no;
            $wfRequest->delete();

            return redirect()->back()->with('success', "Workflow Request #{$reqNo} deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete workflow request: ' . $e->getMessage());
        }
    }

    public function workflowBulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,delete',
            'selected_ids' => 'required|array|min:1',
            'selected_ids.*' => 'integer',
            'bulk_remark' => 'nullable|string|max:500'
        ]);

        $ids = $request->selected_ids;
        $count = count($ids);

        if ($request->action === 'delete') {
            try {
                WorkflowRequest::whereIn('id', $ids)->delete();
                return redirect()->back()->with('success', "{$count} workflow requests deleted successfully.");
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to delete selected workflow requests: ' . $e->getMessage());
            }
        }

        $newStatus = ($request->action === 'approve') ? 'Approved' : 'Rejected';
        WorkflowRequest::whereIn('id', $ids)->update([
            'status' => $newStatus,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_remark' => $request->bulk_remark ?: ("Bulk " . strtolower($newStatus) . " by admin"),
        ]);

        return redirect()->back()->with('success', "{$count} workflow requests {$newStatus} successfully.");
    }

    public function workflowStore(Request $request)
    {
        $request->validate([
            'workflow_id' => 'required',
            'employee_id' => 'required',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'amount' => 'nullable|numeric|min:0',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120'
        ]);

        $business_id = session('business_id') ?: (auth()->check() ? auth()->user()->active_business_id : null);
        
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('workflow_attachments', 'public');
        }

        $wf = Workflow::find($request->workflow_id);
        $workflowName = $wf ? $wf->workflow_name : 'Custom Workflow';

        $emp = Employee::find($request->employee_id);
        $userId = $emp ? $emp->user_id : auth()->id();

        $newReq = WorkflowRequest::create([
            'business_id' => $business_id ?: ($emp ? $emp->business_id : null),
            'workflow_id' => $request->workflow_id,
            'workflow_name' => $workflowName,
            'user_id' => $userId,
            'employee_id' => $request->employee_id,
            'subject' => $request->subject,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'amount' => $request->amount,
            'attachment' => $attachmentPath,
            'status' => 'Open',
        ]);

        return redirect()->back()->with('success', "Workflow Request #{$newReq->display_request_no} created successfully.");
    }

    public function workflowExport(Request $request)
    {
        $business_id = session('business_id') ?: (auth()->check() ? auth()->user()->active_business_id : null);
        $query = WorkflowRequest::with(['workflow', 'employee', 'user', 'approver']);

        if ($business_id) {
            $query->where('business_id', $business_id);
        }

        // Apply filters
        $wfId = $request->input('workflow_id', $request->input('workflowid'));
        if ($wfId && $wfId != '0' && strtolower($wfId) != 'all') {
            $query->where('workflow_id', $wfId);
        }

        $status = $request->input('status', 'Open');
        if ($status && strtolower($status) !== 'all') {
            $st = strtolower($status);
            if ($st === 'open' || $st === 'o' || $st === 'pending') {
                $query->whereIn(DB::raw('LOWER(status)'), ['open', 'pending', 'o']);
            } elseif ($st === 'approved' || $st === 'a') {
                $query->whereIn(DB::raw('LOWER(status)'), ['approved', 'a']);
            } elseif ($st === 'rejected' || $st === 'r') {
                $query->whereIn(DB::raw('LOWER(status)'), ['rejected', 'r']);
            } else {
                $query->where(DB::raw('LOWER(status)'), $st);
            }
        }

        $results = $query->orderBy('created_at', 'desc')->get();

        $filename = "workflow_requests_" . date('Y-m-d_His') . ".csv";
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Request No', 'Workflow', 'Employee Code', 'Employee Name', 'Department', 'Subject', 'Start Date', 'End Date', 'Amount', 'Status', 'Requested On', 'Approved By', 'Remarks'];

        $callback = function() use ($results, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($results as $item) {
                $emp = $item->employeeRecord;
                $empCode = $emp ? $emp->employee_code : '';
                $empName = $emp ? ($emp->first_name . ' ' . $emp->last_name) : ($item->user ? $item->user->name : 'N/A');
                $dept = $emp ? $emp->department : '';

                fputcsv($file, [
                    $item->display_request_no,
                    $item->workflow ? $item->workflow->workflow_name : ($item->workflow_name ?? 'Workflow'),
                    $empCode,
                    $empName,
                    $dept,
                    $item->subject,
                    $item->start_date ? $item->start_date->format('d-m-Y') : '',
                    $item->end_date ? $item->end_date->format('d-m-Y') : '',
                    $item->amount ? number_format($item->amount, 2) : '',
                    $item->status,
                    $item->created_at ? $item->created_at->format('d-m-Y H:i') : '',
                    $item->approver ? $item->approver->name : '',
                    $item->admin_remark ?? ''
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
