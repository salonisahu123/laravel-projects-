<?php

namespace App\Http\Controllers\Setup\ESS;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\CostCenter;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Location;
use App\Models\User;
use App\Mail\MobileLoginDetailsMail;
use App\Mail\WebLoginDetailsMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserManagementController extends Controller
{
    private function getActiveBusinessId()
    {
        return session('current_business_id') 
            ?? auth()->user()->active_business_id 
            ?? auth()->user()->business_id 
            ?? 7;
    }

    public function index(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $costCenters = CostCenter::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();

        // Build filtered employee query
        $query = Employee::where('business_id', $businessId)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'active');
            });

        if ($request->filled('location_id') && $request->location_id !== 'all') {
            $locId = $request->location_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($locId) {
                $q->where('location_id', $locId);
            });
        }

        if ($request->filled('cost_center_id') && $request->cost_center_id !== 'all') {
            $ccId = $request->cost_center_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($ccId) {
                $q->where('cost_center_id', $ccId);
            });
        }

        if ($request->filled('department_id') && $request->department_id !== 'all') {
            $deptId = $request->department_id;
            $query->where(function ($q) use ($deptId) {
                $q->whereHas('currentWorkProfile', function ($sq) use ($deptId) {
                    $sq->where('department_id', $deptId);
                })->orWhere('department', $deptId);
            });
        }

        $totalEmployees = (clone $query)->count();
        $withPhoneCount = (clone $query)->whereNotNull('phone')->where('phone', '!=', '')->count();
        $withEmailCount = (clone $query)->whereNotNull('email')->where('email', '!=', '')->count();
        $previewEmployees = (clone $query)->with(['currentWorkProfile.location', 'currentWorkProfile.department'])->take(8)->get();

        return view('admin.setup.ess.users', compact(
            'business',
            'locations',
            'costCenters',
            'departments',
            'totalEmployees',
            'withPhoneCount',
            'withEmailCount',
            'previewEmployees'
        ));
    }

    public function send(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $action = $request->input('action', 'mobile'); // 'mobile' or 'web'

        $query = Employee::where('business_id', $businessId)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'active');
            });

        if ($request->filled('location_id') && $request->location_id !== 'all') {
            $locId = $request->location_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($locId) {
                $q->where('location_id', $locId);
            });
        }

        if ($request->filled('cost_center_id') && $request->cost_center_id !== 'all') {
            $ccId = $request->cost_center_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($ccId) {
                $q->where('cost_center_id', $ccId);
            });
        }

        if ($request->filled('department_id') && $request->department_id !== 'all') {
            $deptId = $request->department_id;
            $query->where(function ($q) use ($deptId) {
                $q->whereHas('currentWorkProfile', function ($sq) use ($deptId) {
                    $sq->where('department_id', $deptId);
                })->orWhere('department', $deptId);
            });
        }

        $employees = $query->with('loginAccess')->get();

        if ($employees->isEmpty()) {
            return redirect()->back()->with('error', 'No active employees found matching the selected filters.');
        }

        $businessCode = $business->business_code ?? 'Not Configured';
        $businessName = $business->business_name ?? $business->name ?? 'Our Company';
        $businessLogo = ($business && $business->logo) ? url('storage/' . $business->logo) : url('build/images/logo-dark.png');
        $appUrl = 'https://somya.acttconnect.com/';

        $sentCount = 0;
        $failedCount = 0;

        if ($action === 'mobile') {
            $apiUrl = env('WHATSAPP_API_URL');
            $apiKey = env('WHATSAPP_API_KEY');

            foreach ($employees as $employee) {
                $phone = trim($employee->phone ?? '');
                $email = trim($employee->email ?? '');

                if (!$phone && !$email) {
                    $failedCount++;
                    continue;
                }

                $access = $employee->loginAccess()->firstOrCreate(['employee_id' => $employee->id]);
                if (!$access->pin || !$access->pin_never_expires) {
                    $access->pin = rand(100000, 999999);
                    $access->save();
                    $employee->otp = $access->pin;
                    $employee->save();
                }

                $pin = $access->pin;
                $firstName = $employee->first_name;
                $employeeCode = $employee->employee_code ?? $employee->id;

                $message = "Hello {$firstName},\n\nPlease note your Workman login details:\n\nCompany Code: {$businessCode}\nEmployee Code: {$employeeCode}\nOTP/PIN: {$pin}\n\nLogin here:\n{$appUrl}\n\nHR Department\n{$businessName}";

                // Send WhatsApp if phone available
                if ($apiUrl && $apiKey && $phone) {
                    try {
                        Http::timeout(5)->get($apiUrl, [
                            'apikey' => $apiKey,
                            'mobile' => $phone,
                            'msg' => $message
                        ]);
                    } catch (\Exception $e) {
                        // ignore API failure
                    }
                }

                // Send Email if email available
                if ($email) {
                    try {
                        Mail::to($email)->send(new MobileLoginDetailsMail(
                            $firstName,
                            $businessCode,
                            $employeeCode,
                            $pin,
                            $businessName,
                            $businessLogo
                        ));
                    } catch (\Exception $e) {
                        // ignore mail failure
                    }
                }

                $sentCount++;
            }

            return redirect()->back()->with('success', "Mobile login details successfully dispatched to {$sentCount} employee(s).");
        }

        if ($action === 'web') {
            foreach ($employees as $employee) {
                $email = trim($employee->email ?? '');
                if (!$email) {
                    $failedCount++;
                    continue;
                }

                $password = Str::random(8);
                $hashedPassword = Hash::make($password);

                if ($employee->auth_id) {
                    $user = User::find($employee->auth_id);
                    if ($user) {
                        $user->password = $hashedPassword;
                        $user->save();
                    }
                } else {
                    $user = User::where('email', $email)->first();
                    if (!$user) {
                        $user = User::create([
                            'name' => trim($employee->first_name . ' ' . $employee->last_name),
                            'email' => $email,
                            'password' => $hashedPassword,
                            'avatar' => 'avatar-1.jpg',
                            'active_business_id' => $businessId
                        ]);
                    } else {
                        $user->password = $hashedPassword;
                        $user->save();
                    }
                    $employee->auth_id = $user->id;
                    $employee->save();
                }

                try {
                    Mail::to($email)->send(new WebLoginDetailsMail(
                        $email,
                        $password,
                        trim($employee->first_name . ' ' . $employee->last_name),
                        $businessName,
                        $businessLogo
                    ));
                } catch (\Exception $e) {
                    // ignore email exception
                }

                $sentCount++;
            }

            return redirect()->back()->with('success', "Web login credentials successfully dispatched to {$sentCount} employee(s) with email address.");
        }

        return redirect()->back()->with('error', 'Invalid action specified.');
    }
}
