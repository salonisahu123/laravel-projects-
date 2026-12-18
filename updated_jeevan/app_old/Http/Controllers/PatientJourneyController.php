<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Models\PatientJourney;
use Illuminate\Http\Request;
use App\Models\Donor;
use App\Models\DonorJourney;
use App\Models\DonorJourneyComponent;
use App\Models\DonorJourneyComponentsData;
use App\Models\DonorJourneyTtdMethod;
use App\Models\DonorJourneyTtdBag;
use App\Models\DonorBloodStock;
use App\Models\PatientBloodAllocation;
use App\Models\PatientJourneysAllocation;
use App\Models\DonorBloodGroupStockDetail;
use App\Models\BloodGroupBagSubComponent;
use App\Models\DonorJourneyTtdTest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Helpers\PermissionHelper;

class PatientJourneyController extends Controller
{
public function ajaxNextSubName(Request $request)
{
    $bagBarcode = $request->bagbarcode;

    if (!$bagBarcode) {
        return response()->json(['error' => 'Missing barcode'], 400);
    }

    $next = $this->getNextSubName($bagBarcode);

    return response()->json(['next' => $next]);
}

public function markPatientCompleted($company, $patientId)
{
   
        // Find the patient's journey
        $patientJourney = PatientJourney::where('id', $patientId)->first();
         
        if (!$patientJourney) {
            return redirect()->back()->with('error', 'Patient journey not found.');
        }

        // Update status
        $patientJourney->status = 'completed';
        $patientJourney->save();

        return response()->json([
        'success' => true,
        'redirect' => route('patientIndex.view', $company),
        'message' => 'Patient Journey completed successfully!'
    ]);
    
}


public function patientIndex($company)
{
    $user = auth()->user();

    $company  = strtolower(preg_replace('/\s+/', '', $company));
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    /* =====================================================
     | Permissions
     ===================================================== */
    $canViewAll  = PermissionHelper::check('patient_journey_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('patient_journey_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('patient_journey_view_own');

    /* =====================================================
     | Base Query
     | - Patients whose journey is NOT completed
     ===================================================== */
    $patientQuery = Patient::whereDoesntHave('journeys', function ($q) {
        $q->where('status', 'completed');
    });

    /* =====================================================
     | Permission Scope
     ===================================================== */
    if ($canViewAll) {

        // no restriction

    } elseif ($canViewBank) {

        $patientQuery->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        );

    } elseif ($canViewOwn) {

        $patientQuery->where('user_id', $user->id);

    } else {

        // no permission
        $patientQuery->whereRaw('1 = 0');
    }

    /* =====================================================
     | Fetch Data
     ===================================================== */
    $getPatient = $patientQuery
        ->orderBy('id', 'desc')
        ->get();

    return view(
        'testing_serology.patient-journey.index',
        compact('getPatient', 'company')
    );
}


// public function patientIndex($company)
// {
//     $user = auth()->user();

//     $userBank = strtolower(str_replace(' ', '', $user->blood_bank_name));
//     $company  = strtolower(str_replace(' ', '', $company));

//     /**
//      * ------------------------------------------
//      * 1️⃣ SUPER ADMIN → VIEW ALL PATIENT JOURNEYS
//      * ------------------------------------------
//      */
//     if (strtolower($user->is_admin) === 'admin') 
//     {
//         $completedIds = PatientJourney::where('status', 'completed')->pluck('patient_id');

//         $getPatient = Patient::whereNotIn('id', $completedIds)
//             ->orderBy('id', 'desc')
//             ->get();

//         return view('testing_serology.patient-journey.index', compact('getPatient', 'company'));
//     }

//     /**
//      * ---------------------------------------------------
//      * 2️⃣ BLOOD BANK ADMIN → VIEW OWN BANK PATIENTS ONLY
//      * ---------------------------------------------------
//      */
//     if (strtolower($user->role_id) === 'admin')
//     {
//         $completedIds = PatientJourney::where('status', 'completed')->pluck('patient_id');

//         $getPatient = Patient::whereNotIn('id', $completedIds)
//             ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
//             ->orderBy('id', 'desc')
//             ->get();

//         return view('testing_serology.patient-journey.index', compact('getPatient', 'userBank'));
//     }

//     /**
//      * ------------------------------------------
//      * 3️⃣ STAFF → NO PERMISSION ENTRY → NO ACCESS
//      * ------------------------------------------
//      */
//     if (!$user->permission) 
//     {
//         return view('testing_serology.patient-journey.index', [
//             'getPatient' => collect(),
//             'company' => $userBank
//         ]);
//     }

//     /**
//      * ------------------------------------------
//      * 4️⃣ STAFF → patient_journey_view_all
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('patient_journey_view_all')) 
//     {
//         $completedIds = PatientJourney::where('status', 'completed')->pluck('patient_id');

//         $getPatient = Patient::whereNotIn('id', $completedIds)
//             ->orderBy('id', 'desc')
//             ->get();

//         return view('testing_serology.patient-journey.index', compact('getPatient', 'userBank'));
//     }

//     /**
//      * ------------------------------------------
//      * 5️⃣ STAFF → patient_journey_view_bank
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('patient_journey_view_bank')) 
//     {
//         $completedIds = PatientJourney::where('status', 'completed')->pluck('patient_id');

//         $getPatient = Patient::whereNotIn('id', $completedIds)
//             ->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
//             ->orderBy('id', 'desc')
//             ->get();

//         return view('testing_serology.patient-journey.index', compact('getPatient', 'userBank'));
//     }

//     /**
//      * ------------------------------------------
//      * 6️⃣ STAFF → patient_journey_view_own
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('patient_journey_view_own')) 
//     {
//         $completedIds = PatientJourney::where('status', 'completed')->pluck('patient_id');

//         $getPatient = Patient::whereNotIn('id', $completedIds)
//             ->where('user_id', $user->id)
//             ->orderBy('id', 'desc')
//             ->get();

//         return view('testing_serology.patient-journey.index', compact('getPatient', 'userBank'));
//     }

//     /**
//      * ------------------------------------------
//      * 7️⃣ NO PERMISSION → SHOW NOTHING
//      * ------------------------------------------
//      */
//     return view('testing_serology.patient-journey.index', [
//         'getPatient' => collect(),
//         'company' => $userBank
//     ]);
// }

public function showCompletedPatients($company, $id)
{
    /* =====================================================
     | Normalize Company
     ===================================================== */
    $company = strtolower(preg_replace('/\s+/', '', $company));

    /* =====================================================
     | Fetch Patient WITH Completed Journey
     ===================================================== */
    $patient = Patient::where('id', $id)
        ->whereHas('journeys', function ($q) {
            $q->where('status', 'completed');
        })
        ->with([

            // Only completed journeys
            'journeys' => function ($q) {
                $q->where('status', 'completed')
                  ->orderBy('id', 'desc');
            },

            // All related tables
            'components',
            'bagSubComponents',
            'allocations',
            'journeyAllocations'
       

        ])
        ->firstOrFail();

    /* =====================================================
     | View
     ===================================================== */
    return view(
        'report-analytics.completed-journey.patientjourney.view',
        compact('patient', 'company')
    );
}



