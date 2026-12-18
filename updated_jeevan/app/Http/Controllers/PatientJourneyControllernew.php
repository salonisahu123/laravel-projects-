<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Models\PatientJourney;
use App\Models\PatientComponent;
use App\Models\PatientComponentStatusHistory;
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
//     /* ============================================================
//      | Neonate Mother–Baby Blood Group Compatibility
//      ============================================================ */
//     $neonateCompatibility = [

//     /* =========================
//      | Mother O+
//      ========================= */
//     'O+' => [
//         'O+'  => 'O+',
//         'A+'  => 'O+',
//         'B+'  => 'O+',
//         'AB+' => 'O+',
//         'O-'  => 'O-',
//         'A-'  => 'O-',
//         'B-'  => 'O-',
//         'AB-' => 'O-',
//     ],

//     /* =========================
//      | Mother O-
//      ========================= */
//     'O-' => [
//         'O+'  => 'O-',
//         'A+'  => 'O-',
//         'B+'  => 'O-',
//         'AB+' => 'O-',
//         'O-'  => 'O-',
//         'A-'  => 'O-',
//         'B-'  => 'O-',
//         'AB-' => 'O-',
//     ],

//     /* =========================
//      | Mother A+
//      ========================= */
//     'A+' => [
//         'A+'  => 'A+',
//         'O+'  => 'O+',
//         'B+'  => 'O+',
//         'AB+' => 'A+',
//         'A-'  => 'A-',
//         'O-'  => 'O-',
//         'B-'  => 'O-',
//         'AB-' => 'A-',
//     ],

//     /* =========================
//      | Mother A-
//      ========================= */
//     'A-' => [
//         'A+'  => 'A-',
//         'O+'  => 'O-',
//         'B+'  => 'O-',
//         'AB+' => 'A-',
//         'A-'  => 'A-',
//         'O-'  => 'O-',
//         'B-'  => 'O-',
//         'AB-' => 'A-',
//     ],

//     /* =========================
//      | Mother B+
//      ========================= */
//     'B+' => [
//         'B+'  => 'B+',
//         'O+'  => 'O+',
//         'A+'  => 'O+',
//         'AB+' => 'B+',
//         'B-'  => 'B-',
//         'O-'  => 'O-',
//         'A-'  => 'O-',
//         'AB-' => 'B-',
//     ],

//     /* =========================
//      | Mother B-
//      ========================= */
//     'B-' => [
//         'B+'  => 'B-',
//         'O+'  => 'O-',
//         'A+'  => 'O-',
//         'AB+' => 'B-',
//         'B-'  => 'B-',
//         'O-'  => 'O-',
//         'A-'  => 'O-',
//         'AB-' => 'B-',
//     ],

//     /* =========================
//      | Mother AB+
//      ========================= */
//     'AB+' => [
//         'A+'  => 'A+',
//         'B+'  => 'B+',
//         'O+'  => 'O+',
//         'AB+' => 'AB+',
//         'A-'  => 'A-',
//         'B-'  => 'B-',
//         'O-'  => 'O-',
//         'AB-' => 'AB-',
//     ],

//     /* =========================
//      | Mother AB-
//      ========================= */
//     'AB-' => [
//         'A+'  => 'A-',
//         'B+'  => 'B-',
//         'O+'  => 'O-',
//         'AB+' => 'AB-',
//         'A-'  => 'A-',
//         'B-'  => 'B-',
//         'O-'  => 'O-',
//         'AB-' => 'AB-',
//     ],

//     /* =========================
//      | Bombay Blood Group
//      ========================= */
//     'BombO' => [
//         'O+'  => 'BombO',
//         'A+'  => 'BombO',
//         'B+'  => 'BombO',
//         'AB+' => 'BombO',
//         'O-'  => 'BombO',
//         'A-'  => 'BombO',
//         'B-'  => 'BombO',
//         'AB-' => 'BombO',
//     ],
// ];


//     /* ============================================================
//      | Initial State
//      ============================================================ */
//     $patientId               = $request->query('patient');
//     $patient                 = null;
//     $PatientJourney          = null;
//     $currentStep             = 1;

//     $patientComponentsByBase = collect();
//     $allAvailableBags        = collect();
//     $blood_bag_available     = collect();

//     /* ============================================================
//      | Process Patient
//      ============================================================ */
//     if (!$patientId) {
//         return view('testing_serology.patient-journey.create', compact(
//             'patient','company','PatientJourney','currentStep',
//             'blood_bag_available','allAvailableBags','patientComponentsByBase'
//         ));
//     }

//     /* ---------------- Patient & Journey ---------------- */
//     $patient = Patient::with('components')->find($patientId);

//     $PatientJourney = PatientJourney::where('patient_id', $patientId)
//         ->with('allocations.subComponent','allocations.componentData','allocations.donor')
//         ->first();

//     /* ---------------- Current Step ---------------- */
//     if ($PatientJourney) {
//         $statusStepMap = [
//             'step1_done' => 2,'step2_done' => 3,'step3_done' => 4,
//             'step4_done' => 5,'step5_done' => 6,'step6_done' => 7,
//             'completed'  => 7,
//         ];
//         $currentStep = $statusStepMap[$PatientJourney->status] ?? 1;
//     }


    
//     if ($patient && $patient->components->isNotEmpty()) {
//     foreach ($patient->components as $component) {

//         $componentName = strtoupper(trim($component->component ?? $component->name ?? ''));

//         // Extract leading code (letters only)
//         preg_match('/^[A-Z]+/', $componentName, $m);
//         $base = $m[0] ?? $componentName;

//         // Normalize rules
//         if (
//             $base === 'WB' ||                      // WB alone
//             preg_match('/^WHB[_-]/', $componentName) // WHB_ or WHB-
//         ) {
//             $base = 'WHB';
//         }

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


//     /* ============================================================
//      | FINAL BLOOD GROUP LOGIC (SAFE)
//      ============================================================ */
//    $allowedBloodGroups = [];

// if ($PatientJourney && $PatientJourney->blood_group) {
//     $allowedBloodGroups = [$PatientJourney->blood_group];
// }

// if (
//     $PatientJourney &&
//     $patient->request_type == 'NEONATE' &&
//     $PatientJourney->mother_blood_group &&
//     $PatientJourney->blood_group
// ) {
//     $motherBG = $PatientJourney->mother_blood_group;
//     $babyBG   = $PatientJourney->blood_group;

//     if (isset($neonateCompatibility[$motherBG][$babyBG])) {
//         $allowedBloodGroups = [$neonateCompatibility[$motherBG][$babyBG]];
//     }
// }


//     /* ============================================================
//      | BLOOD BAG AVAILABILITY
//      ============================================================ */
//     if (!empty($allowedBloodGroups)) {

//         $user = auth()->user();
//         $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

//         $canViewAll  = PermissionHelper::check('blood_stock_view_all')
//                         || strtolower($user->is_admin) === 'admin';

//         $canViewBank = PermissionHelper::check('blood_stock_view_bank')
//                         || strtolower($user->role_id) === 'admin';

//         $canViewOwn  = PermissionHelper::check('blood_stock_view_own');

//        $stockQuery = DonorBloodGroupStockDetail::with([
//         'componentData' => fn ($q) => $q
//             ->whereDate('expired_date', '>=', now()),
//         'bloodStock:id,blood_group_name',
//         'donor:id,first_name,last_name,segment,blood_bank_name,user_id'
//     ])
//     ->whereHas('bloodStock', function ($q) use ($allowedBloodGroups) {
//         $q->whereIn('blood_group_name', $allowedBloodGroups);
//     })
    
