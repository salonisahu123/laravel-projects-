<?php

$webPhp = file_get_contents('routes/web.php');

if (strpos($webPhp, "quick-replace") === false) {
    $search = "Route::get('monthly', [\App\Http\Controllers\AttendanceDailyController::class, 'monthlyAttendance'])->name('attendance.monthly');";
    $replace = $search . "\n    Route::post('monthly/quick-replace', [\App\Http\Controllers\AttendanceDailyController::class, 'quickReplace'])->name('attendance.monthly.quick-replace');";
    $webPhp = str_replace($search, $replace, $webPhp);
    file_put_contents('routes/web.php', $webPhp);
    echo "Added route.\n";
}

$controllerFile = 'app/Http/Controllers/AttendanceDailyController.php';
$controllerCode = file_get_contents($controllerFile);

if (strpos($controllerCode, 'public function quickReplace') === false) {
    $methodCode = <<<EOD
    public function quickReplace(Request \$request)
    {
        \$request->validate([
            'employee_id' => 'required|exists:users,id',
            'month_year' => 'required',
            'existing_status' => 'required',
            'new_status' => 'required'
        ]);

        \$employee = \App\Models\Employee::where('user_id', \$request->employee_id)->firstOrFail();
        
        // Parse month_year e.g. SEP-2026 or 2026-09
        try {
            \$date = \Carbon\Carbon::parse(\$request->month_year);
        } catch (\Exception \$e) {
            // fallback
            \$date = \Carbon\Carbon::createFromFormat('Y-m', \$request->month_year);
        }

        \$startDate = \$date->copy()->startOfMonth()->format('Y-m-d');
        \$endDate = \$date->copy()->endOfMonth()->format('Y-m-d');

        // Fetch records
        \$records = \App\Models\AttendanceDaily::where('employee_id', \$request->employee_id)
            ->whereBetween('attendance_date', [\$startDate, \$endDate])
            ->get();

        \$changedCount = 0;
        foreach (\$records as \$record) {
            // Compare case insensitively
            if (strtolower(\$record->status) == strtolower(\$request->existing_status)) {
                \$record->status = \$request->new_status;
                \$record->remark = 'Manually Updated';
                \$record->save();
                \$changedCount++;
            }
        }
        
        // Sometimes days might not exist if they are weekends or holidays.
        // If "existing_status" is "Absent" and records don't exist for past days, we may need to create them.
        // For simplicity, we just update existing records first.

        \App\Models\EmployeeActivityLog::create([
            'employee_id' => \$employee->id,
            'action' => 'Quick Replace Attendance',
            'description' => "Replaced attendance status from {\$request->existing_status} to {\$request->new_status} for {\$request->month_year}. Total {\$changedCount} records updated.",
            'performed_by' => auth()->id() ?? \$employee->id,
            'ip' => \$request->ip()
        ]);

        return redirect()->back()->with('success', "Replaced attendance status successfully. {\$changedCount} days updated.");
    }
}
EOD;

    // Insert before the last closing brace
    $lastBracePos = strrpos($controllerCode, '}');
    if ($lastBracePos !== false) {
        $controllerCode = substr_replace($controllerCode, "\n" . $methodCode, $lastBracePos, 1);
        file_put_contents($controllerFile, $controllerCode);
        echo "Added quickReplace method.\n";
    }
}

echo "Done.\n";
?>
