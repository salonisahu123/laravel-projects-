<?php
$file = 'app/Http/Controllers/AttendanceDailyController.php';
$content = file_get_contents($file);

$start = '    public function quickReplace(Request $request)';
$end = '    }';

// Find the quickReplace function
$startPos = strpos($content, $start);
if ($startPos !== false) {
    // Find the end of the function (since we know it's the last function before the class closes)
    // We can just find the second last '}'
    $lastBracePos = strrpos($content, '}');
    $secondLastBracePos = strrpos(substr($content, 0, $lastBracePos - 1), '}');
    
    // We will just replace from $startPos to $secondLastBracePos + 1
    
    $newFunc = <<<EOD
    public function quickReplace(Request \$request)
    {
        \$request->validate([
            'employee_id' => 'required',
            'month_year' => 'required',
            'existing_status' => 'required',
            'new_status' => 'required'
        ]);

        \$employee = \App\Models\Employee::findOrFail(\$request->employee_id);
        
        try {
            \$date = \Carbon\Carbon::parse(\$request->month_year);
        } catch (\Exception \$e) {
            \$date = \Carbon\Carbon::createFromFormat('Y-m', \$request->month_year);
        }

        \$startDate = \$date->copy()->startOfMonth();
        \$endDate = \$date->copy()->endOfMonth();

        \$holidays = \App\Models\Holiday::where('business_id', \$employee->business_id)
                        ->whereBetween('date', [\$startDate->format('Y-m-d'), \$endDate->format('Y-m-d')])
                        ->get();

        \$leaves = \App\Models\LeaveRequest::where('employee_id', \$employee->id)
                        ->where('status', 'Approved')
                        ->where(function(\$q) use (\$startDate, \$endDate) {
                            \$q->whereBetween('from_date', [\$startDate->format('Y-m-d'), \$endDate->format('Y-m-d')])
                              ->orWhereBetween('to_date', [\$startDate->format('Y-m-d'), \$endDate->format('Y-m-d')]);
                        })
                        ->get();

        // Fetch records using user_id!
        \$records = \App\Models\AttendanceDaily::where('employee_id', \$employee->user_id)
            ->whereBetween('attendance_date', [\$startDate->format('Y-m-d'), \$endDate->format('Y-m-d')])
            ->get()->keyBy(function(\$item) { return \$item->attendance_date->format('Y-m-d'); });

        \$today = \Carbon\Carbon::today();
        \$changedCount = 0;
        
        \$currentDate = \$startDate->copy();
        
        while (\$currentDate->lte(\$endDate)) {
            \$dateStr = \$currentDate->format('Y-m-d');
            \$record = \$records->get(\$dateStr);
            
            \$currentStatus = 'Absent'; // Default
            
            if (\$record) {
                \$currentStatus = ucfirst(strtolower(\$record->status));
                if (strtolower(\$record->status) == 'half_day') \$currentStatus = 'Half Day';
            } else {
                if (\$currentDate->gt(\$today)) {
                    \$currentDate->addDay();
                    continue;
                }
                
                \$isHoliday = \$holidays->firstWhere('date', \$dateStr);
                \$isLeave = \$leaves->first(function(\$leave) use (\$dateStr) {
                    return \$dateStr >= \$leave->from_date && \$dateStr <= \$leave->to_date;
                });
                
                \$isWeekOff = \$currentDate->isSunday(); // simplified week off check
                
                if (\$isLeave) \$currentStatus = 'Leave';
                elseif (\$isHoliday) \$currentStatus = 'Holiday';
                elseif (\$isWeekOff) \$currentStatus = 'Week Off';
            }
            
            if (strtolower(\$currentStatus) == strtolower(\$request->existing_status)) {
                if (\$record) {
                    \$record->status = \$request->new_status;
                    \$record->remark = 'Manually Updated';
                    \$record->save();
                } else {
                    \App\Models\AttendanceDaily::create([
                        'business_id' => \$employee->business_id,
                        'employee_id' => \$employee->user_id, // Important: user_id
                        'attendance_date' => \$dateStr,
                        'day' => \$currentDate->format('l'),
                        'status' => \$request->new_status,
                        'remark' => 'Manually Updated',
                        'working_time_for_day' => '08:00',
                        'total_working_time' => 480
                    ]);
                }
                \$changedCount++;
            }
            
            \$currentDate->addDay();
        }

        \App\Models\EmployeeActivityLog::create([
            'employee_id' => \$employee->id,
            'action' => 'Quick Replace Attendance',
            'description' => "Replaced attendance status from {\$request->existing_status} to {\$request->new_status} for {\$request->month_year}. Total {\$changedCount} records updated.",
            'performed_by' => auth()->id() ?? \$employee->id,
            'ip' => \$request->ip()
        ]);

        return redirect()->back()->with('success', "Replaced attendance status successfully. {\$changedCount} days updated.");
    }
EOD;

    $content = substr_replace($content, $newFunc, $startPos, $secondLastBracePos - $startPos + 1);
    file_put_contents($file, $content);
    echo "Fixed backend logic.\n";
} else {
    echo "quickReplace not found.\n";
}
?>
