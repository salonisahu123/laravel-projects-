<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Mail\WebLoginDetailsMail;

class LoginController extends Controller
{
    public function index(Request $request)
    {
        $employee = Employee::with('loginAccess', 'business')->findOrFail($request->id);
        
        $sessions = collect();
        if ($employee->auth_id) {
            $sessions = \DB::table('personal_access_tokens')
                           ->where('tokenable_type', 'App\Models\User')
                           ->where('tokenable_id', $employee->auth_id)
                           ->orderBy('last_used_at', 'desc')
                           ->get();
        }

        return view('admin.employee.profile.login-access', compact('employee', 'sessions'));
    }

    public function update(Request $request)
    {
        $employee = Employee::findOrFail($request->id);

        $data = [
            'pin_never_expires' => $request->has('pin_never_expires') ? true : false,
            'multi_device' => $request->has('multi_device') ? true : false,
            'web_login' => $request->has('web_login') ? true : false,
            'make_wall_admin' => $request->has('make_wall_admin') ? true : false,
            'allow_wall_posting' => $request->has('allow_wall_posting') ? true : false,
            'allow_wall_comments' => $request->has('allow_wall_comments') ? true : false,
        ];

        $employee->loginAccess()->updateOrCreate(
            ['employee_id' => $employee->id],
            $data
        );

        return redirect()->back()->with('success', 'Login Access settings updated successfully');
    }

    public function sendMobileLogin(Request $request)
    {
        $employee = Employee::with('loginAccess', 'business')->findOrFail($request->id);
        
        if (!$employee->phone) {
            return redirect()->back()->with('error', 'Mobile number not available for this employee.');
        }

        $access = $employee->loginAccess()->firstOrCreate(['employee_id' => $employee->id]);
        
        if (!$access->pin || !$access->pin_never_expires) {
            $access->pin = rand(100000, 999999);
            $access->save();
            $employee->otp = $access->pin;
            $employee->save();
        }

        $businessCode = $employee->business->business_code ?? 'Not Configured';
        $businessName = $employee->business->business_name ?? 'Our Company';
        $businessLogo = $employee->business->logo ? url('storage/' . $employee->business->logo) : url('build/images/logo-dark.png');
        $firstName = $employee->first_name;
        $employeeCode = $employee->employee_code;
        $pin = $access->pin;
        $appUrl = 'https://somya.acttconnect.com/';

        $message = "Hello {$firstName},\n\nPlease note your Workman login details:\n\nCompany Code: {$businessCode}\nEmployee Code: {$employeeCode}\nOTP/PIN: {$pin}\n\nLogin here:\n{$appUrl}\n\nHR Department\n{$businessName}";
        if ($employee->business && $employee->business->logo) {
            $message .= "\n\nLogo: {$businessLogo}";
        }

        $apiUrl = env('WHATSAPP_API_URL');
        $apiKey = env('WHATSAPP_API_KEY');

        $waSuccess = false;
        $waError = null;

        if ($apiUrl && $apiKey) {
            try {
                $response = Http::get($apiUrl, [
                    'apikey' => $apiKey,
                    'mobile' => $employee->phone,
                    'msg' => $message
                ]);
                
                $data = $response->json();
                if ($response->successful() && (!isset($data['status']) || strtoupper($data['status']) !== 'ERROR')) {
                    $waSuccess = true;
                } else {
                    $waError = $data['errormsg'] ?? 'Failed to send WhatsApp message.';
                }
            } catch (\Exception $e) {
                $waError = 'Error sending WhatsApp message: ' . $e->getMessage();
            }
        }
        
        // Also send via Email if employee has an email address
        $emailError = null;
        if ($employee->email) {
            try {
                Mail::to($employee->email)->send(new \App\Mail\MobileLoginDetailsMail(
                    $firstName,
                    $businessCode,
                    $employeeCode,
                    $pin,
                    $businessName,
                    $businessLogo
                ));
            } catch (\Exception $e) {
                $emailError = $e->getMessage();
            }
        }

        $finalMessage = 'Mobile login details processed. ';
        if ($waSuccess) $finalMessage .= 'WhatsApp sent. ';
        if ($waError) $finalMessage .= "WhatsApp failed: {$waError}. ";
        if ($employee->email && !$emailError) $finalMessage .= 'Email sent. ';
        if ($emailError) $finalMessage .= "Email failed: {$emailError}.";

        if ($waError || $emailError) {
            return redirect()->back()->with('error', $finalMessage);
        }

        return redirect()->back()->with('success', $finalMessage);
    }

