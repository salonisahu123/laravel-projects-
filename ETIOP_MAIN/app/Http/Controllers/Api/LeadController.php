<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use App\Models\ShopVisit;
use App\Models\Requirement;
use Illuminate\Support\Facades\Validator;


class LeadController extends Controller
{
    
    public function indexlead(Request $request)
{
    $shopId = $request->shop_id;

    $requirements = Requirement::with(['user', 'shop'])
                    ->where('shop_id', $shopId)
                    ->get();

    return response()->json($requirements);
}

    // Get all leads by user_id
    public function index($owner_id)
    {
        $leads = Lead::where('user_id', $owner_id)->latest()->get();

        return response()->json([
            'status' => true,
            'data' => $leads
        ]);
    }

    // Store new lead
 public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'owner_id' => 'required|exists:users,id',
        'name' => 'required|string|max:255',
        'mobile' => 'required|string|max:15',
        'message' => 'nullable|string',
        'location' => 'nullable|string|max:255',
        'next_follow_up_date' => 'nullable|date',
        'remark' => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    // 🔥 Proper mapping
    $lead = Lead::create([
        'user_id' => $request->owner_id,
        'customer_name' => $request->name,
        'mobile_number' => $request->mobile,
        'requirement' => $request->message,
        'location' => $request->location,
        'next_follow_up_date' => $request->next_follow_up_date,
        'remark' => $request->remark,
        'status' => 'new', // default
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Lead created successfully',
        'data' => $lead
    ]);
}

public function update(Request $request, $id)
{
    $lead = Lead::find($id);

    if (!$lead) {
        return response()->json([
            'status' => false,
            'message' => 'Lead not found'
        ], 404);
    }

    // 🔹 Validation
    $validator = Validator::make($request->all(), [
        'owner_id' => 'nullable|exists:users,id',
        'name' => 'nullable|string|max:255',
        'mobile' => 'nullable|string|max:15',
        'message' => 'nullable|string',
        'location' => 'nullable|string|max:255',
        'next_follow_up_date' => 'nullable|date',
        'remark' => 'nullable|string',
        'status' => 'nullable|string|max:50',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    // 🔥 Proper mapping update
    $lead->update([
        'user_id' => $request->owner_id ?? $lead->user_id,
        'customer_name' => $request->name ?? $lead->customer_name,
        'mobile_number' => $request->mobile ?? $lead->mobile_number,
        'requirement' => $request->message ?? $lead->requirement,
        'location' => $request->location ?? $lead->location,
        'next_follow_up_date' => $request->next_follow_up_date ?? $lead->next_follow_up_date,
        'remark' => $request->remark ?? $lead->remark,
        'status' => $request->status ?? $lead->status,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Lead updated successfully',
        'data' => $lead->fresh()
    ]);
}

    // Show single lead
    public function show($id)
    {
        $lead = Lead::find($id);

        if (!$lead) {
            return response()->json([
                'status' => false,
                'message' => 'Lead not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $lead
        ]);
    }

    // Update lead
    
    
    public function storeShopVisit(Request $request)
{
    $validator = Validator::make($request->all(), [
        'shop_id'  => 'required|exists:shops,id',
        'user_id'  => 'nullable|exists:users,id',
        'latitude' => 'nullable|string|max:100',
        'longitude'=> 'nullable|string|max:100',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status'  => false,
            'message' => 'Validation Error',
            'errors'  => $validator->errors()
        ], 422);
    }

    $visit = ShopVisit::create([
        'shop_id'    => $request->shop_id,
        'user_id'    => $request->user_id,
        'ip_address' => $request->ip(),
        'device'     => $request->userAgent(),
        'latitude'   => $request->latitude,
        'longitude'  => $request->longitude,
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Shop visit recorded successfully',
        'data'    => $visit
    ], 200);
}



    /* =====================================
       GET VISITS BY SHOP
    ===================================== */
  public function getShopVisits($shop_id)
{
    $visits = ShopVisit::with('user')
                ->where('shop_id', $shop_id)
                ->latest()
                ->get();

    $totalVisits = ShopVisit::where('shop_id', $shop_id)->count();

    $uniqueVisitors = ShopVisit::where('shop_id', $shop_id)
                        ->distinct('user_id')
                        ->count('user_id');

    return response()->json([
        'status' => true,
        'shop_id' => $shop_id,
        'total_visits' => $totalVisits,
        'unique_visitors' => $uniqueVisitors,
        'data' => $visits
    ]);
}
public function destroy($id)
{
    $lead = Lead::find($id);

    if (!$lead) {
        return response()->json([
            'status' => false,
            'message' => 'Lead not found'
        ], 404);
    }

    $lead->delete();

    return response()->json([
        'status' => true,
        'message' => 'Lead deleted successfully'
    ]);
}

}