//     ->where('status', 'available');


//         /* 🔐 Permission scope */
//         if ($canViewAll) {
//             // NO FILTER
//         } elseif ($canViewBank && $userBank !== 'superadmin') {
//             $stockQuery->whereHas('donor', function ($q) use ($userBank) {
//                 $q->whereRaw(
//                     "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
//                     [$userBank]
//                 );
//             });
//         } elseif ($canViewOwn) {
//             $stockQuery->whereHas('donor', fn ($q) => $q->where('user_id', $user->id));
//         } else {
//             $stockQuery->whereRaw('1 = 0');
//         }

//         $stockDetails = $stockQuery->get();

//         if ($stockDetails->isNotEmpty()) {

//     $allAvailableBags = $stockDetails
       
//         ->map(function ($detail) {
//         $cd = $detail->componentData;
        
//         // 1. Check if $cd exists before regex
//         $componentName = $cd->component ?? '';
//         preg_match('/^[A-Z]+/', strtoupper($componentName), $m);

//         return [
//             'stock_detail_id'   => $detail->id,
//             'bagbarcode'        => $cd->bagbarcode ?? '',
//             'blood_group'       => $detail->bloodStock->blood_group_name ?? '',
//             'segment'           => $detail->donor->segment ?? '',
//             'expired_date'      => $cd->expired_date ?? '',
//             'component_data_id' => $cd->id ?? '',
//             'component_name'    => strtoupper($componentName),
//             'base'              => $m[0] ?? '',
//             // 2. Use the Null-safe operator here
//             'mb_vol'            => (float) ($cd?->mb_vol ?? 0), 
//             'available_vol'     => (float) ($cd?->available_vol ?? 0),
//         ];
//     })
//         ->filter(fn ($b) => $b['available_vol'] > 0)
//         ->sortBy('expired_date')
//         ->values();

//     // ✅ KEEP BOTH VARIABLES IN SYNC
//     $blood_bag_available = $allAvailableBags;
// }

//     }

//     /* ============================================================
//      | View
//      ============================================================ */
     
     
//     return view('testing_serology.patient-journey.create', compact(
//         'patient',
//         'company',
//         'PatientJourney',
//         'currentStep',
//         'blood_bag_available',
//         'allAvailableBags',
//         'patientComponentsByBase'
//     ));
// }

// public function patientCreate($company, Request $request)
// {

//     /* ============================================================
//      | Neonate Mother–Baby Blood Group Compatibility
//      | This array defines which blood group is compatible for a
//      | newborn based on the mother's blood group and baby's group.
//      | Example:
//      | Mother O+ + Baby A+ → O+ allowed
//      ============================================================ */
//     $neonateCompatibility = [

//         /* =========================
//          | Mother O+
//          ========================= */
//         'O+' => [
//             'O+'  => 'O+',
//             'A+'  => 'O+',
//             'B+'  => 'O+',
//             'AB+' => 'O+',
//             'O-'  => 'O-',
//             'A-'  => 'O-',
//             'B-'  => 'O-',
//             'AB-' => 'O-',
//         ],

//         /* =========================
//          | Mother O-
//          ========================= */
//         'O-' => [
//             'O+'  => 'O-',
//             'A+'  => 'O-',
//             'B+'  => 'O-',
//             'AB+' => 'O-',
//             'O-'  => 'O-',
//             'A-'  => 'O-',
//             'B-'  => 'O-',
//             'AB-' => 'O-',
//         ],

//         /* =========================
//          | Mother A+
//          ========================= */
//         'A+' => [
//             'A+'  => 'A+',
//             'O+'  => 'O+',
//             'B+'  => 'O+',
//             'AB+' => 'A+',
//             'A-'  => 'A-',
//             'O-'  => 'O-',
//             'B-'  => 'O-',
//             'AB-' => 'A-',
//         ],

//         /* =========================
//          | Mother A-
//          ========================= */
//         'A-' => [
//             'A+'  => 'A-',
//             'O+'  => 'O-',
//             'B+'  => 'O-',
//             'AB+' => 'A-',
//             'A-'  => 'A-',
//             'O-'  => 'O-',
//             'B-'  => 'O-',
//             'AB-' => 'A-',
//         ],

//         /* =========================
//          | Mother B+
//          ========================= */
//         'B+' => [
//             'B+'  => 'B+',
//             'O+'  => 'O+',
//             'A+'  => 'O+',
//             'AB+' => 'B+',
//             'B-'  => 'B-',
//             'O-'  => 'O-',
//             'A-'  => 'O-',
//             'AB-' => 'B-',
//         ],

//         /* =========================
//          | Mother B-
//          ========================= */
//         'B-' => [
//             'B+'  => 'B-',
//             'O+'  => 'O-',
//             'A+'  => 'O-',
//             'AB+' => 'B-',
//             'B-'  => 'B-',
//             'O-'  => 'O-',
//             'A-'  => 'O-',
//             'AB-' => 'B-',
//         ],

//         /* =========================
//          | Mother AB+
//          ========================= */
//         'AB+' => [
//             'A+'  => 'A+',
//             'B+'  => 'B+',
//             'O+'  => 'O+',
//             'AB+' => 'AB+',
//             'A-'  => 'A-',
//             'B-'  => 'B-',
//             'O-'  => 'O-',
//             'AB-' => 'AB-',
//         ],

//         /* =========================
//          | Mother AB-
//          ========================= */
//         'AB-' => [
//             'A+'  => 'A-',
//             'B+'  => 'B-',
//             'O+'  => 'O-',
//             'AB+' => 'AB-',
//             'A-'  => 'A-',
//             'B-'  => 'B-',
//             'O-'  => 'O-',
//             'AB-' => 'AB-',
//         ],

//         /* =========================
//          | Bombay Blood Group
//          | Rare blood group case
//          ========================= */
//         'BombO' => [
//             'O+'  => 'BombO',
//             'A+'  => 'BombO',
//             'B+'  => 'BombO',
//             'AB+' => 'BombO',
//             'O-'  => 'BombO',
//             'A-'  => 'BombO',
//             'B-'  => 'BombO',
//             'AB-' => 'BombO',
//         ],
//     ];


//     /* ============================================================
//      | Initial Variables Setup
//      | Preparing default values before processing patient data
//      ============================================================ */
//     $patientId               = $request->query('patient');
//     $patient                 = null;
//     $PatientJourney          = null;
//     $currentStep             = 1;

//     // Collection variables used later
//     $patientComponentsByBase = collect();
//     $allAvailableBags        = collect();
//     $blood_bag_available     = collect();


//     /* ============================================================
//      | If no patient selected → open empty form
//      ============================================================ */
//     if (!$patientId) {
//         return view('testing_serology.patient-journey.create', compact(
//             'patient','company','PatientJourney','currentStep',
//             'blood_bag_available','allAvailableBags','patientComponentsByBase'
//         ));
//     }


//     /* ============================================================
//      | Fetch Patient & Existing Journey
//      ============================================================ */

//     // Load patient and requested components
//     $patient = Patient::with('components')->find($patientId);

//     // Load patient journey with allocation data
//     $PatientJourney = PatientJourney::where('patient_id', $patientId)
//         ->with('allocations.subComponent','allocations.componentData','allocations.donor')
//         ->first();


