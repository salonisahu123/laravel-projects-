<?php

namespace App\Http\Controllers;
use App\Models\Donor;
use App\Helpers\PermissionHelper;
use App\Helpers\DonorUniqueNumberHelper;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class DonorController extends Controller
{
// public function print($company, $id) 
// {
//     $donor = Donor::findOrFail($id);

//     // Normalize company for matching
//     $normalizedCompany = strtolower(
//         preg_replace('/\s+/', '', $company)
//     );

//     // Match ignoring spaces + case
//     $getBloodBank = User::whereRaw("
//         LOWER(REPLACE(blood_bank_name, ' ', '')) = ?
//     ", [$normalizedCompany])->first();

//     return view('donor.print', compact('donor', 'company', 'getBloodBank'));
// }

public function printQr($company, $id) 
{
    $data = Donor::leftJoin('users', 'users.id', '=', 'donors.user_id')
        ->where('donors.id', $id)
        ->select(
            'donors.*',
            'users.id as blood_bank_id',
            'users.blood_bank_name',
            'users.authorize_person',
            'users.mobile',
            'users.email',
            'users.licence_no',
            'users.licence_expiry',
            'users.logo',
            'users.address'
        )
        ->firstOrFail();

    $donor = $data;        // donor fields
    $getBloodBank = $data; // blood bank fields in same object

    return view('donor.print', compact('donor', 'company', 'getBloodBank'));
}



public function print($company, $id) 
{
    $data = Donor::leftJoin('users', 'users.id', '=', 'donors.user_id')
        ->where('donors.id', $id)
        ->select(
            'donors.*',
            'users.id as blood_bank_id',
            'users.blood_bank_name',
            'users.authorize_person',
            'users.mobile',
            'users.email',
            'users.licence_no',
            'users.licence_expiry',
            'users.logo',
            'users.address'
        )
        ->firstOrFail();

    $donor = $data;        // donor fields
    $getBloodBank = $data; // blood bank fields in same object

    return view('donor.print', compact('donor', 'company', 'getBloodBank'));
}

public function printBarcode($company, $id) 
{
    $donor = Donor::findOrFail($id);

    // Audit Log
    \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Printed Barcode for Donor ID: ' . $donor->unique_number,
        'created_at'     => now()
    ]);

    return view('donor.barcode', compact('donor', 'company'));
}



public function index($company)
{
    $user = auth()->user();

    $company = strtolower(preg_replace('/\s+/', '', $company));
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    /* =====================================================
     | Permissions (SAME PATTERN AS loanDetailsIndex)
     ===================================================== */
    $canViewAll  = PermissionHelper::check('donor_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_view_own');

    $allowedSteps = ['completed', 'step1_done', 'step2_done', 'camp_stub'];

    /* =====================================================
     | Data Fetch
     ===================================================== */
    if ($canViewAll) {

        // SUPER ADMIN / FULL ACCESS
        $donors = Donor::where('status', 'active')
            ->where('donor_type', '!=', 'IMPORT DATA')
            ->whereIn('step', $allowedSteps)
            ->orderBy('id', 'desc')
            ->get();


    } elseif ($canViewBank) {

        // BANK LEVEL ACCESS
        $donors = Donor::where('status', 'active')
            ->where('donor_type', '!=', 'IMPORT DATA')
            ->whereIn('step', $allowedSteps)
            ->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            )
            ->orderBy('id', 'desc')
            ->get();

    } elseif ($canViewOwn) {

        // OWN RECORDS ONLY
        $donors = Donor::where('status', 'active')
            ->where('donor_type', '!=', 'IMPORT DATA')
            ->whereIn('step', $allowedSteps)
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

    } else {

        // NO ACCESS
        $donors = collect();
    }

    return view('donor.index', compact('donors', 'company'));
}


     public function voluntaryindex()
{
    $donors = Donor::whereRaw('LOWER(donor_type) = ?', [strtolower('VOLUNTARY')])
                    ->where('step', 'completed')
                    ->orderBy('id', 'desc')
                    ->get();

    return view('donor.voluntarydonor', compact('donors'));
}



// public function create($company)
// {
//     $normalizedCompany = strtolower(str_replace(' ', '', $company));

//     // Get blood bank details
//     $getBloodBank = User::whereRaw("
//         LOWER(REPLACE(blood_bank_name, ' ', '')) = ?
//     ", [$normalizedCompany])->first();

//     // Current year (yy format)
//     $year = Carbon::now()->format('y');

//     // 🔹 Get last donor entry for THIS blood bank
// $lastDonor = DB::table('donors')
//     ->whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [$normalizedCompany])
//     ->orderByDesc('id')
//     ->first();
   
// // If donor exists → get last 5 digits safely
// if ($lastDonor && !empty($lastDonor->unique_number)) {


//     $unique = $lastDonor->unique_number;


//     // Get last 5 digits only if numeric — otherwise reset
//     $lastNumber = intval(substr($unique, -5));

//     if ($lastNumber > 0) {
//         $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
//     } else {
//         $nextNumber = '00001'; // fallback if unique_no bad format
//     }
// }
// else 
// {
//     // First donor for this blood bank
//     $nextNumber = '00001';
// }


//     // Get prefix
//     $prefix = $getBloodBank->donor_id_prefix ?? 'PVB';

//     // Build final donor unique number
//     $uniqueNo = "{$prefix}{$year}-{$nextNumber}";

//     // For create form
//     $donor = null;
//     $step = null;


//     return view('donor.create', compact('company', 'donor', 'uniqueNo', 'nextNumber', 'year', 'step', 'getBloodBank'));
// }

// public function getNextNumber(Request $request, $company)
// {
//     $type = $request->type; // normal | A | L

//     $normalizedCompany = strtolower(str_replace(' ', '', $company));

