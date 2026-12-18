<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Activity;
use App\Models\User;
use App\Models\AttendanceDaily;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class EmployeeApiController extends Controller
{

public function updateProfile(Request $request, $user_id)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'first_name' => 'required|string|max:255',
        'last_name' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $employee = Employee::resolveForApi($user_id);
    $user = $employee ? ($employee->user ?: User::find($employee->user_id)) : User::with('employee')->find($user_id);

    if (!$user && !$employee) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }

    // Update users table
    if ($user) {
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
    }

    // Update employee table
    $empModel = $employee ?: ($user ? $user->employee : null);
    if ($empModel) {
        $empModel->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);
    }

    return response()->json([
        'status' => true,
        'message' => 'Profile updated successfully',
        'data' => [
            'user' => $user ? $user->fresh() : null,
            'employee' => $empModel ? $empModel->fresh() : null
        ]
    ]);
}
    public function profile($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $businessId = request('business_id');
        $employee = Employee::resolveForApi($id, $businessId);

        if ($employee) {
            $user = $employee->user ?: User::find($employee->user_id);
            $employee->load(['user', 'business', 'profile']);
        } else {
            $user = User::with('employee')->find($id);
            $employee = $user ? $user->employee : null;
        }

        if (!$user && !$employee) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Profile fetched successfully',
            'face_registered' => ($employee && !empty($employee->face_image)) ? 1 : 0,
            'assigned_latitude' => $employee ? $employee->assigned_latitude : null,
            'assigned_longitude' => $employee ? $employee->assigned_longitude : null,
            'assigned_radius' => $employee ? $employee->assigned_radius : null,
            'data' => [
                'user' => $user ?: ($employee ? $employee->user : null),
                'employee' => $employee
            ]
        ]);
    }

    public function employeeProfile($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $businessId = request('business_id');
        $employee = Employee::resolveForApi($id, $businessId);

        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found for this user'
            ], 404);
        }

        $employee->load([
            'user', 
            'business', 
            'profile', 
            'addresses', 
            'documents' => function($query) {
                $query->where('is_hidden', false);
            }, 
            'assets', 
            'salaryRevisions', 
            'workProfiles', 
            'policyAssignment', 
            'familyMembers', 
            'identity', 
            'permission', 
            'loginAccess', 
            'additionalInformation'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Employee profile fetched successfully',
            'face_registered' => !empty($employee->face_image) ? 1 : 0,
            'assigned_latitude' => $employee->assigned_latitude,
            'assigned_longitude' => $employee->assigned_longitude,
            'assigned_radius' => $employee->assigned_radius,
            'data' => $employee
        ]);
    }

    public function getAssets($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $employee = Employee::resolveForApi($id, request('business_id'));
        
        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found for this user'
            ], 404);
        }

        $mappedAssets = $employee->assets ? $employee->assets->map(function($a) {
            return [
                'asset_name' => $a->name ?? $a->asset_name ?? '',
                'asset_code' => $a->code ?? $a->asset_code ?? '',
                'assigned_date' => $a->pivot ? ($a->pivot->assigned_date ?? $a->pivot->created_at) : ($a->assigned_date ?? $a->created_at),
                'status' => $a->status ?? 'Working'
            ];
        }) : collect();

        return response()->json([
            'status' => true,
            'message' => 'Assets fetched successfully',
            'data' => $mappedAssets
        ]);
    }

    public function getPermissions($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $employee = Employee::resolveForApi($id, request('business_id'), 'user_id');

        // Smart Collision Fallback: If resolved employee has no permissions, check if $id was an employee table ID
        if ((!$employee || !$employee->permission) && is_numeric($id)) {
            $tableEmp = Employee::find($id);
            if ($tableEmp && $tableEmp->permission) {
                $employee = $tableEmp;
            }
        }
        
        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found for this user'
            ], 404);
        }

        $permissions = $employee->permission ? $employee->permission->toArray() : [];
        $mappedPermissions = [];
        foreach ($permissions as $key => $value) {
            if (!in_array($key, ['id', 'employee_id', 'created_at', 'updated_at'])) {
                $mappedPermissions[$key] = $value ? 1 : 0;
            } else {
                $mappedPermissions[$key] = $value;
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Permissions fetched successfully',
            'data' => $mappedPermissions
        ]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_code' => 'required|string',
            'employee_code' => 'required|string',
            'otp' => 'required|string',
            'fcm_token' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $businessCode = trim($request->business_code);
        $employeeCode = trim($request->employee_code);

        // 1. Resolve exact business by business_code, id, or name to prevent cross-business mixups
        $business = \App\Models\Business::where('business_code', $businessCode)
            ->orWhere('id', $businessCode)
            ->orWhere('business_name', $businessCode)
            ->first();

        // 2. Query employee strictly scoped to this business
        $employeeQuery = Employee::with(['loginAccess', 'permission', 'business', 'profile']);

        if ($business) {
            $employeeQuery->where('business_id', $business->id)
                ->where(function($q) use ($employeeCode) {
                    $q->where('employee_code', $employeeCode)
                      ->orWhere('email', $employeeCode)
                      ->orWhereHas('profile', function($qp) use ($employeeCode) {
                          $qp->where('biometric_code', $employeeCode);
                      });
                });
        } else {
            $employeeQuery->where(function($q) use ($businessCode) {
                    $q->where('business_code', $businessCode)
                      ->orWhere('business_id', $businessCode);
                })
                ->where(function($q) use ($employeeCode) {
                    $q->where('employee_code', $employeeCode)
                      ->orWhere('email', $employeeCode)
                      ->orWhereHas('profile', function($qp) use ($employeeCode) {
                          $qp->where('biometric_code', $employeeCode);
                      });
                });
        }

        $employee = $employeeQuery->first();

        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found'
            ], 404);
        }

        if ($employee->otp != $request->otp) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP'
            ], 401);
        }

        // 3. Ensure employee has an EXCLUSIVE, DEDICATED User account (Prevents Data Mixing between employees)
        $user = null;
        if ($employee->user_id) {
            $candidateUser = User::find($employee->user_id);
            // Verify if candidate user is shared with any other employee
            $isShared = Employee::where('user_id', $employee->user_id)
                ->where('id', '!=', $employee->id)
                ->exists();

            if ($candidateUser && !$isShared) {
                $user = $candidateUser;
            }
        }

        // If no user exists, or if candidate user is shared with another employee:
        // Automatically create and link an isolated user for this employee!
        if (!$user) {
            $cleanCode = preg_replace('/[^a-zA-Z0-9]/', '', $employee->employee_code ?: $employee->id);
            $cleanBusId = $employee->business_id ?: ($business ? $business->id : 1);
            $isolatedEmail = $employee->email;

            if (empty($isolatedEmail) || User::where('email', $isolatedEmail)->where('id', '!=', $employee->user_id)->exists()) {
                $isolatedEmail = strtolower("emp_{$cleanBusId}_{$cleanCode}@runtimehrms.local");
            }

            $fullName = trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '')) ?: 'Employee';

            $user = User::create([
                'name' => $fullName,
                'email' => $isolatedEmail,
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'active_business_id' => $employee->business_id,
            ]);

            $employee->update(['user_id' => $user->id]);
        }

        // 4. Update FCM Token and sync active business ID
        if ($request->has('fcm_token') && !empty($request->fcm_token)) {
            $user->update([
                'fcm_token' => $request->fcm_token
            ]);
        }

        if ($user->active_business_id != $employee->business_id) {
            $user->update(['active_business_id' => $employee->business_id]);
        }

        // 5. Activity Log
        Activity::create([
            'table_name' => 'employees',
            'table_id' => $employee->id,
            'title' => 'Employee Login',
            'description' => $employee->first_name . ' logged in successfully',
            'ip' => $request->ip(),
            'user_id' => $employee->user_id,
            'user_type' => 'employee',
        ]);

        // 6. Delete old tokens for this user and create fresh isolated token
        $user->tokens()->where('name', 'app_token')->delete();
        $token = $user->createToken('app_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user_id' => $user->id,
            'universal_user_id' => $user->id,
            'face_registered' => (!empty($employee->face_image) || !empty($employee->face_embedding)) ? 1 : 0,
            'employee' => $employee->fresh(['loginAccess', 'permission', 'business', 'profile']),
            'user' => $user->fresh()
        ]);
    }

