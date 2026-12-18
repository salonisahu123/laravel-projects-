<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyRegistration;
use App\Models\PropertyConsultant;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Http\Request;

class PropertyRegistrationManagementController extends Controller
{
    public function index(Request $request)
{
    $query = PropertyRegistration::with([
        'propertyCategory',
        'state',
        'district',
    ]);

    if ($request->filled('review_status')) {
        $query->where(
            'review_status',
            $request->review_status
        );
    }

    $registrations = $query
        ->latest()
        ->get();

    return view(
        'admin.property-registrations.index',
        compact('registrations')
    );
}
    public function show(PropertyRegistration $propertyRegistration)
    {
        $propertyRegistration->load([
            'propertyCategory',
            'state',
            'district',
        ]);

        return view(
            'admin.property-registrations.show',
            compact('propertyRegistration')
        );
    }

    public function updateStatus(
    Request $request,
    PropertyRegistration $propertyRegistration
) {
    $validated = $request->validate([
        'review_status' => [
            'required',
            'in:new,approved,rejected',
        ],
    ]);

    $propertyRegistration->update([
    'review_status' => $validated['review_status'],
    'status' => $validated['review_status'] === 'approved',
    ]);

    if ($propertyRegistration->auth_id) {
    $isApproved = $validated['review_status'] === 'approved';

    User::where('id', $propertyRegistration->auth_id)
        ->update([
            'status' => $isApproved,
        ]);

    DB::table('user_roles')
        ->where('user_id', $propertyRegistration->auth_id)
        ->update([
            'status' => $isApproved,
            'updated_at' => now(),
        ]);
    }
    
    if (
    $propertyRegistration->registration_type === 'property_consultant'
    && $propertyRegistration->auth_id
    ) {
        PropertyConsultant::where(
            'auth_id',
            $propertyRegistration->auth_id
        )->update([
            'status' => $validated['review_status'] === 'approved',
        ]);
    }

    return back()->with(
        'success',
        'Property registration status updated successfully.'
    );
}

    public function destroy(
        PropertyRegistration $propertyRegistration
    ) {
        $propertyRegistration->delete();

        return redirect()
            ->route('property-registrations.index')
            ->with(
                'success',
                'Property registration deleted successfully.'
            );
    }
}