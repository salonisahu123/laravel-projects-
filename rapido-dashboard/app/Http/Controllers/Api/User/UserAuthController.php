<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserAuthController extends Controller
{
    use ApiResponseTrait;

    /**
     * [API 01] Send Mobile OTP
     * POST /api/v1/auth/send-otp
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phoneNumber' => ['required', 'string', 'min:10', 'max:15'],
            'countryCode' => ['nullable', 'string', 'max:5'],
            'appSignature' => ['nullable', 'string', 'max:50'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                message: $validator->errors()->first(),
                statusCode: 400,
                error: 'VALIDATION_FAILED',
                details: collect($validator->errors()->toArray())->map(fn ($msgs, $field) => [
                    'field' => $field,
                    'issue' => $msgs[0],
                ])->values()->all()
            );
        }

        $phone = trim($request->input('phoneNumber'));
        $countryCode = $request->input('countryCode', '+91');

        // P1 Security: Rate limiting (max 5 requests per 10 minutes per phone/IP)
        $rateLimitKey = 'user_otp_send_' . md5($phone . $request->ip());
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            return $this->errorResponse(
                message: "Too many OTP requests. Please try again in {$seconds} seconds.",
                statusCode: 429,
                error: 'RATE_LIMIT_EXCEEDED'
            );
        }
        RateLimiter::hit($rateLimitKey, 600);

        // Check if user is already registered
        $isRegistered = User::where('phone', $phone)
            ->orWhere('phone', $countryCode . $phone)
            ->exists();

        // Generate 4-digit OTP according to Flutter App specification (e.g. "4829")
        $otp = (string) random_int(1000, 9999);
        $sessionId = 'otp_sess_' . Str::random(16);

        // Store OTP in Cache for 5 minutes (300 seconds)
        Cache::put("user_otp_sess_{$sessionId}", [
            'phone' => $phone,
            'countryCode' => $countryCode,
            'otp' => $otp,
        ], now()->addMinutes(5));

        // Also index by phone for recovery
        Cache::put("user_otp_phone_{$phone}", [
            'sessionId' => $sessionId,
            'otp' => $otp,
        ], now()->addMinutes(5));

        $responseData = [
            'sessionId' => $sessionId,
            'isRegistered' => $isRegistered,
            'resendAvailableAfterSeconds' => 60,
            'expiresInSeconds' => 300,
        ];

        // Safe debug disclosure for local/testing environments
        if (config('app.debug') && ! app()->isProduction()) {
            $responseData['debugOtp'] = $otp;
        }

        return $this->successResponse(
            data: $responseData,
            message: 'OTP dispatched successfully',
            statusCode: 200
        );
    }

    /**
     * [API 02] Verify Mobile OTP & Issue Session Tokens
     * POST /api/v1/auth/verify-otp
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phoneNumber' => ['required', 'string'],
            'otp' => ['required', 'string', 'size:4'],
            'sessionId' => ['nullable', 'string'],
            'fcmToken' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                message: $validator->errors()->first(),
                statusCode: 400,
                error: 'VALIDATION_FAILED'
            );
        }

        $phone = trim($request->input('phoneNumber'));
        $inputOtp = trim($request->input('otp'));
        $sessionId = $request->input('sessionId');

        // P1 Security: Brute-force lockout (5 failed attempts locks for 15 minutes)
        $lockoutKey = 'user_otp_fails_' . md5($phone);
        if (RateLimiter::tooManyAttempts($lockoutKey, 5)) {
            $seconds = RateLimiter::availableIn($lockoutKey);
            $minutes = ceil($seconds / 60);
            return $this->errorResponse(
                message: "Account temporarily locked due to consecutive failed OTP attempts. Please try again in {$minutes} minutes.",
                statusCode: 429,
                error: 'BRUTE_FORCE_LOCKOUT'
            );
        }

        // Retrieve cached OTP
        $cachedSession = $sessionId ? Cache::get("user_otp_sess_{$sessionId}") : null;
        $cachedPhone = Cache::get("user_otp_phone_{$phone}");
        $cachedData = $cachedSession ?: $cachedPhone;

        if (! $cachedData || ! hash_equals((string) $cachedData['otp'], (string) $inputOtp)) {
            RateLimiter::hit($lockoutKey, 900); // 15-minute window
            return $this->errorResponse(
                message: 'Invalid or expired OTP. Please enter the correct code.',
                statusCode: 400,
                error: 'INVALID_OTP'
            );
        }

        // Clear OTP from Cache to prevent replay attacks
        if ($sessionId) {
            Cache::forget("user_otp_sess_{$sessionId}");
        }
        Cache::forget("user_otp_phone_{$phone}");
        RateLimiter::clear($lockoutKey);

        // Find user by phone number
        $user = User::where('phone', $phone)
            ->orWhere('phone', '+91' . $phone)
            ->orWhere('phone', preg_replace('/^\+91/', '', $phone))
            ->first();

        if (! $user) {
            // New user registration required
            return $this->successResponse(
                data: [
                    'isRegistered' => false,
                    'phone' => $phone,
                    'sessionId' => $sessionId,
                    'registrationRequired' => true,
                ],
                message: 'Phone verified. Please complete registration profile.',
                statusCode: 200
            );
        }

        // Update FCM token if provided
        if ($request->filled('fcmToken')) {
            $user->update(['fcm_token' => $request->input('fcmToken')]);
        }

        // Issue JWT access token via user-api guard
        $token = auth('user-api')->login($user);
        $refreshToken = 'ref_' . Str::random(48);
        Cache::put("user_refresh_{$refreshToken}", $user->id, now()->addDays(30));

        return $this->successResponse(
            data: [
                'accessToken' => $token,
                'refreshToken' => $refreshToken,
                'user' => [
                    'id' => $user->formatted_id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'city' => $user->city ?? 'Bhopal',
                    'walletBalance' => (float) ($user->wallet_balance ?? 0.00),
                ],
            ],
            message: 'Authentication successful',
            statusCode: 200
        );
    }

    /**
     * [API 03] Register New User Account
     * POST /api/v1/auth/register
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'min:10', 'max:15'],
            'email' => ['nullable', 'email', 'max:150'],
            'city' => ['required', 'string', 'max:50'],
            'fcmToken' => ['nullable', 'string'],
            'agreedToTerms' => ['required', 'boolean'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                message: $validator->errors()->first(),
                statusCode: 400,
                error: 'VALIDATION_FAILED'
            );
        }

        $phone = trim($request->input('phone'));

        // Prevent duplicate registration
        $existing = User::where('phone', $phone)
            ->orWhere('phone', '+91' . $phone)
            ->first();

        if ($existing) {
            $existing->update([
                'name' => $request->input('name'),
                'email' => $request->input('email') ?: $existing->email,
                'city' => $request->input('city'),
                'fcm_token' => $request->input('fcmToken') ?: $existing->fcm_token,
                'terms_agreed_at' => now(),
            ]);
            $user = $existing;
        } else {
            $user = User::create([
                'name' => $request->input('name'),
                'phone' => $phone,
                'email' => $request->input('email') ?: "{$phone}@etiop.in",
                'city' => $request->input('city'),
                'role' => 'user',
                'status' => 'active',
                'wallet_balance' => 0.00,
                'fcm_token' => $request->input('fcmToken'),
                'terms_agreed_at' => now(),
                'password' => Hash::make(Str::random(16)),
            ]);
        }

        $token = auth('user-api')->login($user);
        $refreshToken = 'ref_' . Str::random(48);
        Cache::put("user_refresh_{$refreshToken}", $user->id, now()->addDays(30));

        return $this->successResponse(
            data: [
                'accessToken' => $token,
                'refreshToken' => $refreshToken,
                'user' => [
                    'id' => $user->formatted_id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'city' => $user->city,
                    'walletBalance' => (float) $user->wallet_balance,
                ],
            ],
            message: 'User registered successfully',
            statusCode: 201
        );
    }

    /**
     * [API 04] Refresh Expired Access Token
     * POST /api/v1/auth/refresh-token
     */
    public function refreshToken(Request $request): JsonResponse
    {
        $refreshToken = $request->input('refreshToken');

        if (! empty($refreshToken)) {
            $userId = Cache::get("user_refresh_{$refreshToken}");
            if ($userId && $user = User::find($userId)) {
                $newAccessToken = auth('user-api')->login($user);
                $newRefreshToken = 'ref_' . Str::random(48);
                Cache::forget("user_refresh_{$refreshToken}");
                Cache::put("user_refresh_{$newRefreshToken}", $user->id, now()->addDays(30));

                return $this->successResponse(
                    data: [
                        'accessToken' => $newAccessToken,
                        'refreshToken' => $newRefreshToken,
                    ],
                    message: 'Token refreshed successfully'
                );
            }
        }

        // Fallback to JWT native refresh if Authorization header is present
        try {
            $token = auth('user-api')->refresh();
            $newRefreshToken = 'ref_' . Str::random(48);

            return $this->successResponse(
                data: [
                    'accessToken' => $token,
                    'refreshToken' => $newRefreshToken,
                ],
                message: 'Token refreshed successfully'
            );
        } catch (\Throwable $e) {
            return $this->errorResponse(
                message: 'Invalid or expired refresh token. Please re-authenticate.',
                statusCode: 401,
                error: 'TOKEN_EXPIRED'
            );
        }
    }

    /**
     * [API 05] User Logout & Revoke Device Tokens
     * POST /api/v1/auth/logout
     */
    public function logout(Request $request): JsonResponse
    {
        /** @var User|null $user */
        $user = auth('user-api')->user();

        if ($user) {
            $user->update(['fcm_token' => null]);
            try {
                auth('user-api')->logout();
            } catch (\Throwable) {}
        }

        return $this->successResponse(
            data: null,
            message: 'Logged out successfully',
            statusCode: 200
        );
    }

    /**
     * [API 06] Permanent Account Deletion (GDPR / Play Store Mandatory)
     * DELETE /api/v1/users/me
     */
    public function deleteAccount(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = auth('user-api')->user();

        // Schedule deletion and deactivate account
        $user->update([
            'status' => 'inactive',
            'fcm_token' => null,
            'scheduled_deletion_at' => now()->addDays(30),
        ]);

        try {
            auth('user-api')->logout();
        } catch (\Throwable) {}

        return $this->successResponse(
            data: null,
            message: 'User account scheduled for permanent deletion',
            statusCode: 200
        );
    }
}