public function logout(Request $request)
{
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:users,id'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $user = User::find($request->user_id);
    if ($user) {
        // Clear FCM token so they stop receiving push notifications
        $user->update(['fcm_token' => null]);
        
        // Invalidate active session/bearer token
        $user->tokens()->delete();

        $employee = Employee::where('user_id', $user->id)->first();
        if ($employee) {
            Activity::create([
                'table_name' => 'employees',
                'table_id' => $employee->id,
                'title' => 'Employee Logout',
                'description' => $employee->first_name . ' logged out successfully',
                'ip' => $request->ip(),
                'user_id' => $employee->user_id,
                'user_type' => 'employee',
            ]);
        }
    }

    return response()->json([
        'status' => true,
        'message' => 'Logged out successfully'
    ]);
}

public function changePassword(Request $request)
{
    $validator = Validator::make($request->all(), [
        'user_id' => 'required_without:employee_id',
        'employee_id' => 'required_without:user_id',
        'old_password' => 'required',
        'new_password' => 'required|min:6',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $id = $request->user_id ?? $request->employee_id ?? $request->emp_id;
    $employee = Employee::resolveForApi($id);
    $user = $employee ? ($employee->user ?: User::find($employee->user_id)) : User::find($id);

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }

    if (!\Hash::check($request->old_password, $user->password)) {
        return response()->json([
            'status' => false,
            'message' => 'Incorrect old password'
        ], 400);
    }

    $user->password = \Hash::make($request->new_password);
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'Password updated successfully'
    ]);
}

