<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceDaily;
use App\Models\AttendanceDailyDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class DailyAttendanceApiController extends Controller
{
    /**
     * Attendance List By Employee
     */
    public function index($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $employee = \App\Models\Employee::resolveForApi($id, request('business_id'), 'user_id');

        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found.'
            ], 404);
        }

        $attendances = AttendanceDaily::with('details')
            ->where('employee_id', $employee->user_id)
            ->where('business_id', $employee->business_id)
            ->latest('attendance_date')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Attendance list fetched successfully.',
            'data' => $attendances
        ]);
    }

    /**
     * Today's Attendance
     */
    public function todayAttendance($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $employee = \App\Models\Employee::resolveForApi($id, request('business_id'), 'user_id');

        if (!$employee) {
            return response()->json([
                'status' => true,
                'data' => null
            ]);
        }

        $attendance = AttendanceDaily::with('details')
            ->where('employee_id', $employee->user_id)
            ->where('business_id', $employee->business_id)
            ->whereDate('attendance_date', today())
            ->first();

        return response()->json([
            'status' => true,
            'data' => $attendance
        ]);
    }

    public function dailyAttendance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'nullable',
            'employee_id' => 'nullable',
            'date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $date = $request->date ? \Carbon\Carbon::parse($request->date) : \Carbon\Carbon::today();
        
        $employee = null;
        if ($request->filled('employee_table_id')) {
            $employee = \App\Models\Employee::resolveForApi($request->employee_table_id, $request->business_id, 'employee_id');
        }
        if (!$employee) {
            $empId = $request->user_id ?? $request->employee_id ?? $request->emp_id;
            $employee = \App\Models\Employee::resolveForApi($empId, $request->business_id);
        }
        if (!$employee) return response()->json(['status' => false, 'message' => 'Employee not found'], 404);

        $attendance = AttendanceDaily::with('details')
            ->where('employee_id', $employee->user_id)
            ->where('business_id', $employee->business_id)
            ->whereDate('attendance_date', $date)
            ->first();

        $timeIn = null;
        $timeOut = null;
        $totalHours = null;

        if ($attendance && $attendance->details->count() > 0) {
            $firstPunch = $attendance->details->first();
            $lastPunch = $attendance->details->last();

            $timeIn = $firstPunch->punch_in_time ? \Carbon\Carbon::parse($firstPunch->punch_in_time)->format('h:i A') : null;
            $timeOut = $lastPunch->punch_out_time ? \Carbon\Carbon::parse($lastPunch->punch_out_time)->format('h:i A') : null;

            $totalWorkingTime = 0;
            if ($firstPunch->punch_in_time && $lastPunch->punch_out_time) {
                $tIn = \Carbon\Carbon::parse($firstPunch->punch_in_time);
                $tOut = \Carbon\Carbon::parse($lastPunch->punch_out_time);
                $diff = $tIn->diff($tOut);
                $totalHours = $diff->format('%h hours %i mins');
                $totalWorkingTime = $tIn->diffInMinutes($tOut);
            }
        }
        
        $data = [
            'status' => true,
            'date' => $date->format('M d, Y'),
            'summary' => [
                'shift' => 'General Shift',
                'time_in' => $timeIn,
                'time_out' => $timeOut,
                'total_hours' => $totalHours,
                'total_working_time' => $totalWorkingTime ?? 0,
            ],
            'strikes' => [
                'has_strike' => false,
                'message' => 'No strikes for the day'
            ],
            'punches' => $attendance ? $attendance->details : []
        ];

        return response()->json(array_merge($data, ['data' => $data]));
    }

    public function monthlyAttendance(Request $request)
    {
        // 1. Resolve Employee strictly across all parameter aliases
        $employee = null;
        if ($request->filled('employee_table_id')) {
            $employee = \App\Models\Employee::resolveForApi($request->employee_table_id, $request->business_id, 'employee_id');
        }

        $empId = $request->user_id ?? $request->emp_id ?? $request->employee_id;
        if (!$employee) {
            $employee = \App\Models\Employee::resolveForApi($empId, $request->business_id, 'user_id');
        }

        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found. Please provide user_id, employee_id, emp_id, or employee_table_id.'
            ], 404);
        }

        $businessId = $request->business_id ?? $employee->business_id;
        $finalUserId = $employee->user_id;

        // 2. Resolve Month & Year flexibly (month, month_num, month_year, year)
        $month = null;
        $year = null;

        if ($request->filled('month_year')) {
            try {
                $dt = \Carbon\Carbon::parse($request->month_year);
                $month = (int) $dt->month;
                $year = (int) $dt->year;
            } catch (\Exception $e) {}
        }

        if (!$month) {
            $mVal = $request->month ?? $request->month_num;
            if ($mVal) {
                if (is_numeric($mVal)) {
                    $month = (int) $mVal;
                } else {
                    try {
                        $month = (int) \Carbon\Carbon::parse("1 " . $mVal)->month;
                    } catch (\Exception $e) {}
                }
            }
        }

        if (!$year) {
            $year = $request->filled('year') ? (int) $request->year : (int) date('Y');
        }

        if (!$month || $month < 1 || $month > 12) {
            $month = (int) date('m');
        }

        $startDate = \Carbon\Carbon::create($year, $month, 1)->startOfDay();
        $endDate = $startDate->copy()->endOfMonth();

        // 3. Fetch data
        $holidays = \App\Models\Holiday::where('business_id', $businessId)
                        ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                        ->get();

        $leaves = \App\Models\LeaveRequest::with('leaveType')
                        ->where(function($q) use ($employee) {
                            $q->where('employee_id', $employee->id)
                              ->orWhere('employee_id', $employee->user_id);
                        })
                        ->where('business_id', $businessId)
                        ->where('status', 'Approved')
                        ->where(function($q) use ($startDate, $endDate) {
                            $q->whereBetween('from_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                              ->orWhereBetween('to_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
                        })
                        ->get();

        // Fetch all daily attendance records matching this employee's user_id ONLY
        $dailyRecords = \App\Models\AttendanceDaily::with('details')
                        ->where('employee_id', $finalUserId)
                        ->where('business_id', $businessId)
                        ->whereBetween('attendance_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                        ->get();

        // Also fetch any direct punch detail records matching user_id ONLY
        $directDetails = \App\Models\AttendanceDailyDetail::where('employee_id', $finalUserId)
                        ->where('business_id', $businessId)
                        ->where(function($q) use ($startDate, $endDate) {
                            $q->whereBetween('punch_in_time', [$startDate->copy()->startOfDay(), $endDate->copy()->endOfDay()])
                              ->orWhereBetween('punch_out_time', [$startDate->copy()->startOfDay(), $endDate->copy()->endOfDay()]);
                        })
                        ->get();

        // Group daily attendance records by date YYYY-MM-DD
        $groupedAttendances = $dailyRecords->groupBy(function($item) {
            $rawDate = $item->getRawOriginal('attendance_date') ?? $item->attendance_date;
            return \Carbon\Carbon::parse($rawDate)->format('Y-m-d');
        });

        // Group direct details by date YYYY-MM-DD
        $groupedDirectDetails = $directDetails->groupBy(function($detail) {
            if ($detail->punch_in_time) {
                return \Carbon\Carbon::parse($detail->punch_in_time)->format('Y-m-d');
            }
            if ($detail->punch_out_time) {
                return \Carbon\Carbon::parse($detail->punch_out_time)->format('Y-m-d');
            }
            return null;
        });

        // 4. Build calendar
        $calendar = [];
        $counts = [
            'present' => 0,
            'absent' => 0,
            'half_day' => 0,
            'holiday' => 0,
            'week_off' => 0,
            'total_leaves' => 0,
            'leave_breakdown' => [],
            'sources_breakdown' => [
                'biometric' => 0,
                'face' => 0,
                'qr' => 0,
                'remote' => 0,
                'manual' => 0
            ]
        ];

        $today = \Carbon\Carbon::today();

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            $status = 'Absent';
            $leaveTypeName = null;
            $holidayName = null;

            // Check Holiday
            $isHoliday = $holidays->firstWhere('date', $dateStr);
            
            // Check Leave
            $isLeave = $leaves->first(function($leave) use ($dateStr) {
                return $dateStr >= $leave->from_date && $dateStr <= $leave->to_date;
            });

            // Check Week Off (Sunday)
            $isWeekOff = $date->isSunday();

            // Collect all daily records for this date
            $dayRecords = $groupedAttendances->get($dateStr, collect());
            
            // Collect all punches from daily record details + direct details
            $detailsCollection = collect();
            foreach ($dayRecords as $dr) {
                if ($dr->details) {
                    foreach ($dr->details as $d) {
                        $detailsCollection->push($d);
                    }
                }
            }
            if ($groupedDirectDetails->has($dateStr)) {
                foreach ($groupedDirectDetails->get($dateStr) as $dd) {
                    $detailsCollection->push($dd);
                }
            }

            // Deduplicate punches by ID and timestamp to handle duplicate records created across user_id and employee_id
            $allDetails = $detailsCollection->unique(function ($item) {
                $in = $item->punch_in_time ? \Carbon\Carbon::parse($item->punch_in_time)->format('Y-m-d H:i') : 'null';
                $out = $item->punch_out_time ? \Carbon\Carbon::parse($item->punch_out_time)->format('Y-m-d H:i') : 'null';
                return $in . '_' . $out;
            })->sortBy('punch_in_time')->values();
            $hasPunches = $allDetails->isNotEmpty();

            // Statuses from daily records
            $rawStatuses = $dayRecords->pluck('status')->map(function($s) {
                return strtolower(trim($s));
            });

            $hasHalfDayStatus = $rawStatuses->contains('half_day');
            $hasPresentStatus = $rawStatuses->contains('present');

            // Determine status
            // If employee has any recorded punches (biometric, face, qr, remote, manual) OR explicit present/half_day status
            if ($hasPunches || $hasPresentStatus || $hasHalfDayStatus) {
                if ($hasHalfDayStatus) {
                    $status = 'Half Day';
                } else {
                    $status = 'Present';
                }
            } elseif ($isLeave) {
                $status = 'Leave';
                $leaveTypeName = $isLeave->leaveType ? $isLeave->leaveType->name : 'Other Leave';
                $holidayName = $leaveTypeName;
            } elseif ($isHoliday) {
                $status = 'Holiday';
                $holidayName = $isHoliday->name;
            } elseif ($isWeekOff) {
                $status = 'Week Off';
                $holidayName = 'Sunday Off';
            } elseif ($date->gt($today)) {
                $status = 'Future';
            } else {
                $status = 'Absent';
            }

            // Process punches and normalize metadata (Biometric, Face, QR, Remote, Manual)
            $punches = [];
            $totalWorkingMinutes = 0;
            $daySources = [];

            foreach ($allDetails as $detail) {
                // Determine Punch-In Type & Source
                $punchInType = strtolower(trim($detail->punch_in_type ?? ''));
                if (empty($punchInType)) {
                    if (!empty($detail->punch_in_face)) {
                        $punchInType = 'face';
                    } elseif (!empty($detail->device_name) && preg_match('/bio|zk|iclock|machine|device/i', $detail->device_name)) {
                        $punchInType = 'biometric';
                    } elseif (!empty($detail->device_name) && preg_match('/manual/i', $detail->device_name)) {
                        $punchInType = 'manual';
                    } elseif (!empty($detail->punch_in_location) || !empty($detail->punch_in_latitude)) {
                        $punchInType = 'remote';
                    } else {
                        $punchInType = 'biometric';
                    }
                }

                // Determine Punch-Out Type
                $punchOutType = strtolower(trim($detail->punch_out_type ?? ''));
                if (empty($punchOutType)) {
                    if (!empty($detail->punch_out_face)) {
                        $punchOutType = 'face';
                    } elseif (!empty($detail->device_name) && preg_match('/bio|zk|iclock|machine|device/i', $detail->device_name)) {
                        $punchOutType = 'biometric';
                    } elseif (!empty($detail->device_name) && preg_match('/manual/i', $detail->device_name)) {
                        $punchOutType = 'manual';
                    } elseif (!empty($detail->punch_out_location) || !empty($detail->punch_out_latitude)) {
                        $punchOutType = 'remote';
                    } else {
                        $punchOutType = $punchInType;
                    }
                }

                // Map human-readable punch source
                $sourceLabel = match($punchInType) {
                    'biometric' => 'Biometric Device',
                    'face' => 'Face Recognition',
                    'qr' => 'QR Code',
                    'manual' => 'Manual Entry',
                    default => 'Remote / Mobile'
                };

                $daySources[] = $punchInType;

                // Calculate working minutes for this punch
                $punchMinutes = (int) $detail->total_working_time;
                if ($punchMinutes <= 0 && $detail->punch_in_time && $detail->punch_out_time) {
                    try {
                        $pIn = \Carbon\Carbon::parse($detail->punch_in_time);
                        $pOut = \Carbon\Carbon::parse($detail->punch_out_time);
                        if ($pOut->gt($pIn)) {
                            $punchMinutes = $pIn->diffInMinutes($pOut);
                        }
                    } catch (\Exception $e) {}
                }
                $totalWorkingMinutes += $punchMinutes;

                $punches[] = [
                    'id' => $detail->id,
                    'punch_in_time' => $detail->punch_in_time ? \Carbon\Carbon::parse($detail->punch_in_time)->format('h:i A') : null,
                    'punch_in_time_raw' => $detail->punch_in_time ? \Carbon\Carbon::parse($detail->punch_in_time)->format('Y-m-d H:i:s') : null,
                    'punch_out_time' => $detail->punch_out_time ? \Carbon\Carbon::parse($detail->punch_out_time)->format('h:i A') : null,
                    'punch_out_time_raw' => $detail->punch_out_time ? \Carbon\Carbon::parse($detail->punch_out_time)->format('Y-m-d H:i:s') : null,
                    'punch_in_location' => $detail->punch_in_location,
                    'punch_out_location' => $detail->punch_out_location,
                    'punch_in_latitude' => $detail->punch_in_latitude,
                    'punch_in_longitude' => $detail->punch_in_longitude,
                    'punch_out_latitude' => $detail->punch_out_latitude,
                    'punch_out_longitude' => $detail->punch_out_longitude,
                    'punch_in_type' => $punchInType,
                    'punch_out_type' => $punchOutType,
                    'source_label' => $sourceLabel,
                    'device_name' => $detail->device_name,
                    'working_minutes' => $punchMinutes,
                    'status_daily' => $detail->status_daily
                ];
            }

            // Also check daily record total_working_time if greater
            $recordWorkingTime = (int) $dayRecords->max('total_working_time');
            if ($recordWorkingTime > $totalWorkingMinutes) {
                $totalWorkingMinutes = $recordWorkingTime;
            }

            // Unique sources for this day
            $uniqueDaySources = array_values(array_unique($daySources));

            // Increment counts only if date is past or today
            if ($date->lte($today)) {
                if ($status == 'Present') $counts['present']++;
                if ($status == 'Half Day') $counts['half_day']++;
                if ($status == 'Absent') $counts['absent']++;
                if ($status == 'Holiday') $counts['holiday']++;
                if ($status == 'Week Off') $counts['week_off']++;
                
                if ($status == 'Leave') {
                    $counts['total_leaves']++;
                    if (!isset($counts['leave_breakdown'][$leaveTypeName])) {
                        $counts['leave_breakdown'][$leaveTypeName] = 0;
                    }
                    $counts['leave_breakdown'][$leaveTypeName]++;
                }

                // Sources breakdown
                foreach ($uniqueDaySources as $src) {
                    if (isset($counts['sources_breakdown'][$src])) {
                        $counts['sources_breakdown'][$src]++;
                    }
                }
            }

            $firstPunchIn = !empty($punches) ? $punches[0]['punch_in_time'] : null;
            $lastPunchOut = !empty($punches) ? end($punches)['punch_out_time'] : null;

            $calendar[] = [
                'date' => $dateStr,
                'day' => $date->format('l'),
                'status' => $status,
                'is_present' => in_array($status, ['Present', 'Half Day']),
                'detail_name' => $holidayName,
                'total_working_minutes' => $totalWorkingMinutes,
                'total_working_hours_formatted' => floor($totalWorkingMinutes / 60) . 'h ' . ($totalWorkingMinutes % 60) . 'm',
                'first_punch_in' => $firstPunchIn,
                'last_punch_out' => $lastPunchOut,
                'punch_sources' => $uniqueDaySources,
                'punches' => $punches
            ];
        }

        $responseData = [
            'employee' => [
                'employee_table_id' => $employee->id,
                'user_id' => $employee->user_id,
                'employee_code' => $employee->employee_code,
                'name' => trim($employee->first_name . ' ' . $employee->middle_name . ' ' . $employee->last_name),
                'business_id' => $businessId
            ],
            'filter' => [
                'month' => $month,
                'month_name' => $startDate->format('F'),
                'year' => $year,
                'month_year' => $startDate->format('Y-m')
            ],
            'summary' => $counts,
            'calendar' => $calendar
        ];

        return response()->json(array_merge([
            'status' => true,
            'data' => $responseData
        ], $responseData));
    }

    public function punchIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_id' => 'nullable',
            'employee_id' => 'nullable',
            'user_id' => 'nullable',
            'punch_in_location' => 'nullable',
            'punch_in_latitude' => 'nullable',
            'punch_in_longitude' => 'nullable',
            'device_name' => 'nullable',
            'device_id' => 'nullable|string',
            'is_mock_location' => 'nullable|boolean',
            'punch_in_type' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Mock Location Check
        if ($request->is_mock_location) {
            return response()->json([
                'status' => false,
                'message' => 'Fake GPS detected. Please disable mock location to punch in.'
            ], 403);
        }

        $empId = $request->user_id ?? $request->employee_id ?? $request->emp_id;
        $employee = \App\Models\Employee::resolveForApi($empId, $request->business_id);
        if (!$employee) {
            return response()->json(['status' => false, 'message' => 'Employee not found.'], 404);
        }
        $targetUserId = $employee->user_id;
        $targetBusinessId = $request->business_id ?? $employee->business_id;

        // Device Binding Logic
        if ($request->filled('device_id')) {
            if (empty($employee->device_id)) {
                $employee->device_id = $request->device_id;
                $employee->save();
            } elseif ($employee->device_id !== $request->device_id) {
                return response()->json([
                    'status' => false,
                    'message' => 'You can only punch from your registered device. Please contact HR to reset your device.'
                ], 403);
            }
        }

        if (!$this->checkGeofence($targetUserId, $request->punch_in_latitude, $request->punch_in_longitude)) {
            // Instead of outright rejecting, we could flag it. But per current behavior, we reject unless implemented differently.
            return response()->json([
                'status' => false,
                'message' => 'You are outside the assigned geofence area. Punch-in rejected.'
            ], 403);
        }

        DB::beginTransaction();

        try {

            $attendance = AttendanceDaily::firstOrCreate(
                [
                    'employee_id' => $targetUserId,
                    'business_id' => $targetBusinessId,
                    'attendance_date' => date('Y-m-d')
                ],
                [
                    'day' => date('l'),
                    'status' => 'present'
                ]
            );

            if (strtolower($attendance->status) !== 'half_day') {
                $attendance->update(['status' => 'present']);
            }

            $detail = AttendanceDailyDetail::create([
                'attendance_daily_id' => $attendance->id,
                'business_id' => $targetBusinessId,
                'employee_id' => $targetUserId,
                'punch_in_time' => now(),
                'punch_in_location' => $request->punch_in_location,
                'punch_in_latitude' => $request->punch_in_latitude,
                'punch_in_longitude' => $request->punch_in_longitude,
                'device_name' => $request->device_name,
                'punch_in_type' => $request->punch_in_type ?? 'remote',
                'ip_address' => $request->ip(),
                'status_daily' => 'punched_in'
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Punch in successful.',
                'data' => $detail
            ]);
        }
        catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Punch Out
     */
    public function punchOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'nullable',
            'user_id' => 'nullable',
            'punch_out_location' => 'nullable',
            'punch_out_latitude' => 'nullable',
            'punch_out_longitude' => 'nullable',
            'device_id' => 'nullable|string',
            'is_mock_location' => 'nullable|boolean',
            'punch_out_type' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Mock Location Check
        if ($request->is_mock_location) {
            return response()->json([
                'status' => false,
                'message' => 'Fake GPS detected. Please disable mock location to punch out.'
            ], 403);
        }

        $empId = $request->user_id ?? $request->employee_id ?? $request->emp_id;
        $employee = \App\Models\Employee::resolveForApi($empId, $request->business_id);
        if (!$employee) {
            return response()->json(['status' => false, 'message' => 'Employee not found.'], 404);
        }
        $targetUserId = $employee->user_id;

        if ($request->filled('device_id') && $employee->device_id && $employee->device_id !== $request->device_id) {
            return response()->json([
                'status' => false,
                'message' => 'You can only punch from your registered device. Please contact HR to reset your device.'
            ], 403);
        }

        if (!$this->checkGeofence($targetUserId, $request->punch_out_latitude, $request->punch_out_longitude)) {
            return response()->json([
                'status' => false,
                'message' => 'You are outside the assigned geofence area. Punch-out rejected.'
            ], 403);
        }

        DB::beginTransaction();

        try {

            $detail = AttendanceDailyDetail::where('employee_id', $targetUserId)
                ->whereNull('punch_out_time')
                ->latest()
                ->first();

            if (!$detail) {

                return response()->json([
                    'status' => false,
                    'message' => 'No punch-in record found.'
                ], 404);
            }

            $detail->update([
                'punch_out_time' => now(),
                'punch_out_location' => $request->punch_out_location,
                'punch_out_latitude' => $request->punch_out_latitude,
                'punch_out_longitude' => $request->punch_out_longitude,
                'punch_out_type' => $request->punch_out_type ?? 'remote',
                'status_daily' => 'punched_out'
            ]);

            $minutes = $detail->punch_in_time
                ->diffInMinutes($detail->punch_out_time);

            $detail->update([
                'total_working_time' => $minutes
            ]);

            $detail->attendanceDaily->increment(
                'total_working_time',
                $minutes
            );

            if (strtolower($detail->attendanceDaily->status) !== 'half_day') {
                $detail->attendanceDaily->update(['status' => 'present']);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Punch out successful.',
                'data' => $detail
            ]);
        }
        catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show single attendance
     */
    public function show($id)
    {
        $attendance = AttendanceDaily::with('details')
            ->find($id);

        return response()->json([
            'status' => true,
            'data' => $attendance
        ]);
    }

    /**
     * Delete attendance
     */
    public function destroy($id)
    {
        $attendance = AttendanceDaily::find($id);

        if (!$attendance) {

            return response()->json([
                'status' => false,
                'message' => 'Attendance not found.'
            ],404);
        }

        $attendance->delete();

        return response()->json([
            'status' => true,
            'message' => 'Attendance deleted successfully.'
        ]);
    }

    /**
     * Face Punch In
     */
    public function facePunchIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_id' => 'nullable',
            'employee_id' => 'nullable',
            'user_id' => 'nullable',
            'punch_in_face' => 'required|string',
            'punch_in_location' => 'nullable',
            'punch_in_latitude' => 'nullable',
            'punch_in_longitude' => 'nullable',
            'device_name' => 'nullable',
            'device_id' => 'nullable|string',
            'is_mock_location' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Mock Location Check
        if ($request->is_mock_location) {
            return response()->json([
                'status' => false,
                'message' => 'Fake GPS detected. Please disable mock location to punch in.'
            ], 403);
        }

        $empId = $request->user_id ?? $request->employee_id ?? $request->emp_id;
        $employee = \App\Models\Employee::resolveForApi($empId, $request->business_id);
        if (!$employee || empty($employee->face_image)) {
            return response()->json([
                'status' => false, 
                'message' => 'No registered face found for this employee. Please register your face first.'
            ], 400);
        }
        $targetUserId = $employee->user_id;
        $targetBusinessId = $request->business_id ?? $employee->business_id;

        // Device Binding Logic
        if ($request->filled('device_id')) {
            if (empty($employee->device_id)) {
                $employee->device_id = $request->device_id;
                $employee->save();
            } elseif ($employee->device_id !== $request->device_id) {
                return response()->json([
                    'status' => false,
                    'message' => 'You can only punch from your registered device. Please contact HR to reset your device.'
                ], 403);
            }
        }

        if (!$employee->is_face_verified) {
            return response()->json([
                'status' => false, 
                'message' => 'Your registered face is pending verification by the Admin. Please contact HR to verify your face before you can use Face Punch.'
            ], 400);
        }

        // Verify the live punch-in face matches the registered face
        $isMatch = \App\Http\Controllers\Api\EmployeeApiController::performAIFaceVerification($employee->face_image, $request->punch_in_face);
        if (!$isMatch) {
            return response()->json([
                'status' => false,
                'message' => 'We couldn\'t recognize your face for punch-in. Please ensure you are in a well-lit area and look directly at the camera.'
            ], 400);
        }

        if (!$this->checkGeofence($targetUserId, $request->punch_in_latitude, $request->punch_in_longitude)) {
            return response()->json([
                'status' => false,
                'message' => 'You are outside the assigned geofence area. Face punch-in rejected.'
            ], 403);
        }

        DB::beginTransaction();
        try {
            $attendance = AttendanceDaily::firstOrCreate(
                [
                    'employee_id' => $targetUserId,
                    'business_id' => $targetBusinessId,
                    'attendance_date' => date('Y-m-d')
                ],
                [
                    'day' => date('l'),
                    'status' => 'present'
                ]
            );

            if (strtolower($attendance->status) !== 'half_day') {
                $attendance->update(['status' => 'present']);
            }

            $detail = AttendanceDailyDetail::create([
                'attendance_daily_id' => $attendance->id,
                'business_id' => $targetBusinessId,
                'employee_id' => $targetUserId,
                'punch_in_time' => now(),
                'punch_in_location' => $request->punch_in_location,
                'punch_in_latitude' => $request->punch_in_latitude,
                'punch_in_longitude' => $request->punch_in_longitude,
                'punch_in_face' => $request->punch_in_face,
                'punch_in_type' => 'face',
                'device_name' => $request->device_name,
                'ip_address' => $request->ip(),
                'status_daily' => 'punched_in'
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Face Punch in successful.',
                'data' => $detail
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Face Punch Out
     */
    public function facePunchOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_id' => 'nullable',
            'employee_id' => 'nullable',
            'user_id' => 'nullable',
            'punch_out_face' => 'required|string',
            'punch_out_location' => 'nullable',
            'punch_out_latitude' => 'nullable',
            'punch_out_longitude' => 'nullable',
            'device_id' => 'nullable|string',
            'is_mock_location' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Mock Location Check
        if ($request->is_mock_location) {
            return response()->json([
                'status' => false,
                'message' => 'Fake GPS detected. Please disable mock location to punch out.'
            ], 403);
        }

        $empId = $request->user_id ?? $request->employee_id ?? $request->emp_id;
        $employee = \App\Models\Employee::resolveForApi($empId, $request->business_id);
        if (!$employee || empty($employee->face_image)) {
            return response()->json([
                'status' => false, 
                'message' => 'No registered face found for this employee. Please register your face first.'
            ], 400);
        }
        $targetUserId = $employee->user_id;
        $targetBusinessId = $request->business_id ?? $employee->business_id;

        if ($request->filled('device_id') && $employee->device_id && $employee->device_id !== $request->device_id) {
            return response()->json([
                'status' => false,
                'message' => 'You can only punch from your registered device. Please contact HR to reset your device.'
            ], 403);
        }

        if (!$employee->is_face_verified) {
            return response()->json([
                'status' => false, 
                'message' => 'Your registered face is pending verification by the Admin. Please contact HR to verify your face before you can use Face Punch.'
            ], 400);
        }

        // Verify the live punch-out face matches the registered face
        $isMatch = \App\Http\Controllers\Api\EmployeeApiController::performAIFaceVerification($employee->face_image, $request->punch_out_face);
        if (!$isMatch) {
            return response()->json([
                'status' => false,
                'message' => 'We couldn\'t recognize your face for punch-out. Please ensure you are in a well-lit area and look directly at the camera.'
            ], 400);
        }

        if (!$this->checkGeofence($targetUserId, $request->punch_out_latitude, $request->punch_out_longitude)) {
            return response()->json([
                'status' => false,
                'message' => 'You are outside the assigned geofence area. Face punch-out rejected.'
            ], 403);
        }

        DB::beginTransaction();
        try {
            $attendance = AttendanceDaily::where('employee_id', $targetUserId)
                ->where('business_id', $targetBusinessId)
                ->where('attendance_date', date('Y-m-d'))
                ->first();

            if (!$attendance) {
                return response()->json([
                    'status' => false,
                    'message' => 'No attendance record found for today.'
                ], 404);
            }

            $detail = AttendanceDailyDetail::where('attendance_daily_id', $attendance->id)
                ->where('status_daily', 'punched_in')
                ->latest()
                ->first();

            if (!$detail) {
                return response()->json([
                    'status' => false,
                    'message' => 'No punch-in record found.'
                ], 404);
            }

            $detail->update([
                'punch_out_time' => now(),
                'punch_out_location' => $request->punch_out_location,
                'punch_out_latitude' => $request->punch_out_latitude,
                'punch_out_longitude' => $request->punch_out_longitude,
                'punch_out_face' => $request->punch_out_face,
                'punch_out_type' => 'face',
                'status_daily' => 'punched_out'
            ]);

            $minutes = $detail->punch_in_time->diffInMinutes($detail->punch_out_time);
            $detail->update(['total_working_time' => $minutes]);
            $detail->attendanceDaily->increment('total_working_time', $minutes);

            if (strtolower($attendance->status) !== 'half_day') {
                $attendance->update(['status' => 'present']);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Face Punch out successful.',
                'data' => $detail
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Single QR Punch API (Auto Punch In / Punch Out)
     */
    public function qrPunch(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'qr_data' => 'required|string',
            'employee_id' => 'nullable|exists:users,id',
            'latitude' => 'nullable',
            'longitude' => 'nullable',
            'location' => 'nullable',
            'device_name' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        $qrJson = json_decode($request->qr_data, true);
        
        if (!$qrJson || empty($qrJson['business_code'])) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid QR Code scanned.'
            ], 400);
        }

        $employee = null;

        // Case 1: Kiosk Mode (Employee ID card QR is scanned which contains employee_code)
        if (!empty($qrJson['employee_code'])) {
            $employee = \App\Models\Employee::where('business_code', $qrJson['business_code'])
                ->where('employee_code', $qrJson['employee_code'])
                ->first();
                
            if (!$employee) {
                return response()->json(['status' => false, 'message' => 'Employee not found from QR data.'], 404);
            }
        } 
        // Case 2: Employee App Mode (Company Office QR is scanned, employee_id is passed in request)
        else {
            $empId = $request->user_id ?? $request->employee_id ?? $request->emp_id;
            $employee = \App\Models\Employee::resolveForApi($empId);
            
            if (!$employee || $employee->business_code !== $qrJson['business_code']) {
                return response()->json(['status' => false, 'message' => 'This QR Code belongs to a different office/business.'], 403);
            }
        }

        // Determine if employee is currently punched in
        $attendance = AttendanceDaily::where('employee_id', $employee->user_id)
            ->where('business_id', $employee->business_id)
            ->where('attendance_date', date('Y-m-d'))
            ->first();

        $lastPunch = null;
        if ($attendance) {
            $lastPunch = AttendanceDailyDetail::where('attendance_daily_id', $attendance->id)
                ->latest()
                ->first();
        }

        // Merge necessary fields for punchIn / punchOut methods
        $request->merge([
            'business_id' => $employee->business_id,
            'employee_id' => $employee->user_id,
        ]);

        // If the last punch exists and the user hasn't punched out yet, do Punch Out
        if ($lastPunch && $lastPunch->status_daily === 'punched_in') {
            $request->merge([
                'punch_out_latitude' => $request->latitude,
                'punch_out_longitude' => $request->longitude,
                'punch_out_location' => $request->location,
                'punch_out_type' => 'qr',
            ]);
            
            $response = $this->punchOut($request);
            
            $content = json_decode($response->getContent(), true);
            if ($content['status']) {
                $content['action_taken'] = 'punch_out';
                $response->setContent(json_encode($content));
            }
            return $response;

        } else {
            // Otherwise, do Punch In
            $request->merge([
                'punch_in_latitude' => $request->latitude,
                'punch_in_longitude' => $request->longitude,
                'punch_in_location' => $request->location,
                'punch_in_type' => 'qr',
            ]);

            $response = $this->punchIn($request);
            
            $content = json_decode($response->getContent(), true);
            if ($content['status']) {
                $content['action_taken'] = 'punch_in';
                $response->setContent(json_encode($content));
            }
            return $response;
        }
    }

    private function checkGeofence($employee_id, $lat, $lng)
    {
        if (!$lat || !$lng) return true; // if not provided, skip or fail depending on strictness. We let it pass if GPS is somehow totally off but it's better to log. Let's assume true for backward compatibility.
        
        $employee = \App\Models\Employee::where('user_id', $employee_id)->first();
        if (!$employee || !$employee->assigned_latitude || !$employee->assigned_longitude || !$employee->assigned_radius) {
            return true; // No geofence set
        }

        $earthRadius = 6371000; // meters
        $latFrom = deg2rad($employee->assigned_latitude);
        $lonFrom = deg2rad($employee->assigned_longitude);
        $latTo = deg2rad($lat);
        $lonTo = deg2rad($lng);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos($latFrom) * cos($latTo) *
            sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        if ($distance > $employee->assigned_radius) {
            return false;
        }

        return true;
    }
}