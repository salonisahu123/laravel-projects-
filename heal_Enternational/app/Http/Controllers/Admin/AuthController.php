<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\AuditLog;

class AuthController extends Controller
{
    public function login()
    {
        return view('admin.auth.login');
    }

public function loginCheck(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ], [
        'email.required' => 'Email field is required.',
        'email.email' => 'Enter valid email address.',
        'password.required' => 'Password field is required.',
        'password.min' => 'Password must be at least 6 characters.',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {

        return back()->withErrors([
            'email' => 'Email does not exist'
        ])->withInput();
    }

    if ($user->failed_login_count >= 5) {

        $user->update([
            'is_active' => false
        ]);

        return back()->withErrors([
            'email' => 'Your account has been blocked after 5 failed attempts.'
        ])->withInput();
    }

    $role = Role::find($user->role_id);

if (!in_array($role->slug, ['super-admin', 'admin-staff', 'consultant-staff'])) {

        $user->increment('failed_login_count');

        return back()->withErrors([
            'email' => 'You are not authorized to login here.'
        ])->withInput();
    }

    if (!$user->is_active) {

        return back()->withErrors([
            'email' => 'Your account is inactive.'
        ])->withInput();
    }

    if (!Hash::check($request->password, $user->password_hash)) {

        $user->increment('failed_login_count');

        if ($user->fresh()->failed_login_count >= 5) {

            $user->update([
                'is_active' => false
            ]);

            return back()->withErrors([
                'password' => 'Account blocked after 5 failed login attempts.'
            ])->withInput();
        }

        return back()->withErrors([
            'password' => 'Password is incorrect'
        ])->withInput();
    }

 // STATIC OTP
$otp = '111111';

$user->update([
    'otp' => $otp,
    'otp_expires_at' => now()->addMinutes(5),
]);

session()->put('otp_user_id', $user->id);
session()->save();

return redirect()->route('admin.verify.otp')
    ->with('success', 'OTP sent successfully');
}

public function verifyOtp()
{
    // dd(session()->all());
    if (!session()->has('otp_user_id')) {

        return redirect()->route('login')
            ->withErrors([
                'otp' => 'Session expired. Please login again.'
            ]);
    }

    return view('admin.auth.verify-otp');
}

public function verifyOtpCheck(Request $request)
{
    // dd(session()->all());
    $request->validate([
        'otp' => 'required'
    ], [
        'otp.required' => 'OTP field is required.'
    ]);

    // CHECK SESSION
    if (!session()->has('otp_user_id')) {

        return redirect()->route('login')
            ->withErrors([
                'otp' => 'Session expired. Please login again.'
            ]);
    }

    $user = User::find(session('otp_user_id'));

    // CHECK USER
    if (!$user) {

        return redirect()->route('login')
            ->withErrors([
                'otp' => 'User not found.'
            ]);
    }

    // CHECK OTP EXPIRY
    if (empty($user->otp_expires_at)) {

        return redirect()->route('login')
            ->withErrors([
                'otp' => 'Session expired. Please login again.'
            ]);
    }

    // OTP EXPIRED
    if (now()->gt($user->otp_expires_at)) {

        return redirect()->route('login')
            ->withErrors([
                'otp' => 'OTP expired. Please login again.'
            ]);
    }

    // WRONG OTP
    if ($user->otp != $request->otp) {

        return back()->withErrors([
            'otp' => 'Invalid OTP'
        ]);
    }

    // LOGIN SUCCESS
    Auth::login($user);

    $user->update([
        'otp' => null,
        'otp_expires_at' => null,
        'failed_login_count' => 0,
        'last_login_at' => now(),
    ]);
    
    AuditLog::create([
    'user_id'     => $user->id,
    'project_id'  => null,
    'action'      => 'login_success',
    'entity_type' => 'user',
    'entity_id'   => $user->id,

    'old_value' => null,

    'new_value' => [
        'email' => $user->email,
        'last_login_at' => $user->last_login_at,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    session()->forget('otp_user_id');

    return redirect()->route('admin.dashboard')
        ->with('success', 'Login Successfully');
}

    public function forgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    public function forgotPasswordCheck(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
    ], [
        'email.required' => 'Email field is required.',
        'email.email' => 'Enter valid email.',
        'email.exists' => 'Email not found.',
    ]);

    $user = User::where('email', $request->email)->first();

    $role = Role::find($user->role_id);

    // Client cannot use admin forgot-password screen
    if (!$role || !in_array($role->slug, [
        'super-admin',
        'admin-staff',
        'consultant-staff'
    ])) {
        return back()
            ->withInput()
            ->withErrors([
                'email' => 'Client users cannot reset their password from the admin panel.'
            ]);
    }

    if (!$user->is_active) {
        return back()->withErrors([
            'email' => 'Your account is inactive.'
        ]);
    }

    $staticOtp = '1234';

    $user->update([
        'otp_hash' => Hash::make($staticOtp),
        'otp_expires_at' => now()->addMinutes(5),
    ]);

    session()->put('forgot_password_user_id', $user->id);

    return redirect()
        ->route('admin.forgot.password.verify.otp')
        ->with('success', 'OTP sent successfully.');
}

public function forgotPasswordVerifyOtp()
{
    if (!session()->has('forgot_password_user_id')) {
        return redirect()
            ->route('admin.forgot.password')
            ->withErrors([
                'email' => 'Session expired. Please try again.'
            ]);
    }

    return view('admin.auth.forgot-password-verify-otp');
}

public function forgotPasswordVerifyOtpCheck(Request $request)
{
    $request->validate([
        'otp' => 'required|digits:4',
    ], [
        'otp.required' => 'OTP is required.',
        'otp.digits' => 'OTP must be 4 digits.',
    ]);

    if (!session()->has('forgot_password_user_id')) {
        return redirect()
            ->route('admin.forgot.password')
            ->withErrors([
                'email' => 'Session expired. Please try again.'
            ]);
    }

    $user = User::find(session('forgot_password_user_id'));

    if (!$user || !$user->otp_hash || !$user->otp_expires_at) {
        return redirect()
            ->route('admin.forgot.password')
            ->withErrors([
                'email' => 'Please request OTP again.'
            ]);
    }

    if (now()->gt($user->otp_expires_at)) {
        return redirect()
            ->route('admin.forgot.password')
            ->withErrors([
                'otp' => 'OTP expired. Please request a new OTP.'
            ]);
    }

    if (!Hash::check($request->otp, $user->otp_hash)) {
        return back()->withErrors([
            'otp' => 'Invalid OTP.'
        ]);
    }

    session()->put('forgot_password_otp_verified', true);

    return redirect()->route('admin.reset.password');
}

public function resetPassword()
{
    if (
        !session()->has('forgot_password_user_id') ||
        !session('forgot_password_otp_verified')
    ) {
        return redirect()
            ->route('admin.forgot.password')
            ->withErrors([
                'email' => 'Please verify OTP first.'
            ]);
    }

    return view('admin.auth.reset-password');
}

public function resetPasswordCheck(Request $request)
{
    $request->validate([
        'password' => 'required|min:6|confirmed',
    ], [
        'password.required' => 'Password is required.',
        'password.min' => 'Password must be at least 6 characters.',
        'password.confirmed' => 'Password confirmation does not match.',
    ]);

    if (
        !session()->has('forgot_password_user_id') ||
        !session('forgot_password_otp_verified')
    ) {
        return redirect()
            ->route('admin.forgot.password')
            ->withErrors([
                'email' => 'Session expired. Please start again.'
            ]);
    }

    $user = User::find(session('forgot_password_user_id'));

    if (!$user) {
        return redirect()
            ->route('admin.forgot.password')
            ->withErrors([
                'email' => 'User not found.'
            ]);
    }

    $oldValue = [
        'email' => $user->email,
        'is_active' => $user->is_active,
    ];

    $user->update([
        'password_hash' => Hash::make($request->password),
        'otp' => null,
        'otp_hash' => null,
        'otp_expires_at' => null,
        'failed_login_count' => 0,
        'is_active' => true,
    ]);

    AuditLog::create([
        'user_id' => $user->id,
        'project_id' => null,
        'action' => 'password_reset',
        'entity_type' => 'user',
        'entity_id' => $user->id,
        'old_value' => $oldValue,
        'new_value' => [
            'email' => $user->email,
            'is_active' => $user->is_active,
        ],
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    session()->forget([
        'forgot_password_user_id',
        'forgot_password_otp_verified',
    ]);

    return redirect()
        ->route('login')
        ->with('success', 'Password reset successfully. Please login.');
}

    public function profile()
    {
        $user = Auth::user();

        return view('admin.auth.profile', compact('user'));
    }

   public function profileUpdate(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'mobile' => 'nullable',
        'password' => 'nullable|min:6',
    ], [
        'name.required' => 'Name field is required.',
        'email.required' => 'Email field is required.',
        'email.email' => 'Enter valid email address.',
        'password.min' => 'Password must be at least 6 characters.',
    ]);

    $user = Auth::user();
    $oldValue = [
    'name' => $user->name,
    'email' => $user->email,
    'mobile' => $user->mobile,
    ];

    $hasChange = false;

    if ($user->name != $request->name) {

        $user->name = $request->name;
        $hasChange = true;
    }

    if ($user->email != $request->email) {

        $user->email = $request->email;
        $hasChange = true;
    }

    if ($user->mobile != $request->mobile) {

        $user->mobile = $request->mobile;
        $hasChange = true;
    }

    if ($request->filled('password')) {

        $user->password_hash = Hash::make($request->password);

        $hasChange = true;
    }

    if (!$hasChange) {

        return back()->with('info', 'No changes found');
    }

    $user->save();
    
    AuditLog::create([
    'user_id'     => $user->id,
    'project_id'  => null,
    'action'      => 'profile_updated',
    'entity_type' => 'user',
    'entity_id'   => $user->id,

    'old_value' => $oldValue,

    'new_value' => [
        'name' => $user->name,
        'email' => $user->email,
        'mobile' => $user->mobile,
    ],

    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);

    return back()->with('success', 'Profile updated successfully');
}

    public function logout()
    {
        $user = Auth::user();

        AuditLog::create([
            'user_id'     => $user->id,
            'project_id'  => null,
            'action'      => 'logout',
            'entity_type' => 'user',
            'entity_id'   => $user->id,
        
            'old_value' => null,
        
            'new_value' => [
                'email' => $user->email,
            ],
        
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        Auth::logout();

        return redirect()->route('login')
            ->with('success', 'Logout Successfully');
    }
}