//     /* ============================================================
//      | Determine Current Workflow Step
//      ============================================================ */
//     if ($PatientJourney) {

//         // Mapping journey status → UI step
//         $statusStepMap = [
//             'step1_done' => 2,
//             'step2_done' => 3,
//             'step3_done' => 4,
//             'step4_done' => 5,
//             'step5_done' => 6,
//             'step6_done' => 7,
//             'completed'  => 7,
//         ];

//         $currentStep = $statusStepMap[$PatientJourney->status] ?? 1;
//     }


//     /* ============================================================
//      | Process Requested Components
//      | Group components by base name (RBC, FFP, etc.)
//      ============================================================ */
// //     if ($patient && $patient->components->isNotEmpty()) {
// //  if ($patient->components->patient_component_step == 3 && $patient->components->patient_component_status = 'pending' ) {
// //         foreach ($patient->components as $component) {

// //             // Normalize component name
// //             $componentName = strtoupper(trim($component->component ?? $component->name ?? ''));

// //             // Extract component base code (letters only)
// //             preg_match('/^[A-Z]+/', $componentName, $m);
// //             $base = $m[0] ?? $componentName;

// //             /* Normalize Whole Blood naming */
// //             if (
// //                 $base === 'WB' ||
// //                 preg_match('/^WHB[_-]/', $componentName)
// //             ) {
// //                 $base = 'WHB';
// //             }

// //             // If quantity > 1 create multiple entries
// //             for ($i = 0; $i < (int)($component->quantity ?? 1); $i++) {

// //                 $patientComponentsByBase->put(
// //                     $base,
// //                     $patientComponentsByBase->get($base, collect())->push([
// //                         'name' => $componentName,
                        
// //                         'volume' => (float)($component->volume ?? 0),
// //                         'quantity_index' => $i + 1,
// //                     ])
// //                 );
// //             }
// //         }
// //  }
// //     }

// if ($patient && $patient->components->isNotEmpty()) {

//     foreach ($patient->components as $component) {

       
//             // Normalize component name
//             $componentName = strtoupper(trim($component->component ?? $component->name ?? ''));

//             // Extract component base code (letters only)
//             preg_match('/^[A-Z]+/', $componentName, $m);
//             $base = $m[0] ?? $componentName;

//             /* Normalize Whole Blood naming */
//             if (
//                 $base === 'WB' ||
//                 preg_match('/^WHB[_-]/', $componentName)
//             ) {
//                 $base = 'WHB';
//             }

//             // If quantity > 1 create multiple entries
//             for ($i = 0; $i < (int)($component->quantity ?? 1); $i++) {

//                 $patientComponentsByBase->put(
//                     $base,
//                     $patientComponentsByBase->get($base, collect())->push([
//                         'name' => $componentName,
//                         'volume' => (float)($component->volume ?? 0),
//                         'quantity_index' => $i + 1,
//                     ])
//                 );
//             }

    
//     }
// }


//     /* ============================================================
//      | Determine Allowed Blood Groups
//      | Based on patient group or neonate compatibility
//      ============================================================ */
//     $allowedBloodGroups = [];

//     if ($PatientJourney && $PatientJourney->blood_group) {
//         $allowedBloodGroups = [$PatientJourney->blood_group];
//     }

//     // Neonate compatibility logic
//     if (
//         $PatientJourney &&
//         $patient->request_type == 'NEONATE' &&
//         $PatientJourney->mother_blood_group &&
//         $PatientJourney->blood_group
//     ) {
//         $motherBG = $PatientJourney->mother_blood_group;
//         $babyBG   = $PatientJourney->blood_group;

//         if (isset($neonateCompatibility[$motherBG][$babyBG])) {
//             $allowedBloodGroups = [$neonateCompatibility[$motherBG][$babyBG]];
//         }
//     }


//     /* ============================================================
//      | Blood Bag Availability Query
//      | Fetch compatible blood bags from stock
//      ============================================================ */
//     if (!empty($allowedBloodGroups)) {

//         $user = auth()->user();

//         // Normalize bank name
//         $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

//         /* Permission checks */
//         $canViewAll  = PermissionHelper::check('blood_stock_view_all')
//                         || strtolower($user->is_admin) === 'admin';

//         $canViewBank = PermissionHelper::check('blood_stock_view_bank')
//                         || strtolower($user->role_id) === 'admin';

//         $canViewOwn  = PermissionHelper::check('blood_stock_view_own');


//         /* Query donor blood stock */
//         $stockQuery = DonorBloodGroupStockDetail::with([
//             'componentData' => fn ($q) => $q->whereDate('expired_date', '>=', now()),
//             'bloodStock:id,blood_group_name',
//             'donor:id,first_name,last_name,segment,blood_bank_name,user_id'
//         ])
//         ->whereHas('bloodStock', function ($q) use ($allowedBloodGroups) {
//             $q->whereIn('blood_group_name', $allowedBloodGroups);
//         })
//         ->where('status', 'available');


//         /* Apply permission-based filtering */
//         if ($canViewAll) {

//             // No restriction

//         } elseif ($canViewBank && $userBank !== 'superadmin') {

//             $stockQuery->whereHas('donor', function ($q) use ($userBank) {
//                 $q->whereRaw(
//                     "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
//                     [$userBank]
//                 );
//             });

//         } elseif ($canViewOwn) {

//             $stockQuery->whereHas('donor', fn ($q) => $q->where('user_id', $user->id));

//         } else {

//             // No access
//             $stockQuery->whereRaw('1 = 0');
//         }


//         /* Fetch stock results */
//         $stockDetails = $stockQuery->get();


//         /* ============================================================
//          | Prepare Blood Bag Data for View
//          ============================================================ */
//         if ($stockDetails->isNotEmpty()) {

//             $allAvailableBags = $stockDetails
//                 ->map(function ($detail) {

//                     $cd = $detail->componentData;

//                     $componentName = $cd->component ?? '';

//                     preg_match('/^[A-Z]+/', strtoupper($componentName), $m);

//                     return [
//                         'stock_detail_id'   => $detail->id,
//                         'bagbarcode'        => $cd->bagbarcode ?? '',
//                         'blood_group'       => $detail->bloodStock->blood_group_name ?? '',
//                         'segment'           => $detail->donor->segment ?? '',
//                         'expired_date'      => $cd->expired_date ?? '',
//                         'component_data_id' => $cd->id ?? '',
//                         'component_name'    => strtoupper($componentName),
//                         'base'              => $m[0] ?? '',
//                         'mb_vol'            => (float) ($cd?->mb_vol ?? 0),
//                         'available_vol'     => (float) ($cd?->available_vol ?? 0),
//                     ];
//                 })

//                 // Only bags with available volume
//                 ->filter(fn ($b) => $b['available_vol'] > 0)

//                 // Sort by expiry date
//                 ->sortBy('expired_date')
//                 ->values();

//             // Final variable used in UI
//             $blood_bag_available = $allAvailableBags;
//         }
//     }


//     /* ============================================================
//      | Return View
//      ============================================================ */
//     return view('testing_serology.patient-journey.create', compact(
//         'patient',
//         'company',
//         'PatientJourney',
//         'currentStep',
//         'blood_bag_available',
//         'allAvailableBags',
//         'patientComponentsByBase'
//     ));
// }

