<?php
/**
 * Sync Today's (2026-10-30) Biometric Attendance from SQL Dump into Local HRMS Database.
 *
 * Matching rule: Strictly by employee Biometric Code (`biometric_code`).
 * Dump file: u532655452_somya_hrms_30_10.sql
 * Target date: 2026-10-30 (Today)
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$targetDate = '2026-10-30';
$dumpFile = __DIR__ . '/u532655452_somya_hrms_30_10.sql';

echo "====================================================================\n";
echo "🚀 SOMYA HRMS — TODAY'S BIOMETRIC ATTENDANCE SYNC ($targetDate)\n";
echo "====================================================================\n";
echo "📁 Dump file: " . basename($dumpFile) . " (" . round(filesize($dumpFile) / 1024 / 1024, 2) . " MB)\n";
echo "🎯 Target Attendance Date: $targetDate\n";
echo "🔑 Matching Rule: Strict Biometric Code Match (employee_profiles.biometric_code)\n\n";

if (!file_exists($dumpFile)) {
    die("❌ Error: Dump file not found: $dumpFile\n");
}

$startTime = microtime(true);

// -------------------------------------------------------------
// STEP 1: Load Local Employees with Biometric Codes
// -------------------------------------------------------------
echo "⏳ Step 1: Loading local employees and biometric codes...\n";

$localEmployees = DB::table('employees as e')
    ->join('employee_profiles as ep', 'e.id', '=', 'ep.employee_id')
    ->select(
        'e.id as emp_id',
        'e.user_id',
        'e.business_id',
        'e.employee_code',
        'e.first_name',
        'e.last_name',
        'e.dob',
        'ep.biometric_code'
    )
    ->whereNotNull('ep.biometric_code')
    ->where('ep.biometric_code', '!=', '')
    ->get();

$localByBio = [];
foreach ($localEmployees as $le) {
    $cleanBio = trim((string)$le->biometric_code);
    $localByBio[$cleanBio][] = $le;
}

echo "   -> Total local employees with biometric codes: " . count($localEmployees) . "\n";
echo "   -> Distinct biometric codes in local DB: " . count($localByBio) . "\n\n";

// -------------------------------------------------------------
// STEP 2: Parse Dump Employees and Profiles for Biometric Codes
// -------------------------------------------------------------
echo "⏳ Step 2: Parsing dump employees and biometric codes...\n";

$h = fopen($dumpFile, 'r');
$dumpEmpIdToBio = [];
$dumpUserIdToEmpId = [];
$dumpEmpInfo = [];

$reading = null;
while (($line = fgets($h)) !== false) {
    if (strpos($line, 'INSERT INTO `employees`') === 0) {
        $reading = 'employees';
        continue;
    }
    if (strpos($line, 'INSERT INTO `employee_profiles`') === 0) {
        $reading = 'employee_profiles';
        continue;
    }
    if ($reading && (strpos($line, 'INSERT INTO `') === 0 || strpos($line, 'CREATE TABLE') === 0)) {
        if ($reading === 'employee_profiles') {
            break; // Past both employees & employee_profiles
        }
        $reading = null;
        continue;
    }

    if ($reading === 'employees') {
        $trimmed = trim($line);
        if (empty($trimmed) || $trimmed[0] !== '(') continue;
        $rowStr = rtrim($trimmed, ',;');
        if (substr($rowStr, 0, 1) === '(' && substr($rowStr, -1) === ')') $rowStr = substr($rowStr, 1, -1);
        $cols = str_getcsv($rowStr, ',', "'", "\\");
        $empId = trim($cols[0] ?? '');
        $userId = trim($cols[1] ?? '');
        $code = trim($cols[4] ?? '');
        $fname = trim($cols[7] ?? '');
        $lname = trim($cols[9] ?? '');
        if ($empId !== '' && $userId !== '') {
            $dumpUserIdToEmpId[$userId] = $empId;
            $dumpEmpInfo[$empId] = [
                'user_id' => $userId,
                'employee_code' => $code,
                'name' => trim("$fname $lname")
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
            $dumpEmpIdToBio[$empId] = trim($bio);
        }
    }
}
fclose($h);

echo "   -> Dump user accounts indexed: " . count($dumpUserIdToEmpId) . "\n";
echo "   -> Dump employee profiles with biometric code: " . count($dumpEmpIdToBio) . "\n\n";

// -------------------------------------------------------------
// STEP 3: Parse and Match Today's (2026-10-30) attendance_dailies
// -------------------------------------------------------------
echo "⏳ Step 3: Parsing and matching today's ($targetDate) attendance_dailies...\n";

$h = fopen($dumpFile, 'r');
$readingDailies = false;
$dumpDailyIdToLocalMap = [];
$dailiesToInsert = [];
$seenLocalKeys = [];

$nextDailyId = (DB::table('attendance_dailies')->max('id') ?? 0) + 1;
$totalDumpDailiesToday = 0;
$skippedUnmatched = 0;

while (($line = fgets($h)) !== false) {
    if (strpos($line, 'INSERT INTO `attendance_dailies`') === 0) {
        $readingDailies = true;
        continue;
    }
    if ($readingDailies && (strpos($line, 'INSERT INTO `') === 0 || strpos($line, 'CREATE TABLE') === 0)) {
        break;
    }
    if ($readingDailies) {
        if (strpos($line, "'$targetDate'") === false) continue;
        $trimmed = trim($line);
        if (empty($trimmed) || $trimmed[0] !== '(') continue;
        $rowStr = rtrim($trimmed, ',;');
        if (substr($rowStr, 0, 1) === '(' && substr($rowStr, -1) === ')') $rowStr = substr($rowStr, 1, -1);
        $cols = str_getcsv($rowStr, ',', "'", "\\");
        $dumpDailyId = trim($cols[0]);
        $dumpUserId = trim($cols[2]);
        $attDate = trim($cols[3]);

        if ($attDate !== $targetDate) continue;
        $totalDumpDailiesToday++;

        // Resolve Dump Employee ID & Biometric Code
        $dumpEmpId = $dumpUserIdToEmpId[$dumpUserId] ?? null;
        $bioCode = null;
        if ($dumpEmpId && isset($dumpEmpIdToBio[$dumpEmpId])) {
            $bioCode = $dumpEmpIdToBio[$dumpEmpId];
        } elseif ($dumpEmpId && isset($dumpEmpInfo[$dumpEmpId])) {
            $bioCode = $dumpEmpInfo[$dumpEmpId]['employee_code'];
        }

        // STRICT MATCH: Biometric code must exist in local employees
        if (!$bioCode || !isset($localByBio[$bioCode])) {
            $skippedUnmatched++;
            continue;
        }

        $localCandidates = $localByBio[$bioCode];
        $localEmp = $localCandidates[0];
        if (count($localCandidates) > 1) {
            $dumpName = $dumpEmpInfo[$dumpEmpId]['name'] ?? '';
            foreach ($localCandidates as $cand) {
                $cName = "$cand->first_name $cand->last_name";
                if (strcasecmp($cName, $dumpName) === 0) {
                    $localEmp = $cand;
                    break;
                }
            }
        }

        $uniqueKey = $localEmp->business_id . '_' . $localEmp->user_id . '_' . $attDate;
        if (isset($seenLocalKeys[$uniqueKey])) continue;
        $seenLocalKeys[$uniqueKey] = true;

        $assignedDailyId = $nextDailyId++;
        $dumpDailyIdToLocalMap[$dumpDailyId] = [
            'local_daily_id' => $assignedDailyId,
            'local_user_id' => $localEmp->user_id,
            'local_business_id' => $localEmp->business_id,
            'employee_name' => "{$localEmp->first_name} {$localEmp->last_name}",
            'biometric_code' => $bioCode,
        ];

        $dailiesToInsert[] = [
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
fclose($h);

echo "   -> Total dump dailies for $targetDate: $totalDumpDailiesToday\n";
echo "   -> Skipped (no local biometric match): $skippedUnmatched\n";
echo "   -> Matched and ready to insert: " . count($dailiesToInsert) . "\n\n";

// -------------------------------------------------------------
// STEP 4: Parse attendance_daily_details for Matched Dailies
// -------------------------------------------------------------
echo "⏳ Step 4: Parsing punch logs (attendance_daily_details) for $targetDate...\n";

$h = fopen($dumpFile, 'r');
$readingDetails = false;
$detailsToInsert = [];
$nextDetailId = (DB::table('attendance_daily_details')->max('id') ?? 0) + 1;

while (($line = fgets($h)) !== false) {
    if (strpos($line, 'INSERT INTO `attendance_daily_details`') === 0) {
        $readingDetails = true;
        continue;
    }
    if ($readingDetails && (strpos($line, 'INSERT INTO `') === 0 || strpos($line, 'CREATE TABLE') === 0)) {
        break;
    }
    if ($readingDetails) {
        if (strpos($line, "'$targetDate") === false) continue;
        $trimmed = trim($line);
        if (empty($trimmed) || $trimmed[0] !== '(') continue;
        $rowStr = rtrim($trimmed, ',;');
        if (substr($rowStr, 0, 1) === '(' && substr($rowStr, -1) === ')') $rowStr = substr($rowStr, 1, -1);
        $cols = str_getcsv($rowStr, ',', "'", "\\");

        $dumpDailyId = trim($cols[1]);
        if (!isset($dumpDailyIdToLocalMap[$dumpDailyId])) continue;

        $parent = $dumpDailyIdToLocalMap[$dumpDailyId];

        $detailsToInsert[] = [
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
fclose($h);

echo "   -> Total attendance_daily_details matched and prepared: " . count($detailsToInsert) . "\n\n";

// -------------------------------------------------------------
// STEP 5: Database Insertion Inside Transaction
// -------------------------------------------------------------
echo "⏳ Step 5: Inserting records into local database...\n";

// Remove any existing records for 2026-10-30 to guarantee idempotency and clean state
DB::beginTransaction();
try {
    // Delete existing details for today if any exist
    $existingDailyIds = DB::table('attendance_dailies')
        ->where('attendance_date', $targetDate)
        ->pluck('id')
        ->toArray();

    if (!empty($existingDailyIds)) {
        DB::table('attendance_daily_details')->whereIn('attendance_daily_id', $existingDailyIds)->delete();
        DB::table('attendance_dailies')->where('attendance_date', $targetDate)->delete();
        echo "   -> Cleaned existing temporary records for $targetDate.\n";
    }

    // Insert Dailies in chunks
    $dailyChunks = array_chunk($dailiesToInsert, 500);
    foreach ($dailyChunks as $chunk) {
        DB::table('attendance_dailies')->insert($chunk);
    }
    echo "   ✅ Inserted " . count($dailiesToInsert) . " attendance_dailies successfully.\n";

    // Insert Details in chunks
    $detailChunks = array_chunk($detailsToInsert, 500);
    foreach ($detailChunks as $chunk) {
        DB::table('attendance_daily_details')->insert($chunk);
    }
    echo "   ✅ Inserted " . count($detailsToInsert) . " attendance_daily_details successfully.\n";

    DB::commit();
    echo "   ✅ Database transaction committed successfully!\n\n";

    // Sync AUTO_INCREMENT
    $maxDailyId = DB::table('attendance_dailies')->max('id') ?? 1;
    $maxDetailId = DB::table('attendance_daily_details')->max('id') ?? 1;
    DB::statement("ALTER TABLE attendance_dailies AUTO_INCREMENT = " . ($maxDailyId + 1));
    DB::statement("ALTER TABLE attendance_daily_details AUTO_INCREMENT = " . ($maxDetailId + 1));

} catch (\Exception $e) {
    if (DB::transactionLevel() > 0) {
        DB::rollBack();
    }
    die("\n❌ Database Error: " . $e->getMessage() . "\n");
}

// -------------------------------------------------------------
// STEP 6: Verification & Summary
// -------------------------------------------------------------
$elapsed = round(microtime(true) - $startTime, 2);

$localTodayDailies = DB::table('attendance_dailies')->where('attendance_date', $targetDate)->count();
$localTodayDetails = DB::table('attendance_daily_details')
    ->whereIn('attendance_daily_id', array_column($dailiesToInsert, 'id'))
    ->count();

$presentCount = DB::table('attendance_dailies')
    ->where('attendance_date', $targetDate)
    ->whereRaw("LOWER(status) = 'present'")
    ->count();

echo "====================================================================\n";
echo "🎉 TODAY'S BIOMETRIC ATTENDANCE SYNC COMPLETED IN {$elapsed}s!\n";
echo "====================================================================\n";
echo "📊 Total Attendance Dailies in Local DB for $targetDate: $localTodayDailies\n";
echo "📊 Total Punch Details in Local DB for $targetDate: $localTodayDetails\n";
echo "🟢 Total Marked Present: $presentCount\n";
echo "👥 Local Employees Synchronized: " . count($dailiesToInsert) . " / " . count($localEmployees) . "\n";
echo "====================================================================\n\n";

// Display first 10 sample synced employees
echo "📋 Sample Synced Employees for Today ($targetDate):\n";
$samples = DB::table('attendance_dailies as ad')
    ->join('users as u', 'ad.employee_id', '=', 'u.id')
    ->join('employees as e', 'u.id', '=', 'e.user_id')
    ->join('employee_profiles as ep', 'e.id', '=', 'ep.employee_id')
    ->leftJoin('attendance_daily_details as add', 'ad.id', '=', 'add.attendance_daily_id')
    ->select(
        'e.first_name',
        'e.last_name',
        'e.employee_code',
        'ep.biometric_code',
        'ad.status',
        'add.punch_in_time',
        'add.punch_out_time',
        'add.device_name'
    )
    ->where('ad.attendance_date', $targetDate)
    ->limit(10)
    ->get();

foreach ($samples as $i => $s) {
    $num = $i + 1;
    $punchIn = $s->punch_in_time ? date('h:i:s A', strtotime($s->punch_in_time)) : 'N/A';
    $punchOut = $s->punch_out_time ? date('h:i:s A', strtotime($s->punch_out_time)) : 'Pending';
    echo "  $num. [Bio: {$s->biometric_code}] {$s->first_name} {$s->last_name} ({$s->employee_code}) | Status: {$s->status} | In: $punchIn | Out: $punchOut | Device: {$s->device_name}\n";
}

echo "====================================================================\n";
