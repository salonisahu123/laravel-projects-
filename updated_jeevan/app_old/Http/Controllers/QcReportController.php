<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QcReport;
use Illuminate\Support\Facades\DB;

class QcReportController extends Controller
{
    /* ================= CREATE ================= */
    public function create($company)
    {
        return view('report-analytics.qc-report.create', compact('company'));
    }

    /* ================= STORE ================= */
    public function store(Request $request, $company)
    {
        $request->validate([
            'user_id'                    => 'required|exists:users,id',
            'blood_bank_name'            => 'nullable|string|max:255',
            'cbc.*'                      => 'nullable|string',
            'culture_report.*'           => 'nullable|string',
            'ffp_coagulation_factor.*'   => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {

            foreach ($request->cbc as $i => $val) {

                // Skip empty rows
                if (
                    empty($request->cbc[$i]) &&
                    empty($request->culture_report[$i]) &&
                    empty($request->ffp_coagulation_factor[$i])
                ) {
                    continue;
                }

                QcReport::create([
                    'user_id'                  => $request->user_id,
                    'blood_bank_name'          => $request->blood_bank_name,
                    'cbc'                      => $request->cbc[$i] ?? null,
                    'culture_report'           => $request->culture_report[$i] ?? null,
                    'ffp_coagulation_factor'   => $request->ffp_coagulation_factor[$i] ?? null,
                ]);
            }
        });

         return back()->with('success', 'QC Report saved successfully');
           
    }
}
