<?php

namespace App\Http\Controllers\Setup\Integration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Business;
use App\Models\UserBusinessSession;

class EmailIntegrationController extends Controller
{
    private function getActiveBusiness()
    {
        $activeBusiness = UserBusinessSession::where('user_id', Auth::id())
            ->where('status', 'ACTIVE')
            ->first();

        if (!$activeBusiness) {
            return null;
        }

        return Business::find($activeBusiness->business_id);
    }

    public function index()
    {
        $business = $this->getActiveBusiness();

        if (!$business) {
            return redirect()->route('business.dashboard')->with('error', 'Please select a business first.');
        }

        return view('admin.setup.integrations.email.index', compact('business'));
    }

    public function update(Request $request)
    {
        $business = $this->getActiveBusiness();

        if (!$business) {
            return redirect()->route('business.dashboard')->with('error', 'Please select a business first.');
        }

        $request->validate([
            'smtp_email' => 'nullable|email|max:255',
            'smtp_password' => 'nullable|string|max:255',
        ]);

        $business->update([
            'smtp_email' => $request->smtp_email,
            'smtp_password' => $request->smtp_password,
        ]);

        return redirect()->back()->with('success', 'Email integration configuration updated successfully.');
    }
}
