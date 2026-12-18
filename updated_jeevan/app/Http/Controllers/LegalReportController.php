<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Role;
use App\Models\Calibration;
use App\Models\QcReport;
use App\Models\NewQcReport;
use App\Models\GovernmentApproval;
use App\Models\GovernmentApprovalType;
use App\Models\StaffDocument;

class LegalReportController extends Controller
{
    
    public function destroyQC($id)
{
    $qcReport = QcReport::where('id', $id)
        ->where('user_id', Auth::id()) // safety: delete only own record
        ->firstOrFail();

    $qcReport->delete();

    return back()->with('success', 'QC Report deleted successfully');
}

   
public function updateQC(Request $request, $company, $id)
{
    $qcReport = QcReport::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $request->validate([
        'cbc'                    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'culture_report'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'ffp_coagulation_factor' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    $data = [];

    if ($request->hasFile('cbc')) {
        if ($qcReport->cbc && file_exists(public_path($qcReport->cbc))) {
            unlink(public_path($qcReport->cbc));
        }

        $data['cbc'] = $request->file('cbc')
            ->move('assets/qc/cbc', uniqid().'_'.$request->file('cbc')->getClientOriginalName());
    }

    if ($request->hasFile('culture_report')) {
        if ($qcReport->culture_report && file_exists(public_path($qcReport->culture_report))) {
            unlink(public_path($qcReport->culture_report));
        }

        $data['culture_report'] = $request->file('culture_report')
            ->move('assets/qc/culture', uniqid().'_'.$request->file('culture_report')->getClientOriginalName());
    }

    if ($request->hasFile('ffp_coagulation_factor')) {
        if ($qcReport->ffp_coagulation_factor && file_exists(public_path($qcReport->ffp_coagulation_factor))) {
            unlink(public_path($qcReport->ffp_coagulation_factor));
        }

        $data['ffp_coagulation_factor'] = $request->file('ffp_coagulation_factor')
            ->move('assets/qc/ffp', uniqid().'_'.$request->file('ffp_coagulation_factor')->getClientOriginalName());
    }

    $qcReport->update($data);

    return redirect()
        ->route('legal.report.index', $company)
        ->with('success', 'QC Report updated successfully');
}


public function editQC($company,$id)
{
   
   $qcReport = QcReport::where('id', $id)
        ->where('user_id', Auth::id()) // safety: only own records
        ->firstOrFail();

    return view('report-analytics.Legal-report.edit-qc', [
        'approval' => $qcReport, 'company'=>$company ,
        
    ]);
}

        /* ================= STORE ================= */
    public function storeQC(Request $request, $company)
{
    $request->validate([
        'user_id'                  => 'required|exists:users,id',
        'blood_bank_name'          => 'nullable|string|max:255',

        'cbc.*'                    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'culture_report.*'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'ffp_coagulation_factor.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    DB::transaction(function () use ($request) {

        $totalRows = max(
            count($request->cbc ?? []),
            count($request->culture_report ?? []),
            count($request->ffp_coagulation_factor ?? [])
        );

        for ($i = 0; $i < $totalRows; $i++) {

            // Skip empty rows
            if (
                empty($request->file('cbc')[$i] ?? null) &&
                empty($request->file('culture_report')[$i] ?? null) &&
                empty($request->file('ffp_coagulation_factor')[$i] ?? null)
            ) {
                continue;
            }

            $cbcPath = null;
            $culturePath = null;
            $ffpPath = null;

            if ($request->hasFile("cbc.$i")) {
                $cbcPath = $request->file("cbc.$i")
                    ->move('assets/qc/cbc', uniqid().'_'.$request->file("cbc.$i")->getClientOriginalName());
            }

            if ($request->hasFile("culture_report.$i")) {
                $culturePath = $request->file("culture_report.$i")
                    ->move('assets/qc/culture', uniqid().'_'.$request->file("culture_report.$i")->getClientOriginalName());
            }

            if ($request->hasFile("ffp_coagulation_factor.$i")) {
                $ffpPath = $request->file("ffp_coagulation_factor.$i")
                    ->move('assets/qc/ffp', uniqid().'_'.$request->file("ffp_coagulation_factor.$i")->getClientOriginalName());
            }

            QcReport::create([
                'user_id'                => $request->user_id,
                'blood_bank_name'        => $request->blood_bank_name,
                'cbc'                    => $cbcPath,
                'culture_report'         => $culturePath,
                'ffp_coagulation_factor' => $ffpPath,
            ]);
        }
    });

    return redirect()->route('legal.report.index', ['company' => $company])->with('success', 'QC Report saved successfully');
}

    /* ================= INDEX ================= */
    public function index($company)
    {
        $user = Auth::user();

        $isSuperAdmin = strtolower($user->is_admin) === 'admin';
        $isRoleAdmin  = strtolower($user->role_id) === 'admin';

        $legalScope = $isSuperAdmin ? 'all'
            : ($isRoleAdmin ? 'bank'
            : ((\App\Helpers\PermissionHelper::check('legal_report_view_all') || \App\Helpers\PermissionHelper::check('qc_report_view_all')) ? 'all'
            : ((\App\Helpers\PermissionHelper::check('legal_report_view_bank') || \App\Helpers\PermissionHelper::check('qc_report_view_bank')) ? 'bank'
            : ((\App\Helpers\PermissionHelper::check('legal_report_view_own') || \App\Helpers\PermissionHelper::check('qc_report_view_own')) ? 'own' : 'none'))));

        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

        $governmentApprovals = GovernmentApproval::select('government_approvals.*')
            ->join('users', 'users.id', '=', 'government_approvals.blood_bank_id')
            ->with('type')
            ->when($legalScope === 'bank', function($q) use($userBank) {
                $q->whereRaw("LOWER(REPLACE(users.blood_bank_name,' ','')) = ?", [$userBank]);
            })
            ->when($legalScope === 'own', function($q) use($user) {
                $q->where('government_approvals.blood_bank_id', $user->id);
            })
            ->oldest('government_approvals.created_at')
            ->get();

        $staffDocuments = StaffDocument::select('staff_documents.*')
            ->join('users', 'users.id', '=', 'staff_documents.blood_bank_id')
            ->with(['user'])
            ->when($legalScope === 'bank', function($q) use($userBank) {
                $q->whereRaw("LOWER(REPLACE(users.blood_bank_name,' ','')) = ?", [$userBank]);
            })
            ->when($legalScope === 'own', function($q) use($user) {
                $q->where('staff_documents.blood_bank_id', $user->id);
            })
            ->oldest('staff_documents.created_at')
            ->get();
            
         $Calibrations = Calibration::select('calibrations.*')
            ->join('users', 'users.id', '=', 'calibrations.user_id')
            ->with(['user', 'role'])
            ->when($legalScope === 'bank', function($q) use($userBank) {
                $q->whereRaw("LOWER(REPLACE(users.blood_bank_name,' ','')) = ?", [$userBank]);
            })
            ->when($legalScope === 'own', function($q) use($user) {
                $q->where('calibrations.user_id', $user->id);
            })
            ->oldest('calibrations.created_at')
            ->get();    
            
        $QcReports = QcReport::select('qc_reports.*')
            ->join('users', 'users.id', '=', 'qc_reports.user_id')
            ->with(['user'])
            ->when($legalScope === 'bank', function($q) use($userBank) {
                $q->whereRaw("LOWER(REPLACE(users.blood_bank_name,' ','')) = ?", [$userBank]);
            })
            ->when($legalScope === 'own', function($q) use($user) {
                $q->where('qc_reports.user_id', $user->id);
            })
            ->oldest('qc_reports.created_at')
            ->get(); 
            
        $NewQcReports = NewQcReport::select('new_qc_reports.*')
            ->join('users', 'users.id', '=', 'new_qc_reports.user_id')
            ->with(['user'])
            ->when($legalScope === 'bank', function($q) use($userBank) {
                $q->whereRaw("LOWER(REPLACE(users.blood_bank_name,' ','')) = ?", [$userBank]);
            })
            ->when($legalScope === 'own', function($q) use($user) {
                $q->where('new_qc_reports.user_id', $user->id);
            })
            ->oldest('new_qc_reports.created_at')
            ->get();

        return view(
            'report-analytics.Legal-report.index',
            compact('company', 'governmentApprovals', 'staffDocuments','Calibrations','QcReports','NewQcReports')
        );
    }

    /* ================= CREATE ================= */
    public function create($company)
    {
        return view('report-analytics.Legal-report.create', [
            'approvalTypes' => GovernmentApprovalType::where('status', 1)->get(),
            'staffs' => User::whereHas('role', function ($q) {
                $q->where('role_name', 'Staff');
            })->get(),
            'roles' => Role::all(),
        ]);
    }

  
    /* ================= STORE ================= */
    // public function store(Request $request, $company)
    // {
    //     // ================= VALIDATION =================
    //     $request->validate([
    //         // Government approvals
    //         'govt.type.*'      => 'required|exists:government_approval_types,id',
    //         'govt.license.*'   => 'nullable|string|max:255',
    //         'govt.expiry.*'    => 'nullable|date',
    //         'govt.file.*'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',

     
    //     ]);

    //     DB::transaction(function () use ($request) {

    //         /* ================= GOVERNMENT APPROVALS ================= */
    //         if ($request->has('govt.type')) {
    //             foreach ($request->govt['type'] as $i => $typeId) {

    //                 if (!$typeId) {
    //                     continue;
    //                 }

    //                 $filePath = null;

    //                 if (!empty($request->govt['file'][$i])) {
    //                     $file = $request->govt['file'][$i];

    //                     $filename = uniqid() . '_' . $file->getClientOriginalName();
    //                     $file->move(
    //                         public_path('legal-doc/govt_approvals'),
    //                         $filename
    //                     );

    //                     $filePath = 'legal-doc/govt_approvals/' . $filename;
    //                 }

    //                 GovernmentApproval::updateOrCreate(
    //                     [
    //                         // unique condition
    //                         'created_by'        => auth()->id(),
    //                         'approval_type_id'  => $typeId,
    //                     ],
    //                     [
    //                         'license_number' => $request->govt['license'][$i] ?? null,
    //                         'expiry_date'    => $request->govt['expiry'][$i] ?? null,
    //                         'document_path'  => $filePath,
    //                         'blood_bank_id'  => auth()->id(),
    //                     ]
    //                 );
    //             }
    //         }

           
    //     });

    //     return back()->with('success', 'Legal Report saved successfully');
    // }
    public function store(Request $request, $company)
{
    $rules = [
        'govt.type'    => 'required|array|min:1',
        'govt.license' => 'required|array|min:1',
        'govt.expiry'  => 'required|array|min:1',

        'govt.type.*'    => 'required|exists:government_approval_types,id',
        'govt.license.*' => 'required|string|max:255',
        'govt.expiry.*'  => 'required|date',
    ];

    $messages = [
        'govt.type.*.required'    => 'Approval type is required',
        'govt.license.*.required' => 'License number is required',
        'govt.expiry.*.required'  => 'Expiry date is required',
    ];

    if (is_array($request->input('govt.type'))) {
        foreach (array_keys($request->input('govt.type')) as $key) {
            $rules["govt.file.$key"] = 'required|file|mimes:pdf,jpg,jpeg,png';
            $messages["govt.file.$key.required"] = 'Approval document is required';
            $messages["govt.file.$key.mimes"] = 'Document must be PDF or Image';
        }
    }

    $request->validate($rules, $messages);

    DB::transaction(function () use ($request) {

        foreach ($request->govt['type'] as $i => $typeId) {

            $file = $request->govt['file'][$i];
            $filename = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('legal-doc/govt_approvals'), $filename);

            GovernmentApproval::updateOrCreate(
                [
                    'created_by'       => auth()->id(),
                    'approval_type_id' => $typeId,
                ],
                [
                    'license_number' => $request->govt['license'][$i],
                    'expiry_date'    => $request->govt['expiry'][$i],
                    'document_path'  => 'legal-doc/govt_approvals/' . $filename,
                    'blood_bank_id'  => auth()->id(),
                ]
            );
        }
    });

    return redirect()->route('legal.report.index', ['company' => $company])->with('success', 'Legal Report saved successfully');
}

    // public function storeStaffDoc(Request $request, $company)
    // {
    //     // ================= VALIDATION =================
    //     $request->validate([
          
    //         // Staff documents
    //         'staff.user_id.*'  => 'nullable|exists:users,id',
    //         'staff.role_id.*'  => 'nullable',
    //         'staff.doc_type.*' => 'nullable|string|max:255',
    //         'staff.file.*'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    //     ]);

    //     DB::transaction(function () use ($request) {

        

    //         /* ================= STAFF DOCUMENTS ================= */
    //         if ($request->has('staff.user_id')) {
    //             foreach ($request->staff['user_id'] as $i => $userId) {

    //                 if (!$userId || empty($request->staff['file'][$i])) {
    //                     continue;
    //                 }

    //                 $file = $request->staff['file'][$i];

    //                 $filename = uniqid() . '_' . $file->getClientOriginalName();
    //                 $file->move(
    //                     public_path('legal-doc/staff_documents'),
    //                     $filename
    //                 );

    //                 $filePath = 'legal-doc/staff_documents/' . $filename;

    //                 StaffDocument::create([
    //                     'blood_bank_id' => auth()->id(),
    //                     'user_id'       => $userId,
    //                     'staff_name'  => $request->staff['staff_name'][$i] ?? null,
    //                     'role_id'       => $request->staff['role_id'][$i] ?? null,
    //                     'document_type' => $request->staff['doc_type'][$i] ?? null,
    //                     'document_path' => $filePath,
    //                     'created_by'    => auth()->id(),
    //                 ]);
    //             }
    //         }
    //     });

    //     return back()->with('success', 'Staff Document saved successfully');
    // }
    
    public function storeStaffDoc(Request $request, $company)
{
    $rules = [
        'staff.staff_name' => 'required|array|min:1',
        'staff.user_id'    => 'required|array|min:1',
        'staff.role_id'    => 'required|array|min:1',
        'staff.doc_type'   => 'required|array|min:1',

        'staff.staff_name.*' => 'required|string|max:255',
        'staff.user_id.*'    => 'required|exists:users,id',
        'staff.role_id.*'    => 'required|string|max:255',
        'staff.doc_type.*'   => 'required|string|max:255',
    ];

    $messages = [
        'staff.staff_name.*.required' => 'Staff name is required',
        'staff.role_id.*.required'   => 'Role is required',
        'staff.doc_type.*.required'  => 'Document type is required',
    ];

    if (is_array($request->input('staff.user_id'))) {
        foreach (array_keys($request->input('staff.user_id')) as $key) {
            $rules["staff.file.$key"] = 'required|file|mimes:pdf,jpg,jpeg,png';
            $messages["staff.file.$key.required"] = 'Document file is required';
            $messages["staff.file.$key.mimes"] = 'Document must be PDF or Image';
        }
    }

    $request->validate($rules, $messages);

    DB::transaction(function () use ($request) {

        foreach ($request->staff['user_id'] as $i => $userId) {

            $file = $request->staff['file'][$i];
            $filename = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('legal-doc/staff_documents'), $filename);

            StaffDocument::create([
                'blood_bank_id' => auth()->id(),
                'user_id'       => $userId,
                'staff_name'    => $request->staff['staff_name'][$i],
                'role_id'       => $request->staff['role_id'][$i],
                'document_type' => $request->staff['doc_type'][$i],
                'document_path' => 'legal-doc/staff_documents/' . $filename,
                'created_by'    => auth()->id(),
            ]);
        }
    });

    return redirect()->route('legal.report.index', ['company' => $company])->with('success', 'Staff Document saved successfully');
}



// public function storeCalibrationDoc(Request $request)
// {
//     $request->validate([
//         'machine_name.*'          => 'required|string|max:255',
//         'calibration_done_on.*'   => 'nullable|date',
//         'calibration_expiry.*'    => 'nullable|date',
//         'calibration_done_by.*'   => 'nullable|string|max:255',
//         'calibration_document.*'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
//     ]);

//     DB::transaction(function () use ($request) {

//         foreach ($request->machine_name as $i => $machineName) {

//             if (!$machineName) {
//                 continue;
//             }

//             $filePath = null;

//             if (!empty($request->calibration_document[$i])) {
//                 $file = $request->calibration_document[$i];
//                 $filename = uniqid() . '_' . $file->getClientOriginalName();

//                 $file->move(
//                     public_path('legal-doc/calibrations'),
//                     $filename
//                 );

//                 $filePath = 'legal-doc/calibrations/' . $filename;
//             }

//             Calibration::create([
//                 'machine_name'         => $machineName,
//                 'calibration_done_on'  => $request->calibration_done_on[$i] ?? null,
//                 'calibration_expiry'   => $request->calibration_expiry[$i] ?? null,
//                 'calibration_done_by'  => $request->calibration_done_by[$i] ?? null,
//                 'calibration_document' => $filePath,

//                 // ✅ AUTH USER DATA
//                 'blood_bank_id'        => auth()->id(),
//                 'user_id'              => auth()->id(),
//                 'role_id'              => auth()->user()->role_id ?? null,

//                 'blood_bank_name'      => auth()->user()->blood_bank_name ?? null,
//             ]);
//         }
//     });

//     return back()->with('success', 'Calibration data saved successfully');
// }
public function storeCalibrationDoc(Request $request, $company)
{
    $rules = [
        'machine_name'             => 'required|array|min:1',
        'calibration_done_on'      => 'required|array|min:1',
        'calibration_expiry'       => 'required|array|min:1',
        'calibration_done_by'      => 'required|array|min:1',

        'machine_name.*'           => 'required|string|max:255',
        'calibration_done_on.*'    => 'required|date',
        'calibration_expiry.*'     => 'required|date|after_or_equal:calibration_done_on.*',
        'calibration_done_by.*'    => 'required|string|max:255',
    ];

    $messages = [
        'machine_name.*.required'        => 'Machine Name is required',
        'calibration_done_on.*.required' => 'Calibration Done On date is required',
        'calibration_expiry.*.required'  => 'Calibration Expiry date is required',
        'calibration_done_by.*.required' => 'Calibration Done By is required',
    ];

    if (is_array($request->input('machine_name'))) {
        foreach (array_keys($request->input('machine_name')) as $key) {
            $rules["calibration_document.$key"] = 'required|file|mimes:pdf,jpg,jpeg,png';
            $messages["calibration_document.$key.required"] = 'Calibration Document is required';
            $messages["calibration_document.$key.mimes"] = 'Calibration Document must be PDF or Image';
        }
    }

    $request->validate($rules, $messages);

    DB::transaction(function () use ($request) {

        foreach ($request->machine_name as $i => $machineName) {

            $file = $request->file("calibration_document.$i");
            $filename = uniqid() . '_' . $file->getClientOriginalName();

            $file->move(
                public_path('legal-doc/calibrations'),
                $filename
            );

            Calibration::create([
                'machine_name'         => $machineName,
                'calibration_done_on'  => $request->calibration_done_on[$i],
                'calibration_expiry'   => $request->calibration_expiry[$i],
                'calibration_done_by'  => $request->calibration_done_by[$i],
                'calibration_document' => 'legal-doc/calibrations/' . $filename,

                'blood_bank_id'        => auth()->id(),
                'user_id'              => auth()->id(),
                'role_id'              => auth()->user()->role_id ?? null,
                'blood_bank_name'      => auth()->user()->blood_bank_name ?? null,
            ]);
        }
    });

    return redirect()->route('legal.report.index', ['company' => $company])->with('success', 'Calibration data saved successfully');
}