public function patientCreate($company, Request $request)
{

/* ============================================================
| Neonate Mother–Baby Blood Group Compatibility
============================================================ */
$neonateCompatibility = [

'O+' => [
'O+' => 'O+','A+' => 'O+','B+' => 'O+','AB+' => 'O+',
'O-' => 'O-','A-' => 'O-','B-' => 'O-','AB-' => 'O-',
],

'O-' => [
'O+' => 'O-','A+' => 'O-','B+' => 'O-','AB+' => 'O-',
'O-' => 'O-','A-' => 'O-','B-' => 'O-','AB-' => 'O-',
],

'A+' => [
'A+' => 'A+','O+' => 'O+','B+' => 'O+','AB+' => 'A+',
'A-' => 'A-','O-' => 'O-','B-' => 'O-','AB-' => 'A-',
],

'A-' => [
'A+' => 'A-','O+' => 'O-','B+' => 'O-','AB+' => 'A-',
'A-' => 'A-','O-' => 'O-','B-' => 'O-','AB-' => 'A-',
],

'B+' => [
'B+' => 'B+','O+' => 'O+','A+' => 'O+','AB+' => 'B+',
'B-' => 'B-','O-' => 'O-','A-' => 'O-','AB-' => 'B-',
],

'B-' => [
'B+' => 'B-','O+' => 'O-','A+' => 'O-','AB+' => 'B-',
'B-' => 'B-','O-' => 'O-','A-' => 'O-','AB-' => 'B-',
],

'AB+' => [
'A+' => 'A+','B+' => 'B+','O+' => 'O+','AB+' => 'AB+',
'A-' => 'A-','B-' => 'B-','O-' => 'O-','AB-' => 'AB-',
],

'AB-' => [
'A+' => 'A-','B+' => 'B-','O+' => 'O-','AB+' => 'AB-',
'A-' => 'A-','B-' => 'B-','O-' => 'O-','AB-' => 'AB-',
],

'BombO' => [
'O+' => 'BombO','A+' => 'BombO','B+' => 'BombO','AB+' => 'BombO',
'O-' => 'BombO','A-' => 'BombO','B-' => 'BombO','AB-' => 'BombO',
],
];


/* ============================================================
| Initial Setup
============================================================ */
$patientId = $request->query('patient');

$patient = null;
$PatientJourney = null;
$currentStep = 1;

$patientComponentsByBase = collect();
$allAvailableBags = collect();
$blood_bag_available = collect();
$existingAllocations = collect();


/* ============================================================
| If no patient selected
============================================================ */
if (!$patientId) {
return view('testing_serology.patient-journey.create', compact(
'patient','company','PatientJourney','currentStep',
'blood_bag_available','allAvailableBags','patientComponentsByBase','existingAllocations'
));
}


/* ============================================================
| Fetch Patient
============================================================ */
$patient = Patient::with('components')->find($patientId);


/* ============================================================
| Fetch Patient Journey
============================================================ */
$PatientJourney = PatientJourney::where('patient_id',$patientId)
->with('allocations.subComponent','allocations.componentData','allocations.donor')
->first();


/* ============================================================
| Fetch Existing Allocations
============================================================ */
if($PatientJourney){

$existingAllocations = PatientJourneysAllocation::where(
'patient_journey_id',$PatientJourney->id
)->get();

}


/* ============================================================
| Determine Current Step
============================================================ */
if ($PatientJourney) {

$statusStepMap = [
'step1_done'=>2,
'step2_done'=>3,
'step3_done'=>4,
'step4_done'=>5,
'step5_done'=>6,
'step6_done'=>7,
'completed'=>7
];

$currentStep = $statusStepMap[$PatientJourney->status] ?? 1;

}


/* ============================================================
| Process Requested Components
| Only show remaining components
============================================================ */

if ($patient && $patient->components->isNotEmpty()) {

foreach ($patient->components as $component) {

$componentName = strtoupper(trim($component->component));

preg_match('/^[A-Z]+/', $componentName, $m);

$base = $m[0] ?? $componentName;

if ($base === 'WB' || preg_match('/^WHB[_-]/', $componentName)) {
$base = 'WHB';
}

$requestedQty = (int)($component->quantity ?? 1);


/* Count already allocated */
$allocatedCount = $existingAllocations
->where('component',$componentName)
->where('allocation_status','allocated')
->count();


$remainingQty = max(0,$requestedQty - $allocatedCount);


/* Only create rows for remaining quantity */
for ($i=0; $i<$remainingQty; $i++) {

$patientComponentsByBase->put(
$base,
$patientComponentsByBase->get($base,collect())->push([
'patient_component_id'=>$component->id,
'name'=>$componentName,
'volume'=>(float)($component->volume ?? 0),
'quantity_index'=>$allocatedCount + $i + 1
])
);

}

}

}


/* ============================================================
| Determine Allowed Blood Groups
============================================================ */

$allowedBloodGroups = [];

if ($PatientJourney && $PatientJourney->blood_group) {

$allowedBloodGroups = [$PatientJourney->blood_group];

}


/* Neonate Compatibility */
if(
$PatientJourney &&
$patient->request_type == 'NEONATE' &&
$PatientJourney->mother_blood_group &&
$PatientJourney->blood_group
){

$motherBG = $PatientJourney->mother_blood_group;
$babyBG = $PatientJourney->blood_group;

if(isset($neonateCompatibility[$motherBG][$babyBG])){

$allowedBloodGroups = [$neonateCompatibility[$motherBG][$babyBG]];

}

}


/* ============================================================
| Blood Bag Availability Query
============================================================ */

if(!empty($allowedBloodGroups)){

$user = auth()->user();

$userBank = strtolower(preg_replace('/\s+/','',$user->blood_bank_name ?? ''));

$canViewAll =
PermissionHelper::check('blood_stock_view_all') ||
strtolower($user->is_admin) === 'admin';

$canViewBank =
PermissionHelper::check('blood_stock_view_bank') ||
strtolower($user->role_id) === 'admin';

$canViewOwn = PermissionHelper::check('blood_stock_view_own');


$stockQuery = DonorBloodGroupStockDetail::with([
'componentData'=>fn($q)=>$q->whereDate('expired_date','>=',now()),
'bloodStock:id,blood_group_name',
'donor:id,first_name,last_name,segment,blood_bank_name,user_id'
])
->whereHas('bloodStock',function($q) use($allowedBloodGroups){

$q->whereIn('blood_group_name',$allowedBloodGroups);

})
->where('status','available');


if($canViewAll){

} elseif($canViewBank && $userBank !== 'superadmin'){

$stockQuery->whereHas('donor',function($q) use($userBank){

$q->whereRaw(
"LOWER(REPLACE(blood_bank_name,' ','')) = ?",
[$userBank]
);

});

} elseif($canViewOwn){

$stockQuery->whereHas('donor',fn($q)=>$q->where('user_id',$user->id));

} else {

$stockQuery->whereRaw('1 = 0');

}


$stockDetails = $stockQuery->get();


if($stockDetails->isNotEmpty()){

$allAvailableBags = $stockDetails
->map(function($detail){

$cd = $detail->componentData;

$componentName = $cd->component ?? '';

preg_match('/^[A-Z]+/', strtoupper($componentName),$m);

return [

'stock_detail_id'=>$detail->id,
'bagbarcode'=>$cd->bagbarcode ?? '',
'blood_group'=>$detail->bloodStock->blood_group_name ?? '',
'segment'=>$detail->donor->segment ?? '',
'expired_date'=>$cd->expired_date ?? '',
'component_data_id'=>$cd->id ?? '',
'component_name'=>strtoupper($componentName),
'base'=>$m[0] ?? '',
'mb_vol'=>(float)($cd?->mb_vol ?? 0),
'available_vol'=>(float)($cd?->available_vol ?? 0),

];

})
->filter(fn($b)=>$b['available_vol']>0)
->sortBy('expired_date')
->values();

$blood_bag_available = $allAvailableBags;

}

}


/* ============================================================
| Return View
============================================================ */
dd($patientComponentsByBase);
return view('testing_serology.patient-journey.create', compact(

'patient',
'company',
'PatientJourney',
'currentStep',
'blood_bag_available',
'allAvailableBags',
'patientComponentsByBase',
'existingAllocations'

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



    // -------------------------------------------------
    // Common date & time variables used in multiple steps
    // -------------------------------------------------
    $currentDate = now()->format('Y-m-d');      
    $currentTime = now()->format('H:i:s');      
    $currentDateTime = now();     

    // Current step sent from frontend (default step = 1)
    $step = (int) $request->input('current_step', 1);



    // =========================================================
    // STEP 1 : Create / Update Patient Journey
    // =========================================================
    if ($step === 1) {

        // Check if patient journey already exists
        $existing = null;

        if (!empty($request->patient_journey_id)) {
            $existing = PatientJourney::find($request->patient_journey_id);
        }

        // -------------------------------------------------
        // Prevent editing Step 1 if Step 3+ already completed
        // -------------------------------------------------
        if ($existing && in_array($existing->status, [
            'step3_done','step4_done','step5_done','step6_done'
        ])) {
            return response()->json([
                'success' => true,
                'data' => $existing,
                'message' => 'Step 1 cannot be updated because Step 3 or higher is already completed.',
            ], 201);
        }


        // -------------------------------------------------
        // Validation for Step 1 form fields
        // -------------------------------------------------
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

            // Anti body screening fields
            'antibody_option' => 'nullable|in:one,three',
            'antibody_one_dropdown' => 'nullable|string',
            'antibody_three_dropdown_1' => 'nullable|string',
            'antibody_three_dropdown_2' => 'nullable|string',
            'antibody_three_dropdown_3' => 'nullable|string',
        ]);


        // -------------------------------------------------
        // Create or update patient journey record
        // -------------------------------------------------
        $PatientJourney = PatientJourney::updateOrCreate(
            ['patient_id' => $validated['patient_id']], 
            [

                // Basic patient data
                'patient_id' => $validated['patient_id'],
                'method' => $validated['method'],
                'blood_group' => $validated['blood_group'],

                // Forward grouping values
                'anti_a' => $validated['cell']['anti_a'] ?? null,
                'anti_b' => $validated['cell']['anti_b'] ?? null,
                'anti_ab' => $validated['cell']['anti_ab'] ?? null,
                'anti_d1' => $validated['cell']['anti_d1'] ?? null,
                'anti_d2' => $validated['cell']['anti_d2'] ?? null,
                'anti_a1' => $validated['cell']['anti_a1'] ?? null,
                'anti_h' => $validated['cell']['anti_h'] ?? null,

                // Weak D test values
                'igg_m1' => $validated['weakd']['igg_m1'] ?? null,
                'igg_m2' => $validated['weakd']['igg_m2'] ?? null,
                'igg_m' => $validated['weakd']['igg_m'] ?? null,

                // Reverse grouping
                'a_cell' => $validated['reverse']['a_cell'] ?? null,
                'b_cell' => $validated['reverse']['b_cell'] ?? null,
                'o_cell' => $validated['reverse']['o_cell'] ?? null,


                // -------------------------------------------------
                // Anti Body Screen mapping
                // -------------------------------------------------
                'antibody_option' => $validated['antibody_option'] ?? null,

                // If "one" option selected -> antibody_1
                // If "three" option selected -> first dropdown value
                'antibody_1' => $validated['antibody_one_dropdown']
                                ?? $validated['antibody_three_dropdown_1']
                                ?? null,

                'antibody_2' => $validated['antibody_three_dropdown_2'] ?? null,
                'antibody_3' => $validated['antibody_three_dropdown_3'] ?? null,


                // Date / Time
                'date' => $validated['date'],
                'time' => $validated['time'],

                'remark' => $validated['remark'] ?? null,

                // Status updated to step1_done
                'status' => 'step1_done',

                // Optional mother blood group
                'mother_blood_group' => $request->has('mother_blood_group')
                    ? $request->mother_blood_group
                    : null,
            ]
        );


        // Return response after Step 1
        return response()->json([
            'success' => true,
            'data' => $PatientJourney,
            'message' => 'Step 1 saved successfully!',
        ]);
    }



    // =========================================================
    // For Step 2 to Step 6
    // Fetch existing Patient Journey record
    // =========================================================
    $PatientJourney = PatientJourney::findOrFail($request->input('patient_journey_id'));

    // Steps where editing should be locked
    $lockedStates = ['step3_done','step4_done','step5_done','step6_done'];

    $updateData = [];


    // =========================================================
    // Switch case to handle each step logic
    // =========================================================
    switch ($step) {

        // =====================================================
        // STEP 2 : Validation by lab staff
        // =====================================================
        case 2:

            if (in_array($PatientJourney->status, $lockedStates)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Step 2 cannot be updated because Step 3 or higher is already completed.',
                ], 201);
            }

            // Data to update for step 2
            $updateData = [
                'validated_by' => Auth::id(),
                'validation_date' => now()->format('Y-m-d'),
                'validation_time' => now()->format('H:i'),
                'status' => 'step2_done',
            ];

        break;



