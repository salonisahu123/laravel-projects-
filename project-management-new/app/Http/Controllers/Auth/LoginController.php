<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserFcmToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Show login page (if already logged in via persistent session/remember cookie, redirect straight to dashboard!)
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Always persist login via long-lived session / remember cookie until the user explicitly logs out
        $keepLoggedIn = true;

        try {
            if (Auth::attempt($request->only('email', 'password'), $keepLoggedIn)) {
                return $this->handleSuccessfulLogin($request);
            }
        } catch (\Throwable $e) {
            // Handle legacy or non-bcrypt passwords gracefully
            $user = User::where('email', $request->email)->first();
            if ($user && ($user->password === $request->password || $user->password === md5($request->password))) {
                $user->password = Hash::make($request->password);
                $user->save();

                Auth::login($user, $keepLoggedIn);
                return $this->handleSuccessfulLogin($request);
            }

            return back()->withErrors([
                'email' => 'Invalid email or password',
            ])->withInput();
        }

        return back()->withErrors([
            'email' => 'Invalid email or password',
        ])->withInput();
    }

    /**
     * Handle single-device enforcement upon successful login.
     * Invalidates all other active sessions for this user across all other devices.
     */
    protected function handleSuccessfulLogin(Request $request)
    {
        $user = Auth::user();

        // Regenerate session ID for security
        $request->session()->regenerate();
        $newSessionId = $request->session()->getId();

        // 🛑 SINGLE ACTIVE DEVICE ENFORCEMENT:
        // 1. Purge all OTHER sessions for this user from sessions table in DB
        try {
            DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '!=', $newSessionId)
                ->delete();
        } catch (\Throwable $e) {}

        // 2. Set this session ID as the ONLY authorized active session for this user
        User::where('id', $user->id)->update([
            'session_id' => $newSessionId,
        ]);

        // Prevent post-login redirect to background polling/JSON endpoints
        $intended = (string) $request->session()->get('url.intended', '');
        if ($intended !== '') {
            $blockedFragments = [
                '/notifications/',
                '/session/keep-alive',
                '/unread-count',
                '/project-chats/',
                '/api/',
            ];
            foreach ($blockedFragments as $fragment) {
                if (str_contains($intended, $fragment)) {
                    $request->session()->forget('url.intended');
                    break;
                }
            }
        }

        return redirect()->intended(route('dashboard'))->with('success', 'Login successful!');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        // Unregister this browser's FCM token so a logged-out device stops receiving push alerts
        $fcmToken = trim((string)$request->input('fcm_token', ''));
        if ($fcmToken !== '') {
            try {
                UserFcmToken::where('token', $fcmToken)->delete();
            } catch (\Throwable $e) {}
        }

        if ($user) {
            try {
                User::where('id', $user->id)->update(['session_id' => null]);
                DB::table('sessions')->where('id', $request->session()->getId())->delete();
            } catch (\Throwable $e) {}
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Logout successful!');
    }
}
