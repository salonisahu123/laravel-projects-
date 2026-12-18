<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\ShopTrafficLog;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Mail\ResetPasswordOTP;
use App\Mail\ResetPasswordLink;
use App\Models\UserWalletTransaction;
use App\Models\UserWallet;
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

    protected function attemptLogin(Request $request)
    {
        $login = trim($request->input('email'));
        $password = $request->input('password');

        $user = User::where(function ($query) use ($login) {
            $query->where('email', $login)
                  ->orWhere('mobile_number', $login)
                  ->orWhere('name', $login);
            if (strtolower($login) === 'admin') {
                $query->orWhere('email', 'admin@acttconnect.com');
            }
        })->first();

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user, $request->filled('remember'));
            return true;
        }

        return false;
    }

    protected function authenticated($request, $user)
    {
        // Check if the user is not an admin or staff
        if (!in_array($user->is_admin, ['admin', 'staff','shopowner']) ||  $user->status != 1) {
            // Log the user out
            Auth::logout();

            // Redirect back with an error message
            return redirect()->route('login')->with('error', 'You are not authorized to access this area.');
        }

        // If the user is an admin or staff, continue with the default redirection
        return redirect()->intended($this->redirectTo);
    }
    
// public function loginNew(Request $request)
// {
 

//     // Check if the user exists and is active
//     $user = User::where('email', $request->email)
//     ->orWhere('mobile_number', $request->email)->first();

//     if (!$user || !Hash::check($request->password, $user->password)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Invalid email or password.'
//         ], 401);
//     }

//     // Check if the user is authorized and active
//     if ($user->is_admin !== 'user' || $user->status != 1) {
//         return response()->json([
//             'success' => false,
//             'message' => 'You are not authorized to access this area.'
//         ], 403);
//     }

//      // ✅ Update Firebase token if it is null or changed
//     if (!$user->firebase_token || $user->firebase_token !== $request->firebase_token) {
//         $user->firebase_token = $request->firebase_token;
//         $user->save();
//     }
//     // Optionally generate an API token (if needed)
//     // $token = $user->createToken('API Token')->plainTextToken;

//     return response()->json([
//         'success' => true,
//         'message' => 'Login successful.',
//         'user' => $user,
//         // 'token' => $token // Uncomment if token generation is implemented
//     ]);
// }

public function loginNew(Request $request)
{
    $user = User::where('email', $request->email)
        ->orWhere('mobile_number', $request->email)
        ->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid email or password.'
        ], 401);
    }

    if ($user->is_admin !== 'user' || $user->status != 1) {
        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to access this area.'
        ], 403);
    }

    // Update Firebase Token
    if ($request->firebase_token && $user->firebase_token !== $request->firebase_token) {
        $user->firebase_token = $request->firebase_token;
        $user->save();
    }

    // ------------------- ANALYTICS LOG -------------------
    ShopTrafficLog::create([
        'shop_id'     => $user->shop_id,
        'user_id'     => $user->id,
        'ip_address'  => $request->ip(),
        'device'      => $request->header('User-Agent'),
        'login_date'  => now()->toDateString(),
    ]);
    // -----------------------------------------------------

    return response()->json([
        'success' => true,
        'message' => 'Login successful',
        'user' => $user
    ]);
}

public function forgotPassword(Request $request)
{
    // Validate the input email
    $validated = $request->validate([
        'email' => 'required|email|exists:users,email',
    ]);

    try {
        // Generate a password reset token
        $token = Str::random(60);

        // Store the token and expiry time in the database
        $user = User::where('email', $validated['email'])->first();
        $user->reset_token = $token;
        $user->reset_token_expiry = now()->addMinutes(60); // Token expires in 1 hour
        $user->save();

        // Generate the password reset URL
        $resetLink = url('/reset-password/' . $token);

        try {
            // Attempt to send the reset password link to the user's email
            Mail::to('patilaishwarya318@gmail.com')->send(new ResetPasswordLink($resetLink));
            return response()->json(['message' => $resetLink], 200);
        } catch (\Exception $e) {
            // If sending email fails, return a custom error message
            return response()->json([
                'error' => 'Failed to send reset link via email.',
                'message' => $e->getMessage(),
            ], 500);
        }

        // If email is successfully sent, return the reset link
        
    } catch (\Exception $e) {
        // If other errors occur (e.g., database-related), return an error response
        return response()->json([
            'error' => 'Failed to process password reset request.',
            'message' => $e->getMessage(),
        ], 500);
    }
}





// public function forgotPassword(Request $request)
//     {
//         // Validate the input email
//         $validated = $request->validate([
//             'email' => 'required|email|exists:users,email',
//         ]);

//         try {
//             // Generate a random OTP (or token for reset)
//             $otp = rand(100000, 999999);  // OTP should be 6 digits

