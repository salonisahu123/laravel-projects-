<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadStatus;

class LeadApiController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $sourceName = strtolower($request->source);

        $source = LeadSource::whereRaw('LOWER(source_name) = ?', [$sourceName])->first();
        
        $lead_source_id = $source ? $source->id : 2;

        $lead = Lead::create([

            'lead_type' => $request->lead_type ?? 'individual',

            'company_name' => $request->company_name,

            'name' => $request->name,

            'lead_status_id' => 15,

            'lead_owner_id' => $user->id,

            'lead_source_id' => $lead_source_id,

            'address' => $request->address,

            'city' => $request->city,

            'state' => $request->state ?? null,

            'district' => $request->district ?? null,

            'country' => 'India',

            'company_id' => $user->is_admin == 'ADM' ? null : $user->company_id,

            'auth_id' => $user->id,

            'phone' => $request->phone,

            'website' => $request->website,

            'description' => $request->description,

        ]);

        return response()->json([
            'status' => true,
            'message' => 'Lead Created Successfully',
            'data' => $lead
        ]);

    }
}