<?php

namespace App\Http\Controllers\DataCapture;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TdsChallan;

class TdsChallanController extends Controller
{
    public function index(Request $request)
    {
        $businessId = session('active_business_id', auth()->user()->active_business_id ?? 7);
        $financialYear = $request->input('financial_year', '2026-27');
        
        $months = [
            'APR' => '04', 'MAY' => '05', 'JUN' => '06', 
            'JUL' => '07', 'AUG' => '08', 'SEP' => '09', 
            'OCT' => '10', 'NOV' => '11', 'DEC' => '12', 
            'JAN' => '01', 'FEB' => '02', 'MAR' => '03'
        ];

        $startYear = (int) explode('-', $financialYear)[0];
        $endYear = $startYear + 1;

        $challans = [];
        foreach ($months as $monName => $monNum) {
            $year = in_array($monName, ['JAN', 'FEB', 'MAR']) ? $endYear : $startYear;
            $formattedMonth = $monName . '-' . $year;

            $challan = TdsChallan::firstOrCreate(
                [
                    'business_id' => $businessId,
                    'financial_year' => $financialYear,
                    'month' => $formattedMonth
                ]
            );

            $challans[] = $challan;
        }

        return view('admin.data_capture.tds_challans', compact('financialYear', 'challans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:tds_challans,id',
            'bsr_code' => 'nullable|string|max:50',
            'deposit_date' => 'nullable|date',
            'challan_serial' => 'nullable|string|max:50'
        ]);

        try {
            $challan = TdsChallan::findOrFail($request->id);
            $challan->update([
                'bsr_code' => $request->bsr_code,
                'deposit_date' => $request->deposit_date,
                'challan_serial' => $request->challan_serial
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Challan details saved successfully',
                'data' => $challan
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving data: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:tds_challans,id',
        ]);

        try {
            $challan = TdsChallan::findOrFail($request->id);
            $challan->update([
                'bsr_code' => null,
                'deposit_date' => null,
                'challan_serial' => null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Challan details removed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error removing data: ' . $e->getMessage()], 500);
        }
    }
}
