<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Business;

class ActiveBusinessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (\Illuminate\Support\Facades\Auth::check()) {
            $user = \Illuminate\Support\Facades\Auth::user();

            // 1. Resolve Active Business ID if not set or invalid
            $activeBusiness = null;
            if ($user->active_business_id) {
                $activeBusiness = Business::find($user->active_business_id);
            }

            if (!$activeBusiness) {
                // Try session
                $sessionBusinessId = session('active_business_id');
                if ($sessionBusinessId) {
                    $activeBusiness = Business::find($sessionBusinessId);
                }
            }

            if (!$activeBusiness) {
                // Try active UserBusinessSession
                $activeSession = \App\Models\UserBusinessSession::where('user_id', $user->id)
                    ->where('status', 'ACTIVE')
                    ->latest()
                    ->first();
                if ($activeSession && $activeSession->business_id) {
                    $activeBusiness = Business::find($activeSession->business_id);
                }
            }

            if (!$activeBusiness && $user->employee && $user->employee->business_id) {
                // Try employee's assigned business
                $activeBusiness = Business::find($user->employee->business_id);
            }

            if (!$activeBusiness) {
                // Try accessibleBusinesses
                $activeBusiness = $user->accessibleBusinesses()->first();
            }

            if (!$activeBusiness) {
                // Try businesses created by user
                $activeBusiness = Business::where('user_id', $user->id)->first();
            }

            if (!$activeBusiness && ($user->hasRole('Admin') || $user->hasRole('Super Admin') || $user->id == 1)) {
                // For admin, fallback to first business in the system
                $activeBusiness = Business::first();
            }

            // If a business was resolved, save it to user and session
            if ($activeBusiness) {
                if ($user->active_business_id !== $activeBusiness->id) {
                    $user->update(['active_business_id' => $activeBusiness->id]);
                }
                session(['active_business_id' => $activeBusiness->id]);
            }

            // If still no business exists at all in the database, allow creating one
            if (!$activeBusiness) {
                if (!$request->is('business*') && !$request->is('logout')) {
                    return redirect()->route('business.add')->with('info', 'Please create your first business.');
                }
            } else {
                // Share activeBusiness with all views
                \Illuminate\Support\Facades\View::share('activeBusiness', $activeBusiness);

                // Fetch and share accessibleBusinesses list for switcher dropdown
                if ($user->hasRole('Admin') || $user->hasRole('Super Admin') || $user->id == 1) {
                    $accessibleBusinesses = Business::orderBy('business_name')->get();
                } else {
                    $accessibleBusinesses = $user->accessibleBusinesses()->orderBy('business_name')->get();
                    if ($user->employee && $user->employee->business_id) {
                        $empB = Business::find($user->employee->business_id);
                        if ($empB && !$accessibleBusinesses->contains('id', $empB->id)) {
                            $accessibleBusinesses->push($empB);
                        }
                    }
                    if ($accessibleBusinesses->isEmpty()) {
                        $accessibleBusinesses = Business::where('user_id', $user->id)->get();
                    }
                }
                \Illuminate\Support\Facades\View::share('accessibleBusinesses', $accessibleBusinesses);

                // Configure dynamic SMTP mail if business has its own SMTP settings
                if (!empty($activeBusiness->smtp_email) && !empty($activeBusiness->smtp_password)) {
                    config([
                        'mail.mailers.smtp.username' => $activeBusiness->smtp_email,
                        'mail.mailers.smtp.password' => $activeBusiness->smtp_password,
                        'mail.from.address' => $activeBusiness->smtp_email,
                        'mail.from.name' => $activeBusiness->business_name,
                    ]);
                    app()->forgetInstance('mailer');
                    app()->forgetInstance('mail.manager');
                }
            }
        }

        return $next($request);
    }
}