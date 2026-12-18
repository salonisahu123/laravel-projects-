<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DashboardSetting;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show login page
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle login
// public function login(Request $request)
// {
//     $request->validate([
//         'email' => 'required|email',
//         'password' => 'required|min:4',
//     ]);

//     $credentials = $request->only('email', 'password');

//     if (Auth::attempt($credentials, $request->remember)) {

//         $request->session()->regenerate();

//         $user = Auth::user();

//         // ROLE-BASED REDIRECT
//         if ($user->user_type === 'admin') {
//             return redirect('admin-dashboard');
//         }

//         if ($user->user_type === 'coach') {
//             return redirect('/admin/coach/profile');
//         }

//         if ($user->user_type === 'student') {
//             return redirect('/admin/student/profile');
//         }

//         // DEFAULT fallback
//         return redirect('admin-dashboard');
//     }

//     return back()->with('error', 'Invalid email or password.');
// }

public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:4',
    ]);

    $credentials = $request->only('email', 'password');

    try {
        $attempted = Auth::attempt($credentials, $request->remember);
    } catch (\RuntimeException $e) {
        return back()->with('error', 'Invalid email or password.');
    }

    if ($attempted) {

        $request->session()->regenerate();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | COACH LOGIN CHECK
        |--------------------------------------------------------------------------
        */
        if ($user->user_type === 'coach') {

            $coach = \App\Models\Coach::where('user_id', $user->id)->first();

            // Allow only active coaches
            if (!$coach || $coach->is_active != 1) {

                Auth::logout();

                return back()->with(
                    'error',
                    'Your coach account is inactive. Contact admin.'
                );
            }

            return redirect('/admin-dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | STUDENT LOGIN CHECK
        |--------------------------------------------------------------------------
        */
        if ($user->user_type === 'student') {

            $student = \App\Models\Student::where('user_id', $user->id)->first();

            // Allow only active students
            if (!$student || $student->status == 'inactive' ) {

                Auth::logout();

                return back()->with(
                    'error',
                    'Your student account is inactive. Contact admin.'
                );
            }

            return redirect('/admin/student/profile');
        }

        /*
        |--------------------------------------------------------------------------
        | STAFF LOGIN CHECK
        |--------------------------------------------------------------------------
        */
        if ($user->user_type === 'staff') {

            $staff = \App\Models\StaffDetail::where('user_id', $user->id)->first();

            // Allow only active staff
            if (!$staff || $staff->status == 'inactive' || $staff->status == 0) {

                Auth::logout();

                return back()->with(
                    'error',
                    'Your staff account is inactive. Contact admin.'
                );
            }

            return redirect('admin-dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | ADMIN LOGIN
        |--------------------------------------------------------------------------
        */
        if ($user->user_type === 'admin') {
            return redirect('admin-dashboard');
        }

        return redirect('admin-dashboard');
    }

    return back()->with('error', 'Invalid email or password.');
}
// public function login(Request $request)
// {
//     $request->validate([
//         'email' => 'required|email',
//         'password' => 'required|min:4',
//     ]);

//     $credentials = $request->only('email', 'password');

//     if (Auth::attempt($credentials, $request->remember)) {

//         $request->session()->regenerate();

//         $user = Auth::user();

//         // ✅ CHECK IF COACH IS ACTIVE
//         if ($user->user_type === 'coach') {

//             $coach = \App\Models\Coach::where('user_id', $user->id)->first();

//             if ($coach && $coach->is_active == 0) {
//                 Auth::logout(); // ❌ logout immediately

//                 return back()->with('error', 'Your account is inactive. Contact admin.');
//             }

//             return redirect('/admin/coach/profile');
//         }

//         // ADMIN
//         if ($user->user_type === 'admin') {
//             return redirect('admin-dashboard');
//         }

//         // STUDENT
//         if ($user->user_type === 'student') {
//             return redirect('/admin/student/profile');
//         }

//         return redirect('admin-dashboard');
//     }

//     return back()->with('error', 'Invalid email or password.');
// }
    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out.');
    }
    
    public function showChangePasswordForm(){
        
           return view('admin.changePassword');
    }
    
    public function updatePassword(Request $request)
{
    $request->validate([
        'new_password' => 'required|min:8|confirmed',
    ]);

    $user = auth()->user(); // Get logged-in user

    $user->password = Hash::make($request->new_password);
    $user->save();

    return redirect()->back()->with('success', 'Password updated successfully ✅');
}

public function updateCoordinators(Request $request)
{
    $request->validate([
        'coach_coordinator_name' => 'nullable|string|max:255',
        'coach_coordinator_phone' => 'nullable|string|max:20',
        'student_coordinator_name' => 'nullable|string|max:255',
        'student_coordinator_phone' => 'nullable|string|max:20',
    ]);

    // Assuming single settings row (ID = 1)
    $settings = DashboardSetting::firstOrCreate(['id' => 1]);

    $settings->update([
        'coach_coordinator_name'  => $request->coach_coordinator_name,
        'coach_coordinator_phone' => $request->coach_coordinator_phone,
        'student_coordinator_name'  => $request->student_coordinator_name,
        'student_coordinator_phone' => $request->student_coordinator_phone,
    ]);

    return back()->with('success', 'Coordinator details updated successfully!');
}


}