//     $getBloodBank = User::whereRaw(
//         "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
//         [$normalizedCompany]
//     )->first();

//     $year   = Carbon::now()->format('y');
//     $prefix = $getBloodBank->donor_id_prefix ?? 'PVB';

//     // 🔹 Build prefix & LIKE condition
//     if ($type === 'A') {
//         $searchPrefix = "{$prefix}{$year}-A";
//         $likePattern  = $searchPrefix . '_____'; // A00001
//     } elseif ($type === 'L') {
//         $searchPrefix = "{$prefix}{$year}-L";
//         $likePattern  = $searchPrefix . '_____'; // L00001
//     } else {
//         $searchPrefix = "{$prefix}{$year}-";
//         $likePattern  = $searchPrefix . '_____'; // 00001 only
//     }

//     $lastDonor = DB::table('donors')
//         ->whereRaw(
//             "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
//             [$normalizedCompany]
//         )
//         ->where('unique_number', 'LIKE', $likePattern)
//         ->orderByDesc('unique_number')
//         ->first();

//     if ($lastDonor) {
//         preg_match('/(\d{5})$/', $lastDonor->unique_number, $m);
//         $last = isset($m[1]) ? (int)$m[1] : 0;
//         $next = str_pad($last + 1, 5, '0', STR_PAD_LEFT);
//     } else {
//         $next = '00001';
//     }

//     return response()->json([
//         'prefix'     => $searchPrefix,
//         'nextNumber' => $next
//     ]);
// }

public function getNextNumber(Request $request, $company)
{
    $type    = strtoupper(trim($request->type ?? ''));
    $donorId = $request->donor_id; // current donor (optional)

    $normalizedCompany = strtolower(str_replace(' ', '', $company));

    $bloodBank = User::whereRaw(
        "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
        [$normalizedCompany]
    )->firstOrFail();

    $year   = Carbon::now()->format('y');
    $prefix = $bloodBank->donor_id_prefix ?? 'PVB';
    $dashPrefix = "{$prefix}{$year}-";

    $typePrefix = '';
    $useIndependent = false;

    if ($type === 'A' || $type === 'APHERESIS') {
        $typePrefix = $bloodBank->apheresis_prefix ?? 'A';
        $useIndependent = (bool) ($bloodBank->apheresis_independent_sequence ?? false);
    } elseif ($type === 'C' || $type === 'CAMP') {
        $typePrefix = $bloodBank->camp_prefix ?? 'C';
    } elseif ($type === 'L' || $type === 'IMPORT' || $type === 'IMPORT DATA' || $type === 'BLOOD UPLOAD') {
        $importPrefix = $dashPrefix . ($bloodBank->import_prefix ?? 'L');
        $lastRecord = DB::table('donors')
            ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$normalizedCompany])
            ->where('unique_number', 'LIKE', $importPrefix . '%')
            ->orderByRaw('CAST(SUBSTRING(unique_number, ' . (strlen($importPrefix) + 1) . ') AS UNSIGNED) DESC')
            ->first();

        $lastNumber = 0;
        if ($lastRecord && preg_match('/(\d+)$/', $lastRecord->unique_number, $m)) {
            $lastNumber = (int) $m[1];
        }
        return response()->json([
            'prefix'     => $importPrefix,
            'nextNumber' => str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT)
        ]);
    } else {
        $typePrefix = $bloodBank->inhouse_prefix ?? 'I';
    }

    $finalPrefix = $dashPrefix . $typePrefix;

    if ($useIndependent && ($type === 'A' || $type === 'APHERESIS')) {
        $query = DB::table('donors')
            ->whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [$normalizedCompany])
            ->where('unique_number', 'LIKE', $finalPrefix . '%')
            ->where('step', 'completed');

        if (!empty($donorId)) {
            $query->where('id', '!=', $donorId);
        }

        $lastDonor = $query->orderByRaw('CAST(RIGHT(unique_number, 5) AS UNSIGNED) DESC')->first();
        $start = max(1, (int) ($bloodBank->apheresis_start_number ?? 1));
        $last = $start - 1;
        if ($lastDonor && preg_match('/(\d{5})$/', $lastDonor->unique_number, $m)) {
            $last = max($last, (int) $m[1]);
        }
        $next = str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    } else {
        // Continuous shared sequence across In-House and Camp
        $query = DB::table('donors')
            ->whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [$normalizedCompany])
            ->where('unique_number', 'LIKE', $dashPrefix . '%')
            ->where('step', 'completed');

        if ((bool) ($bloodBank->apheresis_independent_sequence ?? false)) {
            $aphPrefix = $bloodBank->apheresis_prefix ?? 'A';
            $query->where('unique_number', 'NOT LIKE', $dashPrefix . $aphPrefix . '%');
        }

        if (!empty($donorId)) {
            $query->where('id', '!=', $donorId);
        }

        $lastDonor = $query->orderByRaw('CAST(RIGHT(unique_number, 5) AS UNSIGNED) DESC')->first();
        $start = max(1, (int) ($bloodBank->donor_start_number ?? 1));
        $last = $start - 1;
        if ($lastDonor && preg_match('/(\d{5})$/', $lastDonor->unique_number, $m)) {
            $last = max($last, (int) $m[1]);
        }
        $next = str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    }

    return response()->json([
        'prefix'     => $finalPrefix,
        'nextNumber' => $next
    ]);
}

public function create(\Illuminate\Http\Request $request, $company)
{
    $normalizedCompany = strtolower(str_replace(' ', '', $company));
    $campBarcode = $request->input('camp_barcode');

    $getBloodBank = User::whereRaw(
        "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
        [$normalizedCompany]
    )
    ->where('is_admin', '!=', 'Staff')
    ->first();

    $year   = Carbon::now()->format('y');
    $prefix = $getBloodBank->donor_id_prefix ?? 'PVB';

    // Unique number is generated strictly upon completion in Step 3, unless a camp barcode was scanned
    $uniqueNo = !empty($campBarcode) ? $campBarcode : null;
    $nextNumber = null;

    return view(
        'donor.create',
        compact('company', 'uniqueNo', 'nextNumber', 'year', 'getBloodBank', 'campBarcode')
    );
}

