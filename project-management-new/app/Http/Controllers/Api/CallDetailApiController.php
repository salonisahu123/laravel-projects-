<?php 
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CallDetail;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CallDetailApiController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required',
            'lead_converted_id' => 'required|exists:lead_converteds,id',
            'auth_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $callDetail = CallDetail::create($request->all());
        
         Activity::create([
            'auth_id' => $request->auth_id,
            'owner_id' => $request->auth_id,
            'table_name' => 'lead_converteds',
            'table_id' => $callDetail->lead_converted_id,
            'operation' => 'create',
            'description' => 'Call details Added: ' . $callDetail->subject,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Call detail created successfully.',
            'data' => $callDetail
        ]);
    }

    public function index(Request $request)
    {
        $request->validate([
            'lead_converted_id' => 'required|exists:lead_converteds,id'
        ]);

        $calls = CallDetail::where('lead_converted_id', $request->lead_converted_id)
            ->with('auth')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $calls
        ]);
    }

    public function update(Request $request, $id)
    {
        $call = CallDetail::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $call->update($request->only('subject', 'description', 'date', 'time'));
        
      

        return response()->json([
            'success' => true,
            'message' => 'Call detail updated successfully.',
            'data' => $call
        ]);
    }
    
    public function destroy($id)
{
    try {
        $call = CallDetail::findOrFail($id);

        // Optional: authorize that the user can delete it
        // if (auth()->id() !== $call->auth_id) {
        //     return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        // }
        
        Activity::create([
            'auth_id' => $call->auth_id,
            'owner_id' => $call->auth_id,
            'table_name' => 'lead_converteds',
            'table_id' => $call->lead_converted_id,
            'operation' => 'create',
            'description' => 'Call details deleted: ' . $call->subject,
        ]);

        $call->delete();
        
        

        return response()->json([
            'success' => true,
            'message' => 'Call detail deleted successfully.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error deleting call detail.',
            'error' => $e->getMessage()
        ], 500);
    }
}

}
