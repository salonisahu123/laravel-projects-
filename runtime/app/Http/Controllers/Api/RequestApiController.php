<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;
use App\Models\MissingPunchRequest;

class RequestApiController extends Controller
{
    public function storeMissingPunch(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_id' => 'required|exists:businesses,id',
            'employee_id' => 'required_without:user_id',
            'user_id' => 'required_without:employee_id',
            'attendance_date' => 'required_without:date',
            'date' => 'required_without:attendance_date',
            'reason' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $id = $request->user_id ?? $request->employee_id;
        $employee = \App\Models\Employee::resolveForApi($id, $request->business_id, 'user_id');
        $finalUserId = $employee ? $employee->user_id : $id;

        $attDate = $request->attendance_date ?? $request->date;

        $rawType = strtolower($request->request_type ?? $request->punch_type ?? 'punch_in');
        if ($rawType === 'in') {
            $requestType = 'punch_in';
        } elseif ($rawType === 'out') {
            $requestType = 'punch_out';
        } elseif (in_array($rawType, ['punch_in', 'punch_out', 'both'])) {
            $requestType = $rawType;
        } else {
            $requestType = 'punch_in';
        }

        $punchIn = $request->requested_punch_in;
        $punchOut = $request->requested_punch_out;

        if ($request->filled('punch_time')) {
            try {
                if ($requestType === 'punch_in') {
                    $punchIn = Carbon::parse($attDate . ' ' . $request->punch_time);
                } elseif ($requestType === 'punch_out') {
                    $punchOut = Carbon::parse($attDate . ' ' . $request->punch_time);
                }
            } catch (\Exception $e) {
                // If parsing fails, store raw or ignore
            }
        }

        $requestData = MissingPunchRequest::create([
            'business_id' => $request->business_id,
            'employee_id' => $finalUserId,
            'attendance_date' => $attDate,
            'requested_punch_in' => $punchIn,
            'requested_punch_out' => $punchOut,
            'request_type' => $requestType,
            'reason' => $request->reason
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Missing punch request submitted successfully.',
            'data' => $requestData
        ]);
    }

    public function employeeMissingPunchRequests($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $employee = \App\Models\Employee::resolveForApi($id, request('business_id'), 'user_id');

        if (!$employee) {
            return response()->json([
                'status' => true,
                'data' => []
            ]);
        }

        $query = MissingPunchRequest::where(function($q) use ($employee) {
                $q->where('employee_id', $employee->user_id)
                  ->orWhere('employee_id', $employee->id);
            })
            ->where('business_id', $employee->business_id);

        $requests = $query->latest()->get();

        return response()->json([
            'status' => true,
            'data' => $requests
        ]);
    }

    public function employeeApprovedMissingPunchRequests($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $employee = \App\Models\Employee::resolveForApi($id, request('business_id'), 'user_id');

        if (!$employee) {
            return response()->json([
                'status' => true,
                'data' => []
            ]);
        }

        $query = MissingPunchRequest::where(function($q) use ($employee) {
                $q->where('employee_id', $employee->user_id)
                  ->orWhere('employee_id', $employee->id);
            })
            ->where('business_id', $employee->business_id)
            ->where('status', 'approved');

        $requests = $query->latest()->get();

        return response()->json([
            'status' => true,
            'data' => $requests
        ]);
    }

    public function requestLeave(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_id' => 'required|exists:businesses,id',
            'user_id' => 'required_without:employee_id',
            'employee_id' => 'required_without:user_id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required_without:from_date',
            'from_date' => 'required_without:start_date',
            'end_date' => 'required_without:to_date',
            'to_date' => 'required_without:end_date',
            'reason' => 'required',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $startDate = $request->start_date ?? $request->from_date;
        $endDate = $request->end_date ?? $request->to_date;

        $days = Carbon::parse($startDate)
            ->diffInDays(Carbon::parse($endDate)) + 1;

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_attachments', 'public');
        }

        $id = $request->user_id ?? $request->employee_id;
        $employee = \App\Models\Employee::resolveForApi($id, $request->business_id, 'user_id');
        $empTableId = $employee ? $employee->id : $id;
            
        $leave = LeaveRequest::create([
            'business_id' => $request->business_id,
            'employee_id' => $empTableId,
            'leave_type_id' => $request->leave_type_id,
            'from_date' => $startDate,
            'to_date' => $endDate,
            'total_days' => $days,
            'reason' => $request->reason,
            'attachment' => $attachmentPath
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Leave request submitted successfully.',
            'data' => $leave
        ]);
    }
}