//         // =====================================================
//         // STEP 3 : Component Allocation from stock
//         // =====================================================
//         case 3:

//             // Prevent editing if later steps completed
//             if (in_array($PatientJourney->status, $lockedStates)) {
//                 return response()->json([
//                     'success' => true,
//                     'message' => 'Step 3 cannot be updated because Step 3 or higher is already completed.',
//                 ], 201);
//             }

           

//             // Validation for component allocation form
//             $validated = $request->validate([
//                 'patient_id' => 'required|exists:patients,id',
//                 'components' => 'required|array|min:1',
//                 'components.*' => 'required|array|min:1',

//                 'components.*.*.name' => 'required|string',
//                 'components.*.*.required_volume' => 'required|numeric|min:1',
//                 'components.*.*.bag_id' => 'required|integer|exists:donor_blood_group_stock_details,id',
//                 'components.*.*.allocation_type' => 'required|in:full,split',
//             ]);


//             // -------------------------------------------------
//             // Use database transaction so all operations
//             // succeed or rollback together
//             // -------------------------------------------------
//             $lastCreatedComponent = DB::transaction(function () use ($request, $PatientJourney ,  $company) {

//                 // Patient journey and patient id
//                 $patientJourneyId = $request->patient_journey_id;
//                 $patientId = $PatientJourney->patient_id;

//                 // Remove old allocations before adding new
//                 PatientJourneysAllocation::where('patient_journey_id', $patientJourneyId)->delete();


//                 // Loop through component groups
//                 foreach ($request->input('components', []) as $base => $componentGroup) {

//                     // Loop through each component
//                     foreach ($componentGroup as $comp) {

