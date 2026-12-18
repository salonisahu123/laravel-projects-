<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DynamicMailConfiguration
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user) {
            $activeBusinessId = $user->active_business_id;
            
            if (!$activeBusinessId) {
                $session = \App\Models\UserBusinessSession::where('user_id', $user->id)->first();
                if ($session) {
                    $activeBusinessId = $session->business_id;
                }
            }

            if ($activeBusinessId) {
                $activeBusiness = \App\Models\Business::find($activeBusinessId);
                if ($activeBusiness && !empty($activeBusiness->smtp_email) && !empty($activeBusiness->smtp_password)) {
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