public function scanCampBarcode(\Illuminate\Http\Request $request, $company)
{
    $barcode = trim($request->input('camp_barcode'));
    if (!$barcode) {
        return redirect()->back()->with('error', 'Please provide a barcode.');
    }

    $donor = \App\Models\Donor::where('unique_number', $barcode)
        ->whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [strtolower(str_replace(' ', '', $company))])
        ->first();

    if (!$donor) {
        return redirect()->back()->with('error', 'Barcode not found. Did you generate it first?');
    }

    if ($donor->step === 'camp_stub') {
        // It's a stub, let's complete registration
        return redirect()->route('donor.edit', ['company' => $company, 'id' => $donor->id])
                         ->with('success', 'Barcode scanned! Please complete the registration.');
    }

    // Already registered
    return redirect()->route('donor.show', ['company' => $company, 'id' => $donor->id])
                     ->with('success', 'This barcode is already registered.');
}

public function storeBasic(Request $request, $company)
{
    $validated = $request->validate([
        'prefix'          => 'required',
        'donor_type'      => 'required',
        'donor_id_proof'      => 'required',
        'first_name'      => ['required', 'regex:/^[A-Za-z\s]+$/'],
        'mobile'          => 'required|string|max:15',
        'dob'             => 'nullable|date',
        'age'             => 'required|integer|between:18,60',
        'age_type'        => 'required',
        'last_donated'    => 'nullable|date',
        'gender'          => 'required|string',
        'address'         => 'required',
        'profession'      => 'nullable',
        'donor_for'       => 'required|array|min:1',
        'donor_for.*'     => 'required|in:No,APHERESIS,WHOLE BLOOD,STEM CELL,ALL',
        'state'           => 'required',
        'district'        => 'required',
        'donor_approve'   => 'required',
        'counselling_by'  => 'required',
        'user_id'         => 'required',
        'blood_bank_name' => 'required',
        'uniqueNo'        => 'nullable',
    ]);

    // --------------------------------------------------------
    // 🔥 90-DAY VALIDATION FOR LAST DONATION
    // --------------------------------------------------------
    if ($request->last_donated) {
        $lastDonated = \Carbon\Carbon::parse($request->last_donated);
        $threeMonthsLater = $lastDonated->copy()->addMonths(3)->startOfDay();

        if (now()->startOfDay()->lt($threeMonthsLater)) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'last_donated' => 
                        "Donor last donated on " . $lastDonated->format('d-m-Y') . 
                        ". Minimum 3 months required before donating again."
                ]
            ], 422);
        }
    }

   
// --------------------------------------------------------
// 🔥 Mobile number last 90 days check (same blood bank only)
// --------------------------------------------------------
$existingDonor = Donor::where('mobile', $request->mobile)
    ->where('blood_bank_name', $company) // 🔥 SAME BLOOD BANK ONLY
    ->orderBy('created_at', 'desc')
    ->first();

if ($existingDonor) {
    $threeMonthsLater = \Carbon\Carbon::parse($existingDonor->created_at)->addMonths(3)->startOfDay();

    if (now()->startOfDay()->lt($threeMonthsLater)) {
        return response()->json([
            'success' => false,
            'errors' => [
                'mobile' =>
                    "This mobile number is already registered in this blood bank on " .
                    $existingDonor->created_at->format('d-m-Y') .
                    ". Please wait 3 months before registering again."
            ]
        ], 422);
    }
}

    // Convert donor_for array → string
    $validated['donor_for'] = implode(',', $request->donor_for);
    $validated['step'] = 'step1_done';

    // Unique number is NOT assigned at step 1. It is generated only after all 3 steps are complete.
    // If a camp barcode was passed, it can be preserved.
    $campBarcode = $request->camp_barcode ?? null;
    $donor = null;

    DB::transaction(function () use (&$donor, $validated, $campBarcode, $request) {
        if ($request->filled('donor_id')) {
            $existingDonor = Donor::find($request->donor_id);
            if ($existingDonor) {
                $dataToUpdate = $validated;
                // Preserve existing unique_number if already assigned (e.g. completed donor or camp barcode)
                if (!empty($existingDonor->unique_number)) {
                    $dataToUpdate['unique_number'] = $existingDonor->unique_number;
                } elseif (!empty($campBarcode)) {
                    $dataToUpdate['unique_number'] = $campBarcode;
                } else {
                    $dataToUpdate['unique_number'] = null;
                }

                // Do not downgrade step if donor was already beyond step 1
                if ($existingDonor->step === 'completed' || $existingDonor->step === 'step2_done') {
                    unset($dataToUpdate['step']);
                }

                $existingDonor->update($dataToUpdate);
                $donor = $existingDonor;
                return;
            }
        }

        // New donor registration draft (Step 1):
        // NO unique number is assigned until step 3 completion
        $dataToCreate = $validated;
        $dataToCreate['unique_number'] = !empty($campBarcode) ? $campBarcode : null;
        $donor = Donor::create($dataToCreate);
    });

    DB::table('audit_logs')->insert([
        'user_name'       => auth()->user()->name ?? 'System',
        'blood_bank_name' => $company,
        'action'          => 'Created/Updated Donor Step 1',
        'created_at'      => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Basic donor details saved successfully!',
        'donor'   => $donor,
    ]);
}



// public function updateMedical(Request $request, $company)
// {
   
