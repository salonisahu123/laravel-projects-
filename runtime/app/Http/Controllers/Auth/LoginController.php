<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Check if user account is deactivated before completing login
     */
    protected function authenticated(\Illuminate\Http\Request $request, $user)
    {
        $employee = \App\Models\Employee::where('user_id', $user->id)
            ->orWhere('auth_id', $user->id)
            ->first();

        if ($employee && in_array(strtolower($employee->status), ['ex-employee', 'inactive', 'resigned', 'terminated'])) {
            \Illuminate\Support\Facades\Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Your employee account has been deactivated (' . ucfirst($employee->status) . '). You cannot log in.',
            ]);
        }
    }
}
