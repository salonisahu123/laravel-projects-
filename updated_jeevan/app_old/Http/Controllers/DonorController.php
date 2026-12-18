<?php

namespace App\Http\Controllers;
use App\Models\Donor;
use App\Helpers\PermissionHelper;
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

    /* =====================================================
     | Data Fetch
     ===================================================== */
    if ($canViewAll) {

        // SUPER ADMIN / FULL ACCESS
        $donors = Donor::where('status', 'active')->where('donor_type', '!=', 'IMPORT DATA')
    // ->where('donor_type', '!=', 'IMPORT DATA')
    ->orderBy('id', 'desc')
    ->get();


    } elseif ($canViewBank) {

        // BANK LEVEL ACCESS
        $donors = Donor::where('status', 'active')->where('donor_type', '!=', 'IMPORT DATA')
        // ->where('donor_type', '!=', 'IMPORT DATA')
            ->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            )
            ->orderBy('id', 'desc')
            ->get();

    } elseif ($canViewOwn) {

        // OWN RECORDS ONLY
        $donors = Donor::where('status', 'active')->where('donor_type', '!=', 'IMPORT DATA')
                        // ->where('donor_type', '!=', 'IMPORT DATA')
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
    $type    = $request->type;
    $donorId = $request->donor_id; // 👈 current donor (optional)

    $normalizedCompany = strtolower(str_replace(' ', '', $company));

    $bloodBank = User::whereRaw(
        "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
        [$normalizedCompany]
    )->firstOrFail();

    $year   = Carbon::now()->format('y');
    $prefix = $bloodBank->donor_id_prefix ?? 'PVB';

    // 🔹 Build prefix
    if ($type === 'A') {
        $searchPrefix = "{$prefix}{$year}-A";
    } elseif ($type === 'L') {
        $searchPrefix = "{$prefix}{$year}-L";
    } else {
        $searchPrefix = "{$prefix}{$year}-";
    }

    $likePattern = $searchPrefix . '_____';

    $query = DB::table('donors')
        ->whereRaw(
            "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
            [$normalizedCompany]
        )
        ->where('unique_number', 'LIKE', $likePattern);

    // 🔥 EXCLUDE current donor
    if (!empty($donorId)) {
        $query->where('id', '!=', $donorId);
    }

    $lastDonor = $query
        ->orderByRaw('CAST(RIGHT(unique_number, 5) AS UNSIGNED) DESC')
        ->first();

    $last = 0;
    if ($lastDonor && preg_match('/(\d{5})$/', $lastDonor->unique_number, $m)) {
        $last = (int) $m[1];
    }

    $next = str_pad($last + 1, 5, '0', STR_PAD_LEFT);

    return response()->json([
        'prefix'     => $searchPrefix,
        'nextNumber' => $next
    ]);
}

// public function create($company)
// {
//     $normalizedCompany = strtolower(str_replace(' ', '', $company));

//     // Get blood bank
//     $getBloodBank = User::whereRaw(
//         "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
//         [$normalizedCompany]
//     )->where('is_admin','!=','Staff')->first();

//     // Year (yy)
//     $year = Carbon::now()->format('y');

//     // Prefix like RBC, RBC-A, PVB-L
//     $prefix = $getBloodBank->donor_id_prefix ?? 'PVB';

//     // Full prefix for search (example: RBC25- or RBC25-A)
//     $searchPrefix = $prefix . $year;

//     // Get last donor for SAME blood bank AND SAME prefix
//     $lastDonor = DB::table('donors')
//         ->whereRaw(
//             "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
//             [$normalizedCompany]
//         )
//         ->where('unique_number', 'LIKE', $searchPrefix . '%')
//         ->orderByDesc('unique_number')
//         ->first();

//     if ($lastDonor && !empty($lastDonor->unique_number)) {

//         // Extract numeric part (last 5 digits)
//         preg_match('/(\d{5})$/', $lastDonor->unique_number, $matches);