//             // Store the OTP in the database or use it for a password reset process
//             $user = User::where('email', $validated['email'])->first();
//             $user->otp = $otp; // You need to add the `otp` field to your `users` table
//             $user->otp_expiry = now()->addMinutes(10); // OTP expiry time (10 minutes)
//             $user->save();

//             // Send the OTP to the user's email
//             Mail::to($user->email)->send(new ResetPasswordOTP($otp));

//             return response()->json(['message' => 'OTP sent successfully'], 200);
//         } catch (\Exception $e) {
//             return response()->json(['error' => 'Failed to send OTP', 'message' => $e->getMessage()], 500);
//         }
//   }

    // Reset Password using OTP
    // public function resetPassword(Request $request)
    // {
    //     // Validate the input data
    //     $validated = $request->validate([
    //         'email' => 'required|email|exists:users,email',
    //         'otp' => 'required|numeric|digits:6',
    //         'password' => 'required|min:8|confirmed', // Ensure password confirmation
    //     ]);

    //     try {
    //         // Get the user by email
    //         $user = User::where('email', $validated['email'])->first();

    //         // Check if OTP matches and is not expired
    //         if ($user->otp != $validated['otp']) {
    //             throw ValidationException::withMessages(['otp' => 'The OTP is incorrect.']);
    //         }

    //         if ($user->otp_expiry < now()) {
    //             throw ValidationException::withMessages(['otp' => 'The OTP has expired.']);
    //         }

    //         // Reset the password and clear the OTP fields
    //         $user->password = Hash::make($validated['password']);
    //         $user->password_word = ($validated['password']);
    //         $user->otp = null;  // Clear the OTP
    //         $user->otp_expiry = null; // Clear the OTP expiry time
    //         $user->save();

    //         return response()->json(['message' => 'Password reset successfully'], 200);
    //     } catch (ValidationException $e) {
    //         return response()->json(['error' => 'Invalid OTP or expired OTP', 'message' => $e->getMessage()], 400);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'Failed to reset password', 'message' => $e->getMessage()], 500);
    //     }
    // }
public function showResetPasswordForm($token)
{
    // Check if the token is valid
    $user = User::where('reset_token', $token)
                ->where('reset_token_expiry', '>', now())
                ->first();

    if (!$user) {
        return response()->json(['error' => 'Invalid or expired token'], 400);
    }

    // Show the reset password form
    return view('auth.reset-password', ['token' => $token]);
}

public function resetPassword(Request $request)
{
    // Validate the new password and confirm password
    $validated = $request->validate([
        'token' => 'required|string',
        'password' => 'required|min:8|confirmed', // Confirm password should match
    ]);

    // Find user by token
    $user = User::where('reset_token', $validated['token'])
                ->where('reset_token_expiry', '>', now())
                ->first();

    if (!$user) {
        return response()->json(['error' => 'Invalid or expired token'], 400);
    }

    // Reset the password
    $user->password = Hash::make($validated['password']);
    $user->password_word = ($validated['password']);
    $user->reset_token = null; // Clear the reset token
    $user->reset_token_expiry = null; // Clear the token expiry
    $user->save();

    return response()->json(['message' => 'Password reset successfully'], 200);
}

public function getUser(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id'
    ]);

    $user = User::with('wallet')
        ->find($request->user_id);

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ], 404);
    }

    /* ================= COINS CALCULATION ================= */

    $totalEarnCoins = UserWalletTransaction::where('user_id', $user->id)
        ->whereIn('type', ['referral_confirmed','like_reward'])
        ->sum('coins');

    $totalSpentCoins = UserWalletTransaction::where('user_id', $user->id)
        ->whereIn('type', ['coin_spent','coin_convert'])
        ->sum('coins');

    $currentCoins = $user->coins ?? 0;

    /* ================= WALLET HISTORY ================= */

    $walletHistory = UserWalletTransaction::where('user_id', $user->id)
        ->where('amount', '>', 0)
        ->latest()
        ->limit(10)
        ->get();

    /* ================= COINS HISTORY ================= */

    $coinHistory = UserWalletTransaction::where('user_id', $user->id)
        ->where('coins', '>', 0)
        ->latest()
        ->limit(10)
        ->get();
        
        $wallet = UserWallet::where('user_id', $user->id)->first();

    return response()->json([
        'status' => true,
        'message' => 'User data fetched successfully',

        'data' => [
            'user'=> $user,

            /* ===== SCREEN 1 (Wallet ₹) ===== */
            'wallet_screen' => [
                'wallet_balance' => $wallet->balance ?? 0,
                'referral_pending' => $wallet->referral_pending ?? 0,
                'transactions' => $walletHistory
            ],

            /* ===== SCREEN 2 (Coins) ===== */
            'coins_screen' => [
                
                'total_earned_coins' => $totalEarnCoins,
                'total_spent_coins'  => $totalSpentCoins,
                'current_coins'      => $currentCoins,
                'transactions'       => $coinHistory
            ]
        ]
    ]);
}

}
