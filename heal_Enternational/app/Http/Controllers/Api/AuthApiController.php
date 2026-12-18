<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\RefreshToken;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;

class AuthApiController extends Controller
{
    
public function sendOtp(Request $request)
{
    $validator = Validator::make($request->all(), [
        'mobile'   => 'required|digits:10',
        'password' => 'required|string|min:6',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $user = User::where('mobile', $request->mobile)
        ->where('role_id', 4) // Client only
        ->first();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Client account not found'
        ], 404);
    }

   // Auto unlock after lock time complete
if (
    (int) $user->is_active === 0 &&
    $user->locked_time &&
    Carbon::now()->greaterThanOrEqualTo(Carbon::parse($user->locked_time))
) {
    $user->is_active = 1;
    $user->failed_login_count = 0;
    $user->locked_time = null;
    $user->save();
}

// Still locked
if (
    (int) $user->is_active === 0 &&
    $user->locked_time &&
    Carbon::now()->lt(Carbon::parse($user->locked_time))
) {
    return response()->json([
        'status' => false,
        'message' => 'Account is locked. Please try again later.'
    ], 403);
}

    if (!$user->password_hash || !Hash::check($request->password, $user->password_hash)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid mobile number or password'
        ], 401);
    }

    // Testing OTP
    $otp = 1111;

    $user->otp = $otp;
    $user->otp_hash = null;
    $user->otp_expires_at = Carbon::now()->addMinutes(15);
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'OTP sent successfully'
    ]);
}

public function verifyOtp(Request $request)
{
    $validator = Validator::make($request->all(), [
        'mobile' => 'required|digits:10',
        'otp'    => 'required|digits:4',
        'fcm_token' => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $user = User::where('mobile', $request->mobile)
        ->where('role_id', 4) // Client only
        ->first();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Client account not found'
        ], 404);
    }

    if ((int) $user->is_active === 0) {
        return response()->json([
            'status' => false,
            'message' => 'Your account is locked. Please contact admin.'
        ], 403);
    }

    if (!$user->otp || !$user->otp_expires_at) {
        return response()->json([
            'status' => false,
            'message' => 'Please request OTP first'
        ], 400);
    }

    if (Carbon::now()->greaterThan($user->otp_expires_at)) {
        return response()->json([
            'status' => false,
            'message' => 'OTP expired'
        ], 400);
    }

    if ((string) $request->otp !== (string) $user->otp) {

        $user->failed_login_count = ((int) $user->failed_login_count) + 1;

if ($user->failed_login_count >= 5) {

    $user->is_active = 0;
    $user->locked_time = Carbon::now()->addHours(24);

    $user->save();

    return response()->json([
        'status' => false,
        'message' => 'Account locked for 24 hours after 5 failed OTP attempts.'
    ], 403);
}

        $remainingAttempts = 5 - $user->failed_login_count;
        $user->save();

        return response()->json([
            'status' => false,
            'message' => 'Invalid OTP',
            'remaining_attempts' => $remainingAttempts
        ], 400);
    }

    $user->otp = null;
    $user->otp_hash = null;
    $user->otp_expires_at = null;
    $user->failed_login_count = 0;
    $user->last_login_at = now();
    $user->fcm_token = $request->fcm_token;
    $user->save();

    $accessToken = JWTAuth::fromUser($user);
    $refreshToken = Str::random(80);

    RefreshToken::create([
        'user_id' => $user->id,
        'token' => hash('sha256', $refreshToken),
        'expires_at' => Carbon::now()->addDays(7),
        'is_revoked' => false
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Login successful',
        'access_token' => $accessToken,
        'refresh_token' => $refreshToken,
        'token_type' => 'Bearer',
        'expires_in' => 900,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'mobile' => $user->mobile,
            'email' => $user->email,
            'role_id' => $user->role_id,
        ]
    ]);
}

public function forgotPassword(Request $request)
{
    $validator = Validator::make($request->all(), [
        'mobile' => 'required|digits:10',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $user = User::where('mobile', $request->mobile)
        ->where('role_id', 4) // Client only
        ->first();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Client account not found'
        ], 404);
    }

    if ((int) $user->is_active === 0) {
        return response()->json([
            'status' => false,
            'message' => 'Your account is locked. Please contact admin.'
        ], 403);
    }

    // Testing OTP
    $otp = 1111;

    $user->otp = $otp;
    $user->otp_hash = null;
    $user->otp_expires_at = Carbon::now()->addMinutes(15);
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'Password reset OTP sent successfully'
    ]);
}

