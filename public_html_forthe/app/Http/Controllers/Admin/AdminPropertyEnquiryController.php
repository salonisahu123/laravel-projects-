<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyAccessRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPropertyEnquiryController extends Controller
{
    private function checkPropertyAccess(): void
    {
        $user = auth()->user();

        abort_unless(
            $user,
            401,
            'Unauthenticated.'
        );

        $hasAccess = $user->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where(function ($query) {
                $query
                    ->where('roles.slug', 'super-admin')
                    ->orWhereHas(
                        'roleCategory',
                        function ($categoryQuery) {
                            $categoryQuery
                                ->where('slug', 'hotel-property')
                                ->where('status', true);
                        }
                    );
            })
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'You are not authorized to manage property access requests.'
        );
    }


    public function index()
    {
        $this->checkPropertyAccess();

        $requests = PropertyAccessRequest::with([
            'propertyListing.category',
            'propertyListing.theme',
            'user',
        ])
            ->latest()
            ->get();

        return view(
            'admin.hotel-property.property-enquiries.index',
            compact('requests')
        );
    }


    public function show(
        PropertyAccessRequest $propertyAccessRequest
    ) {
        $this->checkPropertyAccess();

        $propertyAccessRequest->load([
            'propertyListing.category',
            'propertyListing.theme',
            'propertyListing.consultant',
            'user',
        ]);

        return view(
            'admin.hotel-property.property-enquiries.show',
            compact('propertyAccessRequest')
        );
    }


    public function updateStatus(
        Request $request,
        PropertyAccessRequest $propertyAccessRequest
    ) {
        $this->checkPropertyAccess();

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'New',
                    'Under Review',
                    'Approved',
                    'Rejected',
                ]),
            ],
        ]);

        $propertyAccessRequest->update([
            'status' => $validated['status'],
        ]);

        return back()->with(
            'success',
            'Access request status updated successfully.'
        );
    }


    public function destroy(
        PropertyAccessRequest $propertyAccessRequest
    ) {
        $this->checkPropertyAccess();

        $propertyAccessRequest->delete();

        return back()->with(
            'success',
            'Property access request deleted successfully.'
        );
    }
}