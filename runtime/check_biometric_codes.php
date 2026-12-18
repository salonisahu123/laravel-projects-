<?php
/**
 * Utility script to audit and verify Employee Biometric Codes.
 * Run via terminal: php check_biometric_codes.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "====================================================================\n";
echo "🔍 BIOMETRIC CODES AUDIT REPORT\n";
echo "====================================================================\n\n";

try {
    $totalEmployees = \App\Models\Employee::count();
    $assignedBiometric = \App\Models\EmployeeProfile::whereNotNull('biometric_code')
        ->where('biometric_code', '!=', '')
        ->count();

    echo "📊 Total Employees in HRMS: {$totalEmployees}\n";
    echo "📊 Employees with Biometric Code set: {$assignedBiometric}\n\n";

    // 1. Check for Duplicate Biometric Codes within the same business
    echo "--- 1. Checking for Duplicate Biometric Codes ---\n";
    $duplicates = \Illuminate\Support\Facades\DB::table('employee_profiles as ep')
        ->join('employees as e', 'e.id', '=', 'ep.employee_id')
        ->select('ep.biometric_code', 'e.business_id', \Illuminate\Support\Facades\DB::raw('COUNT(*) as count'))
        ->whereNotNull('ep.biometric_code')
        ->where('ep.biometric_code', '!=', '')
        ->groupBy('ep.biometric_code', 'e.business_id')
        ->having('count', '>', 1)
        ->get();

    if ($duplicates->isEmpty()) {
        echo "✅ No duplicate biometric codes found within any business!\n\n";
    } else {
        echo "⚠️ Found " . $duplicates->count() . " duplicate biometric code groups:\n";
        foreach ($duplicates as $dup) {
            echo "   - Biometric Code: '{$dup->biometric_code}' used {$dup->count} times in Business ID: {$dup->business_id}\n";
            $emps = \App\Models\Employee::where('business_id', $dup->business_id)
                ->whereHas('profile', fn($q) => $q->where('biometric_code', $dup->biometric_code))
                ->get();
            foreach ($emps as $emp) {
                echo "     -> Employee: {$emp->first_name} {$emp->last_name} (Code: {$emp->employee_code}, ID: {$emp->id})\n";
            }
        }
        echo "\n";
    }

    // 2. Display Sample of Current Active Biometric Mappings
    echo "--- 2. Sample Biometric Code Mappings (First 25) ---\n";
    $profiles = \App\Models\EmployeeProfile::with('employee')
        ->whereNotNull('biometric_code')
        ->where('biometric_code', '!=', '')
        ->take(25)
        ->get();

    foreach ($profiles as $prof) {
        $emp = $prof->employee;
        if ($emp) {
            echo "   - Biometric Code: [" . str_pad($prof->biometric_code, 8) . "] => {$emp->first_name} {$emp->last_name} (Code: {$emp->employee_code}, Biz ID: {$emp->business_id})\n";
        }
    }

    echo "\n====================================================================\n";
    echo "✅ Audit completed successfully.\n";
    echo "====================================================================\n";

} catch (\Exception $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n";
    echo "Please ensure MySQL server is running in XAMPP.\n";
}