public function CompletedPatientIndex($company)
{
    $user = auth()->user();

    $company  = strtolower(preg_replace('/\s+/', '', request('company')));
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    /* =====================================================
     | Permissions (SAME STYLE AS DONOR)
     ===================================================== */
    $canViewAll  = PermissionHelper::check('patient_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('patient_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('patient_view_own');

    /* =====================================================
     | Base Query
     | - ONLY completed journeys
     | - ONLY single journey patient
     ===================================================== */
    $patientQuery = Patient::whereHas('journeys', function ($q) {
            $q->where('status', 'completed');
        })
        ->has('journeys', '=', 1);

    /* =====================================================
     | Permission Scope
     ===================================================== */
    if ($canViewAll) {

        // no restriction

    } elseif ($canViewBank) {

        $patientQuery->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        );

    } elseif ($canViewOwn) {

        $patientQuery->where('user_id', $user->id);

    } else {

        // no access
        $patientQuery->whereRaw('1 = 0');
    }

    /* =====================================================
     | Fetch with Relations
     ===================================================== */
    $getPatient = $patientQuery
        ->with([
            'journeys',
            'components',
            'bagSubComponents',
            'allocations',
            'journeyAllocations',
        ])
        ->orderBy('id', 'desc')
        ->get();

    return view(
        'report-analytics.completed-journey.patientjourney.index',
        compact('getPatient', 'company')
    );
}



private function getNextSubName($bagBarcode)
{
    // Get all existing suffixes for this bag, any patient
    $existing = BloodGroupBagSubComponent::where('bagbarcode', $bagBarcode)
        ->where('component_name', 'LIKE', $bagBarcode . '-%')
        ->pluck('component_name')
        ->toArray();

    if (empty($existing)) {
        return $bagBarcode . '-A';
    }

    // Extract suffixes (A, B, C, Z, AA...)
    $suffixes = array_map(function ($name) use ($bagBarcode) {
        return substr($name, strlen($bagBarcode) + 1);
    }, $existing);

    // Convert all suffixes to numbers (A=1, B=2, ..., Z=26, AA=27, ...)
    $numbers = array_map(function ($suffix) {
        $n = 0;
        $len = strlen($suffix);
        for ($i = 0; $i < $len; $i++) {
            $n = $n * 26 + (ord($suffix[$i]) - 64);
        }
        return $n;
    }, $suffixes);

    $next = max($numbers) + 1;

    // Convert number back to letter sequence
    $newSuffix = '';
    while ($next > 0) {
        $next--; 
        $newSuffix = chr(65 + ($next % 26)) . $newSuffix;
        $next = intdiv($next, 26);
    }

    return $bagBarcode . '-' . $newSuffix;
}

// public function patientCreate($company, Request $request)
// {
//     // ⭐ Neonate Mother–Baby Blood Group Compatibility
//     $neonateCompatibility = [

//     // 🔴 Mother O+
//     'O+' => [
//         'A+' => 'O+',
//         'B+' => 'O+',
//         'O+' => 'O+',
//         'AB+' => 'O+',

//         'A-' => 'O-',
//         'B-' => 'O-',
//         'O-' => 'O-',
//         'AB-' => 'O-',
//     ],

//     // 🔴 Mother A+
//     'A+' => [
//         'A+' => 'A+',
//         'O+' => 'O+',
//         'B+' => 'O+',
//         'AB+' => 'A+',

//         'A-' => 'A-',
//         'O-' => 'O-',
//         'B-' => 'O-',
//         'AB-' => 'A-',
//     ],

//     // 🔴 Mother B+
//     'B+' => [
//         'B+' => 'B+',
//         'O+' => 'O+',
//         'A+' => 'O+',
//         'AB+' => 'B+',

//         'B-' => 'B-',
//         'O-' => 'O-',
//         'A-' => 'O-',
//         'AB-' => 'B-',
//     ],

//     // 🔴 Mother AB+
//     'AB+' => [
//         'A+' => 'A+',
//         'B+' => 'B+',
//         'AB+' => 'AB+',
//         'O+' => 'O+',

//         'A-' => 'A-',
//         'B-' => 'B-',
//         'AB-' => 'AB-',
//         'O-' => 'O-',
//     ],

//     // 🔴 Mother O-
//     'O-' => [
//         'A+' => 'O-',
//         'A-' => 'O-',
//         'B+' => 'O-',
//         'B-' => 'O-',
//         'O+' => 'O-',
//         'O-' => 'O-',
//         'AB+' => 'O-',
//         'AB-' => 'O-',
//     ],

//     // 🔴 Mother A-
//     'A-' => [
//         'A+' => 'A-',
//         'A-' => 'A-',
//         'O+' => 'O-',
//         'O-' => 'O-',
//         'B+' => 'O-',
//         'B-' => 'O-',
//         'AB+' => 'A-',
//         'AB-' => 'A-',
//     ],

//     // 🔴 Mother B-
//     'B-' => [
//         'B+' => 'B-',
//         'B-' => 'B-',
//         'O+' => 'O-',
//         'O-' => 'O-',
//         'A+' => 'O-',
//         'A-' => 'O-',
//         'AB+' => 'B-',
//         'AB-' => 'B-',
//     ],

//     // 🔴 Mother AB-
//     'AB-' => [
//         'A+' => 'A-',
//         'A-' => 'A-',
//         'B+' => 'B-',
//         'B-' => 'B-',
//         'AB+' => 'AB-',
//         'AB-' => 'AB-',
//         'O+' => 'O-',
//         'O-' => 'O-',
//     ],

//     // 🔴 Bombay Blood Group Mother
//     'BombO' => [
//         'O+' => 'BombO',
//         'A+' => 'BombO',
//         'B+' => 'BombO',
//         'AB+' => 'BombO',
//         'O-' => 'BombO',
//         'A-' => 'BombO',
//         'B-' => 'BombO',
//         'AB-' => 'BombO',
//     ],
// ];



//     $patientComponentsByBase = collect();
//     $allAvailableBags = collect();
//     $blood_bag_available = collect();

//     $patientId = $request->query('patient');
//     $patient = null;
//     $PatientJourney = null;
//     $currentStep = 1;

//     if ($patientId) {

//         // ⭐ Fetch Patient + Components
//         $patient = Patient::with('components')->find($patientId);