    public function resetMobilePin(Request $request)
    {
        $request->validate([
            'pin' => 'required|digits:6',
        ]);

        $employee = Employee::with('business')->findOrFail($request->id);
        $access = $employee->loginAccess()->firstOrCreate(['employee_id' => $employee->id]);
        
        $access->pin = $request->pin;
        $access->save();
        $employee->otp = $access->pin;
        $employee->save();

        $businessCode = $employee->business->business_code ?? 'Not Configured';
        $businessName = $employee->business->name ?? 'Not Configured';
        $businessLogo = $employee->business->logo ? url('storage/' . $employee->business->logo) : url('build/images/logo-dark.png');
        $firstName = $employee->first_name;
        $employeeCode = $employee->employee_code;
        $pin = $access->pin;
        $appUrl = 'https://somya.acttconnect.com/';

        $message = "Hello {$firstName},\n\nPlease note your Workman login details:\n\nCompany Code: {$businessCode}\nEmployee Code: {$employeeCode}\nOTP/PIN: {$pin}\n\nLogin here:\n{$appUrl}\n\nHR Department\n{$businessName}";

        $apiUrl = env('WHATSAPP_API_URL');
        $apiKey = env('WHATSAPP_API_KEY');

        $waSuccess = false;
        $waError = null;

        if ($apiUrl && $apiKey && $employee->phone) {
            try {
                $response = Http::get($apiUrl, [
                    'apikey' => $apiKey,
                    'mobile' => $employee->phone,
                    'msg' => $message
                ]);
                
                $data = $response->json();
                if ($response->successful() && (!isset($data['status']) || strtoupper($data['status']) !== 'ERROR')) {
                    $waSuccess = true;
                } else {
                    $waError = $data['errormsg'] ?? 'Failed to send WhatsApp message.';
                }
            } catch (\Exception $e) {
                $waError = 'Error sending WhatsApp message: ' . $e->getMessage();
            }
        }
        
        $emailError = null;
        if ($employee->email) {
            try {
                Mail::to($employee->email)->send(new \App\Mail\MobileLoginDetailsMail(
                    $firstName,
                    $businessCode,
                    $employeeCode,
                    $pin,
                    $businessName,
                    $businessLogo
                ));
            } catch (\Exception $e) {
                $emailError = $e->getMessage();
            }
        }

        $finalMessage = 'Mobile PIN reset successfully. ';
        if ($waSuccess) $finalMessage .= 'WhatsApp sent. ';
        if ($waError) $finalMessage .= "WhatsApp failed: {$waError}. ";
        if ($employee->email && !$emailError) $finalMessage .= 'Email sent. ';
        if ($emailError) $finalMessage .= "Email failed: {$emailError}.";

        return redirect()->back()->with('success', $finalMessage);
    }

    public function sendWebLogin(Request $request)
    {
        $employee = Employee::findOrFail($request->id);

        if (!$employee->email) {
            return redirect()->back()->with('error', 'Official email ID not available for this employee.');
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
            $user = User::where('email', $employee->email)->first();
            if (!$user) {
                $user = User::create([
                    'name' => $employee->first_name . ' ' . $employee->last_name,
                    'email' => $employee->email,
                    'password' => $hashedPassword,
                    'avatar' => 'avatar-1.jpg',
                    'active_business_id' => $employee->business_id
                ]);
            } else {
                $user->password = $hashedPassword;
                $user->save();
            }
            $employee->auth_id = $user->id;
            $employee->save();
        }
        
        $access = $employee->loginAccess()->firstOrCreate(['employee_id' => $employee->id]);
        $access->web_login = true;
        $access->save();

        $emailError = null;
        $businessName = $employee->business->business_name ?? 'Our Company';
        $businessLogo = $employee->business->logo ? url('storage/' . $employee->business->logo) : url('build/images/logo-dark.png');
        
        try {
            Mail::to($employee->email)->send(new WebLoginDetailsMail($employee->email, $password, $employee->first_name, $businessName, $businessLogo));
        } catch (\Exception $e) {
            $emailError = $e->getMessage();
        }

        $waSuccess = false;
        $waError = null;
        $apiUrl = env('WHATSAPP_API_URL');
        $apiKey = env('WHATSAPP_API_KEY');
        $link = 'https://somya.acttconnect.com/';
        $message = "Hello {$employee->first_name},\n\nYour Web Portal login details are:\n\nEmail ID: {$employee->email}\nPassword: {$password}\n\nLogin here:\n{$link}\n\nRegards,\n{$businessName}";
        if ($employee->business && $employee->business->logo) {
            $message .= "\n\nLogo: {$businessLogo}";
        }

        if ($apiUrl && $apiKey && $employee->phone) {
            try {
                $response = Http::get($apiUrl, [
                    'apikey' => $apiKey,
                    'mobile' => $employee->phone,
                    'msg' => $message
                ]);
                $data = $response->json();
                if ($response->successful() && (!isset($data['status']) || strtoupper($data['status']) !== 'ERROR')) {
                    $waSuccess = true;
                } else {
                    $waError = $data['errormsg'] ?? 'Failed to send WhatsApp message.';
                }
            } catch (\Exception $e) {
                $waError = 'Error sending WhatsApp message: ' . $e->getMessage();
            }
        }

        $finalMessage = 'Web login details processed. ';
        if ($waSuccess) $finalMessage .= 'WhatsApp sent. ';
        if ($waError) $finalMessage .= "WhatsApp failed: {$waError}. ";
        if ($employee->email && !$emailError) $finalMessage .= 'Email sent. ';
        if ($emailError) $finalMessage .= "Email failed: {$emailError}.";

        if ($waError || $emailError) {
            return redirect()->back()->with('error', $finalMessage);
        }
        return redirect()->back()->with('success', $finalMessage);
    }

