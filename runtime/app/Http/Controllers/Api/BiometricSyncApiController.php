<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\BiometricDevice;
use App\Models\Employee;
use App\Models\EmployeeProfile;
use App\Models\AttendanceDaily;
use App\Models\AttendanceDailyDetail;
use App\Traits\ResolvesBiometricEmployee;

class BiometricSyncApiController extends Controller
{
    use ResolvesBiometricEmployee;
    public function sync(Request $request)
    {
        $this->safeLog(
            "API Sync Request (POST /api/biometric/sync)",
            $request,
            $request->sync_code,
            "Logs Count: " . (is_array($request->logs) ? count($request->logs) : 0)
        );

        $validator = Validator::make($request->all(), [
            'sync_code' => 'nullable|string',
            'sync_pin' => 'nullable|string',
            'logs' => 'required|array',
            'logs.*' => 'required',
        ]);

        if ($validator->fails()) {
            Log::warning("⚠️ [BIOMETRIC API SYNC VALIDATION FAILED]", $validator->errors()->toArray());
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Default device if top-level sync_code is supplied
        $defaultDevice = $request->sync_code ? $this->getOrAddDevice($request->sync_code, $request) : null;
        $logsProcessed = 0;
        $logsFailed = 0;

        foreach ($request->logs as $idx => $log) {
            $biometric_code = trim((string)($log['biometric_code'] ?? $log['badgenumber'] ?? $log['user_pin'] ?? $log['emp_code'] ?? ''));
            $rawTime = $log['punch_time'] ?? $log['checktime'] ?? $log['timestamp'] ?? null;

            if (empty($biometric_code) || empty($rawTime)) {
                $logsFailed++;
                continue;
            }

            try {
                $punch_time = Carbon::parse($rawTime);
            } catch (\Throwable $e) {
                Log::warning("⚠️ [INVALID PUNCH TIME]: " . $rawTime);
                $logsFailed++;
                continue;
            }

            $punch_date = $punch_time->format('Y-m-d');
            $itemNum = $idx + 1;

            // Resolve device per log if 'sn' or 'sync_code' is present
            $logSn = trim((string)($log['sn'] ?? $log['sync_code'] ?? $log['terminal_sn'] ?? $request->sync_code ?? ''));
            $device = $logSn ? $this->getOrAddDevice($logSn, $request) : $defaultDevice;
            $device_name = $device ? $device->device_name : ($logSn ?: 'Biometric Device');

            Log::info("--------------------------------------------------------------------------------");
            Log::info("[BIOMETRIC API PUNCH ITEM #{$itemNum}]: Device: '{$device_name}' (SN: '{$logSn}'), Biometric Code: '{$biometric_code}', Punch Time: '{$punch_time->toDateTimeString()}'");

            // Find Employee by Biometric Code with intelligent fallbacks (biometric_code, employee_code, letter O vs 0 variations)
            $employee = $this->findEmployeeByBiometricCode($biometric_code, $device);

            if (!$employee) {
                Log::warning("❌ [ATTENDANCE FAILED - UNREGISTERED CODE]: No Employee found for biometric_code: '{$biometric_code}' (Device: '{$device_name}'). Please assign biometric code or check employee code in HRMS.");
                $logsFailed++;
                continue;
            }
            $employee_id = $employee->user_id;
            $business_id = $employee->business_id;
            $employeeFullName = trim($employee->first_name . ' ' . $employee->middle_name . ' ' . $employee->last_name);

            Log::info("✅ [EMPLOYEE MATCHED]: Name: '{$employeeFullName}', Code: '{$employee->employee_code}', User ID: {$employee_id}, Business ID: {$business_id}");

            DB::beginTransaction();
            try {
                // Ensure daily attendance record exists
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

                // Find open punch
                $lastDetail = AttendanceDailyDetail::where('attendance_daily_id', $attendance->id)
                    ->latest('punch_in_time')
                    ->first();

                // If last detail exists and is punched_in, close it (Punch Out)
                if ($lastDetail && $lastDetail->status_daily === 'punched_in' && $punch_time->gt($lastDetail->punch_in_time)) {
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
                } else {
                    // Create new Punch In
                    $duplicate = AttendanceDailyDetail::where('attendance_daily_id', $attendance->id)
                        ->where(function($q) use ($punch_time) {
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
                    }
                }

                DB::commit();
                $logsProcessed++;
            } catch (\Exception $e) {
                DB::rollBack();
                $logsFailed++;
                Log::error("❌ [BIOMETRIC API PUNCH ERROR] " . $e->getMessage(), [
                    'item' => $log,
                    'line' => $e->getLine(),
                    'file' => $e->getFile()
                ]);
            }
        }

        Log::info("================================================================================");
        Log::info("[BIOMETRIC API SYNC FINISHED] Summary -> Processed: {$logsProcessed}, Failed: {$logsFailed}");
        Log::info("================================================================================");

        return response()->json([
            'status' => true,
            'message' => 'Biometric Sync Completed',
            'processed' => $logsProcessed,
            'failed' => $logsFailed
        ]);
    }
}
