<?php

namespace App\Http\Controllers\Setup\ESS;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\EssApprovalSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalsController extends Controller
{
    protected function getActiveBusinessId()
    {
        return session('active_business_id') 
            ?: (Auth::check() ? (Auth::user()->active_business_id ?? Auth::user()->business_id) : 7);
    }

    public static function getDefaultRequestSettings()
    {
        return [
            [
                'request_type' => 'Bank Account Change',
                'enabled' => true,
                'level_1' => 'None',
                'level_2' => 'None',
                'level_3' => 'None',
                'approvals' => 3,
            ],
            [
                'request_type' => 'Comp Off',
                'enabled' => true,
                'level_1' => 'Reporting Manager',
                'level_2' => 'None',
                'level_3' => 'None',
                'approvals' => 1,
            ],
            [
                'request_type' => 'Delete Face Registration',
                'enabled' => true,
                'level_1' => 'None',
                'level_2' => 'None',
                'level_3' => 'None',
                'approvals' => 3,
            ],
            [
                'request_type' => 'Maternity Leave',
                'enabled' => true,
                'level_1' => 'None',
                'level_2' => 'None',
                'level_3' => 'None',
                'approvals' => 3,
            ],
            [
                'request_type' => 'Overtime Claim',
                'enabled' => true,
                'level_1' => 'None',
                'level_2' => 'None',
                'level_3' => 'None',
                'approvals' => 3,
            ],
            [
                'request_type' => 'Resignation',
                'enabled' => true,
                'level_1' => 'None',
                'level_2' => 'None',
                'level_3' => 'None',
                'approvals' => 3,
            ],
            [
                'request_type' => 'Shift Change',
                'enabled' => true,
                'level_1' => 'None',
                'level_2' => 'None',
                'level_3' => 'None',
                'approvals' => 3,
            ],
            [
                'request_type' => 'Time Relaxation',
                'enabled' => true,
                'level_1' => 'Reporting Manager',
                'level_2' => 'None',
                'level_3' => 'None',
                'approvals' => 1,
            ],
            [
                'request_type' => 'WeeklyOff Change',
                'enabled' => true,
                'level_1' => 'None',
                'level_2' => 'None',
                'level_3' => 'None',
                'approvals' => 3,
            ],
        ];
    }

    public function index()
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $settings = EssApprovalSetting::firstOrCreate(
            ['business_id' => $businessId],
            [
                'leave_approval_type' => 'send_to_both_anyone',
                'missed_punch_approver' => 'reporting_manager',
                'missed_punch_past_days' => 30,
                'time_relaxation_requests_limit' => 3,
                'time_relaxation_hours_limit' => 10,
                'request_approval_settings' => self::getDefaultRequestSettings(),
            ]
        );

        if (empty($settings->request_approval_settings)) {
            $settings->update(['request_approval_settings' => self::getDefaultRequestSettings()]);
            $settings->refresh();
        }

        $approverOptions = [
            'None' => 'None',
            'Reporting Manager' => 'Reporting Manager',
            'HR Manager' => 'HR Manager',
            'Department Head' => 'Department Head',
            'Location Head' => 'Location Head',
            'Director / Admin' => 'Director / Admin',
        ];

        return view('admin.setup.ess.approvals', compact('settings', 'business', 'approverOptions'));
    }

    public function update(Request $request)
    {
        $businessId = $this->getActiveBusinessId();

        $settings = EssApprovalSetting::firstOrNew(['business_id' => $businessId]);

        $settings->leave_approval_type = $request->input('leave_approval_type', 'send_to_both_anyone');
        $settings->missed_punch_approver = $request->input('missed_punch_approver', 'reporting_manager');
        $settings->missed_punch_past_days = (int) $request->input('missed_punch_past_days', 30);
        $settings->time_relaxation_requests_limit = (int) $request->input('time_relaxation_requests_limit', 3);
        $settings->time_relaxation_hours_limit = (int) $request->input('time_relaxation_hours_limit', 10);

        // Process request_approval_settings rows
        $submittedRows = $request->input('requests', []);
        $updatedRows = [];

        foreach ($submittedRows as $row) {
            $updatedRows[] = [
                'request_type' => $row['request_type'] ?? 'Unknown',
                'enabled' => !empty($row['enabled']),
                'level_1' => $row['level_1'] ?? 'None',
                'level_2' => $row['level_2'] ?? 'None',
                'level_3' => $row['level_3'] ?? 'None',
                'approvals' => (int) ($row['approvals'] ?? 1),
            ];
        }

        if (!empty($updatedRows)) {
            $settings->request_approval_settings = $updatedRows;
        }

        $settings->save();

        return redirect()->back()->with('success', 'Approvals workflow settings updated successfully!');
    }
}