//     $validated = $request->validate([
//         'donor_id'        => 'required|integer|exists:donors,id',
//         'blood_group'     => 'required|string|max:20',
//         'weight'          => 'required|numeric',
//         'hb'              => 'required|string|max:20',
//         'technician_name' => 'required|string|max:100',
//         'bp'              => 'required|string|max:20',
//         'pulse'           => 'required|integer',
//         'body_temp'       => 'required|numeric',
//         'height'          => 'nullable|numeric',
//         'arms_inspected'  => 'required|string|max:5',
//         'post_tips'       => 'required|string|max:5',
//         'medical_officer' => 'required|string|max:100',
//         'apheresis_donor' => 'nullable|string|in:Yes,No',
//         'vein_ok'         => 'nullable|string|max:5',
//         'pre_screening'   => 'nullable|string|max:5',
//     ]);

//     // ✅ Find donor safely
//     $donor = Donor::find($request->donor_id);

//     if (!$donor) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Donor not found.'
//         ], 404);
//     }

//     // ✅ Handle unique_number logic
//     $uniqueNumber = $donor->unique_number;
//     $isApheresis  = strtolower($request->apheresis_donor ?? '') === 'yes';

//     if ($isApheresis) {
//         // Add "-A" if not already present
//         if (!str_contains($uniqueNumber, '-A')) {
//             $uniqueNumber = str_contains($uniqueNumber, '-')
//                 ? str_replace('-', '-A', $uniqueNumber)
//                 : $uniqueNumber . '-A';
//         }
//     } else {
//         // Remove "-A" if it exists
//         $uniqueNumber = str_replace('-A', '', $uniqueNumber);
//     }

//     $validated['unique_number'] = $uniqueNumber;
//     $validated['step'] = 'step2_done';

//     // ✅ Update donor record
//     $donor->update($validated);

//     // ✅ Optional: Audit log
//     DB::table('audit_logs')->insert([
//         'user_name'       => auth()->user()->name ?? 'System',
//         'blood_bank_name' => $company,
//         'action'          => 'Updated Medical Details for Donor',
//         'created_at'      => now(),
//     ]);

//     return response()->json([
//         'success' => true,
//         'message' => 'Medical details updated successfully!',
//         'donor'   => $donor
//     ]);
// }


public function updateMedical(Request $request, $company)
{
    $validated = $request->validate([
        'donor_id'        => 'required|integer|exists:donors,id',
        'blood_group'     => 'required|string|max:20',
        'weight'          => 'required|numeric',
        'hb'              => 'required|string|max:20',
        'technician_name' => 'required|string|max:100',
       'bp' => [
    'required',
    'regex:/^\d{2,3}(\/\d{2,3})?$/'
],
        'pulse'           => 'required|integer',
        'body_temp'       => 'required|numeric',
        'height'          => 'nullable|numeric',
        'arms_inspected'  => 'required|string|max:5',
        'post_tips'       => 'required|string|max:5',
        'medical_officer' => 'required|string|max:100',
        'apheresis_donor' => 'nullable|string|in:Yes,No',
        'vein_ok'         => 'nullable|string|max:5',
        'pre_screening'   => 'nullable|string|max:5',
    ]);
//     $validated = $request->validate([
//     'donor_id'        => 'required|integer|exists:donors,id',
//     'blood_group'     => 'required|string|max:20',

//     // Weight between 45 - 140
//     'weight'          => 'required|numeric|between:45,140',

//     // HB greater than or equal to 12.5
//     'hb'              => 'required|numeric|min:12.5',

//     'technician_name' => 'required|string|max:100',

//     // BP between 120 - 150
//     'bp'              => 'required|integer|between:120,150',

//     // Pulse between 60 - 120
//     'pulse'           => 'required|integer|between:60,120',

//     'body_temp'       => 'required|numeric',
//     'height'          => 'nullable|numeric',
//     'arms_inspected'  => 'required|string|max:5',
//     'post_tips'       => 'required|string|max:5',
//     'medical_officer' => 'required|string|max:100',
//     'apheresis_donor' => 'nullable|string|in:Yes,No',
//     'vein_ok'         => 'nullable|string|max:5',
//     'pre_screening'   => 'nullable|string|max:5',
// ]);

    $donor = Donor::findOrFail($request->donor_id);

    $isApheresis = strtolower($request->apheresis_donor ?? '') === 'yes';

    DB::transaction(function () use ($donor, &$validated, $request, $company, $isApheresis) {
        // Only update unique_number if the donor was ALREADY completed and had a unique_number
        if ($donor->step === 'completed' && !empty($donor->unique_number)) {
            $hasApheresisUniqueNo = str_contains($donor->unique_number, '-A');
            $needsNewUniqueNo = ($isApheresis && !$hasApheresisUniqueNo) ||
                                (!$isApheresis && $hasApheresisUniqueNo);

            if ($needsNewUniqueNo) {
                $normalizedCompany = strtolower(str_replace(' ', '', $company));

                $bloodBank = User::whereRaw(
                    "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
                    [$normalizedCompany]
                )->firstOrFail();

                $validated['unique_number'] = DonorUniqueNumberHelper::generate(
                    $bloodBank,
                    $isApheresis ? 'APHERESIS' : ($donor->donor_type ?? 'INHOUSE')
                );
            }
        } else {
            // For incomplete registrations, unique_number remains null until Step 3
            if (empty($donor->unique_number)) {
                $validated['unique_number'] = null;
            }
        }

        // If switched from Apheresis to No, and existing bag_type was SDP, reset bag_type
        if (!$isApheresis && ($donor->bag_type === 'SDP_250' || str_contains($donor->bag_type ?? '', 'SDP'))) {
            $validated['bag_type'] = null;
            $validated['ml'] = null;
        }

        if ($donor->step !== 'completed') {
            $validated['step'] = 'step2_done';
        }

        $donor->update($validated);
    });

    DB::table('audit_logs')->insert([
        'user_name'       => auth()->user()->name ?? 'System',
        'blood_bank_name' => $company,
        'action'          => 'Updated Medical Details for Donor',
        'created_at'      => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Medical details updated successfully!',
        'donor'   => $donor
    ]);
}


