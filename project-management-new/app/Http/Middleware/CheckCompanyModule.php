<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\CompanyModuleService;
use Illuminate\Support\Facades\Auth;

class CheckCompanyModule
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if (!CompanyModuleService::hasModule($module)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This module is currently disabled for this company workspace by Super Admin.',
                ], 403);
            }

            $moduleName = CompanyModuleService::MODULES[$module]['name'] ?? ucfirst($module);
            return redirect()->route('dashboard')
                ->with('error', "The {$moduleName} module is not enabled for your company workspace. Please contact Super Admin.");
        }

        return $next($request);
    }
}
