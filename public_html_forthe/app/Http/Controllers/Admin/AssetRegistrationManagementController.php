<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetRegistration;
use Illuminate\Http\Request;

use App\Models\AssetBuyer;
use App\Models\AssetSeller;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AssetRegistrationManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = AssetRegistration::with([
            'assetCategory',
            'assetSubcategory',
            'assetType',
            'state',
            'district',
        ]);

        if ($request->filled('review_status')) {
            $query->where('review_status', $request->review_status);
        }

        $registrations = $query->latest()->get();

        return view(
            'admin.asset-registrations.index',
            compact('registrations')
        );
    }

    public function show(AssetRegistration $assetRegistration)
    {
        $assetRegistration->load([
            'assetCategory',
            'assetSubcategory',
            'assetType',
            'state',
            'district',
        ]);

        return view(
            'admin.asset-registrations.show',
            compact('assetRegistration')
        );
    }

    public function updateStatus(
        Request $request,
        AssetRegistration $assetRegistration
    ) {
        $validated = $request->validate([
            'review_status' => [
                'required',
                'in:new,contacted,approved,rejected',
            ],
        ]);

        $isApproved = $validated['review_status'] === 'approved';

        $assetRegistration->update([
            'review_status' => $validated['review_status'],
            'status' => $isApproved,
        ]);

        if ($assetRegistration->auth_id) {
            User::where('id', $assetRegistration->auth_id)
                ->update([
                    'status' => $isApproved,
                ]);

            DB::table('user_roles')
                ->where('user_id', $assetRegistration->auth_id)
                ->update([
                    'status' => $isApproved,
                    'updated_at' => now(),
                ]);

            AssetSeller::where('auth_id', $assetRegistration->auth_id)
                ->update([
                    'status' => $isApproved,
                ]);

            AssetBuyer::where('auth_id', $assetRegistration->auth_id)
                ->update([
                    'status' => $isApproved,
                ]);
        }

        return back()->with(
            'success',
            'Asset registration status updated successfully.'
        );
    }

    public function destroy(
        AssetRegistration $assetRegistration
    ) {
        $assetRegistration->delete();

        return redirect()
            ->route('asset-registrations.index')
            ->with(
                'success',
                'Asset registration deleted successfully.'
            );
    }
}