//         $lastNumber = isset($matches[1]) ? (int)$matches[1] : 0;
//         $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);

//     } else {
//         // First donor for this prefix + blood bank
//         $nextNumber = '00001';
//     }

//     // Final Unique ID
//     $uniqueNo = $searchPrefix . $nextNumber;

//     $donor = null;
//     $step = null;

//     return view(
//         'donor.create',
//         compact('company', 'donor', 'uniqueNo', 'nextNumber', 'year', 'step', 'getBloodBank')
//     );
// }

public function create($company)
{
    $normalizedCompany = strtolower(str_replace(' ', '', $company));

    $getBloodBank = User::whereRaw(
        "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
        [$normalizedCompany]
    )
    ->where('is_admin', '!=', 'Staff')
    ->first();

    $year   = Carbon::now()->format('y');
    $prefix = $getBloodBank->donor_id_prefix ?? 'PVB';

    // 🔹 Normal donor prefix
    $searchPrefix = $prefix . $year . '-';
    $likePattern  = $searchPrefix . '_____'; // ONLY normal donors

    $lastDonor = DB::table('donors')
        ->whereRaw(
            "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
            [$normalizedCompany]
        )
        ->where('unique_number', 'LIKE', $likePattern)
        ->orderByDesc('unique_number')
        ->first();

    if ($lastDonor && !empty($lastDonor->unique_number)) {
        preg_match('/(\d{5})$/', $lastDonor->unique_number, $matches);
        $lastNumber = isset($matches[1]) ? (int)$matches[1] : 0;
        $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
    } else {
        $nextNumber = '00001';
    }

    // 🔹 Final ID
    $uniqueNo = $searchPrefix . $nextNumber;

    return view(
        'donor.create',
        compact('company', 'uniqueNo', 'nextNumber', 'year', 'getBloodBank')
    );
}




