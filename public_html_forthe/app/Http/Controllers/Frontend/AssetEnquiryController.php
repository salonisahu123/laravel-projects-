<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AssetEnquiry;
use App\Models\AssetListing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetEnquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_listing_id' => [
                'required',
                'integer',
                Rule::exists('asset_listings', 'id')
                    ->where(
                        fn ($query) =>
                        $query->where('status', true)
                    ),
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'enquirer_type' => [
                'required',
                'string',
                Rule::in([
                    'Hotel Owner',
                    'Investor',
                    'Broker',
                    'Operator',
                    'Consultant',
                    'Dealer',
                    'Other',
                ]),
            ],

            'interest' => [
                'required',
                'string',
                Rule::in([
                    'Buy',
                    'Inspect',
                    'Lease',
                    'Partnership',
                    'Need Details',
                ]),
            ],

            'quantity_wanted' => [
                'nullable',
                'string',
                'max:150',
            ],

            'mobile' => [
                'required',
                'string',
                'max:25',
            ],

            'email' => [
                'required',
                'email',
                'max:190',
            ],

            'transport_support_needed' => [
                'nullable',
                'string',
                Rule::in([
                    'Yes',
                    'No',
                    'Maybe',
                ]),
            ],

            'timeline' => [
                'nullable',
                'string',
                Rule::in([
                    'Immediate',
                    'Within 1 Week',
                    'Within 1 Month',
                    'Planning Stage',
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ]);

        AssetEnquiry::create([
            'asset_listing_id' =>
                $validated['asset_listing_id'],

            'user_id' =>
                auth()->id(),

            'name' =>
                $validated['name'],

            'enquirer_type' =>
                $validated['enquirer_type'],

            'interest' =>
                $validated['interest'],

            'quantity_wanted' =>
                $validated['quantity_wanted'] ?? null,

            'mobile' =>
                $validated['mobile'],

            'email' =>
                $validated['email'],

            'transport_support_needed' =>
                $validated['transport_support_needed'] ?? null,

            'timeline' =>
                $validated['timeline'] ?? null,

            'notes' =>
                $validated['notes'] ?? null,

            'status' => 'New',
        ]);

        return back()->with(
            'success',
            'Your enquiry has been submitted successfully.'
        );
    }
}