<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyPrefixMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->blood_bank_name) {
            $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name));
            $segments = $request->segments();

            // Skip redirect if already in correct prefix
            if (!isset($segments[0]) || $segments[0] !== $company) {
                // Avoid infinite redirect loop
                $remaining = implode('/', $segments);
                $newPath = $company . ($remaining ? '/' . $remaining : '');

                return redirect("/" . $newPath);
            }
        }

        return $next($request);
    }
}
