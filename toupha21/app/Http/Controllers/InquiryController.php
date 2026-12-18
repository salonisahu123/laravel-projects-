<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * Store a new inquiry in the database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:50',
            'email'        => 'nullable|email|max:255',
            'location'     => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'category'     => 'nullable|string|max:255',
            'product_name' => 'nullable|string|max:255',
            'quantity'     => 'nullable|string|max:100',
            'budget'       => 'nullable|string|max:100',
            'message'      => 'nullable|string|max:2000',
        ]);

        $inquiry = Inquiry::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your proposal request has been saved successfully.',
                'data'    => $inquiry,
            ]);
        }

        return back()->with('success', 'Your proposal request has been submitted successfully! We will contact you within 2 hours.');
    }
}
