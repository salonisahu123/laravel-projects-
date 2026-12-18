<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleSession
{
    /**
     * Handle an incoming request.
     * Enforces single active device/system login per account.
     * If an account is logged into from another device, previous sessions are terminated.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && $request->hasSession()) {
            $user = Auth::user();
            $currentSessionId = $request->session()->getId();

            // Fetch the authoritative latest session_id directly from the database
            $storedSessionId = DB::table('users')->where('id', $user->id)->value('session_id');

            // If another device/browser logged in, storedSessionId will be different from this browser's session
            if (!empty($storedSessionId) && $storedSessionId !== $currentSessionId) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success'                    => false,
                        'authenticated'              => false,
                        'logged_out_by_other_device' => true,
                        'message'                    => 'Aapka account kisi doosre system/device par login ho gaya hai. Is session ko terminate kar diya gaya hai.',
                    ], 401);
                }

                return redirect()->route('login')
                    ->with('warning', 'Aapka account kisi doosre system ya browser par login ho gaya hai. Suraksha ke liye is system se logout kar diya gaya hai.');
            }

            // If user has no session_id stored yet, bind current session to user
            if (empty($storedSessionId) && $currentSessionId) {
                try {
                    DB::table('sessions')
                        ->where('user_id', $user->id)
                        ->where('id', '!=', $currentSessionId)
                        ->delete();
                } catch (\Throwable $e) {}

                DB::table('users')->where('id', $user->id)->update([
                    'session_id' => $currentSessionId,
                ]);
            }
        }

        return $next($request);
    }
}