public function updateBag(Request $request, $company)
{
    $validated = $request->validate([
        'donation_date' => 'nullable|date',
        'donation_time' => 'nullable',
        'bag_type'      => 'required|string|max:50',
        'manufacturer'  => 'required|string|max:100',
        'batch_number'  => 'required|string|max:100',
        'segment'       => 'required|string|max:100',
        'ml'            => 'required|string|max:100',
        'print_barcode' => 'nullable|string|max:3',
        'apheresis_donor'=> 'nullable|string|max:10', // optional
        'unique_number' => 'nullable|string|max:50', // allow manual override
    ]);

    $donorId = $request->donor_id;
    $donor = Donor::find($donorId);

    if (!$donor) {
        return response()->json([
            'success' => false,
            'message' => 'Donor not found.'
        ], 404);
    }

    // 🔹 Validate that SDP can ONLY be selected if donor is an Apheresis Donor
    $bagTypeUpper = strtoupper($request->bag_type);
    $isSdpBag = ($bagTypeUpper === 'SDP_250' || str_contains($bagTypeUpper, 'SDP'));
    $currentApheresis = $request->input('apheresis_donor', $donor->apheresis_donor ?? 'No');

    if ($isSdpBag && strtolower($currentApheresis) !== 'yes') {
        return response()->json([
            'success' => false,
            'message' => 'SDP bag type can only be selected for Apheresis Donors. Please set Apheresis Donor to "Yes" in Medical Details.',
            'errors' => [
                'bag_type' => ['SDP bag type requires Apheresis Donor to be "Yes".']
            ]
        ], 422);
    }

    // 🔹 Validate manual unique number duplicate check
    if ($request->filled('unique_number') && !str_contains($request->unique_number, 'Auto') && !str_contains($request->unique_number, '*****')) {
        $manualUnique = trim($request->unique_number);
        $duplicate = Donor::where('unique_number', $manualUnique)
            ->where('id', '!=', $donor->id)
            ->exists();
        if ($duplicate) {
            return response()->json([
                'success' => false,
                'message' => "The Unique Number '{$manualUnique}' is already registered in the Donor Register. Duplicate entry is not allowed.",
                'errors' => [
                    'unique_number' => ["The Unique Number '{$manualUnique}' already exists."]
                ]
            ], 422);
        }
    }

    // Check if this is the first time the donor is being marked as completed
    $isFirstTimeCompletion = ($donor->step !== 'completed');

    DB::transaction(function () use ($donor, &$validated, $request, $company, $currentApheresis) {
        // 🔥 GENERATE UNIQUE NUMBER ONLY ON FINAL STEP COMPLETION (IF NOT ALREADY ASSIGNED)
        if (empty($donor->unique_number)) {
            // If explicit unique_number passed and not a placeholder
            if ($request->filled('unique_number') && !str_contains($request->unique_number, 'Auto') && !str_contains($request->unique_number, '*****')) {
                $validated['unique_number'] = trim($request->unique_number);
            } else {
                $normalizedCompany = strtolower(str_replace(' ', '', $company));
                $bloodBank = User::whereRaw(
                    "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
                    [$normalizedCompany]
                )->first();

                $isApheresis = (strtolower($currentApheresis) === 'yes');
                $dType = $isApheresis ? 'APHERESIS' : ($donor->donor_type ?? 'INHOUSE');

                $validated['unique_number'] = DonorUniqueNumberHelper::generate($bloodBank, $dType);
            }
        } elseif ($request->filled('unique_number') && !str_contains($request->unique_number, 'Auto') && !str_contains($request->unique_number, '*****')) {
            $validated['unique_number'] = trim($request->unique_number);
        } else {
            unset($validated['unique_number']);
        }

        $validated['step'] = 'completed';

        // Set created_at and updated_at to the donation date and time from the form
        if (!empty($validated['donation_date'])) {
            $timeStr = !empty($validated['donation_time']) ? $validated['donation_time'] : Carbon::now()->format('H:i:s');
            if (strlen($timeStr) === 5) {
                $timeStr .= ':00';
            }
            try {
                $donationDateTime = Carbon::parse($validated['donation_date'] . ' ' . $timeStr);
                $donor->created_at = $donationDateTime;
                $donor->updated_at = $donationDateTime;
                $donor->timestamps = false;
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Error parsing donation date/time for timestamps: ' . $e->getMessage());
            }
        }

        $donor->fill($validated);
        $donor->save();
    });

    // ==========================================
    // Send Donor Thank You WhatsApp Message & Card (ONLY ONCE)
    // ==========================================
    if ($isFirstTimeCompletion) {
        $currentUser = auth()->user();
        
        // Resolve actual blood bank user if current user is staff
        $bloodBankUser = null;
        if (strtolower($currentUser->is_admin) === 'staff') {
            $bloodBankUser = \App\Models\User::whereRaw("REPLACE(LOWER(blood_bank_name), ' ', '') = ?", [str_replace(' ', '', strtolower($currentUser->blood_bank_name))])
                ->whereRaw("LOWER(is_admin) = 'blood_bank'")
                ->first();
        } else if (strtolower($currentUser->is_admin) === 'blood_bank') {
            $bloodBankUser = $currentUser;
        }

        // Verify all permissions and quota before sending
        if ($bloodBankUser && 
            $bloodBankUser->is_whatsapp_allowed && 
            ($bloodBankUser->share_donor_thankyou || $bloodBankUser->wa_thankyou_msg) && 
            $bloodBankUser->whatsapp_quota >= 1) 
        {
            $data = Donor::leftJoin('users', 'users.id', '=', 'donors.user_id')
                ->where('donors.id', $donor->id)
                ->select(
                    'donors.*',
                    'users.id as blood_bank_id',
                    'users.blood_bank_name',
                    'users.authorize_person',
                    'users.mobile',
                    'users.email',
                    'users.licence_no',
                    'users.licence_expiry',
                    'users.logo',
                    'users.address'
                )
                ->first();

            if ($data && $donor->mobile) {
                // Generate PDF using existing print view
                $pdf = Pdf::loadView('donor.print', [
                    'donor' => $data,
                    'company' => $company,
                    'getBloodBank' => $data
                ]);

                $pdfName = 'donor_card_' . $donor->unique_number . '_' . time() . '.pdf';
                $pdfPath = public_path('donor_cards/' . $pdfName);
                $pdf->save($pdfPath);

                // For Production, use actual public URL. (For testing on localhost, keeping the dummy image fallback)
                $actualPdfUrl = asset('donor_cards/' . $pdfName);
                $pdfUrl = "https://dummyimage.com/600x400/000/fff.jpg"; // Replace with $actualPdfUrl on live server
                
                $apiKey = '132906ec45da4aadb896c2e2698fa3e2';
                $url = "http://web.cloudwhatsapp.com/wapp/api/send";
                $message = "Dear {$donor->first_name},\nThank you for your noble gesture of blood donation at {$bloodBankUser->blood_bank_name}. Please find your Donor Card attached.";

                try {
                    $response = \Illuminate\Support\Facades\Http::get($url, [
                        'apikey' => $apiKey,
                        'mobile' => $donor->mobile,
                        'msg'    => $message,
                        'img1'   => $pdfUrl,
                        // Adding multiple common parameters for the Instance ID
                        'client_id'   => '919277478335:6',
                        'instance_id' => '919277478335:6',
                        'device_id'   => '919277478335:6',
                        'sender'      => '919277478335:6'
                    ]);
                    
                    if ($response->successful()) {
                        // Deduct Quota only if successfully sent
                        $bloodBankUser->whatsapp_quota -= 1;
                        $bloodBankUser->save();
                    }
                } catch (\Exception $e) {
                    // Log exception silently so registration still succeeds without breaking
                    \Illuminate\Support\Facades\Log::error('WhatsApp sending failed: ' . $e->getMessage());
                }
            }
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Donor registered successfully! Unique Number: ' . $donor->unique_number,
        'donor' => $donor
    ]);
}

