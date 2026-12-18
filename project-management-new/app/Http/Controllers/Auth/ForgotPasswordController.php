<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    public function show()
    {
        return view('auth.forgot-password');
    }

   public function update(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'new_password' => 'required|min:6|confirmed',
    ]);

    // user email se find karo
    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->withErrors([
            'email' => 'User not found'
        ]);
    }

    // password update
    $user->password = Hash::make($request->new_password);
    $user->save();

    return redirect()->route('login')->with('success', 'Password reset successfully!');
}
}
