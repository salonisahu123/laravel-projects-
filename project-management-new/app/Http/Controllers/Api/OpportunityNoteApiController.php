<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OpportunityNote;
use App\Models\Activity;
use Illuminate\Http\Request;
use App\Models\LeadConverted;
use App\Models\Lead;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class OpportunityNoteApiController extends Controller
{
    
    
    
public function updateStatus($id, Request $request)
{
    $leadConverted = LeadConverted::findOrFail($id);
    $leadConverted->status = $request->status;

    // Store reason if lost
    if ($request->status === 'lost' && $request->has('reason')) {
        $leadConverted->lost_reason = $request->reason;
    }

    $leadConverted->save();

    // Only create user if status is won AND make_client is true
    if ($request->status === 'won' && $request->boolean('make_client')) {
        $lead = Lead::find($leadConverted->lead_id);
        $clientRole = Role::where('role_name', 'Client')->first();

        if (!$lead) {
            return response()->json(['success' => false, 'message' => 'Lead not found.'], 404);
        }

        if (User::where('email', $request->email)->exists()) {
            return response()->json(['success' => false, 'message' => 'User with this email already exists.'], 422);
        }

        $user = new User();
        $user->name      = $lead->name ?? $lead->company_name ?? 'Client';
        $user->email     = $request->email;
        $user->mobile_no = $lead->phone ?? '0000000000';
        $user->address   = $lead->address ?? '';
        $user->role_id   = $clientRole->id;
        $user->is_admin  = "CLI";
        $user->password  = Hash::make($request->password);
        $user->save();
    }
    


    return response()->json(['success' => true]);
}

    public function index(Request $request)
    {
        $notes = OpportunityNote::with('auth','leadConverted')
            ->where('lead_converted_id', $request->lead_converted_id)
            ->latest()
            ->get();
            
           

        return response()->json(['success' => true, 'data' => $notes]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lead_converted_id' => 'required|exists:lead_converteds,id',
            'auth_id' => 'required|exists:users,id',
            'note' => 'required|string',
        ]);

        $note = OpportunityNote::create($validated);
        
        Activity::create([
            'auth_id' => $request->auth_id,
            'owner_id' => $request->auth_id,
            'table_name' => 'lead_converteds',
            'table_id' => $note->lead_converted_id,
            'operation' => 'create',
            'description' => 'Note Created : ' . $note->note,
        ]);

        return response()->json(['success' => true, 'data' => $note]);
    }

    public function show($id)
    {
        $note = OpportunityNote::with('author')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $note]);
    }

    public function update(Request $request, $id)
    {
        $note = OpportunityNote::findOrFail($id);

        $validated = $request->validate([
            'note' => 'required|string',
        ]);

        $note->update($validated);

        return response()->json(['success' => true, 'data' => $note]);
    }

    public function destroy($id)
    {
        OpportunityNote::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
