<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // your Blade file
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if(Auth::attempt($credentials)) {
            $request->session()->regenerate();
                 // ✅ Convert company name to lowercase + remove spaces
        $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));

        return redirect()->route('dashboard.index', ['company' => $company]);// or your home route
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    
    protected function authenticated(Request $request, $user)
{
    // Assuming each user belongs to a blood bank
    $bloodBank = $user->blood_bank_name; // get blood bank name from user
dd($bloodBank);
    return redirect("/{$bloodBank}/dashboard");
}
}