public function storeBasic(Request $request, $company)
{
    $validated = $request->validate([
        'prefix'          => 'required',
        'donor_type'      => 'required',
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
        'uniqueNo'        => 'required',
    ]);

    // --------------------------------------------------------
    // 🔥 90-DAY VALIDATION FOR LAST DONATION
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

   
// --------------------------------------------------------
// 🔥 Mobile number last 90 days check (same blood bank only)
// --------------------------------------------------------
$existingDonor = Donor::where('mobile', $request->mobile)
    ->where('blood_bank_name', $company) // 🔥 SAME BLOOD BANK ONLY
    ->orderBy('created_at', 'desc')
    ->first();

if ($existingDonor) {
    $daysDiff = \Carbon\Carbon::parse($existingDonor->created_at)->diffInDays(now());

    if ($daysDiff < 90) {
        return response()->json([
            'success' => false,
            'errors' => [
                'mobile' =>
                    "This mobile number is already registered in this blood bank on " .
                    $existingDonor->created_at->format('d-m-Y') .
                    ". Please wait 90 days before registering again."
            ]
        ], 422);
    }
}



    // Convert donor_for array → string
    $validated['donor_for'] = implode(',', $request->donor_for);

    $uniqueNumber = $request->uniqueNo;
    $validated['step'] = 'step1_done';

    // Save donor
    $donor = Donor::updateOrCreate(
        ['unique_number' => $uniqueNumber],
        array_merge($validated, ['unique_number' => $uniqueNumber])
    );

    DB::table('audit_logs')->insert([
        'user_name'       => auth()->user()->name ?? 'System',
        'blood_bank_name' => $company,
        'action'          => 'Created/Updated Donor',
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
    // $validated = $request->validate([
    //     'donor_id'        => 'required|integer|exists:donors,id',
    //     'blood_group'     => 'required|string|max:20',
    //     'weight'          => 'required|numeric',
    //     'hb'              => 'required|string|max:20',
    //     'technician_name' => 'required|string|max:100',
    //     'bp'              => 'required|string|max:20',
    //     'pulse'           => 'required|integer',
    //     'body_temp'       => 'required|numeric',
    //     'height'          => 'nullable|numeric',
    //     'arms_inspected'  => 'required|string|max:5',
    //     'post_tips'       => 'required|string|max:5',
    //     'medical_officer' => 'required|string|max:100',
    //     'apheresis_donor' => 'nullable|string|in:Yes,No',
    //     'vein_ok'         => 'nullable|string|max:5',
    //     'pre_screening'   => 'nullable|string|max:5',
    // ]);
    
    $validated = $request->validate([
    'donor_id'        => 'required|integer|exists:donors,id',
    'blood_group'     => 'required|string|max:20',

    // ✅ Weight (Kg): 45 - 140
    'weight'          => 'required|numeric|min:45|max:140',

    // ✅ HB: >12.5 (allow decimal)
    'hb'              => 'required',

    'technician_name' => 'required|string|max:100',

    // ✅ BP format: 110/70 to 150/100 (regex)
    'bp'              => [
        'required',
        'regex:/^(1[0-9]{2}|150)\/([6-9][0-9]|100)$/'
    ],

    // ✅ Pulse: 60 - 100
    'pulse'           => 'required|integer|min:60|max:100',

    // ✅ Body Temp: 36 - 38
    'body_temp'       => 'required|numeric|min:36|max:38',

    'height'          => 'nullable|numeric|min:100|max:220',

    'arms_inspected'  => 'required|string|in:Yes,No',
    'post_tips'       => 'required|string|in:Yes,No',
    'medical_officer' => 'required|string|max:100',
    'apheresis_donor' => 'nullable|string|in:Yes,No',
    'vein_ok'         => 'nullable|string|in:Yes,No',
    'pre_screening'   => 'nullable|string|in:Yes,No',
]);

    $donor = Donor::findOrFail($request->donor_id);

    $isApheresis = strtolower($request->apheresis_donor ?? '') === 'yes';

    /* ===============================
       Generate UNIQUE NUMBER (if needed)
       =============================== */

    if ($donor->unique_number === null || ($isApheresis && $donor->apheresis_donor == 'No')) {

        $normalizedCompany = strtolower(str_replace(' ', '', $company));

        $bloodBank = User::whereRaw(
            "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
            [$normalizedCompany]
        )->firstOrFail();

        $year   = Carbon::now()->format('y');
        $prefix = $bloodBank->donor_id_prefix ?? 'PVB';

        // SAME logic as getNextNumber()
        if ($isApheresis) {
            $searchPrefix = "{$prefix}{$year}-A";
        } else {
            $searchPrefix = "{$prefix}{$year}-";
        }

        $likePattern = $searchPrefix . '_____';

        $lastDonor = DB::table('donors')->where('id','!=',$request->donor_id)
            ->whereRaw(
                "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
                [$normalizedCompany]
            )
            ->where('unique_number', 'LIKE', $likePattern)
            ->orderByRaw('CAST(RIGHT(unique_number, 5) AS UNSIGNED) DESC')
            ->lockForUpdate()
            ->first();

        $last = 0;
        if ($lastDonor && preg_match('/(\d{5})$/', $lastDonor->unique_number, $m)) {
            $last = (int) $m[1];
        }

        $validated['unique_number'] =
            $searchPrefix . str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    }

    $validated['step'] = 'step2_done';

    DB::transaction(function () use ($donor, $validated) {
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
        // remove 'unique_number' from validation/update
    ]);

    $donorId = $request->donor_id;
    $donor = Donor::find($donorId);

    if (!$donor) {
        return response()->json([
            'success' => false,
            'message' => 'Donor not found.'
        ], 404);
    }

    // 🔹 DO NOT touch unique_number here
    // Remove it from $validated to ensure it is not updated
    unset($validated['unique_number']);
     $validated['step'] = 'completed';
    $donor->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Bag details updated successfully!',
        'donor' => $donor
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
                     ->with('success', 'Donor deleted successfully!');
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
            ->where('status', 'active');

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