//         // ⭐ Fetch Patient Journey
//         $PatientJourney = PatientJourney::where('patient_id', $patientId)
//             ->with('allocations.subComponent','allocations.componentData','allocations.donor')
//             ->first();

//         // ⭐ Determine current step
//         if ($PatientJourney) {
//             $statusStepMap = [
//                 'step1_done' => 2,
//                 'step2_done' => 3,
//                 'step3_done' => 4,
//                 'step4_done' => 5,
//                 'step5_done' => 6,
//                 'step6_done' => 7,
//                 'completed'  => 7,
//             ];
//             $currentStep = $statusStepMap[$PatientJourney->status] ?? 1;
//         }

//         // ⭐ Build Patient Component Map (PRBC, FFP, etc.)
//         if ($patient && $patient->components->isNotEmpty()) {
//             foreach ($patient->components as $comp) {
//                 $compName = strtoupper(trim($comp->component ?? $comp->name ?? ''));
//                 preg_match('/^[A-Z]+/', $compName, $m);
//                 $base = $m[0] ?? $compName;

//                 $quantity = (int)($comp->quantity ?? 1);

//                 for ($i = 0; $i < $quantity; $i++) {
//                     $patientComponentsByBase->put(
//                         $base,
//                         $patientComponentsByBase->get($base, collect())->push([
//                             'name'   => $compName,
//                             'volume' => (float)($comp->volume ?? 0),
//                             'quantity_index' => $i + 1,
//                         ])
//                     );
//                 }
//             }
//         }

//         // ⭐ Determine FINAL BLOOD GROUP (NEONATE Logic)
//         $finalBloodGroup = $PatientJourney->blood_group ?? null;

//         if (
//             $PatientJourney &&
//             $PatientJourney->request_type === 'NEONATE' &&
//             !empty($PatientJourney->mother_blood_group) &&
//             !empty($PatientJourney->blood_group)
//         ) {
//             $motherBG = $PatientJourney->mother_blood_group;
//             $babyBG   = $PatientJourney->blood_group;

//             if (isset($neonateCompatibility[$motherBG][$babyBG])) {
//                 $finalBloodGroup = $neonateCompatibility[$motherBG][$babyBG];
//             }
//         }

//         // ⭐ Fetch Available Blood Bags Using FINAL BLOOD GROUP
//         if ($PatientJourney && !empty($finalBloodGroup)) {

//             $bloodStock = DonorBloodStock::where('blood_group_name', $finalBloodGroup)->first();

//             if ($bloodStock) {

//                 $allocatedBagIds = PatientJourneysAllocation::pluck('donor_blood_group_stock_details_id')->toArray();

//                 $stockDetails = DonorBloodGroupStockDetail::with([
//                         'componentData' => fn($q) => $q->whereDate('expired_date', '>=', now()),
//                         'bloodStock:id,blood_group_name',
//                         'donor:id,first_name,last_name,segment'
//                     ])
//                     ->where('blood_stock_id', $bloodStock->id)
//                     ->where('status', 'available')
//                     ->get();
                    
                    

//                 if ($stockDetails->isNotEmpty()) {
//                     $allAvailableBags = $stockDetails->map(function ($detail) {
//                         $componentData = $detail->componentData;
//                         $componentName = strtoupper(trim($componentData->component ?? ''));
//                         preg_match('/^[A-Z]+/', $componentName, $m);
//                         $base = $m[0] ?? $componentName;

//                         return [
//                             'stock_detail_id'   => $detail->id,
//                             'bagbarcode'        => $componentData->bagbarcode ?? null,
//                             'blood_group'       => $detail->bloodStock->blood_group_name ?? null,
//                             'segment'           => $detail->donor->segment ?? null,
//                             'expired_date'      => $componentData->expired_date ?? null,
//                             'component_data_id' => $componentData->id ?? null,
//                             'component_name'    => $componentName,
//                             'base'              => $base,
//                             'mb_vol'            => (float)($componentData->mb_vol ?? 0),
//                             'available_vol'     => (float)($componentData->available_vol ?? 0),
//                         ];
//                     })
//                     ->filter(fn($bag) => $bag['available_vol'] > 0)
//                     ->sortBy(fn($b) => \Carbon\Carbon::parse($b['expired_date']))
//                     ->values();
//                 }

//                 $blood_bag_available = $allAvailableBags;
//             }
//         }
//     }

