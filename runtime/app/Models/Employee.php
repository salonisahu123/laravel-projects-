<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBusiness;

class Employee extends Model
{
    use HasFactory, BelongsToBusiness;

    protected $fillable = [
        'user_id',
        'business_id',
        'employee_code',
        'business_code',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'dob',
        'email',
        'phone',
        'address',
        'joining_date',
        'confirmation_date',
        'designation',
        'department',
        'salary',
        'created_by',
        'auth_id',
        'exit_date',
        'exit_reason_id',
        'status',
        'flight_risk_status',
        'is_confirmed',
        'probation_days',
        'confirmation_extended_date',
        'confirmation_notes',
        'confirmed_at'
    ];

    protected $casts = [
        'dob' => 'date',
        'joining_date' => 'date',
        'confirmation_date' => 'date',
        'confirmation_extended_date' => 'date',
        'confirmed_at' => 'datetime',
        'is_confirmed' => 'boolean',
        'probation_days' => 'integer',
        'exit_date' => 'date',
        'salary' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($employee) {
            if ($employee->business_id && empty($employee->business_code)) {
                $business = Business::find($employee->business_id);
                if ($business) {
                    $employee->business_code = $business->business_code;
                }
            }
        });

        static::created(function ($employee) {
            EmployeeActivityLog::create([
                'employee_id' => $employee->id,
                'action' => 'Created',
                'description' => 'Employee record created.',
                'performed_by' => auth()->id() ?? null,
                'ip' => request()->ip(),
                'new_data' => json_encode($employee->getAttributes()),
            ]);
        });

        static::updated(function ($employee) {
            EmployeeActivityLog::create([
                'employee_id' => $employee->id,
                'action' => 'Updated',
                'description' => 'Employee record updated.',
                'performed_by' => auth()->id() ?? null,
                'ip' => request()->ip(),
                'old_data' => json_encode($employee->getOriginal()),
                'new_data' => json_encode($employee->getChanges()),
            ]);
        });