public function saveSignature(Request $request)
{
    $request->validate([
        'donor_id'  => 'required|integer|exists:donors,id',
        'signature' => 'required|string',
    ]);

    $donor = Donor::findOrFail($request->donor_id);
    $base64Image = $request->signature;

    if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
        $base64Data = substr($base64Image, strpos($base64Image, ',') + 1);
        $type = strtolower($type[1]);

        if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image format.'
            ], 422);
        }

        $decodedImage = base64_decode($base64Data);

        if ($decodedImage === false) {
            return response()->json([
                'success' => false,
                'message' => 'Base64 decoding failed.'
            ], 422);
        }

        $folderPath = public_path('uploads/donor_signatures');
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        if (!empty($donor->signature) && file_exists(public_path($donor->signature))) {
            @unlink(public_path($donor->signature));
        }

        $fileName = 'donor_sign_' . $donor->id . '_' . time() . '.' . $type;
        file_put_contents($folderPath . '/' . $fileName, $decodedImage);

        $relativePath = 'uploads/donor_signatures/' . $fileName;
        $donor->signature = $relativePath;
        $donor->save();

        return response()->json([
            'success'   => true,
            'message'   => 'Donor signature saved successfully!',
            'signature' => asset($relativePath),
            'donor_id'  => $donor->id,
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'Invalid signature image data.'
    ], 422);
}

public function deleteSignature(Request $request)
{
    $request->validate([
        'donor_id' => 'required|integer|exists:donors,id',
    ]);

    $donor = Donor::findOrFail($request->donor_id);

    if (!empty($donor->signature) && file_exists(public_path($donor->signature))) {
        @unlink(public_path($donor->signature));
    }

    $donor->signature = null;
    $donor->save();

    return response()->json([
        'success'  => true,
        'message'  => 'Signature removed successfully.',
        'donor_id' => $donor->id,
    ]);
}


 public function edit($company, $donorId)
{
    // Fetch the donor by ID
    $donor = Donor::findOrFail($donorId);
    // Load states and districts from JSON file
    $jsonPath = public_path('assets/india-states-districts.json');
    $indiaData = json_decode(file_get_contents($jsonPath), true);

    // Get all states
    $states = array_column($indiaData['states'], 'state');

    // Get districts for the selected camp state
    $districts = [];
    foreach ($indiaData['states'] as $state) {
        if ($state['state'] === $donor->state) {
            $districts = $state['districts'];
            break;
        }
    }
    // Pass donor and company to the view
    return view('donor.edit', compact('donor', 'company', 'states', 'districts'));
}