//     return view('testing_serology.patient-journey.create', compact(
//         'patient',
//         'company',
//         'PatientJourney',
//         'currentStep',
//         'blood_bag_available',
//         'allAvailableBags',
//         'patientComponentsByBase',
//         'company'
//     ));
// }
public function patientCreate($company, Request $request)
{
    /* ============================================================
     | Neonate Mother–Baby Blood Group Compatibility
     ============================================================ */
    $neonateCompatibility = [

    /* =========================
     | Mother O+
     ========================= */
    'O+' => [
        'O+'  => 'O+',
        'A+'  => 'O+',
        'B+'  => 'O+',
        'AB+' => 'O+',
        'O-'  => 'O-',
        'A-'  => 'O-',
        'B-'  => 'O-',
        'AB-' => 'O-',
    ],

    /* =========================
     | Mother O-
     ========================= */
    'O-' => [
        'O+'  => 'O-',
        'A+'  => 'O-',
        'B+'  => 'O-',
        'AB+' => 'O-',
        'O-'  => 'O-',
        'A-'  => 'O-',
        'B-'  => 'O-',
        'AB-' => 'O-',
    ],

    /* =========================
     | Mother A+
     ========================= */
    'A+' => [
        'A+'  => 'A+',
        'O+'  => 'O+',
        'B+'  => 'O+',
        'AB+' => 'A+',
        'A-'  => 'A-',
        'O-'  => 'O-',
        'B-'  => 'O-',
        'AB-' => 'A-',
    ],

    /* =========================
     | Mother A-
     ========================= */
    'A-' => [
        'A+'  => 'A-',
        'O+'  => 'O-',
        'B+'  => 'O-',
        'AB+' => 'A-',
        'A-'  => 'A-',
        'O-'  => 'O-',
        'B-'  => 'O-',
        'AB-' => 'A-',
    ],

    /* =========================
     | Mother B+
     ========================= */
    'B+' => [
        'B+'  => 'B+',
        'O+'  => 'O+',
        'A+'  => 'O+',
        'AB+' => 'B+',
        'B-'  => 'B-',
        'O-'  => 'O-',
        'A-'  => 'O-',
        'AB-' => 'B-',
    ],

    /* =========================
     | Mother B-
     ========================= */
    'B-' => [
        'B+'  => 'B-',
        'O+'  => 'O-',
        'A+'  => 'O-',
        'AB+' => 'B-',
        'B-'  => 'B-',
        'O-'  => 'O-',
        'A-'  => 'O-',
        'AB-' => 'B-',
    ],

    /* =========================
     | Mother AB+
     ========================= */
    'AB+' => [
        'A+'  => 'A+',
        'B+'  => 'B+',
        'O+'  => 'O+',
        'AB+' => 'AB+',
        'A-'  => 'A-',
        'B-'  => 'B-',
        'O-'  => 'O-',
        'AB-' => 'AB-',
    ],

    /* =========================
     | Mother AB-
     ========================= */
    'AB-' => [
        'A+'  => 'A-',
        'B+'  => 'B-',
        'O+'  => 'O-',
        'AB+' => 'AB-',
        'A-'  => 'A-',
        'B-'  => 'B-',
        'O-'  => 'O-',
        'AB-' => 'AB-',
    ],

    /* =========================
     | Bombay Blood Group
     ========================= */
    'BombO' => [
        'O+'  => 'BombO',
        'A+'  => 'BombO',
        'B+'  => 'BombO',
        'AB+' => 'BombO',
        'O-'  => 'BombO',
        'A-'  => 'BombO',
        'B-'  => 'BombO',
        'AB-' => 'BombO',
    ],
];


    /* ============================================================
     | Initial State
     ============================================================ */
    $patientId               = $request->query('patient');
    $patient                 = null;
    $PatientJourney          = null;
    $currentStep             = 1;

    $patientComponentsByBase = collect();
    $allAvailableBags        = collect();
    $blood_bag_available     = collect();

    /* ============================================================
     | Process Patient
     ============================================================ */
    if (!$patientId) {
        return view('testing_serology.patient-journey.create', compact(
            'patient','company','PatientJourney','currentStep',
            'blood_bag_available','allAvailableBags','patientComponentsByBase'
        ));
    }

    /* ---------------- Patient & Journey ---------------- */
    $patient = Patient::with('components')->find($patientId);

    $PatientJourney = PatientJourney::where('patient_id', $patientId)
        ->with('allocations.subComponent','allocations.componentData','allocations.donor')
        ->first();

    /* ---------------- Current Step ---------------- */
    if ($PatientJourney) {
        $statusStepMap = [
            'step1_done' => 2,'step2_done' => 3,'step3_done' => 4,
            'step4_done' => 5,'step5_done' => 6,'step6_done' => 7,
            'completed'  => 7,
        ];
        $currentStep = $statusStepMap[$PatientJourney->status] ?? 1;
    }

    /* ---------------- Patient Components ---------------- */
    // if ($patient && $patient->components->isNotEmpty()) {
    //     foreach ($patient->components as $component) {
    //         $componentName = strtoupper(trim($component->component ?? $component->name ?? ''));
    //         preg_match('/^[A-Z]+/', $componentName, $m);
    //         $base = $m[0] ?? $componentName;

    //         for ($i = 0; $i < (int)($component->quantity ?? 1); $i++) {
    //             $patientComponentsByBase->put(
    //                 $base,
    //                 $patientComponentsByBase->get($base, collect())->push([
    //                     'name' => $componentName,
    //                     'volume' => (float)($component->volume ?? 0),
    //                     'quantity_index' => $i + 1,
    //                 ])
    //             );
    //         }
    //     }
    // }
    
    if ($patient && $patient->components->isNotEmpty()) {
    foreach ($patient->components as $component) {

        $componentName = strtoupper(trim($component->component ?? $component->name ?? ''));

        // Extract leading code (letters only)
        preg_match('/^[A-Z]+/', $componentName, $m);
        $base = $m[0] ?? $componentName;

        // Normalize rules
        if (
            $base === 'WB' ||                      // WB alone
            preg_match('/^WHB[_-]/', $componentName) // WHB_ or WHB-
        ) {
            $base = 'WHB';
        }

        for ($i = 0; $i < (int)($component->quantity ?? 1); $i++) {
            $patientComponentsByBase->put(
                $base,
                $patientComponentsByBase->get($base, collect())->push([
                    'name' => $componentName,
                    'volume' => (float)($component->volume ?? 0),
                    'quantity_index' => $i + 1,
                ])
            );
        }
    }
}


    /* ============================================================
     | FINAL BLOOD GROUP LOGIC (SAFE)
     ============================================================ */
   $allowedBloodGroups = [];

if ($PatientJourney && $PatientJourney->blood_group) {
    $allowedBloodGroups = [$PatientJourney->blood_group];
}

if (
    $PatientJourney &&
    $patient->request_type == 'NEONATE' &&
    $PatientJourney->mother_blood_group &&
    $PatientJourney->blood_group
) {
    $motherBG = $PatientJourney->mother_blood_group;
    $babyBG   = $PatientJourney->blood_group;

    if (isset($neonateCompatibility[$motherBG][$babyBG])) {
        $allowedBloodGroups = [$neonateCompatibility[$motherBG][$babyBG]];
    }
}


    /* ============================================================
     | BLOOD BAG AVAILABILITY
     ============================================================ */
    if (!empty($allowedBloodGroups)) {

        $user = auth()->user();
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

        $canViewAll  = PermissionHelper::check('blood_stock_view_all')
                        || strtolower($user->is_admin) === 'admin';

        $canViewBank = PermissionHelper::check('blood_stock_view_bank')
                        || strtolower($user->role_id) === 'admin';

        $canViewOwn  = PermissionHelper::check('blood_stock_view_own');

       $stockQuery = DonorBloodGroupStockDetail::with([
        'componentData' => fn ($q) => $q
            ->whereDate('expired_date', '>=', now()),
        'bloodStock:id,blood_group_name',
        'donor:id,first_name,last_name,segment,blood_bank_name,user_id'
    ])
    ->whereHas('bloodStock', function ($q) use ($allowedBloodGroups) {
        $q->whereIn('blood_group_name', $allowedBloodGroups);
    })
    
    ->where('status', 'available');


        /* 🔐 Permission scope */
        if ($canViewAll) {
            // NO FILTER
        } elseif ($canViewBank && $userBank !== 'superadmin') {
            $stockQuery->whereHas('donor', function ($q) use ($userBank) {
                $q->whereRaw(
                    "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                    [$userBank]
                );
            });
        } elseif ($canViewOwn) {
            $stockQuery->whereHas('donor', fn ($q) => $q->where('user_id', $user->id));
        } else {
            $stockQuery->whereRaw('1 = 0');
        }

        $stockDetails = $stockQuery->get();

        if ($stockDetails->isNotEmpty()) {

    $allAvailableBags = $stockDetails
        // ->map(function ($detail) {
        //     $cd = $detail->componentData;
        //     preg_match('/^[A-Z]+/', strtoupper($cd->component ?? ''), $m);

        //     return [
        //         'stock_detail_id'   => $detail->id,
        //         'bagbarcode'        => $cd->bagbarcode ?? '',
        //         'blood_group'       => $detail->bloodStock->blood_group_name ?? '',
        //         'segment'           => $detail->donor->segment ?? '',
        //         'expired_date'      => $cd->expired_date ??'',
        //         'component_data_id' => $cd->id ?? '',
        //         'component_name'    => strtoupper($cd->component ?? '' ),
        //         'base'              => $m[0] ?? '',
        //         'mb_vol'            => (float) $cd->mb_vol ?? 0,
        //         'available_vol'     => (float) $cd->available_vol ?? 0,
        //     ];
        // })
        ->map(function ($detail) {
        $cd = $detail->componentData;
        
        // 1. Check if $cd exists before regex
        $componentName = $cd->component ?? '';
        preg_match('/^[A-Z]+/', strtoupper($componentName), $m);

        return [
            'stock_detail_id'   => $detail->id,
            'bagbarcode'        => $cd->bagbarcode ?? '',
            'blood_group'       => $detail->bloodStock->blood_group_name ?? '',
            'segment'           => $detail->donor->segment ?? '',
            'expired_date'      => $cd->expired_date ?? '',
            'component_data_id' => $cd->id ?? '',
            'component_name'    => strtoupper($componentName),
            'base'              => $m[0] ?? '',
            // 2. Use the Null-safe operator here
            'mb_vol'            => (float) ($cd?->mb_vol ?? 0), 
            'available_vol'     => (float) ($cd?->available_vol ?? 0),
        ];
    })
        ->filter(fn ($b) => $b['available_vol'] > 0)
        ->sortBy('expired_date')
        ->values();

    // ✅ KEEP BOTH VARIABLES IN SYNC
    $blood_bag_available = $allAvailableBags;
}

    }

    /* ============================================================
     | View
     ============================================================ */
     
     
    return view('testing_serology.patient-journey.create', compact(
        'patient',
        'company',
        'PatientJourney',
        'currentStep',
        'blood_bag_available',
        'allAvailableBags',
        'patientComponentsByBase'
    ));
}



