<?php

namespace App\Http\Controllers\Setup\ESS;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\EssTravelSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TravelController extends Controller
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

        $settings = EssTravelSetting::firstOrCreate(
            ['business_id' => $businessId],
            ['reimbursement_calculation' => 'calculated_distance']
        );

        return view('admin.setup.ess.travel', compact('business', 'settings'));
    }

    public function update(Request $request)
    {
        $businessId = $this->getActiveBusinessId();

        $settings = EssTravelSetting::firstOrNew(['business_id' => $businessId]);
        $settings->reimbursement_calculation = $request->input('reimbursement_calculation', 'calculated_distance');
        $settings->save();

        return redirect()->back()->with('success', 'Travel reimbursement settings updated successfully!');
    }
}