public function dashboardSummary(Request $request)
{
    $validator = Validator::make($request->all(), [
        'user_id' => 'nullable',
        'employee_id' => 'nullable',
        'business_id' => 'nullable'
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
    }

    $id = $request->user_id ?? $request->employee_id;
    $employee = Employee::resolveForApi($id, $request->business_id);
    if (!$employee) return response()->json(['status' => false, 'message' => 'Employee not found'], 404);

    $businessId = $request->business_id ?? $employee->business_id;

    // 1. Today's Attendance
    // AttendanceDaily stores user_id in the employee_id column
    $attendance = AttendanceDaily::with('details')
        ->where('employee_id', $employee->user_id)
        ->where('business_id', $employee->business_id)
        ->whereDate('attendance_date', Carbon::today())
        ->first();

    // 2. Requests Count
    $lastReqView = $employee->last_viewed_requests_at ?? Carbon::create(2000, 1, 1);
    $reqCount = 0;
    // LeaveRequest stores employee table id in employee_id column (dual-safe)
    $reqCount += \App\Models\LeaveRequest::where(function($q) use ($employee) {
            $q->where('employee_id', $employee->id)
              ->orWhere('employee_id', $employee->user_id);
        })
        ->where('business_id', $employee->business_id)
        ->where('updated_at', '>', $lastReqView)
        ->count();
    // MissingPunchRequest stores user_id in employee_id column (dual-safe)
    $reqCount += \App\Models\MissingPunchRequest::where(function($q) use ($employee) {
            $q->where('employee_id', $employee->user_id)
              ->orWhere('employee_id', $employee->id);
        })
        ->where('business_id', $employee->business_id)
        ->where('updated_at', '>', $lastReqView)
        ->count();
    // AttendanceRelaxation stores user_id in employee_id column (dual-safe)
    $reqCount += \App\Models\AttendanceRelaxation::where(function($q) use ($employee) {
            $q->where('employee_id', $employee->user_id)
              ->orWhere('employee_id', $employee->id);
        })
        ->where('business_id', $employee->business_id)
        ->where('updated_at', '>', $lastReqView)
        ->count();
    
    // 3. Approvals Count
    $lastAppView = $employee->last_viewed_approvals_at ?? Carbon::create(2000, 1, 1);
    $appCount = 0;
    $appCount += \App\Models\LeaveRequest::where('business_id', $employee->business_id)->where('status', 'Pending')->where('updated_at', '>', $lastAppView)->count();
    $appCount += \App\Models\MissingPunchRequest::where('business_id', $employee->business_id)->where('status', 'Pending')->where('updated_at', '>', $lastAppView)->count();
    $appCount += \App\Models\AttendanceRelaxation::where('business_id', $employee->business_id)->where('status', 'Pending')->where('updated_at', '>', $lastAppView)->count();

    // 4. Status and Notifications
    $todayStatus = 'Absent';
    if ($attendance && $attendance->details->count() > 0) {
        $lastDetail = $attendance->details->last();
        $todayStatus = ($lastDetail->status_daily == 'punched_in') ? 'Punched In' : 'Punched Out';
    } elseif ($attendance) {
        $todayStatus = 'Present';
    }

    $unreadCount = \App\Models\Alert::where('user_id', $employee->user_id)
        ->where('status', 'pending')
        ->count() ?? 0;

    return response()->json([
        'status' => true,
        'pending_requests_count' => $reqCount,
        'pending_approvals_count' => $appCount,
        'unread_notifications_count' => $unreadCount,
        'today_status' => $todayStatus,
        'attendance' => $attendance,
    ]);
}

public function markViewed(Request $request)
{
    $validator = Validator::make($request->all(), [
        'user_id' => 'required_without:employee_id',
        'employee_id' => 'required_without:user_id',
        'type' => 'required|in:requests,approvals'
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
    }

    $id = $request->user_id ?? $request->employee_id ?? $request->emp_id;
    $employee = Employee::resolveForApi($id);
    if (!$employee) return response()->json(['status' => false, 'message' => 'Employee not found'], 404);

    if ($request->type == 'requests') {
        $employee->last_viewed_requests_at = now();
    } else {
        $employee->last_viewed_approvals_at = now();
    }
    $employee->save();

    return response()->json(['status' => true, 'message' => ucfirst($request->type) . ' marked as viewed']);
}

public function hrPolicies(Request $request)
{
    $validator = Validator::make($request->all(), [
        'business_id' => 'required_without_all:user_id,employee_id',
        'user_id' => 'required_without_all:business_id,employee_id|exists:users,id',
        'employee_id' => 'required_without_all:business_id,user_id|exists:employees,id',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
    }

    $business_id = $request->business_id;

    if (!$business_id) {
        $emp = \App\Models\Employee::resolveForApi($request->user_id ?? $request->employee_id, null);
        if ($emp) {
            $business_id = $emp->business_id;
        } else {
            return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
        }
    }

    $formattedPolicies = [];

    $leavePolicies = \App\Models\LeavePolicy::with('leaveType')->where('business_id', $business_id)->get();
    foreach($leavePolicies as $lp) {
        $formattedPolicies[] = [
            'title' => 'Leave Policy: ' . ($lp->leaveType->name ?? 'General'),
            'content_html' => '<p>' . ($lp->description ?? 'Refer to HR for details.') . '</p>',
            'pdf_url' => $lp->document_url ? asset($lp->document_url) : null,
            'last_updated' => $lp->updated_at ? $lp->updated_at->format('Y-m-d H:i:s') : null
        ];
    }

    $attPolicy = \App\Models\AttendanceSetting::where('business_id', $business_id)->first();
    if ($attPolicy) {
        $formattedPolicies[] = [
            'title' => 'Attendance Policy',
            'content_html' => '<p>General attendance and timing rules.</p>',
            'pdf_url' => null,
            'last_updated' => $attPolicy->updated_at ? $attPolicy->updated_at->format('Y-m-d H:i:s') : null
        ];
    }

    // You can extend this mapping for ShiftPolicy, OvertimePolicy, MaternityLeavePolicy, etc.

    return response()->json([
        'status' => true,
        'message' => 'HR Policies retrieved successfully',
        'data' => $formattedPolicies
    ]);
}

public function todayAttendance($user_id = null)
{
    $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
    $employee = Employee::resolveForApi($id);
    if (!$employee) {
        return response()->json([
            'status' => false,
            'message' => 'Employee not found'
        ], 404);
    }

    $attendance = AttendanceDaily::with('details')
        ->where('employee_id', $employee->user_id)
        ->where('business_id', $employee->business_id)
        ->whereDate('attendance_date', Carbon::today())
        ->first();

    if (!$attendance) {
        return response()->json([
            'status' => false,
            'message' => 'No attendance found for today'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'message' => 'Today attendance fetched successfully',
        'data' => $attendance
    ]);
}
    public function registerFace(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required_without:employee_id',
            'employee_id' => 'required_without:user_id',
            'face_image' => 'required|string', // Base64 or image file depending on app
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $id = $request->user_id ?? $request->employee_id ?? $request->emp_id;
        $employee = Employee::resolveForApi($id);
        if (!$employee) {
            return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
        }

        // Using base64 for face storage
        $employee->face_image = $request->face_image;
        $employee->face_registered = 1;
        $employee->is_face_verified = 0; // Mark as unverified so it shows in requests
        $employee->save();

        // Also run direct DB update as requested
        \Illuminate\Support\Facades\DB::table('employees')
            ->where('id', $employee->id)
            ->update([
                'face_registered' => 1,
                'is_face_verified' => 0
            ]);

        // Flush/delete the Redis cache for this user immediately after the database update
        \Illuminate\Support\Facades\Cache::forget('employee_profile_' . $employee->user_id);
        \Illuminate\Support\Facades\Cache::forget('user_' . $employee->user_id);

        return response()->json([
            'status' => true,
            'message' => 'Face registered successfully. Pending Admin verification.',
            'data' => [
                'face_image' => $employee->face_image,
                'face_registered' => 1,
                'is_face_verified' => 0
            ]
        ]);
    }

    public function getFace($user_id)
    {
        $employee = Employee::resolveForApi($user_id);
        if (!$employee) {
            return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Registered face fetched successfully',
            'data' => [
                'face_image' => $employee->face_image
            ]
        ]);
    }

    /**
     * Standalone Verification API (For testing face matching before punch in)
     */
    public function verifyFace(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required_without:employee_id',
            'employee_id' => 'nullable',
            'business_id' => 'required',
            'face_image' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $empId = $request->user_id ?? $request->employee_id ?? $request->emp_id;
        $employee = Employee::resolveForApi($empId, $request->business_id);

        if (!$employee || empty($employee->face_image)) {
            return response()->json([
                'status' => false, 
                'message' => 'Employee has no registered face.'
            ], 404);
        }

        $verificationResult = static::performAIFaceVerification($employee->face_image, $request->face_image);
        $confidence = $verificationResult['confidence'];
        
        $threshold = 80.0;

        if ($confidence >= $threshold) {
            return response()->json([
                'status' => true,
                'confidence' => $confidence,
                'message' => 'Face matched successfully'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'confidence' => $confidence,
                'message' => 'Face match too low. Unauthorized face.'
            ], 400);
        }
    }

    /**
     * Mock AI Face Verification (Always returns true for now)
     * Replace this logic with AWS Rekognition, Azure Face API, or Face++ 
     */
    public static function performAIFaceVerification($registered_face_base64, $live_face_base64)
    {
        $apiKey = env('FACEPLUSPLUS_API_KEY');
        $apiSecret = env('FACEPLUSPLUS_API_SECRET');
        
        // If keys are not set, return mock confidence
        if (empty($apiKey) || empty($apiSecret)) {
            return ['status' => true, 'confidence' => 92.5];
        }

        // Strip data:image/... prefix if present
        $registered = preg_replace('#^data:image/\w+;base64,#i', '', $registered_face_base64);
        $live = preg_replace('#^data:image/\w+;base64,#i', '', $live_face_base64);

        try {
            $response = \Illuminate\Support\Facades\Http::asForm()->post('https://api-us.faceplusplus.com/facepp/v3/compare', [
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
                'image_base64_1' => $registered,
                'image_base64_2' => $live,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['confidence'])) {
                    return ['status' => true, 'confidence' => $data['confidence']];
                }
            } else {
                \Illuminate\Support\Facades\Log::error('Face++ API Response Error: ' . $response->body());
            }
            
            return ['status' => false, 'confidence' => 0.0];
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Face++ API Exception: ' . $e->getMessage());
            return ['status' => false, 'confidence' => 0.0];
        }
    }

    public function getAppSettings($user_id = null)
    {
        $id = $user_id ?: (request('user_id') ?: (request('employee_id') ?: request('emp_id')));
        $employee = Employee::resolveForApi($id);
        if (!$employee) {
            return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
        }

        $defaultSettings = [
            'push_notifications' => true,
            'email_notifications' => true,
            'biometric_login' => false,
            'dark_mode' => false,
            'language' => 'English',
            'date_format' => 'Y-m-d',
            'font_size' => 'Medium'
        ];

        $currentSettings = $employee->app_settings ? json_decode($employee->app_settings, true) : [];
        $mergedSettings = array_merge($defaultSettings, (array)$currentSettings);

        return response()->json([
            'status' => true,
            'message' => 'Settings fetched successfully',
            'data' => $mergedSettings
        ]);
    }

    public function updateAppSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required_without:employee_id',
            'employee_id' => 'required_without:user_id',
            'settings' => 'required|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $id = $request->user_id ?? $request->employee_id;
        $employee = Employee::resolveForApi($id);
        if (!$employee) {
            return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
        }

        $currentSettings = $employee->app_settings ? json_decode($employee->app_settings, true) : [];
        $newSettings = array_merge((array)$currentSettings, $request->settings);

        $employee->app_settings = json_encode($newSettings);
        $employee->save();

        return response()->json([
            'status' => true,
            'message' => 'Settings updated successfully',
            'data' => $newSettings
        ]);
    }

    public function teamMembers(Request $request)
    {
        $id = $request->user_id ?? $request->employee_id ?? $request->emp_id;
        $employee = Employee::resolveForApi($id, $request->business_id);
        $businessId = $request->business_id ?? ($employee ? $employee->business_id : null);

        $query = Employee::with(['user', 'designationInfo', 'profile']);
        if ($businessId) {
            $query->where('business_id', $businessId);
        }
        $query->where('status', 'Active');

        $members = $query->get()->map(function($emp) {
            return [
                'id' => $emp->id,
                'employee_table_id' => $emp->id,
                'user_id' => $emp->user_id,
                'employee_code' => $emp->employee_code,
                'name' => trim($emp->first_name . ' ' . $emp->last_name),
                'first_name' => $emp->first_name,
                'last_name' => $emp->last_name,
                'email' => $emp->email,
                'phone' => $emp->phone,
                'designation' => $emp->designationInfo ? $emp->designationInfo->name : ($emp->designation ?? 'Employee'),
                'department' => $emp->department,
                'avatar' => $emp->user ? $emp->user->avatar : null,
                'status' => $emp->status,
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Team members fetched successfully',
            'data' => $members
        ]);
    }

    public function managerApprovals(Request $request)
    {
        $id = $request->user_id ?? $request->employee_id ?? $request->emp_id;
        $employee = Employee::resolveForApi($id, $request->business_id);
        $businessId = $request->business_id ?? ($employee ? $employee->business_id : null);
        $category = strtolower($request->category ?? 'all');

        $approvals = [];

        // Leaves
        if (in_array($category, ['all', 'leave', 'leaves'])) {
            $leavesQuery = \App\Models\LeaveRequest::with(['employee.user', 'leaveType'])
                ->where('status', 'Pending');
            if ($businessId) $leavesQuery->where('business_id', $businessId);
            foreach ($leavesQuery->latest()->get() as $l) {
                $approvals[] = [
                    'id' => $l->id,
                    'category' => 'leave',
                    'title' => 'Leave Request',
                    'employee_name' => $l->employee ? trim($l->employee->first_name . ' ' . $l->employee->last_name) : 'Unknown',
                    'employee_code' => $l->employee ? $l->employee->employee_code : '',
                    'leave_type' => $l->leaveType ? ($l->leaveType->name ?? $l->leaveType->type_name) : 'Leave',
                    'from_date' => $l->from_date,
                    'to_date' => $l->to_date,
                    'total_days' => $l->total_days,
                    'reason' => $l->reason,
                    'status' => $l->status,
                    'created_at' => $l->created_at->format('Y-m-d H:i:s'),
                ];
            }
        }

        // Missing Punch
        if (in_array($category, ['all', 'missed_punch', 'missing_punch'])) {
            $mpQuery = \App\Models\MissingPunchRequest::with(['employee.employee'])
                ->where('status', 'Pending');
            if ($businessId) $mpQuery->where('business_id', $businessId);
            foreach ($mpQuery->latest()->get() as $mp) {
                $empName = 'Unknown';
                $empCode = '';
                if ($mp->employee) {
                    $empName = $mp->employee->name ?? 'Unknown';
                    if ($mp->employee->employee) {
                        $empName = trim($mp->employee->employee->first_name . ' ' . $mp->employee->employee->last_name);
                        $empCode = $mp->employee->employee->employee_code;
                    }
                }
                $approvals[] = [
                    'id' => $mp->id,
                    'category' => 'missed_punch',
                    'title' => 'Missing Punch Request',
                    'employee_name' => $empName,
                    'employee_code' => $empCode,
                    'attendance_date' => $mp->attendance_date,
                    'requested_punch_in' => $mp->requested_punch_in,
                    'requested_punch_out' => $mp->requested_punch_out,
                    'request_type' => $mp->request_type,
                    'reason' => $mp->reason,
                    'status' => $mp->status,
                    'created_at' => $mp->created_at->format('Y-m-d H:i:s'),
                ];
            }
        }

        // Shift Change
        if (in_array($category, ['all', 'shift', 'shift_change'])) {
            $scQuery = \App\Models\ShiftChangeRequest::with(['employee.employee', 'currentShift', 'requestedShift'])
                ->where('status', 'pending');
            if ($businessId) $scQuery->where('business_id', $businessId);
            foreach ($scQuery->latest()->get() as $sc) {
                $empName = $sc->employee ? $sc->employee->name : 'Unknown';
                $empCode = '';
                if ($sc->employee && $sc->employee->employee) {
                    $empName = trim($sc->employee->employee->first_name . ' ' . $sc->employee->employee->last_name);
                    $empCode = $sc->employee->employee->employee_code;
                }
                $approvals[] = [
                    'id' => $sc->id,
                    'category' => 'shift_change',
                    'title' => 'Shift Change Request',
                    'employee_name' => $empName,
                    'employee_code' => $empCode,
                    'effective_from' => $sc->effective_from,
                    'current_shift' => $sc->currentShift ? $sc->currentShift->name : '',
                    'requested_shift' => $sc->requestedShift ? $sc->requestedShift->name : '',
                    'reason' => $sc->reason,
                    'status' => $sc->status,
                    'created_at' => $sc->created_at->format('Y-m-d H:i:s'),
                ];
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Manager approvals fetched successfully',
            'data' => $approvals
        ]);
    }
}