<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TenantManager;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TenantController extends Controller
{
    /**
     * Switch company context for Super Admin.
     */
    public function switchCompany(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->is_admin !== 'ADM') {
            abort(403, 'Unauthorized');
        }

        $companyId = $request->input('company_id');
        TenantManager::setActiveCompany($companyId);

        $name = 'All Companies (Global Master View)';
        if ($companyId && $companyId !== 'all') {
            $comp = User::where('is_admin', 'COM')->find($companyId);
            if ($comp) {
                $name = $comp->name . ' (' . ($comp->company_code ?? 'COM') . ')';
            }
        }

        return back()->with('success', "Active workspace switched to: {$name}");
    }
}