//                         // Extract values
//                         $componentName  = trim($comp['name'] ?? '');
//                         $requiredVolume = (float)($comp['required_volume'] ?? 0);
//                         $bagId          = $comp['bag_id'] ?? null;
//                         $allocationType = $comp['allocation_type'] ?? 'full';

//                         // Skip if missing required values
//                         if (!$componentName || !$bagId) continue;


//                         // Fetch blood bag with component details
//                         $bloodBag = DonorBloodGroupStockDetail::with('componentData')->find($bagId);

//                         if (!$bloodBag || !$bloodBag->componentData) continue;


//                         $componentData = $bloodBag->componentData;
//                         $bagBarcode = $componentData->bagbarcode;
//                         $availableVol = (float)$componentData->available_vol;


//                         // -------------------------------------------------
//                         // Generate unique issue number
//                         // -------------------------------------------------
//                         $lastIssueallocation = BloodGroupBagSubComponent::whereNotNull('bag_issue_no_unique')
//                             ->whereHas('patient', function ($query) use ($company) {
//                                 $query->where('blood_bank_name', $company);
//                             })
//                             ->orderBy('id', 'desc')
//                             ->value('bag_issue_no_unique');


//                         if ($lastIssueallocation) {
//                             $lastNumber = intval(substr($lastIssueallocation, 2));
//                             $nextNumber = $lastNumber + 1;
//                         } else {
//                             $nextNumber = 1;
//                         }

//                         $issueNo = 'I-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);


//                         /*
//                         ======================================================
//                         SPLIT ALLOCATION
//                         ======================================================
//                         */

//                          if ($allocationType === 'split') {

//     if ($subVolume <= 0) continue;

//     // Auto-generate unique split suffix like A, B, C, ..., Z, AA, AB...
//     $finalSubName = $this->getNextSubName($bagBarcode);


//     $lastCreated = BloodGroupBagSubComponent::create([
//         'patient_journey_id'                 => $patientJourneyId,
//         'donor_blood_group_stock_details_id' => $bloodBag->id,
//         'donor_id'                           => $bloodBag->donor_id ?? $componentData->donor_id,
//         'bagbarcode'                         => $bagBarcode,
//         'component_data_id'                  => $componentData->id,
//         'component_id'                       => $componentData->component_id,
//         'donor_journey_id'                   => $bloodBag->donor_journey_id,
//         'patient_id'                         => $patientId,
//         'component_name'                     => $finalSubName,   // FINAL NAME HERE
//         'volume'                             => $subVolume,
//         'status'                             => 'allocated',
//         'bag_issue_no_unique'                => $issueNo,
//     ]);

//     PatientJourneysAllocation::create([
//         'patient_journey_id'                 => $patientJourneyId,
//         'patient_id'                         => $patientId,
//         'donor_blood_group_stock_details_id' => $bloodBag->id,
//         'component_data_id'                  => $componentData->id,
//         'component_name'                     => $componentName,
//         'component'                          => $componentName,
//         'donor_id'                           => $bloodBag->donor_id ?? $componentData->donor_id,
//         'volume'                             => $subVolume,
//         'status'                             => 'allocated',
//         'bagbarcode'                         => $bagBarcode,
//         'component_type'                     => 'split',
//         'sub_component_id'                   => $lastCreated->id,
//         'sub_component_name'                 => $finalSubName,
//         'sub_vol'                            => $subVolume,
//         'bag_issue_no_unique'                => $issueNo,
//     ]);

//     // Update parent volume
//     $componentData->available_vol = max(0, $availableVol - $subVolume);
//     $componentData->save();
//     if ((float) $componentData->available_vol === 0) {

//     // 1️⃣ Update donor_blood_group_stock_details
//     $bloodBag->update([
//         'status' => 'allocated',
//     ]);

//     // 2️⃣ Update donor_blood_stocks
//     if ($bloodBag->blood_stock_id) {

//         $bloodStock = DonorBloodStock::lockForUpdate()
//             ->find($bloodBag->blood_stock_id);

//         if ($bloodStock) {

//             // Decode JSON array
//             $bagBarcodes = is_array($bloodStock->stock_bagbarcode)
//                 ? $bloodStock->stock_bagbarcode
//                 : json_decode($bloodStock->stock_bagbarcode, true);

//             // Remove allocated bagbarcode
//             $bagBarcodes = array_values(
//                 array_filter($bagBarcodes, fn ($b) => $b !== $bagBarcode)
//             );

//             // Update stock
//             $bloodStock->update([
//                 'stock_count'     => max(0, $bloodStock->stock_count - 1),
//                 'stock_bagbarcode'=> $bagBarcodes,
//             ]);
//         }
//     }
// }

// }
//             /*
//             |--------------------------------------------------------
//             | ⚡ FULL ALLOCATION
//             |--------------------------------------------------------
//             */
//             elseif ($allocationType === 'full') {

//                 $lastCreated = BloodGroupBagSubComponent::create([
//                     'patient_journey_id'                 => $patientJourneyId,
//                     'donor_blood_group_stock_details_id' => $bloodBag->id,
//                     'donor_id'                           => $bloodBag->donor_id ?? $componentData->donor_id,
//                     'bagbarcode'                         => $bagBarcode,
//                     'component_data_id'                  => $componentData->id,
//                     'component_id'                       => $componentData->component_id,
//                     'donor_journey_id'                   => $bloodBag->donor_journey_id,
//                     'patient_id'                         => $patientId,
//                     'component_name'                     => $bagBarcode,
//                     'volume'                             => $requiredVolume,
//                     'status'                             => 'allocated',
//                     'bag_issue_no_unique'                => $issueNo,
//                 ]);

//                 PatientJourneysAllocation::create([
//                     'patient_journey_id'                 => $patientJourneyId,
//                     'patient_id'                         => $patientId,
//                     'donor_blood_group_stock_details_id' => $bloodBag->id,
//                     'component_data_id'                  => $componentData->id,
//                     'component_name'                     => $componentName,
//                     'component'                          => $componentName,
//                     'donor_id'                           => $bloodBag->donor_id ?? $componentData->donor_id,
//                     'volume'                             => $requiredVolume,
//                     'status'                             => 'allocated',
//                     'bagbarcode'                         => $bagBarcode,
//                     'component_type'                     => 'full',
//                     'sub_component_id'                   => $lastCreated->id,
//                     'sub_component_name'                 => $bagBarcode,
//                     'sub_vol'                            => $requiredVolume,
//                     'bag_issue_no_unique'                => $issueNo,
//                 ]);

//                 // Update parent component volume
//                 $componentData->available_vol = max(0, $availableVol - $requiredVolume);
//                 $componentData->save();
//                 if ((float) $componentData->available_vol === 0.0) {

//     // 1️⃣ Update donor_blood_group_stock_details
//     $bloodBag->update([
//         'status' => 'allocated',
//     ]);

//     // 2️⃣ Update donor_blood_stocks
//     if ($bloodBag->blood_stock_id) {

//         $bloodStock = DonorBloodStock::lockForUpdate()
//             ->find($bloodBag->blood_stock_id);

//         if ($bloodStock) {

//             // Decode JSON array
//             $bagBarcodes = is_array($bloodStock->stock_bagbarcode)
//                 ? $bloodStock->stock_bagbarcode
//                 : json_decode($bloodStock->stock_bagbarcode, true);

//             // Remove allocated bagbarcode
//             $bagBarcodes = array_values(
//                 array_filter($bagBarcodes, fn ($b) => $b !== $bagBarcode)
//             );