    /* ================= ADD APPROVAL TYPE (AJAX) ================= */
    public function storeApprovalType(Request $request, $company)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:government_approval_types,name',
        ]);

        $type = GovernmentApprovalType::create([
            'name'   => $request->name,
            'status' => 1,
        ]);

        return response()->json([
            'id'   => $type->id,
            'name' => $type->name,
        ]);
    }
    public function edit($company,$id)
{
   
    $approval = GovernmentApproval::with('type')->findOrFail($id);

    return view('report-analytics.Legal-report.edit-govt', [
        'approval' => $approval, 'company'=>$company ,
        'approvalTypes' => GovernmentApprovalType::where('status', 1)->get(),
    ]);
}
public function destroy( $company ,$id)
{
    $approval = GovernmentApproval::findOrFail($id);

    if ($approval->document_path && file_exists(public_path($approval->document_path))) {
        unlink(public_path($approval->document_path));
    }

    $approval->delete();

    return back()->with('success', 'Government approval deleted successfully');
}
public function editStaff($company ,$id)
{
    $staffDoc = StaffDocument::with(['user'])->findOrFail($id);

    return view('report-analytics.Legal-report.edit-staff', [
        'staffDoc' => $staffDoc,
        'staffs'   => User::all(),
        'roles'    => Role::all(),
        'company'=>$company
    ]);
}
public function destroyStaff($company , $id)
{
    $staffDoc = StaffDocument::findOrFail($id);

    if ($staffDoc->document_path && file_exists(public_path($staffDoc->document_path))) {
        unlink(public_path($staffDoc->document_path));
    }

    $staffDoc->delete();

    return back()->with('success', 'Staff document deleted successfully');
}
public function editCalibration($company , $id)
{
    $calibration = Calibration::findOrFail($id);

    return view('report-analytics.Legal-report.edit-calibration', [
        'calibration' => $calibration,'company'=>$company
    ]);
}
public function destroyCalibration($company , $id)
{
    $calibration = Calibration::findOrFail($id);

    if ($calibration->calibration_document && file_exists(public_path($calibration->calibration_document))) {
        unlink(public_path($calibration->calibration_document));
    }

    $calibration->delete();

    return back()->with('success', 'Calibration record deleted successfully');
}

