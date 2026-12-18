<?php

namespace App\Http\Controllers\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserPreference;
use Illuminate\Support\Facades\Auth;

class PreferencesController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $preference = UserPreference::firstOrCreate(
            ['user_id' => $user->id],
            [
                'email_alerts' => true,
                'sms_alerts' => true,
                'browser_push_alerts' => false,
                'daily_attendance_summary' => true,
                'onboarding_updates' => true,
                'employee_confirmation_reminders' => true,
                'flight_risk_changes' => false,
            ]
        );

        return view('setup.preferences', compact('user', 'preference'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $preference = UserPreference::where('user_id', $user->id)->first();

        if ($preference) {
            $preference->update([
                'email_alerts' => $request->has('email_alerts'),
                'sms_alerts' => $request->has('sms_alerts'),
                'daily_attendance_summary' => $request->has('daily_attendance_summary'),
                'onboarding_updates' => $request->has('onboarding_updates'),
                'employee_confirmation_reminders' => $request->has('employee_confirmation_reminders'),
                'flight_risk_changes' => $request->has('flight_risk_changes'),
            ]);
        }

        return redirect()->back()->with('success', 'Preferences updated successfully.');
    }
}
