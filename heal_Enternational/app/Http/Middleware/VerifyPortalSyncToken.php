<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyPortalSyncToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $receivedToken = $request->header('X-Portal-Sync-Token');
        $expectedToken = config('services.portal_sync.token');

        if (
            !$receivedToken ||
            !$expectedToken ||
            !hash_equals($expectedToken, $receivedToken)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized portal sync request.',
            ], 401);
        }

        return $next($request);
    }
}