public function update(Request $request, $company, $id)
{
    $validated = $request->validate([
        'donor_type'     => 'required|string',
           'donor_id_proof'      => 'required',
        'prefix'         => 'nullable|string|max:10',
        'first_name'     => ['required', 'regex:/^[A-Za-z\s]+$/'],
        'middle_name'    => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
        'last_name'      => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
        'dob'            => 'nullable|date',
        'age'            => 'required|integer|between:18,60',
        'age_type'       => 'required|string|in:year,month,day',
        'gender'         => 'required|string|max:10',
        'address'        => 'nullable|string|max:255',
        'mobile'         => 'required|string|max:15',
        'last_donated'   => 'nullable|date',
        'state'          => 'required',
        'district'       => 'required',
        'profession'     => 'nullable|string|max:100',
        'consent_sms'    => 'nullable|string|in:Yes,No',
        'consent_call'   => 'nullable|string|in:Yes,No',
        'donor_for'      => 'required|array|min:1',
        'donor_for.*'    => 'in:No,APHERESIS,WHOLE BLOOD,STEM CELL,ALL',
        'donor_approve'  => 'nullable|string|in:FIT,UNFIT',
        'counselling_by' => 'nullable|string|max:100',
    ]);

    // --------------------------------------------------------
    // 🔥 90-DAY RULE FOR LAST DONATED DATE
    // --------------------------------------------------------
    if ($request->last_donated) {

        $lastDonated = \Carbon\Carbon::parse($request->last_donated);
        $diffDays = $lastDonated->diffInDays(now());

        if ($diffDays < 90) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'last_donated' =>
                        "Donor last donated on " . $lastDonated->format('d-m-Y') .
                        ". Minimum 90 days required before donating again."
                ]
            ], 422);
        }
    }

    // Convert donor_for → string
    $validated['donor_for'] = implode(',', $request->donor_for);

    // Update donor
    $donor = Donor::findOrFail($id);
    $donor->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Basic donor details updated successfully!',
        'donor'   => $donor
    ]);
}


    public function show($company,$donorId)
    {
          // Fetch the donor by ID
    $donor = Donor::findOrFail($donorId);
        return view('donor.view',compact('donor','company'));
    }
    
//     public function destroy($company, $id)
// {
//     $donor = Donor::findOrFail($id);
//     $donor->delete();

//     \DB::table('audit_logs')->insert([
//         'user_name'      => auth()->user()->name ?? 'System',
//         'blood_bank_name'=> $company,
//         'action'         => 'Delete Donor',
//         'created_at'     => now()
//     ]);
    
//     return redirect()->route('donor.index', ['company' => $company])
//                      ->with('success', 'Donor deleted successfully!');
// }

public function destroy($company, $id)
{
    $donor = Donor::findOrFail($id);

    // 🔥 Instead of deleting → update status
    $donor->status = 'inactive';
    $donor->save();

    // 🔥 Log activity
    \DB::table('audit_logs')->insert([
        'user_name'      => auth()->user()->name ?? 'System',
        'blood_bank_name'=> $company,
        'action'         => 'Donor marked inactive',
        'created_at'     => now()
    ]);

    // 🔥 Redirect with success message
    return redirect()->route('donor.index', ['company' => $company])
                     ->with('success', 'Donor marked inactive successfully!');
}

/**
 * Pre-check status of donor before permanent deletion
 */
public function checkDeleteStatus($company, $id)
{
    $user = auth()->user();
    $isAdmin = (strtolower($user->is_admin ?? '') === 'admin' || strtolower($user->role_id ?? '') === 'admin');

    if (!$isAdmin) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized. Only admin can permanently delete a donor.'
        ], 403);
    }

    $donor = Donor::with([
        'donorJourneys',
        'donorJourneyComponentDatas',
        'bloodGroupStockDetails',
        'patientJourneyAllocations'
    ])->find($id);

    if (!$donor) {
        return response()->json([
            'success' => false,
            'message' => 'Donor record not found.'
        ], 404);
    }

    // 1. Check if ANY bag/component has been ISSUED to a patient
    $issuedAllocations = \App\Models\PatientJourneysAllocation::where('donor_id', $donor->id)
        ->where(function($q) {
            $q->where('allocation_status', 'issued')
              ->orWhereNotNull('bag_issue_by')
              ->orWhereNotNull('bag_issue_at');
        })
        ->get();

    $isIssued = $issuedAllocations->isNotEmpty();

    // 2. Check Allocation (even if not issued yet)
    $allAllocations = \App\Models\PatientJourneysAllocation::where('donor_id', $donor->id)->get();
    $hasAllocations = $allAllocations->isNotEmpty();

    // 3. Components count & details
    $components = \App\Models\DonorJourneyComponentsData::where('donor_id', $donor->id)->get();
    $componentNames = $components->pluck('component')->filter()->unique()->values()->all();

    // 4. Stock Details count
    $stockCount = \App\Models\DonorBloodGroupStockDetail::where('donor_id', $donor->id)->count();

    // 5. Donor Journey / Testing details
    $journeys = \App\Models\DonorJourney::where('donor_id', $donor->id)->get();
    $hasBloodGroupTesting = $journeys->whereNotNull('blood_group_validate_date')->isNotEmpty();
    $hasTtdTesting = $journeys->whereNotNull('ttd_validation_date')->isNotEmpty();

    // 6. Current Step label
    $stepMap = [
        'step1_done' => 'Draft (Step 1 - Basic Info Done)',
        'step2_done' => 'Draft (Step 2 - Medical Done)',
        'camp_stub'  => 'Camp Barcode Stub (Pending Details)',
        'completed'  => 'Completed (Blood Bag Collected)',
    ];
    $currentStep = $stepMap[$donor->step] ?? ucfirst($donor->step);

    return response()->json([
        'success' => true,
        'can_delete' => !$isIssued,
        'donor' => [
            'id' => $donor->id,
            'name' => trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? '')),
            'unique_number' => $donor->unique_number ?: 'N/A',
            'donor_type' => $donor->donor_type,
            'blood_group' => $donor->blood_group ?: 'Not Tested',
            'step' => $currentStep,
            'donation_date' => $donor->donation_date ? \Carbon\Carbon::parse($donor->donation_date)->format('d-m-Y') : 'N/A',
        ],
        'stages' => [
            'is_issued' => $isIssued,
            'issued_count' => $issuedAllocations->count(),
            'issued_bag_numbers' => $issuedAllocations->pluck('bag_issue_no_unique')->filter()->unique()->values()->all(),
            'has_allocations' => $hasAllocations,
            'allocation_count' => $allAllocations->count(),
            'components_created' => $components->isNotEmpty(),
            'components_count' => $components->count(),
            'components_list' => $componentNames,
            'stock_created' => ($stockCount > 0),
            'stock_count' => $stockCount,
            'bg_tested' => $hasBloodGroupTesting,
            'ttd_tested' => $hasTtdTesting,
        ]
    ]);
}

