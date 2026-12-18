<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetEnquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetEnquiryManagementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Access
    |--------------------------------------------------------------------------
    */

    private function checkAssetAccess(): void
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
                                ->where(
                                    'slug',
                                    'hotel-assets'
                                )
                                ->where(
                                    'status',
                                    true
                                );
                        }
                    );
            })
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'You are not authorized to manage asset enquiries.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | All Enquiries
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->checkAssetAccess();

        $enquiries = AssetEnquiry::with([
            'assetListing.category',
            'assetListing.listingType',
            'user',
        ])
            ->latest()
            ->get();

        return view(
            'admin.hotel-assets.asset-enquiries.index',
            compact('enquiries')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | View Enquiry
    |--------------------------------------------------------------------------
    */

    public function show(
        AssetEnquiry $assetEnquiry
    ) {
        $this->checkAssetAccess();

        $assetEnquiry->load([
            'assetListing.category',
            'assetListing.subcategory',
            'assetListing.assetType',
            'assetListing.listingType',
            'user',
        ]);

        return view(
            'admin.hotel-assets.asset-enquiries.show',
            compact('assetEnquiry')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        AssetEnquiry $assetEnquiry
    ) {
        $this->checkAssetAccess();

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'New',
                    'Contacted',
                    'In Progress',
                    'Closed',
                ]),
            ],
        ]);

        $assetEnquiry->update([
            'status' => $validated['status'],
        ]);

        return back()->with(
            'success',
            'Enquiry status updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public function destroy(
        AssetEnquiry $assetEnquiry
    ) {
        $this->checkAssetAccess();

        $assetEnquiry->delete();

        return back()->with(
            'success',
            'Asset enquiry deleted successfully.'
        );
    }
}