//             // Update stock
//             $bloodStock->update([
//                 'stock_count'     => max(0, $bloodStock->stock_count - 1),
//                 'stock_bagbarcode'=> $bagBarcodes,
//             ]);
//         }
//     }
// }

//             }

//                     } // end component loop

//                 } // end group loop



//                 // Update patient journey status after allocation
//                 $PatientJourney->update([
//                     'status' => 'step3_done',
//                     'allocated_by' => Auth::id(),
//                     'bl_date' => now()->toDateString(),
//                     'bl_time' => now()->format('H:i'),
//                 ]);

//             });

//         break;

// =====================================================
// STEP 3 : Component Allocation from stock
// =====================================================
case 3:

// if (in_array($PatientJourney->status, $lockedStates)) {
//     return response()->json([
//         'success' => true,
//         'message' => 'Step 3 cannot be updated because Step 3 or higher is already completed.',
//     ], 201);
// }
// If no components sent, skip step 3
if (!$request->has('components') || empty($request->components)) {
    return response()->json([
        'success' => true,
        'message' => 'No component allocation required.',
        'data' => $PatientJourney
    ]);
}
$validated = $request->validate([
    'patient_id' => 'required|exists:patients,id',
    'components' => 'required|array|min:1',
]);

DB::transaction(function () use ($request, $PatientJourney, $company) {

    $patientJourneyId = $PatientJourney->id;
    $patientId        = $PatientJourney->patient_id;

    foreach ($request->components as $componentGroup) {

        foreach ($componentGroup as $comp) {

            $componentName  = trim($comp['name'] ?? '');
            $requiredVolume = (float)($comp['required_volume'] ?? 0);
            $bagId          = $comp['bag_id'] ?? null;
            $allocationType = $comp['allocation_type'] ?? 'full';
           $patient_component_id = $comp['patient_component_id'] ?? null;
            // Skip invalid rows
            if (!$bagId || $requiredVolume <= 0) {
                continue;
            }

            $bloodBag = DonorBloodGroupStockDetail::with('componentData')
                ->lockForUpdate()
                ->find($bagId);

            if (!$bloodBag || !$bloodBag->componentData) {
                continue;
            }

            $componentData = $bloodBag->componentData;
            $bagBarcode    = $componentData->bagbarcode;
            $availableVol  = (float) $componentData->available_vol;

            // Check already allocated volume
           
            $remainingVolume = $availableVol ;

            if ($remainingVolume <= 0 || $requiredVolume > $remainingVolume) {
                continue;
            }

           // Check bag already allocated
$alreadyAllocated = PatientJourneysAllocation::where([
    'patient_journey_id' => $patientJourneyId,
    'bagbarcode' => $bagBarcode,
    'component' => $componentName
])
->where('allocation_status','allocated')
->exists();

if ($alreadyAllocated && $allocationType === 'full') {
    continue;
}

// Check patient component quantity
$patientComponent = PatientComponent::where([
    'patient_id'=>$patientId,
    'component'=>$componentName
])->first();

if(!$patientComponent){
    continue;
}

$currentAllocated = PatientJourneysAllocation::where([
    'patient_journey_id'=>$patientJourneyId,
    'component'=>$componentName
])
->where('allocation_status','allocated')
->count();

if($currentAllocated >= $patientComponent->quantity){
    continue;
}
            
            // Generate Issue No
            $lastIssue = BloodGroupBagSubComponent::whereNotNull('bag_issue_no_unique')
                ->orderByDesc('id')
                ->value('bag_issue_no_unique');

            $nextNumber = $lastIssue ? intval(substr($lastIssue, 2)) + 1 : 1;
            $issueNo = 'I-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            /*
            ----------------------------------
            SPLIT ALLOCATION
            ----------------------------------
            */

            if ($allocationType === 'split') {

                $subVolume = (float) ($comp['sub_volume'] ?? 0);
                if ($subVolume <= 0) {
                    continue;
                }

                $finalSubName = $this->getNextSubName($bagBarcode);

                $subComponent = BloodGroupBagSubComponent::create([
                    'patient_journey_id' => $patientJourneyId,
                    'donor_blood_group_stock_details_id' => $bloodBag->id,
                    'donor_id' => $bloodBag->donor_id ?? $componentData->donor_id,
                    'bagbarcode' => $bagBarcode,
                    'component_data_id' => $componentData->id,
                    'component_id' => $componentData->component_id,
                    'donor_journey_id' => $bloodBag->donor_journey_id,
                    'patient_id' => $patientId,
                    'component_name' => $finalSubName,
                    'volume' => $subVolume,
                    'status' => 'allocated',
                    'bag_issue_no_unique' => $issueNo,
                ]);

                PatientJourneysAllocation::create([
                    'patient_journey_id' => $patientJourneyId,
                    'patient_id' => $patientId,
                    'donor_blood_group_stock_details_id' => $bloodBag->id,
                    'component_data_id' => $componentData->id,
                    'component_name' => $componentName,
                    'component' => $componentName,
                    'donor_id' => $bloodBag->donor_id ?? $componentData->donor_id,
                    'volume' => $subVolume,
                    'status' => 'allocated',
                    'bagbarcode' => $bagBarcode,
                    'component_type' => 'split',
                    'sub_component_id' => $subComponent->id,
                    'sub_component_name' => $finalSubName,
                    'sub_vol' => $subVolume,
                    'bag_issue_no_unique' => $issueNo,
               'patient_component_id' => $patient_component_id,
                ]);

                $componentData->decrement('available_vol', $subVolume);
            }

            /*
            ----------------------------------
            FULL ALLOCATION
            ----------------------------------
            */

            else {

                $volume = min($requiredVolume, $remainingVolume);

                $subComponent = BloodGroupBagSubComponent::create([
                    'patient_journey_id' => $patientJourneyId,
                    'donor_blood_group_stock_details_id' => $bloodBag->id,
                    'donor_id' => $bloodBag->donor_id ?? $componentData->donor_id,
                    'bagbarcode' => $bagBarcode,
                    'component_data_id' => $componentData->id,
                    'component_id' => $componentData->component_id,
                    'donor_journey_id' => $bloodBag->donor_journey_id,
                    'patient_id' => $patientId,
                    'component_name' => $bagBarcode,
                    'volume' => $volume,
                    'status' => 'allocated',
                    'bag_issue_no_unique' => $issueNo,
                ]);

                PatientJourneysAllocation::create([
                    'patient_journey_id' => $patientJourneyId,
                    'patient_id' => $patientId,
                    'donor_blood_group_stock_details_id' => $bloodBag->id,
                    'component_data_id' => $componentData->id,
                    'component_name' => $componentName,
                    'component' => $componentName,
                    'donor_id' => $bloodBag->donor_id ?? $componentData->donor_id,
                    'volume' => $volume,
                    'status' => 'allocated',
                    'bagbarcode' => $bagBarcode,
                    'component_type' => 'full',
                    'sub_component_id' => $subComponent->id,
                    'sub_component_name' => $bagBarcode,
                    'sub_vol' => $volume,
                    'bag_issue_no_unique' => $issueNo,
                   'patient_component_id' => $patient_component_id,
                ]);

                $componentData->decrement('available_vol', $volume);
            }

            /*
            ----------------------------------
            SAVE STATUS HISTORY
            ----------------------------------
            */

            PatientComponentStatusHistory::create([
                'patient_id' => $patientId,
                'patient_component_id' => $patientComponent->id,
                'action_type' => 'allocate',
                'old_status' => 'pending',
                'new_status' => 'allocated',
                'remark' => 'Component allocated from bag ' . $bagBarcode,
                'action_by' => Auth::id(),
                'action_at' => now(),
            ]);

            /*
            ----------------------------------
            UPDATE BAG STATUS IF EMPTY
            ----------------------------------
            */

            if ($componentData->available_vol <= 0) {
                $bloodBag->update([
                    'status' => 'allocated'
                ]);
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

        // // =====================================================
        // // STEP 4 : Cross Match Testing
        // // =====================================================
        // case 4:

        //     $validated = $request->validate([
        //         'crossmatch.method'        => 'required|string',
        //         'crossmatch.component'     => 'required|string',
        //         'crossmatch.major_rt'      => 'required|string',
        //         'crossmatch.minor_rt'      => 'required|string',
        //         'crossmatch.compatibility' => 'required|string',
        //     ]);

        //     $updateData = [
        //         'cross_method' => $validated['crossmatch']['method'],
        //         'cross_component' => $validated['crossmatch']['component'],
        //         'cross_major_rt' => $validated['crossmatch']['major_rt'] ?? null,
        //         'cross_minor_rt' => $validated['crossmatch']['minor_rt'] ?? null,
        //         'cross_compatibility' => $validated['crossmatch']['compatibility'] ?? null,
        //         'status' => 'step4_done',
        //         'cm_date'=>$currentDate,
        //         'cm_time'=>$currentTime,
        //     ];

        // break;
case 4:

    // $crossmatch = $request->crossmatch;
    // unset($crossmatch['patient_id']);

    // $request->merge(['crossmatch' => $crossmatch]);

    // $validated = $request->validate([
    //     'crossmatch' => 'required|array',
    //     'crossmatch.*.allocation_id' => 'required|integer',
    //     'crossmatch.*.method' => 'required|string',
    //     'crossmatch.*.component' => 'required|string',
    //     'crossmatch.*.major_rt' => 'required|string',
    //     'crossmatch.*.minor_rt' => 'required|string',
    //     'crossmatch.*.compatibility' => 'required|string',
    // ]);
    $crossmatch = $request->crossmatch;
unset($crossmatch['patient_id']);

$request->merge(['crossmatch' => $crossmatch]);

$rules = [
    'crossmatch' => 'required|array',
];

foreach ($request->crossmatch as $index => $item) {

    $rules["crossmatch.$index.allocation_id"] = 'required|integer';

    if ($index == 0) {
        // Only first component required
        $rules["crossmatch.$index.method"] = 'required|string';
        $rules["crossmatch.$index.component"] = 'required|string';
        $rules["crossmatch.$index.major_rt"] = 'required|string';
        $rules["crossmatch.$index.minor_rt"] = 'required|string';
        $rules["crossmatch.$index.compatibility"] = 'required|string';
    } else {
        // Other components optional
        $rules["crossmatch.$index.method"] = 'nullable|string';
        $rules["crossmatch.$index.component"] = 'nullable|string';
        $rules["crossmatch.$index.major_rt"] = 'nullable|string';
        $rules["crossmatch.$index.minor_rt"] = 'nullable|string';
        $rules["crossmatch.$index.compatibility"] = 'nullable|string';
    }
}

$validated = $request->validate($rules);

   foreach ($validated['crossmatch'] as $cross) {

    $allocation = PatientJourneysAllocation::where('id', $cross['allocation_id'])
        ->where('patient_id', $request->patient_id)
        ->first();

    if (!$allocation) {
        continue;
    }

    // 🚫 Skip if already crossmatched
    if ($allocation->cross_match_test_at != null) {
        continue;
    }

    // 🚫 Skip if any required field missing
    if (
        empty($cross['method']) ||
        empty($cross['component']) ||
        empty($cross['major_rt']) ||
        empty($cross['minor_rt']) ||
        empty($cross['compatibility'])
    ) {
        continue;
    }

    // ✅ Update only valid entries
    $allocation->update([
        'allocation_step' => 4,
        'allocation_status' => 'crossmatch_done',

        'patient_cross_method' => $cross['method'],
        'patient_cross_component' => $cross['component'],
        'patient_cross_major_rt' => $cross['major_rt'],
        'patient_cross_minor_rt' => $cross['minor_rt'],
        'patient_cross_compatibility' => $cross['compatibility'],

        'cross_match_test_by' => auth()->id(),
        'cross_match_test_at' => now(),
    ]);
}

    // update journey step
    PatientJourney::where('id', $request->patient_journey_id)->update([
        'status' => 'step4_done',
        'cm_by' => auth()->id(),
        'cm_date' => $currentDate,
        'cm_time' => $currentTime
    ]);

break;

        // =====================================================
        // STEP 5 : Cross Match Validation
        // =====================================================
        // case 5:

        //     $updateData = [
        //         'cross_validated_by' => Auth::id(),
        //         'cross_validation_date' => $currentDate,
        //         'cross_validation_time' => $currentTime,
        //         'status' => 'step5_done',
        //     ];

        // break;

// =====================================================
// STEP 5 : Cross Match Validation
// =====================================================
case 5:

    if ($request->has('allocations')) {

        foreach ($request->allocations as $allocationId) {

            $allocation = PatientJourneysAllocation::find($allocationId);

            if (!$allocation) {
                continue;
            }

            // Skip if already validated
            if (!empty($allocation->cross_match_validate_at)) {
                continue;
            }

            // Update only new validations
            $allocation->update([
                'cross_match_validate_by' => Auth::id(),
                'cross_match_validate_at' => now(),
                'allocation_step' => 5,
                'allocation_status' => 'validated',
            ]);
        }
    }

    // Update journey step
    $updateData = [
        'cross_validated_by' => Auth::id(),
        'cross_validation_date' => $currentDate,
        'cross_validation_time' => $currentTime,
        'status' => 'step5_done',
    ];

break;

        // =====================================================
        // STEP 6 : Final Bag Issue
        // =====================================================
  case 6:

foreach ($request->bag_issue['allocations'] as $bag) {

    $allocation = PatientJourneysAllocation::find($bag['allocation_id']);

    if(!$allocation){
        continue;
    }

    // Skip if already issued
    if($allocation->bag_issue_at){
        continue;
    }

    // ❌ Skip if bag number empty
    if(empty($bag['bag_number'])){
        continue;
    }

    // ❌ Skip if visual inspection empty
    if(empty($bag['visual_inspection'])){
        continue;
    }

    // ❌ Only allow if inspection = all
    if($bag['visual_inspection'] !== 'all'){
        continue;
    }

    $allocation->update([
        'bag_issue_by' => Auth::id(),
        'bag_issue_at' => now(),
        'bag_visual_inspection' => $bag['visual_inspection'],
        'allocation_step' => 6,
        'allocation_status' => 'issued'
    ]);
}

$updateData = [
    'status' => 'step6_done',
    'issued_by' => Auth::id(),
    'bag_issue_date' => $currentDate,
    'bag_issue_time' => $currentTime,
];

break;

    } // END SWITCH



    // =========================================================
    // Final update for steps 2–5
    // =========================================================
    $PatientJourney->update($updateData);


    // Final response
    return response()->json([
        'success' => true,
        'data' => $PatientJourney,
        'message' => "Step $step saved successfully!",
    ]);

} // END FUNCTION
  

}