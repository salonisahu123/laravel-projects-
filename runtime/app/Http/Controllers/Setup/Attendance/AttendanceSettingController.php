<?php

namespace App\Http\Controllers\Setup\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AttendanceSetting;

class AttendanceSettingController extends Controller
{
    private function getBusinessId()
    {
        return Auth::user()->active_business_id 
            ?? session('active_business_id') 
            ?? session('business_id') 
            ?? Auth::user()->business_id;
    }

    public function index()
    {
        $businessId = $this->getBusinessId();
        $settings = AttendanceSetting::where('business_id', $businessId)->first();
        
        return view('admin.setup.attandance.settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'default_attendance' => 'required|in:Present,Absent',
        ]);

        $businessId = $this->getBusinessId();

        AttendanceSetting::updateOrCreate(
            ['business_id' => $businessId],
            [
                'user_id' => Auth::id(),
                'default_attendance' => $request->default_attendance,
                'mark_out_every_second_punch' => $request->has('mark_out_every_second_punch'),
                'manual_attendance_enabled' => $request->has('manual_attendance_enabled'),
                'enable_manual_attendance' => $request->has('manual_attendance_enabled'),
                'holiday_sandwich_rule' => $request->has('holiday_sandwich_rule'),
                'holiday_absent_both_days' => $request->has('holiday_absent_both_days'),
                'holiday_restrict_one_day' => $request->has('holiday_restrict_one_day'),
                'week_off_sandwich_rule' => $request->has('week_off_sandwich_rule'),
                'week_off_absent_both_days' => $request->has('week_off_absent_both_days'),
                'week_off_restrict_one_day' => $request->has('week_off_restrict_one_day'),
            ]
        );

        return redirect()->route('attendance-settings.index')
            ->with('success', 'Attendance Settings Saved Successfully.');
    }
}