public function showstiker1($company , $id)
{
    // 1️⃣ Get all subcomponents linked to this patient journey, with all relations
    $subComponents = \App\Models\BloodGroupBagSubComponent::with([
        'donor',          // Donor info
        'donorJourney',   // Donor journey info
        'donorJourney.ttdTests', // TTD tests for the donor journey
        'component',      // Donor journey component info
        'componentData',  // Detailed component data
        'patientJourney.issuedByUser','patientJourney.crossValidatedByUser',
        'patient'// Patient journey info
    ])->where('patient_journey_id', $id)
      ->get();

    // 2️⃣ Get patient info via patient journey
    $patientJourney = \App\Models\PatientJourney::with('patient')->findOrFail($id);
    $patient = $patientJourney->patient;

    // 3️⃣ Pass all data to Blade
    return view('testing_serology.patient-journey.Reports.stiker1', compact(
        'subComponents', 
        'patient', 
        'patientJourney','company'
    ));
}

public function showstiker2($company, $id)
{
    // 1️⃣ Get all subcomponents linked to this patient journey, with all relations
    $subComponents = \App\Models\BloodGroupBagSubComponent::with([
        'donor',
        'donorJourney',
        'component',
        'componentData',
        'patientJourney'
    ])->where('patient_journey_id', $id)
      ->get();

    // 2️⃣ Get patient info via patient journey
    $patientJourney = \App\Models\PatientJourney::with('patient')->findOrFail($id);
    $patient = $patientJourney->patient;

    // 3️⃣ Get all donor_journey_ttd_tests for matching component_data_ids
    $ttdTests = \DB::table('donor_journey_ttd_tests')
        ->whereIn('donor_journey_data_id', $subComponents->pluck('component_data_id'))
        ->get()
        ->groupBy('donor_journey_data_id'); // group by for fast lookup

    // 4️⃣ Attach TTD test results to each subComponent
    $subComponents->each(function ($sub) use ($ttdTests) {
        $sub->ttd_tests_result = $ttdTests[$sub->component_data_id] ?? collect([]);
    });

    

    // 5️⃣ Pass all data to Blade
    return view('testing_serology.patient-journey.Reports.stiker2', compact(
        'subComponents',
        'patient',
        'patientJourney'
    ));
}


// public function showissueReport($company, $id)
// {
//     // 1️⃣ Get all subcomponents linked to this patient journey, with all relations
//     $subComponents = \App\Models\BloodGroupBagSubComponent::with([
//         'donor',
//         'donorJourney',
//         'component',
//         'componentData',
//         'patientJourney.crossValidatedByUser','patientJourney.issuedByUser'
//     ])->where('patient_journey_id', $id)
//       ->get();

//     // 2️⃣ Get patient info via patient journey
//     $patientJourney = \App\Models\PatientJourney::with('patient')->findOrFail($id);
//     $patient = $patientJourney->patient;

//     // 3️⃣ Get all donor_journey_ttd_tests for matching component_data_ids
//     $ttdTests = \DB::table('donor_journey_ttd_tests')
//         ->whereIn('donor_journey_data_id', $subComponents->pluck('component_data_id'))
//         ->get()
//         ->groupBy('donor_journey_data_id'); // group by for fast lookup

//     // 4️⃣ Attach TTD test results to each subComponent
//     $subComponents->each(function ($sub) use ($ttdTests) {
//         $sub->ttd_tests_result = $ttdTests[$sub->component_data_id] ?? collect([]);
//     });

    

//     // 5️⃣ Pass all data to Blade
//     return view('testing_serology.patient-journey.Reports.indexissue', compact(
//         'subComponents',
//         'patient',
//         'patientJourney','company'
//     ));
// }

public function showissueReport($company, $id)
{
    // id = patient_journey_id (not allocation_id)
    $patientJourney = \App\Models\PatientJourney::with([
        'patient',
        'allocations.subComponent.donor',
        'allocations.subComponent.donorJourney',
        'allocations.subComponent.component',
        'allocations.subComponent.componentData',
        'issuedByUser',
        'crossValidatedByUser'
    ])->findOrFail($id);

    $patient = $patientJourney->patient;

    // Collect ALL subcomponents from all allocations
    $subComponents = $patientJourney->allocations
        ->pluck('subComponent')
        ->filter()
        ->values();

    // Fetch TTD tests for all component_data_ids
    $ttdTests = \DB::table('donor_journey_ttd_tests')
        ->whereIn('donor_journey_data_id', $subComponents->pluck('component_data_id'))
        ->get()
        ->groupBy('donor_journey_data_id');

    // Attach NAT/TTD tests to each subcomponent
    $subComponents->each(function ($sub) use ($ttdTests) {
        $sub->ttd_tests_result = $ttdTests[$sub->component_data_id] ?? collect([]);
    });

    return view('testing_serology.patient-journey.Reports.indexissue', compact(
        'subComponents',
        'patientJourney',
        'patient',
        'company'
    ));
}

