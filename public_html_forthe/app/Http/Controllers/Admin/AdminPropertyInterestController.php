<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyInterest;
use Illuminate\Http\Request;

class AdminPropertyInterestController extends Controller
{
    /**
     * Display a listing of registered property interests for DataTables.
     */
    public function index()
    {
        $interests = PropertyInterest::with(['preferredState', 'preferredDistrict'])
            ->latest()
            ->get();

        return view('admin.property-interest.index', compact('interests'));
    }

    /**
     * Display the specified property interest details.
     */
    public function show(PropertyInterest $propertyInterest)
    {
        $propertyInterest->load(['preferredState', 'preferredDistrict', 'user']);

        return view('admin.property-interest.show', compact('propertyInterest'));
    }

    /**
     * Remove the specified property interest from storage.
     */
    public function destroy(PropertyInterest $propertyInterest)
    {
        $propertyInterest->delete();

        return redirect()
            ->route('property-interests.index')
            ->with('success', 'Registered interest deleted successfully.');
    }
}