        static::deleting(function ($employee) {
            EmployeeActivityLog::create([
                'employee_id' => $employee->id,
                'action' => 'Deleted',
                'description' => 'Employee record permanently deleted.',
                'performed_by' => auth()->id() ?? null,
                'ip' => request()->ip(),
                'old_data' => json_encode($employee->getAttributes()),
            ]);
        });
    }

    public function exitReason()
    {
        return $this->belongsTo(ExitReason::class, 'exit_reason_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Self-referencing employee relation for backwards compatibility with legacy templates
     */
    public function employee()
    {
        return $this->hasOne(Employee::class, 'id', 'id');
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function authUser()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function profile()
    {
        return $this->hasOne(EmployeeProfile::class);
    }



    public function addresses()
    {
        return $this->hasMany(EmployeeAddress::class);
    }

    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    public function assets()
    {
        return $this->hasMany(EmployeeAsset::class);
    }

    public function salaryRevisions()
    {
        return $this->hasMany(EmployeeSalaryRevision::class);
    }

    public function salaryDeductions()
    {
        return $this->hasMany(EmployeeSalaryDeduction::class);
    }

    public function strikes()
    {
        return $this->hasMany(EmployeeStrike::class, 'employee_id');
    }

    public function workProfiles()
    {
        return $this->hasMany(EmployeeWorkProfile::class);
    }

    public function currentWorkProfile()
    {
        return $this->hasOne(EmployeeWorkProfile::class)->where('is_current', true);
    }

    public function policyAssignment()
    {
        return $this->hasOne(EmployeePolicyAssignment::class);
    }

    public function policy()
    {
        return $this->hasOne(EmployeePolicy::class)->where('is_current', true);
    }

    public function policies()
    {
        return $this->hasMany(EmployeePolicy::class);
    }

    public function policyAssignments()
    {
        return $this->hasMany(EmployeePolicyAssignment::class);
    }

    public function familyMembers()
    {
        return $this->hasMany(EmployeeFamilyMember::class);
    }

    public function identity()
    {
        return $this->hasOne(EmployeeIdentity::class);
    }

    public function permission()
    {
        return $this->hasOne(EmployeePermission::class);
    }

    public function loginAccess()
    {
        return $this->hasOne(EmployeeLoginAccess::class);
    }

    public function additionalInformation()
    {
        return $this->hasOne(EmployeeAdditionalInformation::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(EmployeeActivityLog::class);
    }

    public function designationInfo()
    {
        // Assuming 'designation' column stores the ID of the designation
        return $this->belongsTo(Designation::class, 'designation', 'id');
    }

    /**
     * Resolve employee strictly for APIs to prevent ID collisions (where user_id overlaps another employee's table id).
     *
     * Features:
     * 1. Bearer Token Safeguard: If the mobile app sends an authenticated Bearer token, the authenticated
     *    user is resolved. If the requested $id matches the authenticated employee's user_id, table id,
     *    or employee_code (or is empty), it returns this authenticated employee directly. This permanently
     *    blocks cross-user leaks (e.g. Akash table id 970 erroneously querying Shahrukh user id 970).
     * 2. Scoped to business_id to prevent cross-tenant contamination.
     * 3. Robust fallback to user_id / employee_id / employee_code when no token is present.
     *
     * @param mixed $id
     * @param int|null $businessId
     * @param string $preferType 'user_id' or 'employee_id'
     * @return \App\Models\Employee|null
     */
    public static function resolveForApi($id = null, $businessId = null, $preferType = 'user_id')
    {
        // 1. Bearer Token Safeguard: Check if the incoming HTTP request has an authenticated Bearer token (Sanctum)
        $authUser = null;
        if (function_exists('request') && request()) {
            $bearerToken = request()->bearerToken();
            if ($bearerToken) {
                try {
                    $tokenModel = \Laravel\Sanctum\PersonalAccessToken::findToken($bearerToken);
                    if ($tokenModel && $tokenModel->tokenable) {
                        $authUser = $tokenModel->tokenable;
                    }
                } catch (\Throwable $e) {}
            }
            if (!$authUser) {
                try {
                    if (auth('sanctum')->check()) {
                        $authUser = auth('sanctum')->user();
                    }
                } catch (\Throwable $e) {}
            }
        }

        // 2. If Bearer Token User is detected, resolve their corresponding employee record
        if ($authUser) {
            $authEmp = static::where('user_id', $authUser->id)->first();
            if ($authEmp) {
                // If no specific $id was requested, or if the requested $id matches the authenticated employee's
                // user_id, table id, or employee_code, return this authenticated employee directly!
                if (empty($id) || 
                    (string)$id === (string)$authEmp->user_id || 
                    (string)$id === (string)$authEmp->id || 
                    (string)$id === (string)$authEmp->employee_code) {
                    return $authEmp;
                }
            }
        }

        if (empty($id)) {
            return $authEmp ?? null;
        }

        // 3. Fallback standard resolution (when no bearer token is present or querying another employee)
        $query = static::query();
        if ($businessId) {
            $query->where('business_id', $businessId);
        }

        if ($preferType === 'employee_id') {
            $emp = (clone $query)->where('id', $id)->first();
            if ($emp) return $emp;

            return (clone $query)->where('user_id', $id)->first();
        }

        // Default: prioritize user_id (since Flutter session ID is universal_user_id)
        $emp = (clone $query)->where('user_id', $id)->first();
        if ($emp) return $emp;

        // Fallback to employee table id only if no user matched
        $emp = (clone $query)->where('id', $id)->first();
        if ($emp) return $emp;

        // Fallback to employee code
        return (clone $query)->where('employee_code', $id)->first();
    }

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class, 'employee_id', 'user_id');
    }

    public function leaveBalanceHistories()
    {
        return $this->hasMany(LeaveBalanceHistory::class, 'employee_id', 'user_id');
    }
}