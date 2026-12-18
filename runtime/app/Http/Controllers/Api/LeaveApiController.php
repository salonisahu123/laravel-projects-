<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LeaveApiController extends Controller
{
    public function leaveTypes(Request $request, $business_id)
    {
        $types = LeaveType::where('business_id', $business_id)->where('status', 'active')->get();

        $empId = $request->user_id ?? $request->employee_id ?? $request->emp_id;
        $employee = $empId ? \App\Models\Employee::resolveForApi($empId, $business_id) : null;
        $balances = collect();
        if ($employee) {
            $balances = LeaveBalance::where(function($q) use ($employee) {
                $q->where('employee_id', $employee->user_id)->orWhere('employee_id', $employee->id);
            })->get()->keyBy('leave_type_id');
        }

        $mappedTypes = $types->map(function($t) use ($balances) {
            $bal = $balances->get($t->id);
            return [
                'id' => $t->id,
                'name' => $t->name ?? $t->type_name ?? 'Leave',
                'available_balance' => $bal ? (int)$bal->balance : ($t->default_allowance ?? 0)
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $mappedTypes
        ]);
    }

    public function employeeLeaves(Request $request, $user_id = null)
    {
        $id = $user_id ?: ($request->user_id ?: ($request->employee_id ?: $request->emp_id));
        $employee = \App\Models\Employee::resolveForApi($id, $request->business_id);

        if (!$employee) {
            return response()->json([
                'status' => true,
                'data' => []
            ]);
        }

        $query = LeaveRequest::with('leaveType')
            ->where(function($q) use ($employee) {
                $q->where('employee_id', $employee->id)
                  ->orWhere('employee_id', $employee->user_id);
            })
            ->where('business_id', $employee->business_id);

        $leaves = $query->latest()->get();

        $mappedLeaves = $leaves->map(function($l) {
            return [
                'id' => $l->id,
                'status' => ucfirst($l->status),
                'applied_on' => $l->created_at ? $l->created_at->format('Y-m-d') : null,
                'leave_type' => $l->leaveType ? ($l->leaveType->name ?? $l->leaveType->type_name) : 'N/A',
                'days_count' => $l->total_days,
                'from_date' => $l->from_date,
                'to_date' => $l->to_date,
                'reason' => $l->reason
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $mappedLeaves
        ]);
    }

    public function employeeApprovedLeaves(Request $request, $user_id = null)
    {
        $id = $user_id ?: ($request->user_id ?: ($request->employee_id ?: $request->emp_id));
        $employee = \App\Models\Employee::resolveForApi($id, $request->business_id);

        if (!$employee) {
            return response()->json([
                'status' => true,
                'data' => []
            ]);
        }

        $query = LeaveRequest::with('leaveType')
            ->where(function($q) use ($employee) {
                $q->where('employee_id', $employee->id)
                  ->orWhere('employee_id', $employee->user_id);
            })
            ->where('business_id', $employee->business_id)
            ->where('status', 'approved');

        $leaves = $query->latest()->get();

        $mappedLeaves = $leaves->map(function($l) {
            return [
                'id' => $l->id,
                'status' => ucfirst($l->status),
                'applied_on' => $l->created_at ? $l->created_at->format('Y-m-d') : null,
                'leave_type' => $l->leaveType ? ($l->leaveType->name ?? $l->leaveType->type_name) : 'N/A',
                'days_count' => $l->total_days,
                'from_date' => $l->from_date,
                'to_date' => $l->to_date,
                'reason' => $l->reason
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $mappedLeaves
        ]);
    }

    public function employeeRejectedLeaves(Request $request, $user_id = null)
    {
        $id = $user_id ?: ($request->user_id ?: ($request->employee_id ?: $request->emp_id));
        $employee = \App\Models\Employee::resolveForApi($id, $request->business_id);

        if (!$employee) {
            return response()->json([
                'status' => true,
                'data' => []
            ]);
        }

        $query = LeaveRequest::with('leaveType')
            ->where(function($q) use ($employee) {
                $q->where('employee_id', $employee->id)
                  ->orWhere('employee_id', $employee->user_id);
            })
            ->where('business_id', $employee->business_id)
            ->where('status', 'rejected');

        $leaves = $query->latest()->get();

        $mappedLeaves = $leaves->map(function($l) {
            return [
                'id' => $l->id,
                'status' => ucfirst($l->status),
                'applied_on' => $l->created_at ? $l->created_at->format('Y-m-d') : null,
                'leave_type' => $l->leaveType ? ($l->leaveType->name ?? $l->leaveType->type_name) : 'N/A',
                'days_count' => $l->total_days,
                'from_date' => $l->from_date,
                'to_date' => $l->to_date,
                'reason' => $l->reason
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $mappedLeaves
        ]);
    }
}