public function showissueReportQR($company, $id)
{
    // id = patient_journey_id (not allocation_id)
    $patientJourney = \App\Models\PatientJourney::with([
        'patient',
        'allocations.subComponent.donor',
        'allocations.subComponent.donorJourney',
        'allocations.subComponent.component',
        'allocations.subComponent.componentData',
        'issuedByUser',
        'crossValidatedByUser'
    ])->findOrFail($id);

    $patient = $patientJourney->patient;

    // Collect ALL subcomponents from all allocations
    $subComponents = $patientJourney->allocations
        ->pluck('subComponent')
        ->filter()
        ->values();

    // Fetch TTD tests for all component_data_ids
    $ttdTests = \DB::table('donor_journey_ttd_tests')
        ->whereIn('donor_journey_data_id', $subComponents->pluck('component_data_id'))
        ->get()
        ->groupBy('donor_journey_data_id');

    // Attach NAT/TTD tests to each subcomponent
    $subComponents->each(function ($sub) use ($ttdTests) {
        $sub->ttd_tests_result = $ttdTests[$sub->component_data_id] ?? collect([]);
    });

    return view('testing_serology.patient-journey.Reports.indexissue', compact(
        'subComponents',
        'patientJourney',
        'patient',
        'company'
    ));
}



public function storePatientJourney($company,Request $request)
    {
       
   
    $currentDate = now()->format('Y-m-d');      // e.g., 2025-10-11
    $currentTime = now()->format('H:i:s');      // e.g., 14:30:45
    $currentDateTime = now();     
        $step = (int) $request->input('current_step', 1);

        // Step 1: Create a new patient journey record
        if ($step === 1) {
              $existing = null;
        if (!empty($request->patient_journey_id)) {
            $existing = PatientJourney::find($request->patient_journey_id);
        }

        // ❌ Block update if step3+ done
        if ($existing && in_array($existing->status, ['step3_done','step4_done','step5_done','step6_done'])) {
            return response()->json([
                'success' => true,
                'data' => $existing,
                'message' => 'Step 1 cannot be updated because Step 3 or higher is already completed.',
            ], 201);
        }
            $validated = $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'method' => 'required|string',
                'blood_group' => 'required',
                'cell.*' => 'nullable|string',
                'weakd.*' => 'nullable|string',
                'reverse.*' => 'nullable|string',
                'date' => 'required|date',
                'time' => 'required',
                'remark' => 'nullable|string',
                // Anti Body Screen fields
                 'antibody_option' => 'nullable|in:one,three',
                 'antibody_one_dropdown' => 'nullable|string',
                 'antibody_three_dropdown_1' => 'nullable|string',
                 'antibody_three_dropdown_2' => 'nullable|string',
                 'antibody_three_dropdown_3' => 'nullable|string',
            ]);

            $PatientJourney = PatientJourney::updateOrCreate(
    ['patient_id' => $validated['patient_id']], 
    [
                'patient_id' => $validated['patient_id'],
                'method' => $validated['method'],
                'blood_group' => $validated['blood_group'],
                'anti_a' => $validated['cell']['anti_a'] ?? null,
                'anti_b' => $validated['cell']['anti_b'] ?? null,
                'anti_ab' => $validated['cell']['anti_ab'] ?? null,
                'anti_d1' => $validated['cell']['anti_d1'] ?? null,
                'anti_d2' => $validated['cell']['anti_d2'] ?? null,
                'anti_a1' => $validated['cell']['anti_a1'] ?? null,
                'anti_h' => $validated['cell']['anti_h'] ?? null,
                'igg_m1' => $validated['weakd']['igg_m1'] ?? null,
                'igg_m2' => $validated['weakd']['igg_m2'] ?? null,
                'igg_m' => $validated['weakd']['igg_m'] ?? null,
                'a_cell' => $validated['reverse']['a_cell'] ?? null,
                'b_cell' => $validated['reverse']['b_cell'] ?? null,
                'o_cell' => $validated['reverse']['o_cell'] ?? null,
                
               
                  // ✅ Anti Body Screen mapping
        'antibody_option' => $validated['antibody_option'] ?? null,
        'antibody_1' => $validated['antibody_one_dropdown']
                        ?? $validated['antibody_three_dropdown_1']
                        ?? null,
        'antibody_2' => $validated['antibody_three_dropdown_2'] ?? null,
        'antibody_3' => $validated['antibody_three_dropdown_3'] ?? null,
        
                'date' => $validated['date'],
                'time' => $validated['time'],
                'remark' => $validated['remark'] ?? null,
                'status' => 'step1_done',
                'mother_blood_group' => $request->has('mother_blood_group')
                                ? $request->mother_blood_group
                                : null,
            ]);

            return response()->json([
                'success' => true,
                'data' => $PatientJourney,
                'message' => 'Step 1 saved successfully!',
            ]);
        }

        // Steps 2–6: Fetch existing record
        $PatientJourney = PatientJourney::findOrFail($request->input('patient_journey_id'));
            $lockedStates = ['step3_done','step4_done','step5_done','step6_done'];
        $updateData = [];

        switch ($step) {
            case 2: 
  if (in_array($PatientJourney->status, $lockedStates)) {
            return response()->json([
                'success' => true,
                'message' => 'Step 2 cannot be updated because Step 3 or higher is already completed.',
            ], 201);
        }
        
             
                $updateData = [
                    'validated_by' => Auth::id(),
                    'validation_date' => now()->format('Y-m-d'),
                    'validation_time' => now()->format('H:i'),
                    'status' => 'step2_done',
                ];
                break;


case 3:
  if (in_array($PatientJourney->status, $lockedStates)) {
            return response()->json([
                'success' => true,
                'message' => 'Step 3 cannot be updated because Step 3 or higher is already completed.',
            ], 201);
        }

   
    $validated = $request->validate(
    [
        'patient_id' => 'required|exists:patients,id',

        'components' => 'required|array|min:1',
        'components.*' => 'required|array|min:1',

        'components.*.*.name'            => 'required|string',
        'components.*.*.required_volume' => 'required|numeric|min:1',
        'components.*.*.bag_id'          => 'required|integer|exists:donor_blood_group_stock_details,id',
        'components.*.*.allocation_type' => 'required|in:full,split',
        // 'components.*.*.sub_volume'      => 'required_if:components.*.*.allocation_type,split|numeric|min:1',
    ],
    [
        // Custom messages start here:

        'patient_id.required' => 'Patient selection is required.',
        'patient_id.exists'   => 'Selected patient does not exist in the system.',

        'components.required' => 'Please select at least one component.',
        'components.array'    => 'Invalid component format.',
        'components.min'      => 'At least one component is required.',

        'components.*.required' => 'Component group cannot be empty.',
        'components.*.array'    => 'Invalid component group format.',
        'components.*.min'      => 'Each component group must contain at least one item.',

        'components.*.*.name.required' => 'Component name is required.',
        'components.*.*.required_volume.required' => 'Required volume cannot be empty.',
        'components.*.*.required_volume.numeric'  => 'Required volume must be a number.',
        'components.*.*.required_volume.min'      => 'Required volume must be at least 1 ml.',

        'components.*.*.bag_id.required' => 'Bag selection is required.',
        'components.*.*.bag_id.exists'   => 'Selected bag does not exist in stock.',

        'components.*.*.allocation_type.required' => 'Allocation type must be selected.',
        'components.*.*.allocation_type.in'       => 'Allocation type must be either full or split.',

        // 'components.*.*.sub_volume.required_if' => 'Sub volume is required when split is selected.',
        // 'components.*.*.sub_volume.numeric'    => 'Sub volume must be a number.',
        // 'components.*.*.sub_volume.min'        => 'Sub volume must be at least 1 ml.',
    ]
);



$lastCreatedComponent = DB::transaction(function () use ($request, $PatientJourney ,  $company) {

    $patientJourneyId = $request->patient_journey_id;
    $patientId        = $PatientJourney->patient_id;

    $lastCreated = null; // store last created subcomponent


    // 🧹 Remove previous allocations to avoid duplicates
    PatientJourneysAllocation::where('patient_journey_id', $patientJourneyId)->delete();


    foreach ($request->input('components', []) as $base => $componentGroup) {
        foreach ($componentGroup as $comp) {

            $componentName  = trim($comp['name'] ?? '');
            $requiredVolume = (float)($comp['required_volume'] ?? 0);
            $bagId          = $comp['bag_id'] ?? null;
            $allocationType = $comp['allocation_type'] ?? 'full';
            $subName        = $comp['sub_name'] ?? null;
            $subVolume      = (float)($comp['sub_volume'] ?? 0);

            if (!$componentName || !$bagId) continue;

            $bloodBag = DonorBloodGroupStockDetail::with('componentData')->find($bagId);
            if (!$bloodBag || !$bloodBag->componentData) continue;

            $componentData = $bloodBag->componentData;
            $bagBarcode    = $componentData->bagbarcode;
            $availableVol  = (float)$componentData->available_vol;


            // 🔹 Generate unique issue number
            // $lastIssueallocation = BloodGroupBagSubComponent::whereNotNull('bag_issue_no_unique')
            //     ->orderBy('id', 'desc')
            //     ->value('bag_issue_no_unique');

$lastIssueallocation = BloodGroupBagSubComponent::whereNotNull('bag_issue_no_unique')
    ->whereHas('patient', function ($query) use ($company) {
        $query->where('blood_bank_name', $company);
    })
    ->orderBy('id', 'desc')
    ->value('bag_issue_no_unique');

            if ($lastIssueallocation) {
                $lastNumber = intval(substr($lastIssueallocation, 2));
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            $issueNo = 'I-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);


            /*
            |--------------------------------------------------------
            | ⚡ SPLIT ALLOCATION
            |--------------------------------------------------------
            */
            if ($allocationType === 'split') {

    if ($subVolume <= 0) continue;

    // Auto-generate unique split suffix like A, B, C, ..., Z, AA, AB...
    $finalSubName = $this->getNextSubName($bagBarcode);


    $lastCreated = BloodGroupBagSubComponent::create([
        'patient_journey_id'                 => $patientJourneyId,
        'donor_blood_group_stock_details_id' => $bloodBag->id,
        'donor_id'                           => $bloodBag->donor_id ?? $componentData->donor_id,
        'bagbarcode'                         => $bagBarcode,
        'component_data_id'                  => $componentData->id,
        'component_id'                       => $componentData->component_id,
        'donor_journey_id'                   => $bloodBag->donor_journey_id,
        'patient_id'                         => $patientId,
        'component_name'                     => $finalSubName,   // FINAL NAME HERE
        'volume'                             => $subVolume,
        'status'                             => 'allocated',
        'bag_issue_no_unique'                => $issueNo,
    ]);

    PatientJourneysAllocation::create([
        'patient_journey_id'                 => $patientJourneyId,
        'patient_id'                         => $patientId,
        'donor_blood_group_stock_details_id' => $bloodBag->id,
        'component_data_id'                  => $componentData->id,
        'component_name'                     => $componentName,
        'component'                          => $componentName,
        'donor_id'                           => $bloodBag->donor_id ?? $componentData->donor_id,
        'volume'                             => $subVolume,
        'status'                             => 'allocated',
        'bagbarcode'                         => $bagBarcode,
        'component_type'                     => 'split',
        'sub_component_id'                   => $lastCreated->id,
        'sub_component_name'                 => $finalSubName,
        'sub_vol'                            => $subVolume,
        'bag_issue_no_unique'                => $issueNo,
    ]);

    // Update parent volume
    $componentData->available_vol = max(0, $availableVol - $subVolume);
    $componentData->save();
    if ((float) $componentData->available_vol === 0) {

    // 1️⃣ Update donor_blood_group_stock_details
    $bloodBag->update([
        'status' => 'allocated',
    ]);

    // 2️⃣ Update donor_blood_stocks
    if ($bloodBag->blood_stock_id) {

        $bloodStock = DonorBloodStock::lockForUpdate()
            ->find($bloodBag->blood_stock_id);

        if ($bloodStock) {

            // Decode JSON array
            $bagBarcodes = is_array($bloodStock->stock_bagbarcode)
                ? $bloodStock->stock_bagbarcode
                : json_decode($bloodStock->stock_bagbarcode, true);

            // Remove allocated bagbarcode
            $bagBarcodes = array_values(
                array_filter($bagBarcodes, fn ($b) => $b !== $bagBarcode)
            );

            // Update stock
            $bloodStock->update([
                'stock_count'     => max(0, $bloodStock->stock_count - 1),
                'stock_bagbarcode'=> $bagBarcodes,
            ]);
        }
    }
}

}
            /*
            |--------------------------------------------------------
            | ⚡ FULL ALLOCATION
            |--------------------------------------------------------
            */
            elseif ($allocationType === 'full') {

                $lastCreated = BloodGroupBagSubComponent::create([
                    'patient_journey_id'                 => $patientJourneyId,
                    'donor_blood_group_stock_details_id' => $bloodBag->id,
                    'donor_id'                           => $bloodBag->donor_id ?? $componentData->donor_id,
                    'bagbarcode'                         => $bagBarcode,
                    'component_data_id'                  => $componentData->id,
                    'component_id'                       => $componentData->component_id,
                    'donor_journey_id'                   => $bloodBag->donor_journey_id,
                    'patient_id'                         => $patientId,
                    'component_name'                     => $bagBarcode,
                    'volume'                             => $requiredVolume,
                    'status'                             => 'allocated',
                    'bag_issue_no_unique'                => $issueNo,
                ]);

                PatientJourneysAllocation::create([
                    'patient_journey_id'                 => $patientJourneyId,
                    'patient_id'                         => $patientId,
                    'donor_blood_group_stock_details_id' => $bloodBag->id,
                    'component_data_id'                  => $componentData->id,
                    'component_name'                     => $componentName,
                    'component'                          => $componentName,
                    'donor_id'                           => $bloodBag->donor_id ?? $componentData->donor_id,
                    'volume'                             => $requiredVolume,
                    'status'                             => 'allocated',
                    'bagbarcode'                         => $bagBarcode,
                    'component_type'                     => 'full',
                    'sub_component_id'                   => $lastCreated->id,
                    'sub_component_name'                 => $bagBarcode,
                    'sub_vol'                            => $requiredVolume,
                    'bag_issue_no_unique'                => $issueNo,
                ]);

                // Update parent component volume
                $componentData->available_vol = max(0, $availableVol - $requiredVolume);
                $componentData->save();
                if ((float) $componentData->available_vol === 0.0) {

    // 1️⃣ Update donor_blood_group_stock_details
    $bloodBag->update([
        'status' => 'allocated',
    ]);

    // 2️⃣ Update donor_blood_stocks
    if ($bloodBag->blood_stock_id) {

        $bloodStock = DonorBloodStock::lockForUpdate()
            ->find($bloodBag->blood_stock_id);

        if ($bloodStock) {

            // Decode JSON array
            $bagBarcodes = is_array($bloodStock->stock_bagbarcode)
                ? $bloodStock->stock_bagbarcode
                : json_decode($bloodStock->stock_bagbarcode, true);

            // Remove allocated bagbarcode
            $bagBarcodes = array_values(
                array_filter($bagBarcodes, fn ($b) => $b !== $bagBarcode)
            );

            // Update stock
            $bloodStock->update([
                'stock_count'     => max(0, $bloodStock->stock_count - 1),
                'stock_bagbarcode'=> $bagBarcodes,
            ]);
        }
    }
}

            }
        }
    }

   
    
     $PatientJourney->update([
        'status' => 'step3_done',
        'allocated_by' => Auth::id(),
        'bl_date' => now()->toDateString(),
        'bl_time' => now()->format('H:i'),
    ]);
});
   
break;





            case 4: // Cross Match
           
                $validated = $request->validate([
    'crossmatch.method'        => 'required|string',
    'crossmatch.component'     => 'required|string',
    'crossmatch.major_rt'      => 'required|string',
    'crossmatch.minor_rt'      => 'required|string',
    'crossmatch.compatibility' => 'required|string',
]);

                $updateData = [
                    'cross_method' => $validated['crossmatch']['method'],
                    'cross_component' => $validated['crossmatch']['component'],
                    'cross_major_rt' => $validated['crossmatch']['major_rt'] ?? null,
                    'cross_minor_rt' => $validated['crossmatch']['minor_rt'] ?? null,
                    'cross_compatibility' => $validated['crossmatch']['compatibility'] ?? null,
                    'status' => 'step4_done',
                     'cm_date'=>$currentDate,
                     'cm_time'=>$currentTime,
                
                ];
                break;

            case 5: // Cross Match Validation
                $crossmatch = $request->input('crossmatch', []);
                $updateData = [
                   
                    'cross_validated_by' => Auth::id(),
                    'cross_validation_date' => $currentDate,
                    'cross_validation_time' => $currentTime,
                    'status' => 'step5_done',
                ];
                break;

           
   
case 6: // 🩸 Bag Issue


    $validated = $request->validate([
        'bag_issue.patient_id' => 'required|string',
        'bag_issue.bag_number' => 'required|array|min:1',
        'bag_issue.bag_number.*' => 'required|string',
        'bag_issue.visual_inspection' => 'required|string',
    ]);

    $patientJourneyId = $PatientJourney->id;
    $bagNumbers = $validated['bag_issue']['bag_number']; // Array of bag numbers
    $invalidBags = [];

    // 🧾 Check that each bag exists and is allocated for this patient journey
    foreach ($bagNumbers as $bagNumber) {
        $allocatedBag = PatientJourneysAllocation::where('patient_journey_id', $patientJourneyId)
            ->where('sub_component_name', $bagNumber)
            ->first();

        if (!$allocatedBag) {
            $invalidBags[] = $bagNumber;
        }
    }

    // ❌ If any bag is invalid, return error
    if (!empty($invalidBags)) {
        return response()->json([
            'success' => false,
            'message' => 'The following bag(s) are not allocated to this patient journey: ' . implode(', ', $invalidBags),
        ]);
    }

    // 🕓 Get current date/time
    $currentDate = now()->toDateString();
    $currentTime = now()->format('H:i');
 // Generate next unique issue number: i-00001, i-00002, ...
$lastIssue = \App\Models\PatientJourney::whereNotNull('report_unique_issue_no')
->whereHas('patient', function ($query) use ($company) {
        $query->where('blood_bank_name', $company);
    })
    ->orderBy('id', 'desc')
    ->value('report_unique_issue_no');

if ($lastIssue) {
    // extract numeric part after 'i-'
    $lastNumber = intval(substr($lastIssue, 2));
    $nextNumber = $lastNumber + 1;
} else {
    $nextNumber = 1;
}

$issueNo = 'I-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

    // ✅ Update patient journey (mark step 6 as done)
    $updateData = [
        'report_unique_issue_no'=> $issueNo,
        'bag_issue_patient' => $validated['bag_issue']['patient_id'],
        'bag_issue_number' => json_encode($bagNumbers), // store as JSON array
        'bag_issue_visual' => $validated['bag_issue']['visual_inspection'],
        'status' => 'step6_done',
        'issued_by' => Auth::id(),
        'bag_issue_date' => $currentDate,
        'bag_issue_time' => $currentTime,
    ];

    $PatientJourney->update($updateData);

    // ✅ Return success JSON
    return response()->json([
        'success' => true,
        'redirect' => route('patientIndex.view', $company),
        'message' => 'Bag Issue completed successfully for all selected bags!',
    ]);

    break;


        }
         $PatientJourney->update($updateData);

        return response()->json([
            'success' => true,
            'data' => $PatientJourney,
            'message' => "Step $step saved successfully!",
        ]);
    }
  
  

}
