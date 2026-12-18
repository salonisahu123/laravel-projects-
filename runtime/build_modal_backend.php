<?php
$file = 'routes/web.php';
$content = file_get_contents($file);

if (strpos($content, 'daily-details') === false) {
    // Add routes under attendance prefix
    $routes = <<<PHP
    Route::get('attendance/daily-details', [AttendanceDailyController::class, 'getDailyDetails'])->name('attendance.daily-details');
    Route::post('attendance/update-daily', [AttendanceDailyController::class, 'updateDailyDetails'])->name('attendance.update-daily');
PHP;

    $content = str_replace("Route::post('attendance/monthly/quick-replace', [AttendanceDailyController::class, 'quickReplace'])->name('attendance.monthly.quick-replace');", "Route::post('attendance/monthly/quick-replace', [AttendanceDailyController::class, 'quickReplace'])->name('attendance.monthly.quick-replace');\n" . $routes, $content);
    file_put_contents($file, $content);
    echo "Routes added.\n";
} else {
    echo "Routes already exist.\n";
}

$file = 'app/Http/Controllers/AttendanceDailyController.php';
$content = file_get_contents($file);

if (strpos($content, 'public function getDailyDetails') === false) {
    // Add methods
    $methods = <<<PHP

    public function getDailyDetails(Request \$request)
    {
        \$request->validate([
            'employee_id' => 'required',
            'date' => 'required|date'
        ]);

        \$employee = \App\Models\Employee::where('user_id', \$request->employee_id)->first();
        if (!\$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        // Determine Shift
        \$shiftName = 'Default Shift';
        if (\$employee->policy && \$employee->policy->shiftPolicy && \$employee->policy->shiftPolicy->defaultShift) {
            \$shift = \$employee->policy->shiftPolicy->defaultShift;
            \$shiftName = \$shift->name . ' (' . \Carbon\Carbon::parse(\$shift->start_time)->format('h:i A') . ' to ' . \Carbon\Carbon::parse(\$shift->end_time)->format('h:i A') . ')';
        }

        \$record = \App\Models\AttendanceDaily::with('details')->where('employee_id', \$request->employee_id)
                    ->where('attendance_date', \$request->date)
                    ->first();

        \$punches = [];
        if (\$record && \$record->details) {
            foreach (\$record->details as \$detail) {
                if (\$detail->punch_in_time) {
                    \$punches[] = ['time' => \Carbon\Carbon::parse(\$detail->punch_in_time)->format('h:i A'), 'type' => 'IN'];
                }
                if (\$detail->punch_out_time) {
                    \$punches[] = ['time' => \Carbon\Carbon::parse(\$detail->punch_out_time)->format('h:i A'), 'type' => 'OUT'];
                }
            }
        }

        // If no record, try to determine what the status should be
        \$status = 'Absent';
        \$systemRemarks = 'No attendance record found.';
        \$internalRemarks = '';
        \$halfDay = false;

        if (\$record) {
            \$status = \$record->status;
            if (strtolower(\$status) == 'half_day') \$status = 'Half Day';
            \$systemRemarks = \$record->remark ?? (\$punches ? 'Present marked as punches were found.' : 'Absent marked by system.');
            \$internalRemarks = \$record->internal_remarks ?? '';
            \$halfDay = (\$record->status == 'Half Day') || \$record->is_half_day; // if there is such flag
        } else {
            // Check if holiday/leave
            \$isHoliday = \App\Models\Holiday::where('business_id', \$employee->business_id)->where('date', \$request->date)->exists();
            \$isLeave = \App\Models\LeaveRequest::where('employee_id', \$employee->id)->where('status', 'Approved')
                            ->where('from_date', '<=', \$request->date)->where('to_date', '>=', \$request->date)->exists();
            if (\$isLeave) { \$status = 'Leave'; \$systemRemarks = 'On approved leave.'; }
            elseif (\$isHoliday) { \$status = 'Holiday'; \$systemRemarks = 'Public Holiday.'; }
            elseif (\Carbon\Carbon::parse(\$request->date)->isSunday()) { \$status = 'Week Off'; \$systemRemarks = 'Weekly Off.'; }
            elseif (\Carbon\Carbon::parse(\$request->date)->isFuture()) { \$status = 'N/A'; \$systemRemarks = 'Future date.'; }
        }

        return response()->json([
            'shift' => \$shiftName,
            'status' => ucfirst(\$status),
            'system_remarks' => \$systemRemarks,
            'internal_remarks' => \$internalRemarks,
            'half_day' => \$halfDay,
            'punches' => \$punches
        ]);
    }

    public function updateDailyDetails(Request \$request)
    {
        \$request->validate([
            'employee_id' => 'required',
            'date' => 'required|date',
            'status' => 'required'
        ]);

        \$employee = \App\Models\Employee::where('user_id', \$request->employee_id)->firstOrFail();
        
        \$record = \App\Models\AttendanceDaily::where('employee_id', \$request->employee_id)
                    ->where('attendance_date', \$request->date)
                    ->first();

        \$oldStatus = \$record ? \$record->status : 'Absent';
        \$newStatus = \$request->status;

        if (\$record) {
            \$record->status = \$newStatus;
            // update remark or internal_remarks
            // assuming there is an internal_remarks column, if not just use remark or skip
            try {
                \$record->internal_remarks = \$request->internal_remarks;
            } catch(\Exception \$e) {
                // column doesn't exist, ignore
            }
            \$record->remark = 'Updated by HR/Admin';
            if(\$request->has('half_day') && \$request->half_day == 'on') {
                \$record->status = 'Half Day';
            }
            \$record->save();
        } else {
            \$finalStatus = \$newStatus;
            if(\$request->has('half_day') && \$request->half_day == 'on') {
                \$finalStatus = 'Half Day';
            }
            // Create record
            \App\Models\AttendanceDaily::create([
                'business_id' => \$employee->business_id,
                'employee_id' => \$employee->user_id,
                'attendance_date' => \$request->date,
                'day' => \Carbon\Carbon::parse(\$request->date)->format('l'),
                'status' => \$finalStatus,
                'remark' => 'Updated by HR/Admin',
                'working_time_for_day' => 480,
                'total_working_time' => 480
            ]);
        }

        \App\Models\EmployeeActivityLog::create([
            'employee_id' => \$employee->id,
            'action' => 'Daily Attendance Update',
            'description' => "Updated attendance on {\$request->date} from {\$oldStatus} to {\$newStatus}.",
            'performed_by' => auth()->id() ?? \$employee->id,
            'ip' => \$request->ip()
        ]);

        return response()->json(['success' => true]);
    }

PHP;

    $lastBracePos = strrpos($content, '}');
    $content = substr_replace($content, $methods, $lastBracePos, 0);
    file_put_contents($file, $content);
    echo "Methods added.\n";
} else {
    echo "Methods already exist.\n";
}
?>