    public function resetWebPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6',
        ]);

        $employee = Employee::findOrFail($request->id);

        if (!$employee->auth_id) {
            return redirect()->back()->with('error', 'Employee does not have web portal access enabled yet.');
        }

        $user = User::find($employee->auth_id);
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
            
            $emailError = null;
            $businessName = $employee->business->name ?? 'Our Company';
            $businessLogo = $employee->business->logo ? url('storage/' . $employee->business->logo) : url('build/images/logo-dark.png');
            if ($employee->email) {
                try {
                    Mail::to($employee->email)->send(new WebLoginDetailsMail($employee->email, $request->password, $employee->first_name, $businessName, $businessLogo));
                } catch (\Exception $e) {
                    $emailError = $e->getMessage();
                }
            }
            
            $waSuccess = false;
            $waError = null;
            $apiUrl = env('WHATSAPP_API_URL');
            $apiKey = env('WHATSAPP_API_KEY');
            
            $link = 'https://somya.acttconnect.com/';
            $message = "Hello {$employee->first_name},\n\nYour Web Portal password has been reset.\n\nEmail ID: {$employee->email}\nPassword: {$request->password}\n\nLogin here:\n{$link}";
            
            if ($apiUrl && $apiKey && $employee->phone) {
                try {
                    $response = Http::get($apiUrl, [
                        'apikey' => $apiKey,
                        'mobile' => $employee->phone,
                        'msg' => $message
                    ]);
                    
                    $data = $response->json();
                    if ($response->successful() && (!isset($data['status']) || strtoupper($data['status']) !== 'ERROR')) {
                        $waSuccess = true;
                    } else {
                        $waError = $data['errormsg'] ?? 'Failed to send WhatsApp message.';
                    }
                } catch (\Exception $e) {
                    $waError = 'Error sending WhatsApp message: ' . $e->getMessage();
                }
            }

            $finalMessage = 'Web password reset successfully. ';
            if ($waSuccess) $finalMessage .= 'WhatsApp sent. ';
            if ($waError) $finalMessage .= "WhatsApp failed: {$waError}. ";
            if ($employee->email && !$emailError) $finalMessage .= 'Email sent. ';
            if ($emailError) $finalMessage .= "Email failed: {$emailError}.";

            return redirect()->back()->with('success', $finalMessage);
        }

        return redirect()->back()->with('error', 'User record not found.');
    }

    public function shareLinks(Request $request)
    {
        $employee = Employee::findOrFail($request->id);
        $type = $request->input('type'); // 'mobile' or 'web'
        $method = $request->input('method'); // 'whatsapp' or 'email'
        
        $link = 'https://somya.acttconnect.com/';
        
        $message = "You can access the SOMYA HRMS $type portal using this link: " . $link;

        if ($method === 'whatsapp') {
            if (!$employee->phone) {
                return redirect()->back()->with('error', 'Mobile number not available.');
            }
            $apiUrl = env('WHATSAPP_API_URL');
            $apiKey = env('WHATSAPP_API_KEY');

            if ($apiUrl && $apiKey) {
                try {
                    $response = Http::get($apiUrl, [
                        'apikey' => $apiKey,
                        'mobile' => $employee->phone,
                        'msg' => $message
                    ]);
                    
                    $data = $response->json();
                    if ($response->successful() && (!isset($data['status']) || strtoupper($data['status']) !== 'ERROR')) {
                        return redirect()->back()->with('success', ucfirst($type) . ' app link shared via WhatsApp.');
                    } else {
                        $waError = $data['errormsg'] ?? 'Failed to send WhatsApp message.';
                        return redirect()->back()->with('error', $waError);
                    }
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', 'Error sharing link via WhatsApp: ' . $e->getMessage());
                }
            }
            return redirect()->back()->with('error', 'WhatsApp API not configured.');
        } elseif ($method === 'email') {
            if (!$employee->email) {
                return redirect()->back()->with('error', 'Email ID not available.');
            }
            try {
                Mail::raw($message, function ($mail) use ($employee) {
                    $mail->to($employee->email)
                         ->subject('SOMYA HRMS App Link');
                });
                return redirect()->back()->with('success', ucfirst($type) . ' app link shared via Email.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to send email.');
            }
        }
        
        return redirect()->back()->with('error', 'Invalid sharing method.');
    }

    public function logoutSession(Request $request, $id, $token_id)
    {
        $employee = Employee::findOrFail($id);

        if ($employee->auth_id) {
            \DB::table('personal_access_tokens')
                ->where('tokenable_id', $employee->auth_id)
                ->where('id', $token_id)
                ->delete();
                
            return redirect()->back()->with('success', 'Login session logged out successfully.');
        }

        return redirect()->back()->with('error', 'Unable to logout session.');
    }
}
