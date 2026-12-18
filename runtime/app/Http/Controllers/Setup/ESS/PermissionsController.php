<?php

namespace App\Http\Controllers\Setup\ESS;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\EssPermissionSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionsController extends Controller
{
    protected function getActiveBusinessId()
    {
        return session('current_business_id') 
            ?? session('active_business_id') 
            ?? (Auth::check() ? (Auth::user()->active_business_id ?? Auth::user()->business_id) : 7);
    }

    public function index()
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $settings = EssPermissionSetting::firstOrCreate(
            ['business_id' => $businessId],
            [
                'geo_tagging_enabled' => true,
                'remote_punch_enabled' => true,
                'remote_punch_location_only' => false,
                'selfie_punch_enabled' => true,
                'selfie_punch_location_only' => false,
                'allow_viewing_salary_revisions' => true,
            ]
        );

        return view('admin.setup.ess.permissions', compact('business', 'settings'));
    }

    public function update(Request $request)
    {
        $businessId = $this->getActiveBusinessId();

        $settings = EssPermissionSetting::firstOrNew(['business_id' => $businessId]);

        $settings->geo_tagging_enabled = $request->boolean('geo_tagging_enabled');
        $settings->remote_punch_enabled = $request->boolean('remote_punch_enabled');
        $settings->remote_punch_location_only = $request->boolean('remote_punch_location_only');
        $settings->selfie_punch_enabled = $request->boolean('selfie_punch_enabled');
        $settings->selfie_punch_location_only = $request->boolean('selfie_punch_location_only');
        $settings->allow_viewing_salary_revisions = $request->boolean('allow_viewing_salary_revisions');

        $settings->save();

        return redirect()->back()->with('success', 'Workman app permissions updated successfully!');
    }
}
