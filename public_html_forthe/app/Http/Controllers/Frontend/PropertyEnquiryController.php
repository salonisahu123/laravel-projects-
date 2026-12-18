<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PropertyAccessRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PropertyEnquiryController extends Controller
{
    public function store(Request $request)
{
    $validated = $request->validate([
        'property_listing_id' => [
            'required',
            'integer',
            'exists:property_listings,id',
        ],

        'full_name' => [
            'required',
            'string',
            'max:150',
        ],

        'company' => [
            'nullable',
            'string',
            'max:190',
        ],

        'role' => [
            'required',
            'string',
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

        'budget_range' => [
            'required',
            'string',
        ],

        'timeline' => [
            'required',
            'string',
        ],

        'funding_readiness' => [
            'required',
            'string',
        ],

        'hospitality_experience' => [
            'required',
            'string',
        ],

        'purpose' => [
            'nullable',
            'string',
            'max:3000',
        ],

        'nda_agreed' => [
            'required',
            'accepted',
        ],
    ]);

    $propertyEnquiry = PropertyAccessRequest::create([
        'property_listing_id' => $validated['property_listing_id'],
        'user_id' => auth()->id(),

        'full_name' => $validated['full_name'],
        'company' => $validated['company'] ?? null,
        'role' => $validated['role'],

        'mobile' => $validated['mobile'],
        'email' => $validated['email'],

        'budget_range' => $validated['budget_range'],
        'timeline' => $validated['timeline'],

        'funding_readiness' => $validated['funding_readiness'],
        'hospitality_experience' => $validated['hospitality_experience'],

        'purpose' => $validated['purpose'] ?? null,

        'nda_agreed' => true,

        'status' => 'New',
    ]);

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Your access request has been submitted successfully.',
            'id' => $propertyEnquiry->id,
        ], 201);
    }

    return back()->with(
        'success',
        'Your access request has been submitted successfully.'
    );
}
}