public function update(Request $request, $company, $id)
{
   $request->validate(
        [
            'license_number' => 'required|string|max:255',
            'expiry_date'    => 'required|date',
            'document'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ],
        [
            'license_number.required' => 'License number is required',
            'expiry_date.required'    => 'Expiry date is required',
            'expiry_date.date'        => 'Expiry date must be a valid date',
            'document.mimes'          => 'Document must be PDF or Image',
        ]
    );

    $approval = GovernmentApproval::findOrFail($id);

    DB::transaction(function () use ($request, $approval) {

        if ($request->hasFile('document')) {

            // delete old file
            if ($approval->document_path && file_exists(public_path($approval->document_path))) {
                unlink(public_path($approval->document_path));
            }

            $file = $request->file('document');
            $filename = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('legal-doc/govt_approvals'), $filename);

            $approval->document_path = 'legal-doc/govt_approvals/' . $filename;
        }

        $approval->update([
            'license_number' => $request->license_number,
            'expiry_date'    => $request->expiry_date,
        ]);
    });

    return redirect()
        ->route('legal.report.index', ['company' => $company])
        ->with('success', 'Government approval updated successfully');
}
public function updateStaff(Request $request, $company, $id)
{
    $request->validate([
        'document_type' => 'nullable|string|max:255',
        'document'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    $staffDoc = StaffDocument::findOrFail($id);

    DB::transaction(function () use ($request, $staffDoc) {

        if ($request->hasFile('document')) {

            // delete old file
            if ($staffDoc->document_path && file_exists(public_path($staffDoc->document_path))) {
                unlink(public_path($staffDoc->document_path));
            }

            $file = $request->file('document');
            $filename = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('legal-doc/staff_documents'), $filename);

            $staffDoc->document_path = 'legal-doc/staff_documents/' . $filename;
        }

        $staffDoc->update([
            'document_type' => $request->document_type,
        ]);
    });

    return redirect()
        ->route('legal.report.index', ['company' => $company])
        ->with('success', 'Staff document updated successfully');
}
public function updateCalibration(Request $request, $company, $id)
{
    $request->validate([
        'machine_name'         => 'required|string|max:255',
        'calibration_done_on'  => 'required|date',
        'calibration_expiry'   => 'required|date',
        'calibration_done_by'  => 'required|string|max:255',
        'calibration_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
    ]);

    $calibration = Calibration::findOrFail($id);

    DB::transaction(function () use ($request, $calibration) {

        if ($request->hasFile('calibration_document')) {

            // delete old file
            if ($calibration->calibration_document && file_exists(public_path($calibration->calibration_document))) {
                unlink(public_path($calibration->calibration_document));
            }

            $file = $request->file('calibration_document');
            $filename = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('legal-doc/calibrations'), $filename);

            $calibration->calibration_document = 'legal-doc/calibrations/' . $filename;
        }

        $calibration->update([
            'machine_name'        => $request->machine_name,
            'calibration_done_on' => $request->calibration_done_on,
            'calibration_expiry'  => $request->calibration_expiry,
            'calibration_done_by' => $request->calibration_done_by,
        ]);
    });

    return redirect()
        ->route('legal.report.index', ['company' => $company])
        ->with('success', 'Calibration document updated successfully');
}


}
