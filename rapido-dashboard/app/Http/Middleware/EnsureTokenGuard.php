<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenGuard
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $expectedGuard): Response
    {
        $user = auth($expectedGuard)->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'statusCode' => 401,
                'error' => 'UNAUTHENTICATED',
                'message' => 'Unauthenticated or invalid session.',
            ], 401);
        }

        // If an HTTP Bearer token was provided, strictly verify token claims and guard
        $token = $request->bearerToken();
        if ($token) {
            try {
                $payload = auth($expectedGuard)->setToken($token)->getPayload();
                $tokenGuard = $payload->get('guard');

                // If token has explicit guard claim, verify it matches
                if ($tokenGuard && $tokenGuard !== $expectedGuard) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => 401,
                        'error' => 'UNAUTHORIZED_GUARD',
                        'message' => "Invalid token guard. Expected [{$expectedGuard}] token.",
                    ], 401);
                }

                // Driver token on user route guard check
                if ($expectedGuard === 'user-api' && $tokenGuard !== 'user-api') {
                    return response()->json([
                        'success' => false,
                        'statusCode' => 401,
                        'error' => 'UNAUTHORIZED_GUARD',
                        'message' => 'Passenger user token required.',
                    ], 401);
                }

                // User token on driver route guard check
                if ($expectedGuard === 'driver-api' && $tokenGuard !== 'driver-api') {
                    return response()->json([
                        'success' => false,
                        'statusCode' => 401,
                        'error' => 'UNAUTHORIZED_GUARD',
                        'message' => 'Driver captain token required.',
                    ], 401);
                }
            } catch (\Throwable) {
                return response()->json([
                    'success' => false,
                    'statusCode' => 401,
                    'error' => 'UNAUTHENTICATED',
                    'message' => 'Unauthenticated or invalid token.',
                ], 401);
            }
        }

        return $next($request);
    }
}
