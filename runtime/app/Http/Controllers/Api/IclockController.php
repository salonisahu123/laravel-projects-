<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BiometricDevice;
use App\Models\Employee;
use App\Models\EmployeeProfile;
use App\Models\AttendanceDaily;
use App\Models\AttendanceDailyDetail;
use App\Traits\ResolvesBiometricEmployee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IclockController extends Controller
{
    use ResolvesBiometricEmployee;

    /**
     * Resolve Serial Number (SN) from query param, header, body input, or user agent.
     */
    protected function resolveSerialNumber(Request $request): ?string
    {
        $sn = $request->query('SN')
            ?? $request->query('sn')
            ?? $request->input('SN')
            ?? $request->input('sn')
            ?? $request->input('sync_code')
            ?? $request->header('SN')
            ?? $request->header('sn')
            ?? $request->header('X-Serial-Number');

        if (!$sn) {
            $ua = $request->userAgent() ?? '';
            if (preg_match('/SN[:=\s]+([A-Za-z0-9_-]+)/i', $ua, $m)) {
                $sn = $m[1];
            } elseif (preg_match('/[?&]SN=([A-Za-z0-9_-]+)/i', $request->getRequestUri(), $m)) {
                $sn = $m[1];
            }
        }

        return $sn ? trim($sn) : null;
    }

    /**
     * Standardized text response helper with headers compatible with both HTTP and HTTPS.
     */
    protected function plainTextResponse(string $body, int $status = 200)
    {
        return response($body, $status)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Connection', 'close')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
            ->header('Access-Control-Allow-Headers', '*');
    }

    /**
     * GET /iclock/cdata or GET /iclock/cdata.aspx
     * Handshake / Initial connection from the machine (supports both HTTP & HTTPS)
     */
    public function handshake(Request $request)
    {
        $sn = $this->resolveSerialNumber($request);
        $this->safeLog("Handshake Request (GET /iclock/cdata)", $request, $sn);

        // Check if device exists; if not, automatically register/add it!
        if ($sn) {
            try {
                $this->getOrAddDevice($sn, $request);
            } catch (\Throwable $e) {
                // Ignore to never block machine connection
            }
        }

        // Check if machine is requesting full ADMS options configuration
        if ($request->query('options') === 'all') {
            $content = "GET OPTION FROM: " . ($sn ?: 'ZK') . "\n"
                . "Stamp=9999\n"
                . "OpStamp=9999\n"
                . "ErrorDelay=60\n"
                . "Delay=30\n"
                . "TransTimes=00:00;14:00\n"
                . "TransInterval=1\n"
                . "TransFlag=1111000000\n"
                . "TimeZone=330\n"
                . "Realtime=1\n"
                . "Encrypt=0\n";

            return $this->plainTextResponse($content);
        }

        return $this->plainTextResponse("OK\n");
    }

    /**
     * GET /iclock/getrequest
     * Machine asks if there are any pending commands to execute.
     */
    public function getRequest(Request $request)
    {
        $sn = $this->resolveSerialNumber($request);
        $this->safeLog("Command Poll Request (GET /iclock/getrequest)", $request, $sn);

        if ($sn) {
            try {
                $this->getOrAddDevice($sn, $request);
            } catch (\Throwable $e) {
                // Ignore to never block machine connection
            }
        }

        // Return OK indicating no pending commands
        return $this->plainTextResponse("OK\n");
    }

    /**
     * POST /iclock/devicecmd
     * Machine reports command execution status.
     */
    public function deviceCmd(Request $request)
    {
        $sn = $this->resolveSerialNumber($request);
        $this->safeLog("Device Command Report (POST /iclock/devicecmd)", $request, $sn);

        if ($sn) {
            try {
                $this->getOrAddDevice($sn, $request);
            } catch (\Throwable $e) {
                // Ignore to never block machine connection
            }
        }
        return $this->plainTextResponse("OK\n");
    }

    /**
     * GET|POST /iclock/registry
     * Machine auto-registration ping
     */
    public function registry(Request $request)
    {
        $sn = $this->resolveSerialNumber($request);
        $this->safeLog("Device Registry Ping (GET/POST /iclock/registry)", $request, $sn);

        if ($sn) {
            try {
                $this->getOrAddDevice($sn, $request);
            } catch (\Throwable $e) {
                // Ignore to never block machine connection
            }
        }
        return $this->plainTextResponse("RegistryCode=1\n");
    }

    /**
     * POST /iclock/fdata
     * Machine bio-data / template upload ping
     */
    public function fData(Request $request)
    {
        $sn = $this->resolveSerialNumber($request);
        $this->safeLog("Bio-Data / Template Upload Ping (POST /iclock/fdata)", $request, $sn);

        if ($sn) {
            try {
                $this->getOrAddDevice($sn, $request);
            } catch (\Throwable $e) {
                // Ignore to never block machine connection
            }
        }
        return $this->plainTextResponse("OK\n");
    }

    /**
     * ANY /iclock/{any}
     * Catch-all fallback for any other machine probe or query
     */
    public function catchAll(Request $request, $action = null)
    {
        $sn = $this->resolveSerialNumber($request);
        $path = $action ?? $request->path();
        $this->safeLog("Generic / Unknown Machine Probe ('{$path}')", $request, $sn);

        if ($sn) {
            try {
                $this->getOrAddDevice($sn, $request);
            } catch (\Throwable $e) {
                // Ignore to never block machine connection
            }
        }

        return $this->plainTextResponse("OK\n");
    }

    /**
     * POST /iclock/cdata or POST /iclock/cdata.aspx
     * Machine sends actual punch data (Attendance Logs)
     */
    public function receiveData(Request $request)
    {
        $sn = $this->resolveSerialNumber($request);
        $table = $request->query('table') ?? $request->input('table') ?? 'ATTLOG';
        $rawData = $request->getContent();
        if (empty($rawData)) {
            $rawData = file_get_contents('php://input');
        }

        $this->safeLog("PUNCH DATA RECEIVED (POST /iclock/cdata)", $request, $sn, "Table: {$table}");

        // Check if device exists in DB; if NOT, auto-add it!
        $device = null;
        if ($sn) {
            try {
                $device = $this->getOrAddDevice($sn, $request);
            } catch (\Throwable $e) {
                // Ignore to never block machine connection
            }
        }
        $device_name = $device ? $device->device_name : ($sn ?: 'Biometric Device');

        // Check if table is not ATTLOG and body doesn't contain punch dates
        if ($table !== 'ATTLOG' && !preg_match('/\d{4}-\d{2}-\d{2}/', $rawData)) {
            Log::info("[BIOMETRIC MACHINE] Non-ATTLOG data table ('" . ($table ?? 'null') . "') without punch logs, returning OK.");
            return $this->plainTextResponse("OK\n");
        }

        $lines = preg_split('/[\r\n]+/', trim($rawData));
        $totalLines = count($lines);
        $processedCount = 0;
        $failedCount = 0;

        Log::info("[BIOMETRIC MACHINE] Total payload lines to parse: " . $totalLines . " from device: " . $device_name);

        foreach ($lines as $index => $line) {
            $line = trim($line);
            if (empty($line)) continue;

            $lineNumber = $index + 1;
            Log::info("--------------------------------------------------------------------------------");
            Log::info("[BIOMETRIC PUNCH LINE #{$lineNumber}] Raw: '{$line}'");

            $parts = explode("\t", $line);
            if (count($parts) < 2) {
                if (str_contains($line, ',')) {
                    $parts = explode(',', $line);
                } elseif (preg_match('/\s+/', $line)) {
                    $parts = preg_split('/\s+/', $line, 3);
                }
            }

            if (count($parts) < 2) {
                Log::warning("⚠️ [BIOMETRIC PUNCH LINE #{$lineNumber} SKIPPED] Cannot parse columns. Parts: " . json_encode($parts));
                $failedCount++;
                continue;
            }

            $biometric_code = trim($parts[0]);
            $punch_time_raw = trim($parts[1]);
            $state = isset($parts[2]) ? trim($parts[2]) : null;
            $verifyType = isset($parts[3]) ? trim($parts[3]) : null;

            Log::info("[BIOMETRIC PUNCH LINE #{$lineNumber} PARSED]: Biometric Code: '{$biometric_code}', Punch Time Raw: '{$punch_time_raw}', State: '{$state}', VerifyType: '{$verifyType}'");

            try {
                $punch_time = Carbon::parse($punch_time_raw);
                $punch_date = $punch_time->format('Y-m-d');

                // Intelligently find employee matching the code (direct, variants, numeric regex, cross-business)
                $employee = $this->findEmployeeByBiometricCode($biometric_code, $device);

                if (!$employee) {
                    Log::warning("❌ [ATTENDANCE FAILED] No Employee record found for biometric_code: '{$biometric_code}' from device '{$device_name}'. Please assign biometric code '{$biometric_code}' or verify employee code in HRMS.");
                    $failedCount++;
                    continue;
                }

                $employee_id = $employee->user_id;
                $business_id = $employee->business_id;
                $employeeFullName = trim($employee->first_name . ' ' . $employee->middle_name . ' ' . $employee->last_name);

                Log::info("✅ [EMPLOYEE MATCHED]: Name: '{$employeeFullName}', Code: '{$employee->employee_code}', User ID: {$employee_id}, Employee ID: {$employee->id}, Business ID: {$business_id}");

                DB::beginTransaction();

                // 1. Get or Create Daily Attendance
                $attendance = AttendanceDaily::firstOrCreate(
                    [
                        'employee_id' => $employee_id,
                        'business_id' => $business_id,
                        'attendance_date' => $punch_date
                    ],
                    [
                        'day' => $punch_time->format('l'),
                        'status' => 'present'
                    ]
                );

                if (strtolower($attendance->status) !== 'half_day') {
                    $attendance->update(['status' => 'present']);
                }

                Log::info("[ATTENDANCE RECORD]: Daily Attendance ID: {$attendance->id}, Date: {$punch_date}, Current Status: {$attendance->status}");

                // 2. Fetch last open punch
                $lastDetail = AttendanceDailyDetail::where('attendance_daily_id', $attendance->id)
                    ->latest('punch_in_time')
                    ->first();

                // 3. Smart Punch Logic
                if ($lastDetail && $lastDetail->status_daily === 'punched_in' && $punch_time->gt($lastDetail->punch_in_time)) {
                    // Prevent accidental double-tap within 60 seconds
                    if ($punch_time->diffInSeconds($lastDetail->punch_in_time) < 60) {
                        Log::info("⚠️ [PUNCH IGNORED - TOO CLOSE TO PUNCH IN]: Punch for employee '{$employeeFullName}' was within 60 seconds of Punch In.");
                        DB::commit();
                        continue;
                    }

                    // Punch Out
                    $minutes = Carbon::parse($lastDetail->punch_in_time)->diffInMinutes($punch_time);

                    $lastDetail->update([
                        'punch_out_time' => $punch_time,
                        'punch_out_type' => 'biometric',
                        'device_name' => $device_name,
                        'status_daily' => 'punched_out',
                        'total_working_time' => $minutes
                    ]);

                    $attendance->increment('total_working_time', $minutes);
                    if (strtolower($attendance->status) !== 'half_day') {
                        $attendance->update(['status' => 'present']);
                    }

                    Log::info("🔴 [ATTENDANCE MARKED - PUNCH OUT SUCCESSFUL]", [
                        'action' => 'PUNCH_OUT',
                        'employee' => $employeeFullName,
                        'employee_code' => $employee->employee_code,
                        'biometric_code' => $biometric_code,
                        'attendance_daily_id' => $attendance->id,
                        'attendance_detail_id' => $lastDetail->id,
                        'punch_in_time' => $lastDetail->punch_in_time,
                        'punch_out_time' => $punch_time->toDateTimeString(),
                        'duration_minutes' => $minutes,
                        'total_working_time' => $attendance->fresh()->total_working_time,
                        'device' => $device_name
                    ]);
                    $processedCount++;
                } else {
                    // Punch In (Prevent Duplicates)
                    $duplicate = AttendanceDailyDetail::where('attendance_daily_id', $attendance->id)
                        ->where(function ($q) use ($punch_time) {
                            $q->where('punch_in_time', $punch_time)
                              ->orWhere('punch_out_time', $punch_time);
                        })->exists();

                    if ($duplicate) {
                        Log::info("⚠️ [PUNCH IGNORED - DUPLICATE]: Punch for employee '{$employeeFullName}' at '{$punch_time->toDateTimeString()}' already exists in Attendance ID: {$attendance->id}.");
                    } else {
                        $newDetail = AttendanceDailyDetail::create([
                            'attendance_daily_id' => $attendance->id,
                            'business_id' => $business_id,
                            'employee_id' => $employee_id,
                            'punch_in_time' => $punch_time,
                            'punch_in_type' => 'biometric',
                            'device_name' => $device_name,
                            'status_daily' => 'punched_in'
                        ]);

                        if (strtolower($attendance->status) !== 'half_day') {
                            $attendance->update(['status' => 'present']);
                        }

                        // Evaluate late arrival based on shift policy or business default shift
                        try {
                            $employee->loadMissing(['policy.shiftPolicy.defaultShift']);
                            $shift = $employee->policy?->shiftPolicy?->defaultShift;
                            if (!$shift && $business_id) {
                                $shift = \App\Models\Shift::where('business_id', $business_id)->where('is_default', true)->first();
                            }
                            if ($shift && $shift->start_time && !$attendance->is_late) {
                                $shiftStart = Carbon::parse($punch_date . ' ' . $shift->start_time);
                                $graceMinutes = (int)($shift->grace_time_minutes ?? 0);
                                $cutoff = (clone $shiftStart)->addMinutes($graceMinutes);

                                if ($punch_time->gt($cutoff)) {
                                    $lateMinutes = (int)$shiftStart->diffInMinutes($punch_time);
                                    $attendance->update([
                                        'is_late' => true,
                                        'late_minutes' => $lateMinutes,
                                    ]);
                                    Log::info("⏰ [LATE PUNCH] Employee '{$employeeFullName}' is late by {$lateMinutes} mins (Shift: {$shift->start_time}, Punch: {$punch_time_raw})");
                                }
                            }
                        } catch (\Exception $lateEx) {
                            Log::warning("⚠️ [LATE CHECK WARNING]: " . $lateEx->getMessage());
                        }

                        Log::info("🟢 [ATTENDANCE MARKED - PUNCH IN SUCCESSFUL]", [
                            'action' => 'PUNCH_IN',
                            'employee' => $employeeFullName,
                            'employee_code' => $employee->employee_code,
                            'biometric_code' => $biometric_code,
                            'attendance_daily_id' => $attendance->id,
                            'attendance_detail_id' => $newDetail->id,
                            'punch_in_time' => $punch_time->toDateTimeString(),
                            'device' => $device_name
                        ]);
                        $processedCount++;
                    }
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                $failedCount++;
                Log::error("❌ [BIOMETRIC PUNCH ERROR] Line #{$lineNumber} failed: " . $e->getMessage(), [
                    'line' => $line,
                    'file' => $e->getFile(),
                    'error_line' => $e->getLine()
                ]);
            }
        }

        Log::info("================================================================================");
        Log::info("[BIOMETRIC SYNC FINISHED] Summary -> Processed/Marked: {$processedCount}, Failed/Skipped: {$failedCount}");
        Log::info("================================================================================");

        // Acknowledge receipt with standard plain text "OK\n" so machine safely deletes logs from internal memory
        return $this->plainTextResponse("OK\n");
    }
}
