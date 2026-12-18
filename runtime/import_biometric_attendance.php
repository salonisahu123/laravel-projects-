<?php
/**
 * Import and update biometric attendance from SQL dump into local HRMS database.
 * Matches employees by biometric code (with smart name & DOB disambiguation for duplicate codes).
 * Maps dump user/employee IDs to local user_id (Single Universal ID architecture).
 *
 * Usage: php import_biometric_attendance.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$dumpFile = __DIR__ . '/u532655452_somya_hrms-new.sql';
if (!file_exists($dumpFile)) {
    die("❌ Error: Dump file not found: $dumpFile\n");
}

$today = date('Y-m-d'); // Today's date (e.g. 2026-10-29)
$minDate = '2025-01-01'; // Filter out corrupt year 2000 reset records

echo "====================================================================\n";
echo "🚀 SOMYA HRMS — BIOMETRIC ATTENDANCE IMPORT & SYNC\n";
echo "====================================================================\n";
echo "📅 Filter date: $minDate to $today (Aaj tak ki attendance)\n";
echo "📁 Dump file: " . basename($dumpFile) . " (" . round(filesize($dumpFile) / 1024 / 1024, 2) . " MB)\n\n";

$startTime = microtime(true);

// -------------------------------------------------------------
// STEP 1: Parse dump employees and employee_profiles
// -------------------------------------------------------------
echo "⏳ Step 1: Parsing employees and biometric codes from SQL dump...\n";

$handle = fopen($dumpFile, "r");
$dumpEmpsByUserId = [];
$dumpProfilesByEmpId = [];
$reading = null;

while (($line = fgets($handle)) !== false) {
    if (strpos($line, 'INSERT INTO `employees`') === 0) {
        $reading = 'employees';
        continue;
    }
    if (strpos($line, 'INSERT INTO `employee_profiles`') === 0) {
        $reading = 'employee_profiles';
        continue;
    }
    if (strpos($line, 'INSERT INTO `') === 0 || strpos($line, 'CREATE TABLE') === 0) {
        $reading = null;
        continue;
    }

    if ($reading === 'employees') {
        $trimmed = trim($line);
        if (empty($trimmed) || $trimmed[0] !== '(') continue;
        $rowStr = rtrim($trimmed, ',;');
        if (substr($rowStr, 0, 1) === '(' && substr($rowStr, -1) === ')') $rowStr = substr($rowStr, 1, -1);
        $cols = str_getcsv($rowStr, ',', "'", "\\");
        $id = trim($cols[0] ?? '');
        $userId = trim($cols[1] ?? '');
        $bizId = trim($cols[2] ?? '');
        $code = trim($cols[4] ?? '');
        $fname = trim($cols[7] ?? '');
        $lname = trim($cols[9] ?? '');
        $dob = trim($cols[11] ?? '');
        if ($userId !== '') {
            $dumpEmpsByUserId[$userId] = [
                'id' => $id,
                'user_id' => $userId,
                'business_id' => $bizId,
                'employee_code' => $code,
                'first_name' => $fname,
                'last_name' => $lname,
                'name' => trim("$fname $lname"),
                'dob' => ($dob !== 'NULL' && !empty($dob)) ? $dob : null,
            ];
        }
    } elseif ($reading === 'employee_profiles') {
        $trimmed = trim($line);
        if (empty($trimmed) || $trimmed[0] !== '(') continue;
        $rowStr = rtrim($trimmed, ',;');
        if (substr($rowStr, 0, 1) === '(' && substr($rowStr, -1) === ')') $rowStr = substr($rowStr, 1, -1);
        $cols = str_getcsv($rowStr, ',', "'", "\\");
        $empId = trim($cols[1] ?? '');
        $bio = trim($cols[13] ?? '');
        if ($empId !== '' && $bio !== '' && $bio !== 'NULL') {
            $dumpProfilesByEmpId[$empId] = $bio;
        }
    }
}
fclose($handle);

echo "   -> Dump Users loaded: " . count($dumpEmpsByUserId) . "\n";
echo "   -> Dump Profiles with Biometric Codes loaded: " . count($dumpProfilesByEmpId) . "\n\n";

// -------------------------------------------------------------
// STEP 2: Load local employees & match by Biometric Code
// -------------------------------------------------------------
echo "⏳ Step 2: Matching dump users with local employees by Biometric Code...\n";

$localEmployees = DB::table('employees as e')
    ->leftJoin('employee_profiles as ep', 'e.id', '=', 'ep.employee_id')
    ->select(
        'e.id as employee_id',
        'e.user_id',
        'e.business_id',
        'e.employee_code',
        'e.first_name',
        'e.last_name',
        'e.dob',
        'ep.biometric_code'
    )
    ->get();

echo "   -> Local total employees: " . $localEmployees->count() . "\n";

// Group dump users by clean biometric code
$dumpUsersByBio = [];
foreach ($dumpEmpsByUserId as $uId => $dEmp) {
    $bio = $dumpProfilesByEmpId[$dEmp['id']] ?? $dEmp['employee_code'];
    if ($bio && $bio !== 'NEW') {
        $cleanBio = trim($bio);
        $dumpUsersByBio[$cleanBio][] = $dEmp;
    }
}

function computeNameSimilarity($n1, $n2) {
    $c1 = strtoupper(trim(preg_replace('/[^a-zA-Z]/', ' ', (string)$n1)));
    $c2 = strtoupper(trim(preg_replace('/[^a-zA-Z]/', ' ', (string)$n2)));
    if ($c1 === $c2 && !empty($c1)) return 100;
    $p1 = array_filter(explode(' ', $c1));
    $p2 = array_filter(explode(' ', $c2));
    if (!empty($p1) && !empty($p2) && reset($p1) === reset($p2)) return 85;
    similar_text($c1, $c2, $pct);
    return $pct;
}

$dumpUserToLocalEmp = [];
$matchedLocalCount = 0;

foreach ($localEmployees as $le) {
    $bio = trim((string)$le->biometric_code);
    if (empty($bio) || $bio === 'NEW') continue;

    $candidates = $dumpUsersByBio[$bio] ?? [];
    if (empty($candidates)) continue;

    if (count($candidates) === 1) {
        $cand = $candidates[0];
        $dumpUserToLocalEmp[$cand['user_id']] = $le;
        $matchedLocalCount++;
    } else {
        // Multi-candidate disambiguation
        $localName = "{$le->first_name} {$le->last_name}";
        $best = null;
        $bestScore = 0;
        foreach ($candidates as $cand) {
            $score = computeNameSimilarity($localName, $cand['name']);
            if ($le->dob && $cand['dob'] && $le->dob === $cand['dob']) {
                $score += 30;
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $cand;
            }
        }
        if ($best && $bestScore >= 60) {
            $dumpUserToLocalEmp[$best['user_id']] = $le;
            $matchedLocalCount++;
        }
    }
}

echo "   -> Dump Users successfully mapped to Local Employees: " . count($dumpUserToLocalEmp) . "\n";
echo "   -> Local Employees receiving biometric attendance: $matchedLocalCount\n\n";

// -------------------------------------------------------------
// STEP 3: Parse and filter attendance_dailies from dump
// -------------------------------------------------------------
echo "⏳ Step 3: Parsing attendance_dailies up to today ($today)...\n";

$handle = fopen($dumpFile, "r");
$reading = false;

$dailyRowsToInsert = [];
$dumpDailyIdToLocalMap = [];
$seenDailyKeys = [];

$nextDailyId = (DB::table('attendance_dailies')->max('id') ?? 0) + 1;

while (($line = fgets($handle)) !== false) {
    if (strpos($line, 'INSERT INTO `attendance_dailies`') === 0) {
        $reading = true;
        continue;
    }
    if ($reading && (strpos($line, 'INSERT INTO `') === 0 || strpos($line, 'CREATE TABLE') === 0)) {
        break;
    }
    if ($reading) {
        $trimmed = trim($line);
        if (empty($trimmed) || $trimmed[0] !== '(') continue;
        $rowStr = rtrim($trimmed, ',;');
        if (substr($rowStr, 0, 1) === '(' && substr($rowStr, -1) === ')') $rowStr = substr($rowStr, 1, -1);
        $cols = str_getcsv($rowStr, ',', "'", "\\");

        $dumpDailyId = trim($cols[0]);
        $dumpUserId = trim($cols[2]);
        $attDate = trim($cols[3]);

        if (!isset($dumpUserToLocalEmp[$dumpUserId])) continue;
        if ($attDate > $today || $attDate < $minDate) continue;

        $localEmp = $dumpUserToLocalEmp[$dumpUserId];
        $uniqueKey = $localEmp->business_id . '_' . $localEmp->user_id . '_' . $attDate;

        if (isset($seenDailyKeys[$uniqueKey])) continue;
        $seenDailyKeys[$uniqueKey] = true;

        $assignedDailyId = $nextDailyId++;
        $dumpDailyIdToLocalMap[$dumpDailyId] = [
            'local_daily_id' => $assignedDailyId,
            'local_user_id' => $localEmp->user_id,
            'local_business_id' => $localEmp->business_id,
        ];

        $dailyRowsToInsert[] = [
            'id' => $assignedDailyId,
            'business_id' => $localEmp->business_id,
            'employee_id' => $localEmp->user_id, // Universal Single ID = users.id
            'attendance_date' => $attDate,
            'day' => trim($cols[4]),
            'status' => trim($cols[5]),
            'working_time_for_day' => (int)trim($cols[6]),
            'total_working_time' => (int)trim($cols[7]),
            'is_late' => (int)trim($cols[8]),
            'late_minutes' => (int)trim($cols[9]),
            'overtime_minutes' => (int)trim($cols[10]),
            'remark' => trim($cols[11]) === 'NULL' ? null : trim($cols[11]),
            'created_at' => trim($cols[12]) === 'NULL' ? null : trim($cols[12]),
            'updated_at' => trim($cols[13]) === 'NULL' ? null : trim($cols[13]),
        ];
    }
}

echo "   -> Total attendance_dailies prepared: " . count($dailyRowsToInsert) . "\n\n";

// -------------------------------------------------------------
// STEP 4: Parse attendance_daily_details from dump
// -------------------------------------------------------------
echo "⏳ Step 4: Parsing attendance_daily_details (Biometric punch logs)...\n";

rewind($handle);
$reading = false;

$detailRowsToInsert = [];
$nextDetailId = (DB::table('attendance_daily_details')->max('id') ?? 0) + 1;

while (($line = fgets($handle)) !== false) {
    if (strpos($line, 'INSERT INTO `attendance_daily_details`') === 0) {
        $reading = true;
        continue;
    }
    if ($reading && (strpos($line, 'INSERT INTO `') === 0 || strpos($line, 'CREATE TABLE') === 0)) {
        break;
    }
    if ($reading) {
        $trimmed = trim($line);
        if (empty($trimmed) || $trimmed[0] !== '(') continue;
        $rowStr = rtrim($trimmed, ',;');
        if (substr($rowStr, 0, 1) === '(' && substr($rowStr, -1) === ')') $rowStr = substr($rowStr, 1, -1);
        $cols = str_getcsv($rowStr, ',', "'", "\\");

        $dumpDailyId = trim($cols[1]);
        if (!isset($dumpDailyIdToLocalMap[$dumpDailyId])) continue;

        $parent = $dumpDailyIdToLocalMap[$dumpDailyId];

        $detailRowsToInsert[] = [
            'id' => $nextDetailId++,
            'attendance_daily_id' => $parent['local_daily_id'],
            'business_id' => $parent['local_business_id'],
            'employee_id' => $parent['local_user_id'], // Universal Single ID = users.id
            'punch_in_time' => trim($cols[4]) === 'NULL' ? null : trim($cols[4]),
            'punch_out_time' => trim($cols[5]) === 'NULL' ? null : trim($cols[5]),
            'punch_in_location' => trim($cols[6]) === 'NULL' ? null : trim($cols[6]),
            'punch_out_location' => trim($cols[7]) === 'NULL' ? null : trim($cols[7]),
            'punch_in_latitude' => trim($cols[8]) === 'NULL' ? null : trim($cols[8]),
            'punch_in_longitude' => trim($cols[9]) === 'NULL' ? null : trim($cols[9]),
            'is_mock_location' => (int)trim($cols[10]),
            'punch_in_face' => trim($cols[11]) === 'NULL' ? null : trim($cols[11]),
            'punch_in_type' => trim($cols[12]) === 'NULL' ? null : trim($cols[12]),
            'punch_out_latitude' => trim($cols[13]) === 'NULL' ? null : trim($cols[13]),
            'punch_out_longitude' => trim($cols[14]) === 'NULL' ? null : trim($cols[14]),
            'punch_out_face' => trim($cols[15]) === 'NULL' ? null : trim($cols[15]),
            'punch_out_type' => trim($cols[16]) === 'NULL' ? null : trim($cols[16]),
            'device_name' => trim($cols[17]) === 'NULL' ? null : trim($cols[17]),
            'ip_address' => trim($cols[18]) === 'NULL' ? null : trim($cols[18]),
            'total_working_time' => (int)trim($cols[19]),
            'status_daily' => trim($cols[20]) === 'NULL' ? null : trim($cols[20]),
            'remark' => trim($cols[21]) === 'NULL' ? null : trim($cols[21]),
            'created_at' => trim($cols[22]) === 'NULL' ? null : trim($cols[22]),
            'updated_at' => trim($cols[23]) === 'NULL' ? null : trim($cols[23]),
        ];
    }
}
fclose($handle);

echo "   -> Total attendance_daily_details prepared: " . count($detailRowsToInsert) . "\n\n";

// -------------------------------------------------------------
// STEP 5: Bulk Insert into Local Database in Chunks
// -------------------------------------------------------------
echo "⏳ Step 5: Executing fast bulk database import inside a transaction...\n";

DB::beginTransaction();
try {
    $chunkSize = 1000;
    
    // Insert attendance_dailies
    $dailyChunks = array_chunk($dailyRowsToInsert, $chunkSize);
    $dCount = 0;
    foreach ($dailyChunks as $chunk) {
        DB::table('attendance_dailies')->insert($chunk);
        $dCount += count($chunk);
        echo "   [Dailies] Inserted $dCount / " . count($dailyRowsToInsert) . " records...\r";
    }
    echo "\n   ✅ Inserted all " . count($dailyRowsToInsert) . " attendance_dailies.\n";

    // Insert attendance_daily_details
    $detailChunks = array_chunk($detailRowsToInsert, $chunkSize);
    $detCount = 0;
    foreach ($detailChunks as $chunk) {
        DB::table('attendance_daily_details')->insert($chunk);
        $detCount += count($chunk);
        echo "   [Details] Inserted $detCount / " . count($detailRowsToInsert) . " records...\r";
    }
    echo "\n   ✅ Inserted all " . count($detailRowsToInsert) . " attendance_daily_details.\n";

    DB::commit();
    echo "   ✅ Database transaction committed successfully!\n\n";

    // Update Auto-Increment counters outside transaction (DDL causes implicit commit)
    $maxDailyId = DB::table('attendance_dailies')->max('id') ?? 1;
    $maxDetailId = DB::table('attendance_daily_details')->max('id') ?? 1;
    DB::statement("ALTER TABLE attendance_dailies AUTO_INCREMENT = " . ($maxDailyId + 1));
    DB::statement("ALTER TABLE attendance_daily_details AUTO_INCREMENT = " . ($maxDetailId + 1));
} catch (\Exception $e) {
    if (DB::transactionLevel() > 0) {
        DB::rollBack();
    }
    echo "\n❌ Database Error during import: " . $e->getMessage() . "\n";
    exit(1);
}

// -------------------------------------------------------------
// STEP 6: Verification & Final Report
// -------------------------------------------------------------
$totalTime = round(microtime(true) - $startTime, 2);

$totalDailiesInDb = DB::table('attendance_dailies')->count();
$totalDetailsInDb = DB::table('attendance_daily_details')->count();
$minAttDateInDb = DB::table('attendance_dailies')->min('attendance_date');
$maxAttDateInDb = DB::table('attendance_dailies')->max('attendance_date');

echo "====================================================================\n";
echo "🎉 BIOMETRIC ATTENDANCE IMPORT COMPLETED IN {$totalTime}s!\n";
echo "====================================================================\n";
echo "📊 Total Attendance Dailies in Local DB: {$totalDailiesInDb}\n";
echo "📊 Total Attendance Daily Details in Local DB: {$totalDetailsInDb}\n";
echo "📅 Attendance Date Range in Local DB: {$minAttDateInDb} to {$maxAttDateInDb}\n";
echo "👥 Employees with Biometric Attendance: {$matchedLocalCount} / " . $localEmployees->count() . "\n";
echo "====================================================================\n";

// Sample check via Eloquent
$sample = \App\Models\AttendanceDaily::with('details', 'employee')->latest('attendance_date')->first();
if ($sample) {
    echo "🔍 Latest Imported Attendance Sample:\n";
    echo "   - Date: " . $sample->attendance_date->format('Y-m-d') . " (" . $sample->day . ")\n";
    echo "   - Status: " . $sample->status . " | Working Time: " . $sample->total_working_time . " mins\n";
    echo "   - User: " . ($sample->employee ? $sample->employee->name . " (User ID: " . $sample->employee->id . ")" : "N/A") . "\n";
    echo "   - Punches recorded: " . $sample->details->count() . "\n";
    foreach ($sample->details as $idx => $det) {
        echo "     Punch #" . ($idx + 1) . ": In=" . ($det->punch_in_time ?? 'None') . " | Out=" . ($det->punch_out_time ?? 'None') . " | Device=" . ($det->device_name ?? 'N/A') . "\n";
    }
}
echo "====================================================================\n";
