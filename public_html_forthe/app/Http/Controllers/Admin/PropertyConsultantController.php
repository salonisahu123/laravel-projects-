<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyConsultant;

class PropertyConsultantController extends Controller
{
    public function index()
    {
        $propertyConsultants = PropertyConsultant::with('user')
            ->withCount('propertyListings')
            ->latest()
            ->get();

        return view('admin.hotel-property.consultants.index', compact('propertyConsultants'));
    }
}