public function resetPassword(Request $request)
{
    $validator = Validator::make($request->all(), [
        'mobile' => 'required|digits:10',
        'otp' => 'required|digits:4',
        'password' => 'required|string|min:6|confirmed',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $user = User::where('mobile', $request->mobile)
        ->where('role_id', 4) // Client only
        ->first();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Client account not found'
        ], 404);
    }

    if ((int) $user->is_active === 0) {
        return response()->json([
            'status' => false,
            'message' => 'Your account is locked. Please contact admin.'
        ], 403);
    }

    if (!$user->otp || !$user->otp_expires_at) {
        return response()->json([
            'status' => false,
            'message' => 'Please request OTP first'
        ], 400);
    }

    if (Carbon::now()->greaterThan($user->otp_expires_at)) {
        return response()->json([
            'status' => false,
            'message' => 'OTP expired'
        ], 400);
    }

    if ((string) $request->otp !== (string) $user->otp) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid OTP'
        ], 400);
    }

    $user->password_hash = Hash::make($request->password);
    $user->otp = null;
    $user->otp_hash = null;
    $user->otp_expires_at = null;
    $user->failed_login_count = 0;
    $user->is_active = 1;
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'Password reset successfully'
    ]);
}

public function staffLogin(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $user = User::where('email', $request->email)
        ->whereIn('role_id', [2, 3])
        ->first();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Staff account not found'
        ], 404);
    }

    if (!$user->is_active) {
        return response()->json([
            'status' => false,
            'message' => 'Account is inactive'
        ], 403);
    }

    if (!$user->password_hash || !Hash::check($request->password, $user->password_hash)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid email or password'
        ], 401);
    }

    $user->otp = 1234;
    $user->otp_expires_at = now()->addMinutes(15);
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'OTP sent successfully'
    ]);
}

public function verifyStaffOtp(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'otp'   => 'required|digits:4',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $user = User::with('role')
        ->where('email', $request->email)
        ->whereIn('role_id', [2, 3])
        ->first();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Staff account not found'
        ], 404);
    }

    if (!$user->otp_expires_at || Carbon::now()->greaterThan($user->otp_expires_at)) {
        return response()->json([
            'status' => false,
            'message' => 'OTP expired'
        ], 400);
    }

    if ($request->otp != $user->otp) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid OTP'
        ], 400);
    }

    // Clear OTP
    $user->otp = null;
    $user->otp_expires_at = null;
    $user->last_login_at = now();
    $user->save();

    $accessToken = JWTAuth::fromUser($user);

    $refreshToken = Str::random(80);

    RefreshToken::create([
        'user_id' => $user->id,
        'token' => hash('sha256', $refreshToken),
        'expires_at' => Carbon::now()->addDays(7),
        'is_revoked' => false
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Staff login successful',
        'access_token' => $accessToken,
        'refresh_token' => $refreshToken,
        'token_type' => 'Bearer',
        'expires_in' => 900,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
            'role' => $user->role->role ?? null,
        ]
    ]);
}


    /**
     * STEP 3: REFRESH TOKEN
     */
   public function refresh(Request $request)
{
    $validator = Validator::make($request->all(), [
        'refresh_token' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $hashed = hash('sha256', $request->refresh_token);

    $token = RefreshToken::where('token', $hashed)
        ->where('is_revoked', false)
        ->where('expires_at', '>', Carbon::now())
        ->first();

    if (!$token) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid or expired refresh token'
        ], 401);
    }

    $user = $token->user;

    if (!$user || (int) $user->is_active === 0) {
        return response()->json([
            'status' => false,
            'message' => 'User account is inactive or not found'
        ], 403);
    }

    $newAccessToken = JWTAuth::fromUser($user);

    return response()->json([
        'status' => true,
        'message' => 'Token refreshed successfully',
        'access_token' => $newAccessToken,
        'token_type' => 'Bearer',
        'expires_in' => 900
    ]);
}

    /**
     * STEP 4: LOGOUT
     */
public function logout(Request $request)
{
    $validator = Validator::make($request->all(), [
        'refresh_token' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $hashed = hash('sha256', $request->refresh_token);

    RefreshToken::where('token', $hashed)
        ->where('is_revoked', false)
        ->update([
            'is_revoked' => true
        ]);

    try {
        auth('api')->logout();
    } catch (\Exception $e) {
        // ignore if token already invalid
    }

    return response()->json([
        'status' => true,
        'message' => 'Logged out successfully'
    ]);
}

}