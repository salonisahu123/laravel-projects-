<?php

namespace App\Http\Controllers\Api;

use App\Models\Label;
use App\Models\Activity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class LabelController extends Controller
{
    // ==========================================
    // GET ALL LABELS
    // ==========================================
    public function index()
{
   
        $authUser = Auth::user();

        $labelsQuery = Label::with('company');

        // 🔥 company safety
        if ($authUser->is_admin != 'ADM') {
            $labelsQuery->where('company_id', $authUser->company_id);
        }

        $labels = $labelsQuery->get();

    return response()->json([
        'status' => true,
        'data' => $labels
    ]);
}

    // ==========================================
    // STORE LABEL
    // ==========================================
    public function store(Request $request)
{
    
    $validator = Validator::make($request->all(), [
        'label_name' => 'required|string|max:255',
        'table_name' => 'required|string|max:255',
        'color' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $user = Auth::user();

    $label = Label::create([
        'label_name' => $request->label_name,
        'table_name' => $request->table_name,
        'auth_id' => $user->id,              
        'company_id' => $user->company_id, 
        'color' => $request->color,
    ]);

    // Activity log
    Activity::create([
        'company_id' => Auth::user()->company_id,
        'auth_id' => Auth::id(),   
        'table_name' => 'labels',
        'table_id' => $label->id,
        'operation' => 'create',
        'description' => 'Created label: ' . $label->label_name,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Label created successfully',
        'data' => $label
    ], 201);
}

    // ==========================================
    // UPDATE LABEL
    // ==========================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'label_name' => 'required|string|max:255',
            'color' => 'required|string',
        ]);

        $label = Label::findOrFail($id);

        $oldName = $label->label_name;

        $label->update([
            'label_name' => $request->label_name,
            'color' => $request->color,
        ]);

        // ✅ ACTIVITY LOG
        Activity::create([
            'company_id' => Auth::user()->company_id,
            'auth_id' => Auth::id(),
            'table_name' => 'labels',
            'table_id' => $label->id,
            'operation' => 'update',
            'description' => 'Updated label: ' . $oldName . ' → ' . $label->label_name,
        ]);

        return response()->json([
            'status' => true
        ]);
    }

    // ==========================================
    // DELETE LABEL
    // ==========================================
    public function destroy($id)
    {
        $label = Label::findOrFail($id);

        $labelName = $label->label_name;

        // ✅ ACTIVITY LOG (BEFORE DELETE)
        Activity::create([
            'company_id' => Auth::user()->company_id,
            'auth_id' => Auth::id(),
            'table_name' => 'labels',
            'table_id' => $label->id,
            'operation' => 'delete',
            'description' => 'Deleted label: ' . $labelName,
        ]);

        $label->delete();

        return response()->json([
            'status' => true
        ]);
    }
}