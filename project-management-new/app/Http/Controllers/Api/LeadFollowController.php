<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;
use App\Models\LeadFollow;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // ✅ FIX ADDED
use Carbon\Carbon;

class LeadFollowController extends Controller
{
    public function store(Request $request)
    {
        $authUser = Auth::user();

        // USER VALIDATION
        $userQuery = User::where('id', $request->user_id);

        if ($authUser->is_admin != 'ADM') {
            $userQuery->where('company_id', $authUser->company_id);
        }

        $user = $userQuery->first();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // VALIDATION
        $data = $request->validate([
            'lead_id'      => 'required|integer|exists:leads,id',
            'description'  => 'nullable|string|max:2000',
            'follow_date'  => 'required|date',
            'follow_time'  => 'required|date_format:H:i',
        ]);

        // LEAD FETCH
        $leadQuery = Lead::where('id', $data['lead_id']);

        if ($authUser->is_admin != 'ADM') {
            $leadQuery->where('company_id', $authUser->company_id);
        }

        $lead = $leadQuery->firstOrFail();

        // IMPORTANT: correct lead owner from leads table
        $leadOwnerId = $lead->lead_owner_id;

        $scheduledAt = Carbon::parse($data['follow_date'].' '.$data['follow_time']);

        // CREATE FOLLOW
        $leadFollow = LeadFollow::create([
            'lead_id'        => $lead->id,
            'auth_id'        => $authUser->id,
            'lead_owner_id'  => $leadOwnerId, // ✅ FIX HERE
            'description'    => $data['description'] ?? null,
            'scheduled_at'   => $scheduledAt,
        ]);

        // ACTIVITY LOG
        Activity::create([
            'auth_id'    => $authUser->id,
            'company_id' => $authUser->company_id,
            'table_name' => 'lead_follows',
            'table_id'   => $leadFollow->id,
            'operation'  => 'create',
            'description'=> 'Follow-up scheduled for lead: '.($lead->name ?? 'N/A'),
        ]);

        return response()->json([
            'message' => 'Follow-up created successfully',
            'data'    => $leadFollow,
        ], 201);
    }
}