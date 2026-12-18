<?php

namespace App\Http\Controllers;

use App\Models\NewQcReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NewQcReportController extends Controller
{


// public function storeNewQC(Request $request, $company)
// {
//     // $request->validate([
//     //     'report_name.*'        => 'nullable|string|max:255',
//     //     'expiry_date.*'        => 'nullable|date',
//     //     'blood_group_name.*'   => 'nullable|string|max:50',
//     //     'report_file.*'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
//     // ]);
    
//     $request->validate([
//     'report_name'        => 'required|array|min:1',
//     'expiry_date'        => 'required|array|min:1',
//     'blood_group_name'   => 'required|array|min:1',
//     'report_file'        => 'required|array|min:1',

//     'report_name.*'      => 'required|string|max:255',
//     'expiry_date.*'      => 'required|date',
//     'blood_group_name.*' => 'required|string|max:50',
//     'report_file.*'      => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
// ]);


//     DB::transaction(function () use ($request) {

//         $totalRows = count($request->report_name ?? []);

//         for ($i = 0; $i < $totalRows; $i++) {

//             // ✅ Skip completely empty row
//             if (
//                 empty($request->report_name[$i]) &&
//                 empty($request->blood_group_name[$i]) &&
//                 empty($request->file("report_file.$i"))
//             ) {
//                 continue;
//             }

//             $filePath = null;

//             if ($request->hasFile("report_file.$i")) {
//                 $filePath = $request->file("report_file.$i")
//                     ->move(
//                         'assets/new-qc-reports',
//                         uniqid() . '_' . $request->file("report_file.$i")->getClientOriginalName()
//                     );
//             }

//             NewQcReport::create([
//                 'user_id'          => Auth::id(), // ✅ SECURE
//                 'report_name'      => $request->report_name[$i],
//                 'expiry_date'      => $request->expiry_date[$i] ?? null,
//                 'blood_group_name' => $request->blood_group_name[$i],
//                 'report_file'      => $filePath,
//             ]);
//         }
//     });

//     return back()->with('success', ' QC Reports saved successfully');
// }
public function storeNewQC(Request $request, $company)
{
    $rules = [
        'report_name'        => 'required|array|min:1',
        'expiry_date'        => 'required|array|min:1',
        'blood_group_name'   => 'required|array|min:1',

        'report_name.*'      => 'required|string|max:255',
        'expiry_date.*'      => 'required|date',
        'blood_group_name.*' => 'required|string|max:50',
    ];

    $messages = [
        'report_name.*.required'  => 'Report Name is required',
        'expiry_date.*.required'  => 'Expiry Date is required',
        'expiry_date.*.date'      => 'Expiry Date must be a valid date',
    ];

    if (is_array($request->input('report_name'))) {
        foreach (array_keys($request->input('report_name')) as $key) {
            $rules["report_file.$key"] = 'required|file|mimes:pdf,jpg,jpeg,png';
            $messages["report_file.$key.required"] = 'Report File is required';
            $messages["report_file.$key.mimes"] = 'Report File must be PDF or Image';
        }
    }

    $request->validate($rules, $messages);


    DB::transaction(function () use ($request) {

        foreach ($request->report_name as $i => $name) {

            $file = $request->file("report_file.$i");

            $filePath = $file->move(
                'assets/new-qc-reports',
                uniqid() . '_' . $file->getClientOriginalName()
            );

            NewQcReport::create([
                'user_id'          => Auth::id(),
                'report_name'      => $name,
                'expiry_date'      => $request->expiry_date[$i],
                'blood_group_name' => $request->blood_group_name[$i],
                'report_file'      => $filePath,
            ]);
        }
    });

    return back()->with('success', 'QC Reports saved successfully');
}


public function editNewQC($company, $id)
{
    $report = NewQcReport::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    return view('report-analytics.Legal-report.edit-new-qc', [
        'report'  => $report,
        'company' => $company,
    ]);
}


 public function updateNewQC(Request $request, $company, $id)
{
    $report = NewQcReport::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

  $request->validate(
    [
        'report_name' => 'required|string|max:255',
        'expiry_date' => 'required|date',
        'report_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
    ],
    [
        'report_name.required' => 'Report Name is required',
        'expiry_date.required' => 'Expiry Date is required',
        'expiry_date.date'     => 'Expiry Date must be a valid date',
        'report_file.mimes'    => 'Report File must be PDF or Image',
    ]
);


    $data = $request->only([
        'report_name',
        'expiry_date',
    ]);

    // 🔁 Replace file if uploaded
    if ($request->hasFile('report_file')) {

        if ($report->report_file && file_exists(public_path($report->report_file))) {
            unlink(public_path($report->report_file));
        }

        $data['report_file'] = $request->file('report_file')->move(
            'assets/new-qc-reports',
            uniqid() . '_' . $request->file('report_file')->getClientOriginalName()
        );
    }

    $report->update($data);

    return redirect()
        ->route('legal.report.index', $company)
        ->with('success', 'New QC Report updated successfully');
}

public function destroyNewQC($company, $id)
{
    $report = NewQcReport::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    if ($report->report_file && file_exists(public_path($report->report_file))) {
        unlink(public_path($report->report_file));
    }

    $report->delete();

    return back()->with('success', 'QC Report deleted successfully');
}


}
