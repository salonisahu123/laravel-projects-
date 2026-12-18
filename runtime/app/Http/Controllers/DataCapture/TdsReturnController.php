<?php

namespace App\Http\Controllers\DataCapture;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TdsReturn;

class TdsReturnController extends Controller
{
    public function index(Request $request)
    {
        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);
        $financialYear = $request->input('financial_year', '2026-27');
        
        $quarters = ['Q1', 'Q2', 'Q3', 'Q4'];
        $returns = [];

        foreach ($quarters as $quarter) {
            $return = TdsReturn::firstOrCreate(
                [
                    'business_id' => $businessId,
                    'financial_year' => $financialYear,
                    'quarter' => $quarter
                ]
            );

            $returns[] = $return;
        }

        return view('admin.data_capture.tds_returns', compact('financialYear', 'returns'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:tds_returns,id',
            'receipt_number' => 'nullable|string|max:100'
        ]);

        try {
            $return = TdsReturn::findOrFail($request->id);
            $return->update([
                'receipt_number' => $request->receipt_number
            ]);

            return response()->json([
                'success' => true,
                'message' => 'TDS return receipt saved successfully',
                'data' => $return
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving data: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:tds_returns,id',
        ]);

        try {
            $return = TdsReturn::findOrFail($request->id);
            $return->update([
                'receipt_number' => null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'TDS return receipt removed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error removing data: ' . $e->getMessage()], 500);
        }
    }
}