/**
 * Permanent (Hard) Delete a donor with safe cascade cleanup
 */
public function forceDestroy($company, $id)
{
    $user = auth()->user();
    $isAdmin = (strtolower($user->is_admin ?? '') === 'admin' || strtolower($user->role_id ?? '') === 'admin');

    if (!$isAdmin) {
        return redirect()->back()->with('error', 'Unauthorized. Only admin can permanently delete a donor.');
    }

    $donor = Donor::find($id);
    if (!$donor) {
        return redirect()->back()->with('error', 'Donor record not found.');
    }

    // Strict validation: Must NOT be issued to any patient
    $isIssued = \App\Models\PatientJourneysAllocation::where('donor_id', $donor->id)
        ->where(function($q) {
            $q->where('allocation_status', 'issued')
              ->orWhereNotNull('bag_issue_by')
              ->orWhereNotNull('bag_issue_at');
        })
        ->exists();

    if ($isIssued) {
        return redirect()->back()->with('error', 'Action Aborted: Cannot delete this donor because blood bag/component has already been ISSUED to a patient!');
    }

    $donorName = trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? ''));
    $uniqueNumber = $donor->unique_number ?: 'ID-' . $donor->id;

    \DB::transaction(function () use ($donor, $company, $user, $donorName, $uniqueNumber) {
        // 1. Remove Patient Journeys Allocations (non-issued)
        \App\Models\PatientJourneysAllocation::where('donor_id', $donor->id)->delete();

        // 2. Remove Blood Stock Details
        \App\Models\DonorBloodGroupStockDetail::where('donor_id', $donor->id)->delete();

        // 3. Remove Blood Bag Sub-components
        \App\Models\BloodGroupBagSubComponent::where('donor_id', $donor->id)->delete();

        // 4. Remove Components Data
        \App\Models\DonorJourneyComponentsData::where('donor_id', $donor->id)->delete();

        // 5. Remove Journeys, Journey Components & TTD tests
        $journeyIds = \App\Models\DonorJourney::where('donor_id', $donor->id)->pluck('id')->toArray();
        if (!empty($journeyIds)) {
            \App\Models\DonorJourneyTtdTest::whereIn('donor_journey_id', $journeyIds)->delete();
            \App\Models\DonorJourneyComponent::whereIn('donor_journey_id', $journeyIds)->delete();
            \App\Models\DonorJourney::whereIn('id', $journeyIds)->delete();
        }

        // 6. Delete digital signature file if exists
        if (!empty($donor->signature) && file_exists(public_path($donor->signature))) {
            @unlink(public_path($donor->signature));
        }

        // 7. Audit Log
        \DB::table('audit_logs')->insert([
            'user_name'      => $user->name ?? 'Admin',
            'blood_bank_name'=> $company,
            'action'         => 'PERMANENT DELETE: Donor ' . $donorName . ' (Unique No: ' . $uniqueNumber . ') and all un-issued components/stocks deleted.',
            'created_at'     => now()
        ]);

        // 8. Permanently Delete Donor Record
        $donor->delete();
    });

    return redirect()->route('donor.index', ['company' => $company])
                     ->with('success', 'Donor (' . $donorName . ') and associated journey/stock data have been permanently deleted successfully.');
}

// DonorController.php
// public function getAllDonors($company)
// {
//     $donors = Donor::select('id', 'first_name', 'middle_name', 'last_name','mobile')
//         ->orderBy('first_name')
//         ->get();

//     $formatted = $donors->map(function ($donor) {
//         return [
//             'id' => $donor->id,
//             'name' => trim($donor->first_name.' '.$donor->middle_name.' '.$donor->last_name),
//             'mobile' =>$donor->mobile
//         ];
//     });

//     return response()->json($formatted);
// }

// DonorController.php
public function getAllDonors($company)
{
    $user = auth()->user();

    // Normalize company & user bank
    $companyNormalized = strtolower(preg_replace('/\s+/', '', $company));
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    /* =====================================================
     | Permissions (SAME AS index)
     ===================================================== */
    $canViewAll  = PermissionHelper::check('donor_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_view_own');

    /* =====================================================
     | Base Query
     ===================================================== */
    $query = Donor::select(
                'id',
                'first_name',
                'middle_name',
                'last_name',
                'mobile'
            )
            ->where('donor_type', '!=', 'IMPORT DATA')
            ->where('status', 'active')
            ->where('step', 'completed');

    /* =====================================================
     | Apply Permissions
     ===================================================== */
    if ($canViewAll) {

        // No additional filter

    } elseif ($canViewBank) {

        $query->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        );

    } elseif ($canViewOwn) {

        $query->where('user_id', $user->id);

    } else {

        // No permission → return empty list
        return response()->json([]);
    }

    /* =====================================================
     | Fetch & Format
     ===================================================== */
    $donors = $query->orderBy('first_name')->get();

    $formatted = $donors->map(function ($donor) {
        return [
            'id'     => $donor->id,
            'name'   => trim(
                $donor->first_name . ' ' .
                $donor->middle_name . ' ' .
                $donor->last_name
            ),
            'mobile' => $donor->mobile,
        ];
    });

    return response()->json($formatted);
}


public function getDonorDetails($company, $id)
{
    $donor = Donor::findOrFail($id);
    return response()->json($donor);
}


}
