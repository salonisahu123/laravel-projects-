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
     | - Patients who have at least one journey that is NOT completed,
     |   OR patients who have no journeys at all.
     ===================================================== */
    $patientQuery = Patient::where(function ($q) {
        $q->doesntHave('journeys')
          ->orWhereHas('journeys', function ($q2) {
              $q2->where('status', '!=', 'completed');
          });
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




// public function showCompletedPatients($company, $id)
// {
//     /* =====================================================
//      | Normalize Company
//      ===================================================== */
//     $company = strtolower(preg_replace('/\s+/', '', $company));

//     /* =====================================================
//      | Fetch Patient WITH Completed Journey
//      ===================================================== */
//     $patient = Patient::where('id', $id)
//         ->whereHas('journeys', function ($q) {
//             $q->where('status', 'completed');
//         })
//         ->with([

//             // Only completed journeys
//             'journeys' => function ($q) {
//                 $q->where('status', 'completed')
//                   ->orderBy('id', 'desc');
//             },

//             // All related tables
//             'components',
//             'bagSubComponents',
//             'allocations',
//             'journeyAllocations'
       

//         ])
//         ->firstOrFail();

//     /* =====================================================
//      | View
//      ===================================================== */
//     return view(
//         'report-analytics.completed-journey.patientjourney.view',
//         compact('patient', 'company')
//     );
// }

// public function showCompletedPatients($company, $id)
// {
//     /* =====================================================
//      | Normalize Company
//      ===================================================== */
//     $company = strtolower(preg_replace('/\s+/', '', $company));

//     /* =====================================================
//      | Fetch Patient WITH Completed Journey
//      ===================================================== */
//     $patient = \App\Models\Patient::where('id', $id)
//         ->whereHas('journeys', function ($q) {
//             $q->where('status', 'completed');
//         })
//         ->with([

//             /* ===============================
//              | Completed Journeys
//              =============================== */
//             'journeys' => function ($q) {
//                 $q->where('status', 'completed')
//                   ->orderBy('id', 'desc');
//             },

//             /* ===============================
//              | Requested Components
//              =============================== */
//             'components',

//             /* ===============================
//              | Bag Sub Components (old table)
//              =============================== */
//             'bagSubComponents',

//             /* ===============================
//              | 🔥 MAIN: Allocations (IMPORTANT)
//              =============================== */
//             'allocations' => function ($q) {
//                 $q->orderBy('id', 'desc');
//             },

//             /* ===============================
//              | Journey Allocations (optional)
//              =============================== */
//             'journeyAllocations'
//         ])
//         ->firstOrFail();

//     /* =====================================================
//      | 🔥 Timeline (Status History)
//      ===================================================== */
//     $timeline = \DB::table('patient_component_status_histories')
//         ->where('patient_id', $patient->id)
//         ->orderBy('action_at', 'asc')
//         ->get();

//     /* =====================================================
//      | 🔥 Group Timeline by Bag (BEST PRACTICE)
//      ===================================================== */
//     $timelineByBag = $timeline->groupBy('bag_bar_code');

//     /* =====================================================
//      | 🔥 Allocation Status Summary (OPTIONAL)
//      ===================================================== */
//     $statusSummary = [
//         'issued'        => $patient->allocations->where('allocation_status', 'issued')->count(),
//         'returned'      => $patient->allocations->where('allocation_status', 'returned')->count(),
//         'cancelled'     => $patient->allocations->where('allocation_status', 'cancelled')->count(),
//         'pre_cancelled' => $patient->allocations->where('allocation_status', 'pre_cancelled')->count(),
//     ];

//     /* =====================================================
//      | View
//      ===================================================== */
//     return view(
//         'report-analytics.completed-journey.patientjourney.view',
//         compact(
//             'patient',
//             'company',
//             'timeline',
//             'timelineByBag',
//             'statusSummary'
//         )
//     );
// }

public function showCompletedPatients($company, $id)
{
    $company = strtolower(preg_replace('/\s+/', '', $company));

    $patient = \App\Models\Patient::where('id', $id)
        ->whereHas('journeys', function ($q) {
            $q->where('status', 'completed');
        })
        ->with([
            'journeys' => function ($q) {
                $q->where('status', 'completed')->orderBy('id', 'asc');
            },

            'components',

            // ✅ IMPORTANT: correct source
            'journeys.allocations' => function ($q) {
                $q->orderBy('id', 'asc');
            }
        ])
        ->firstOrFail();


    // ✅ Timeline
    $timeline = \DB::table('patient_component_status_histories as h')
    ->leftJoin('users as u', 'h.action_by', '=', 'u.id')
    ->where('h.patient_id', $patient->id)
    ->orderBy('h.action_at', 'asc')
    ->select(
        'h.*',
        'u.name as action_user_name' // 👈 IMPORTANT
    )
    ->get();

    $timelineByBag = $timeline->groupBy('bag_bar_code');
    $timelineByComponent = $timeline->groupBy('patient_component_id');


    // ✅ Collect ALL allocations
    $allAllocations = collect();

    foreach ($patient->journeys as $journey) {
        $allAllocations = $allAllocations->merge($journey->allocations);
    }


    // ✅ Status summary (correct)
    $statusSummary = [
        'issued'        => $allAllocations->where('allocation_status', 'issued')->count(),
        'returned'      => $allAllocations->where('allocation_status', 'returned')->count(),
        'cancelled'     => $allAllocations->where('allocation_status', 'cancelled')->count(),
        'pre_cancelled' => $allAllocations->where('allocation_status', 'pre_cancelled')->count(),
    ];


    return view(
        'report-analytics.completed-journey.patientjourney.view',
        compact(
            'patient',
            'company',
            'timelineByBag',
            'timelineByComponent',
            'statusSummary',
            'allAllocations' // 🔥 VERY IMPORTANT
        )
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
     ===================================================== */
    $patientQuery = Patient::whereHas('journeys', function ($q) {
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
        ->orderBy('id', 'asc')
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


public function patientCreate($company, Request $request)
{

/* ============================================================
| Neonate Mother–Baby Blood Group Compatibility
| This array defines compatibility mapping between mother's
| blood group and baby's blood group to determine allowed group.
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
| Initial Setup Variables
============================================================ */
$patientId = $request->query('patient'); // Get patient ID from query string

$patient = null;                // Store patient model
$PatientJourney = null;         // Store journey data
$currentStep = 1;               // Default step

// Collections initialization
$patientComponentsByBase = collect();
$allAvailableBags = collect();
$blood_bag_available = collect();
$existingAllocations = collect();


/* ============================================================
| If no patient selected, return empty view
============================================================ */
if (!$patientId) {
return view('testing_serology.patient-journey.create', compact(
'patient','company','PatientJourney','currentStep',
'blood_bag_available','allAvailableBags','patientComponentsByBase','existingAllocations'
));
}


/* ============================================================
| Fetch Patient with components relationship
============================================================ */
$patient = Patient::with('components')->find($patientId);


/* ============================================================
| Fetch Patient Journey with allocations and relations
============================================================ */
$PatientJourney = PatientJourney::where('patient_id',$patientId)
->with('allocations.subComponent','allocations.componentData','allocations.donor')
->first();


/* ============================================================
| Fetch Existing Allocations if journey exists
============================================================ */
if($PatientJourney){

$existingAllocations = PatientJourneysAllocation::where(
'patient_journey_id',$PatientJourney->id
)->get();

}


/* ============================================================
| Determine Current Step based on status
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

// Map journey status to step
$currentStep = $statusStepMap[$PatientJourney->status] ?? 1;

}


/* ============================================================
| Process Requested Components
| Show only remaining (not yet allocated) components
============================================================ */

if ($patient && $patient->components->isNotEmpty()) {

foreach ($patient->components as $component) {

$componentName = strtoupper(trim($component->component)); // Normalize component name

// Extract base (e.g. PRBC, SDP, LD-PRBC, etc.)
preg_match('/^[A-Z]+(?:-[A-Z]+)?/', $componentName, $m);

$base = $m[0] ?? $componentName;
$base = str_replace('-', '', $base); // Normalize base by removing hyphens

// Special handling for WB / WHB
if ($base === 'WB' || preg_match('/^WHB[_-]/', $componentName)) {
$base = 'WHB';
}

$requestedQty = (int)($component->quantity ?? 1);
$allocatedCount = $existingAllocations
    ->where('patient_component_id', $component->id)
    ->count();

// $remainingQty = max(0, $requestedQty - $allocatedCount);
// 🚨 Skip cancelled components completely
if ($component->p_component_status === 'cancelled') {
    continue;
}

// Calculate remaining quantity
$requestedQty = (int)($component->quantity ?? 1);
$allocatedCount = $existingAllocations
    ->where('patient_component_id', $component->id)
    ->count();

$remainingQty = max(0, $requestedQty - $allocatedCount);

// 🚨 Skip if nothing left
if ($remainingQty <= 0) {
    continue;
}
for ($i = 0; $i < $remainingQty; $i++) {

    $patientComponentsByBase->put(
        $base,
        $patientComponentsByBase->get($base, collect())->push([
            'patient_journey_id'=> $PatientJourney->id ?? null,
            'patient_component_status'=> $component->p_component_status ?? null,
            'patient_id' => $patient->id,
            'patient_component_id' => $component->id,
            'name' => $componentName, // ✅ keep original name
            'volume' => (float)($component->volume ?? 0),
            'quantity_index' => $allocatedCount + $i + 1 // ✅ manage index only
        ])
    );
}

// $allocatedCount = $existingAllocations
//     ->where('patient_component_id', $component->id)
//     ->where('allocation_status','allocated')
//     ->count();

// $remainingQty = max(0,$requestedQty - $allocatedCount);


// /* Create rows only for remaining quantity */
// for ($i=0; $i<$remainingQty; $i++) {

// $patientComponentsByBase->put(
// $base,
// $patientComponentsByBase->get($base,collect())->push([
// 'patient_component_id'=>$component->id,
// 'name'=>$componentName,
// 'volume'=>(float)($component->volume ?? 0),
// 'quantity_index'=>$allocatedCount + $i + 1 // sequential index
// ])
// );

// }

}

}


/* ============================================================
| Determine Allowed Blood Groups
============================================================ */

$allowedBloodGroups = [];

// Default: patient's blood group
if ($PatientJourney && $PatientJourney->blood_group) {
$allowedBloodGroups = [$PatientJourney->blood_group];
}


/* Neonate Compatibility Logic */
if(
$PatientJourney &&
$patient->request_type == 'NEONATE' &&
$PatientJourney->mother_blood_group &&
$PatientJourney->blood_group
){

$motherBG = $PatientJourney->mother_blood_group;
$babyBG = $PatientJourney->blood_group;

// Override allowed group using compatibility map
if(isset($neonateCompatibility[$motherBG][$babyBG])){
$allowedBloodGroups = [$neonateCompatibility[$motherBG][$babyBG]];
}

}


/* ============================================================
| Blood Bag Availability Query
============================================================ */

if(!empty($allowedBloodGroups)){

$user = auth()->user();

// Normalize blood bank name
$userBank = strtolower(preg_replace('/\s+/','',$user->blood_bank_name ?? ''));

// Permission checks
$canViewAll =
PermissionHelper::check('blood_stock_view_all') ||
strtolower($user->is_admin) === 'admin';

$canViewBank =
PermissionHelper::check('blood_stock_view_bank') ||
strtolower($user->role_id) === 'admin';

$canViewOwn = PermissionHelper::check('blood_stock_view_own');


/* Base Query */
$stockQuery = DonorBloodGroupStockDetail::with([
'componentData',
'bloodStock:id,blood_group_name',
'donor:id,first_name,last_name,segment,blood_bank_name,user_id'
])
->whereHas('componentData', function($q) {
    $q->where('valid_or_invalid', '!=', 'invalid')
      ->where('stock_wait', 'moved')
      ->whereDate('expired_date', '>=', now())
      ->whereDoesntHave('discardRegister');
})
->whereHas('bloodStock',function($q) use($allowedBloodGroups){

$q->whereIn('blood_group_name',$allowedBloodGroups);

})
->where('status','available');


/* Apply permission filters */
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

$stockQuery->whereRaw('1 = 0'); // No access

}


$stockDetails = $stockQuery->get();


/* Format available blood bags */
if($stockDetails->isNotEmpty()){

$allAvailableBags = $stockDetails
->map(function($detail){

$cd = $detail->componentData;

$componentName = $cd->component ?? '';

preg_match('/^[A-Z]+(?:-[A-Z]+)?/', strtoupper($componentName),$m);
$stockBase = $m[0] ?? '';
$stockBase = str_replace('-', '', $stockBase); // Normalize base by removing hyphens

return [

'stock_detail_id'=>$detail->id,
'bagbarcode'=>$cd->bagbarcode ?? '',
'blood_group'=>$detail->bloodStock->blood_group_name ?? '',
'segment'=>$detail->donor->segment ?? '',
'expired_date'=>$cd->expired_date ?? '',
'component_data_id'=>$cd->id ?? '',
'component_name'=>strtoupper($componentName),
'base'=>$stockBase,
'mb_vol'=>(float)($cd?->mb_vol ?? 0),
'available_vol'=>(float)($cd?->available_vol ?? 0),

];

})
->filter(fn($b)=>$b['available_vol']>0) // Only usable bags
->sortBy('expired_date')                // FIFO logic
->values();

$blood_bag_available = $allAvailableBags;

}

}


/* ============================================================
| Group Issued Bags
============================================================ */

$issuedGroups = collect();

if ($PatientJourney) {

    $issuedAllocations = PatientJourneysAllocation::where(
        'patient_journey_id', $PatientJourney->id
    )
    ->whereIn('allocation_status', ['issued', 'returned'])
    // ->where('allocation_status', 'issued')
    ->whereNotNull('bag_issue_no_unique')
    ->orderBy('bag_issue_at', 'asc')
    ->get();

    // Group by issue number
    $issuedGroups = $issuedAllocations->groupBy('bag_issue_no_unique');
}



$cancelledComponents = collect();

if ($patient && $patient->components->isNotEmpty()) {

    $allocatedComponentIds = PatientJourneysAllocation::where('patient_id', $patient->id)
        ->pluck('patient_component_id')
        ->toArray();

    $cancelledComponents = $patient->components
        ->where('p_component_status', 'cancelled')
        ->filter(function ($component) use ($allocatedComponentIds) {
            return !in_array($component->id, $allocatedComponentIds);
        })
        ->map(function ($component) {

            return [
                'patient_component_id' => $component->id,
                'name' => strtoupper($component->component),
                'volume' => (float)($component->volume ?? 0),
                'quantity' => (int)($component->quantity ?? 0),
                'status' => $component->p_component_status
            ];
        });
}
/* ============================================================
| Return Final View
============================================================ */



return view('testing_serology.patient-journey.create', compact(

'patient',
'company',
'PatientJourney',
'currentStep',
'blood_bag_available',
'allAvailableBags',
'patientComponentsByBase',
'existingAllocations',
'issuedGroups' , 'cancelledComponents'

));

}
public function cancelComponent(Request $request)
{
    $request->validate([
        'patient_id' => 'required|integer',
        'bag_bar_code' => 'required|string',
    ]);

    DB::beginTransaction();

    try {
        $patientId = $request->patient_id;
        $barcode = $request->bag_bar_code;

        // 1️⃣ Get latest history
        $latest = DB::table('patient_component_status_histories')
            ->where('patient_id', $patientId)
            ->where('bag_bar_code', $barcode)
            ->orderByDesc('action_at')
            ->first();

        if (!$latest) {
            return response()->json([
                'status' => false,
                'message' => 'No record found.'
            ], 404);
        }

        if ($latest->new_status === 'cancelled') {
            return response()->json([
                'status' => false,
                'message' => 'Already cancelled.'
            ], 400);
        }

        // 2️⃣ Get allocation row
        $allocation = DB::table('patient_journeys_allocations')
            ->where('patient_id', $patientId)
            ->where('bagbarcode', $barcode)
            ->latest()
            ->first();

        if (!$allocation) {
            throw new \Exception('Allocation not found');
        }

        // 3️⃣ Insert history
        DB::table('patient_component_status_histories')->insert([
            'patient_id' => $latest->patient_id,
            'patient_component_id' => $latest->patient_component_id,
            'action_type' => 'cancel',
            'old_status' => $latest->new_status,
            'new_status' => 'cancelled',
            'remark' => 'Cancelled from bag ' . $barcode,
            'action_by' => auth()->id(),
            'action_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
            'bag_bar_code' => $barcode,
        ]);

        // 4️⃣ Update stock → available
        DB::table('donor_blood_group_stock_details')
            ->where('bagbarcode', $barcode)
            ->update([
                'status' => 'available',
                'updated_at' => now()
            ]);

        // 5️⃣ Restore volume
        DB::table('donor_journey_components_datas')
            ->where('id', $allocation->component_data_id)
            ->increment('available_vol', $allocation->sub_vol);

        // 6️⃣ Update allocation → cancelled
        DB::table('patient_journeys_allocations')
    ->where('id', $allocation->id)
    ->update([
        'allocation_status' => 'cancelled',
        'status' => 'cancelled', // optional (if both used)
        'updated_at' => now()
    ]);

        // 7️⃣ Update patient_components
        $patientComponent = DB::table('patient_components')
            ->where('id', $allocation->patient_component_id)
            ->first();

        if ($patientComponent) {

            if ($patientComponent->quantity > 1) {
                DB::table('patient_components')
                    ->where('id', $patientComponent->id)
                    ->update([
                        'quantity' => $patientComponent->quantity - 1,
                        'updated_at' => now()
                    ]);
            } else {
                DB::table('patient_components')
                    ->where('id', $patientComponent->id)
                    ->update([
                        'p_component_status' => 'cancelled',
                        'updated_at' => now()
                    ]);
            }
        }

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Component cancelled successfully with full rollback.'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function preCancelComponent(Request $request)
{
    $request->validate([
        'patient_component_id' => 'required|integer',
    ]);

    DB::beginTransaction();

    try {

        $component = DB::table('patient_components')
            ->where('id', $request->patient_component_id)
            ->lockForUpdate()
            ->first();

        if (!$component) {
            return response()->json([
                'status' => false,
                'message' => 'Component not found'
            ], 404);
        }

        // 🚨 NEW: Prevent cancel if already cancelled
        if ($component->p_component_status === 'cancelled') {
            return response()->json([
                'status' => false,
                'message' => 'Already cancelled'
            ], 400);
        }

        if ($component->quantity > 1) {

            DB::table('patient_components')
                ->where('id', $component->id)
                ->update([
                    'quantity' => $component->quantity - 1,
                    'updated_at' => now()
                ]);

        } else {

            DB::table('patient_components')
                ->where('id', $component->id)
                ->update([
                    'quantity' => 0, // ✅ important
                    'p_component_status' => 'cancelled',
                    'updated_at' => now()
                ]);
        }

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Component cancelled successfully (pre-allocation)'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
public function returnComponent(Request $request)
{
    $request->validate([
        'patient_id' => 'required|integer',
        'bag_bar_code' => 'required|string',
        'issue_no' => 'nullable|string',
    ]);

    DB::beginTransaction();

    try {

        $patientId = $request->patient_id;
        $barcode = $request->bag_bar_code;
        $issueNo = $request->issue_no ?? null;

        // 1️⃣ Get latest history
        $latest = DB::table('patient_component_status_histories')
            ->where('patient_id', $patientId)
            ->where('bag_bar_code', $barcode)
            ->orderByDesc('action_at')
            ->first();

        if (!$latest) {

            return response()->json([
                'status' => false,
                'message' => 'No record found.'
            ], 404);
        }

        // Prevent duplicate return
        if ($latest->new_status === 'returned') {

            return response()->json([
                'status' => false,
                'message' => 'Already returned.'
            ], 400);
        }

        // 2️⃣ Get allocation
        $allocationQuery = DB::table('patient_journeys_allocations')
            ->where('patient_id', $patientId)
            ->where('bagbarcode', $barcode);

        // ✅ Match issue number if available
        if (!empty($issueNo)) {

            $allocationQuery->where(
                'bag_issue_no_unique',
                $issueNo
            );
        }

        $allocation = $allocationQuery
            ->latest()
            ->first();

        if (!$allocation) {
            throw new \Exception('Allocation not found');
        }

        // 3️⃣ Insert history
        DB::table('patient_component_status_histories')->insert([

            'patient_id' => $latest->patient_id,

            'patient_component_id' => $latest->patient_component_id,

            'action_type' => 'return',

            'old_status' => $latest->new_status,

            'new_status' => 'returned',

            'remark' => 'Returned bag ' . $barcode .
                (!empty($issueNo) ? ' (' . $issueNo . ')' : ''),

            'action_by' => auth()->id(),

            'action_at' => now(),

            'created_at' => now(),

            'updated_at' => now(),

            'bag_bar_code' => $barcode,
        ]);

        // 4️⃣ Update stock → available
        DB::table('donor_blood_group_stock_details')
            ->where('bagbarcode', $barcode)
            ->update([

                'status' => 'available',

                'updated_at' => now()
            ]);

        // 5️⃣ Restore volume
        DB::table('donor_journey_components_datas')
            ->where('id', $allocation->component_data_id)
            ->increment(
                'available_vol',
                $allocation->sub_vol
            );

        // 6️⃣ Update allocation → returned
        DB::table('patient_journeys_allocations')
            ->where('id', $allocation->id)
            ->update([

                'allocation_status' => 'returned',

                'status' => 'returned',

                'updated_at' => now(),

                'return_date_time' => now()
            ]);

        // 7️⃣ Update patient component
        $patientComponent = DB::table('patient_components')
            ->where('id', $allocation->patient_component_id)
            ->first();

        if ($patientComponent) {

            // Reduce quantity if multiple
            if (($patientComponent->quantity ?? 1) > 1) {

                DB::table('patient_components')
                    ->where('id', $patientComponent->id)
                    ->update([

                        'quantity' =>
                            $patientComponent->quantity - 1,

                        'updated_at' => now()
                    ]);

            } else {

                DB::table('patient_components')
                    ->where('id', $patientComponent->id)
                    ->update([

                        'p_component_status' => 'returned',

                        'updated_at' => now()
                    ]);
            }
        }

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Component returned successfully.'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
// public function showstiker1($company, $id, $issue)
// {
//     $subComponents = \App\Models\BloodGroupBagSubComponent::with([
//         'donor',
//         'donorJourney',
//         'donorJourney.ttdTests',
//         'component',
//         'componentData',
//         'patientJourney.allocations',
//         'patientJourney.issuedByUser',
//         'patientJourney.crossValidatedByUser',
//         'patient'
//     ])
//     ->where('patient_journey_id', $id)

//     ->whereHas('patientJourney.allocations', function ($q) use ($issue) {

//         $q->where('allocation_status', 'issued')

//           ->whereColumn(
//               'patient_journeys_allocations.bagbarcode',
//               'blood_group_bag_sub_components.bagbarcode'
//           );

//         // 🔥 NOW WORKS
//         if ($issue && $issue !== 'all') {
//             $q->where('bag_issue_no_unique', $issue);
//         }
//     })

//     ->get();

//     $patientJourney = \App\Models\PatientJourney::with('patient')->findOrFail($id);
//     $patient = $patientJourney->patient;

//     return view('testing_serology.patient-journey.Reports.stiker1', compact(
//         'subComponents',
//         'patient',
//         'patientJourney',
//         'company'
//     ));
// }
public function showstiker1($company, $id, $issue)
{
    $subComponents = \App\Models\BloodGroupBagSubComponent::with([
        'donor',
        'donorJourney',
        'donorJourney.ttdTests',
        'component',
        'componentData',

        // ✅ load allocation users
        'patientJourney.allocations.crossMatchTestBy',
        'patientJourney.allocations.crossMatchValidateBy',
        'patientJourney.allocations.crossMatchIssueBy',

        'patient'
    ])
    ->where('patient_journey_id', $id)

    ->whereHas('patientJourney.allocations', function ($q) use ($issue) {

        $q->where('allocation_status', 'issued')
          ->whereColumn(
              'patient_journeys_allocations.bagbarcode',
              'blood_group_bag_sub_components.bagbarcode'
          );

        if ($issue && $issue !== 'all') {
            $q->where('bag_issue_no_unique', $issue);
        }
    })
    ->get();


    // 🔥 IMPORTANT: MAP allocation → subComponent
    $subComponents = $subComponents->map(function ($sub) use ($issue) {

        $alloc = $sub->patientJourney->allocations
            ->where('bagbarcode', $sub->bagbarcode)
            ->where('allocation_status', 'issued');

        if ($issue && $issue !== 'all') {
            $alloc = $alloc->where('bag_issue_no_unique', $issue);
        }

        $alloc = $alloc->first();

        if ($alloc) {
            $sub->bag_issue_no_unique = $alloc->bag_issue_no_unique;
            $sub->bag_issue_at        = $alloc->bag_issue_at;

            $sub->crossMatchTestBy     = $alloc->crossMatchTestBy;
            $sub->crossMatchValidateBy = $alloc->crossMatchValidateBy;
            $sub->issuedByUser    = $alloc->issuedByUser;

            $sub->patient_cross_compatibility = $alloc->patient_cross_compatibility;
        }

        return $sub;
    });


    $patientJourney = \App\Models\PatientJourney::with('patient')->findOrFail($id);
    $patient = $patientJourney->patient;

    return view('testing_serology.patient-journey.Reports.stiker1', compact(
        'subComponents',
        'patient',
        'patientJourney',
        'company'
    ));
}
// public function showstiker2($company, $id)
// {
//     // 1️⃣ Get all subcomponents linked to this patient journey, with all relations
//     $subComponents = \App\Models\BloodGroupBagSubComponent::with([
//         'donor',
//         'donorJourney',
//         'component',
//         'componentData',
//         'patientJourney'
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
//     return view('testing_serology.patient-journey.Reports.stiker2', compact(
//         'subComponents',
//         'patient',
//         'patientJourney'
//     ));
// }
public function showstiker2($company, $id, $issue)

{
  
    // 1️⃣ Get ONLY issued subcomponents
    $subComponents = \App\Models\BloodGroupBagSubComponent::with([
        'donor',
        'donorJourney',
        'component',
        'componentData',
        'patientJourney'
    ])
    ->where('patient_journey_id', $id)

    ->whereHas('patientJourney.allocations', function ($q) use ($issue) {

    $q->where('allocation_status', 'issued')

      ->whereColumn(
          'patient_journeys_allocations.bagbarcode',
          'blood_group_bag_sub_components.bagbarcode'
      );

    // 🔥 APPLY ISSUE FILTER ONLY WHEN NEEDED
    if ($issue && $issue !== 'all') {
        $q->where('bag_issue_no_unique', $issue);
    }
})

    ->get();

    // 2️⃣ Patient info
    $patientJourney = \App\Models\PatientJourney::with('patient')->findOrFail($id);
    $patient = $patientJourney->patient;

    // 3️⃣ TTD Tests
    $ttdTests = \DB::table('donor_journey_ttd_tests')
        ->whereIn('donor_journey_data_id', $subComponents->pluck('component_data_id'))
        ->get()
        ->groupBy('donor_journey_data_id');

    // 4️⃣ Attach TTD
    $subComponents->each(function ($sub) use ($ttdTests) {
        $sub->ttd_tests_result = $ttdTests[$sub->component_data_id] ?? collect([]);
    });

    // 5️⃣ View
    return view('testing_serology.patient-journey.Reports.stiker2', compact(
        'subComponents',
        'patient',
        'patientJourney'
    ));
}


public function showissueReport($company, $id, $issue)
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
    // $subComponents = $patientJourney->allocations
    //      ->where('allocation_status','issued')
    //     ->pluck('subComponent')
    //     ->filter()
    //     ->values();
    
    $allocations = $patientJourney->allocations
    ->where('allocation_status','issued')
    ->values();

$subComponents = $allocations->map(function ($alloc) {
    $sub = $alloc->subComponent;

    if ($sub) {
        // ✅ attach allocation data into subComponent
        $sub->patient_cross_compatibility = $alloc->patient_cross_compatibility;
        $sub->patient_cross_major_rt = $alloc->patient_cross_major_rt;
        $sub->patient_cross_minor_rt = $alloc->patient_cross_minor_rt;
    }

    return $sub;
})->filter()->values();
    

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

            // WhatsApp BGV Notification (if enabled)
            try {
                $bloodBankUser = \App\Helpers\WhatsAppHelper::resolveBloodBankUser(auth()->user());
                if (\App\Helpers\WhatsAppHelper::canSend('wa_bgv_msg', auth()->user())) {
                    $patient = Patient::find($PatientJourney->patient_id);
                    if ($patient && $patient->mobile_number) {
                        $patientFullName = trim(($patient->prefix ?? '') . ' ' . $patient->first_name . ' ' . ($patient->middle_name ?? '') . ' ' . ($patient->surname ?? ''));
                        $bankTitle = $bloodBankUser ? ($bloodBankUser->blood_bank_name ?: $company) : $company;
                        $bgName = $PatientJourney->blood_group ?? 'Validated';

                        $bgvMsg = "Dear {$patientFullName},\n"
                                . "Your Blood Group Validation (BGV) has been successfully completed at {$bankTitle}.\n"
                                . "Validated Blood Group: {$bgName}\n"
                                . "Validated On: " . now()->format('d-m-Y H:i') . "\n\n"
                                . "— {$bankTitle}";

                        \App\Helpers\WhatsAppHelper::send($patient->mobile_number, $bgvMsg, null, auth()->user(), 'wa_bgv_msg');
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('WhatsApp BGV Error: ' . $e->getMessage());
            }

        break;


// =====================================================
// STEP 3 : Component Allocation from stock
// =====================================================
case 3:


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

    // Determine sequential Issue No for this journey scoped to the individual blood bank
    $issueNo = $PatientJourney->report_unique_issue_no;
    if (empty($issueNo)) {
        $bankName = $PatientJourney->patient->blood_bank_name ?: (auth()->user()->blood_bank_name ?: $company);
        $userBloodBank = strtolower(str_replace([' ', '_'], '', $bankName));

        $bankIssuesCount = \App\Models\PatientJourney::whereNotNull('report_unique_issue_no')
            ->whereHas('patient', function ($q) use ($userBloodBank) {
                $q->whereRaw("LOWER(REPLACE(REPLACE(blood_bank_name, ' ', ''), '_', '')) = ?", [$userBloodBank]);
            })
            ->count();

        $lastPjIssue = \App\Models\PatientJourney::whereNotNull('report_unique_issue_no')
            ->whereHas('patient', function ($q) use ($userBloodBank) {
                $q->whereRaw("LOWER(REPLACE(REPLACE(blood_bank_name, ' ', ''), '_', '')) = ?", [$userBloodBank]);
            })
            ->orderByRaw("CAST(SUBSTRING(report_unique_issue_no, 3) AS UNSIGNED) DESC")
            ->value('report_unique_issue_no');

        $lastAllocIssue = \App\Models\PatientJourneysAllocation::whereNotNull('bag_issue_no_unique')
            ->whereHas('patient', function ($q) use ($userBloodBank) {
                $q->whereRaw("LOWER(REPLACE(REPLACE(blood_bank_name, ' ', ''), '_', '')) = ?", [$userBloodBank]);
            })
            ->orderByRaw("CAST(SUBSTRING(bag_issue_no_unique, 3) AS UNSIGNED) DESC")
            ->value('bag_issue_no_unique');

        $maxNum = 0;
        if ($lastPjIssue && preg_match('/(\d+)/', $lastPjIssue, $m1)) {
            $maxNum = max($maxNum, (int)$m1[1]);
        }
        if ($lastAllocIssue && preg_match('/(\d+)/', $lastAllocIssue, $m2)) {
            $maxNum = max($maxNum, (int)$m2[1]);
        }

        // If maxNum is abnormally high (e.g. > 1000 or inherited from global 2800+ legacy count),
        // normalize to the bank's actual issue count so this blood bank's series starts from 1 (I-00001)
        if ($maxNum > ($bankIssuesCount + 50)) {
            $nextNumber = $bankIssuesCount + 1;
        } else {
            $nextNumber = max(1, $maxNum + 1);
        }

        $issueNo = 'I-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
        $PatientJourney->update(['report_unique_issue_no' => $issueNo]);
    }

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

            // Security & Safety check: Cannot allocate invalid, un-moved, expired or discarded bags
            if ($componentData->valid_or_invalid === 'invalid' 
                || $componentData->stock_wait !== 'moved'
                || ($componentData->expired_date && \Carbon\Carbon::parse($componentData->expired_date)->endOfDay()->isPast())) {
                continue;
            }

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
                 'bag_bar_code'=>  $bagBarcode,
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

   
case 4:

   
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
     ->where(function ($q) {
        $q->whereNotIn('allocation_status', ['returned', 'cancelled'])
          ->orWhereNull('allocation_status');
    })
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

    PatientComponentStatusHistory::create([
    'patient_id' => $allocation->patient_id,
    'patient_component_id' => $allocation->id,
    'action_type' => 'crossmatch_done',
    'old_status' => 'allocated',
    'new_status' => 'crossmatch_done',
    'remark' => 'Crossmatch completed',
    'action_by' => Auth::id(),
    'action_at' => now(),
    'bag_bar_code'=>  $allocation->bagbarcode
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
       
case 5:

    if ($request->has('allocations')) {

        foreach ($request->allocations as $allocationId) {

          $allocation = PatientJourneysAllocation::where('id', $allocationId)
     ->where(function ($q) {
        $q->whereNotIn('allocation_status', ['returned', 'cancelled'])
          ->orWhereNull('allocation_status');
    })
    ->first();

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

            PatientComponentStatusHistory::create([
    'patient_id' => $allocation->patient_id,
    'patient_component_id' => $allocation->id,
    'action_type' => 'validated',
    'old_status' => 'crossmatch_done',
    'new_status' => 'validated',
    'remark' => 'Crossmatch validated',
    'action_by' => Auth::id(),
    'action_at' => now(),
     'bag_bar_code'=>  $allocation->bagbarcode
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
case 6:

// 🔥 STEP 1: Generate Issue Number if NULL
$patientJourney = \App\Models\PatientJourney::with('patient')
    ->find($request->patient_journey_id);

if ($patientJourney && empty($patientJourney->report_unique_issue_no)) {

    // Normalize logged-in user's blood bank
    $bankName = $patientJourney->patient->blood_bank_name ?: (auth()->user()->blood_bank_name ?: '');
    $userBloodBank = strtolower(str_replace([' ', '_'], '', $bankName));

    $bankIssuesCount = \App\Models\PatientJourney::whereNotNull('report_unique_issue_no')
        ->whereHas('patient', function ($q) use ($userBloodBank) {
            $q->whereRaw("LOWER(REPLACE(REPLACE(blood_bank_name, ' ', ''), '_', '')) = ?", [$userBloodBank]);
        })
        ->count();

    // Get last issue number for same blood bank
    $lastIssue = \App\Models\PatientJourney::whereNotNull('report_unique_issue_no')
        ->whereHas('patient', function ($q) use ($userBloodBank) {
            $q->whereRaw("LOWER(REPLACE(REPLACE(blood_bank_name, ' ', ''), '_', '')) = ?", [$userBloodBank]);
        })
        ->orderByRaw("CAST(SUBSTRING(report_unique_issue_no, 3) AS UNSIGNED) DESC")
        ->value('report_unique_issue_no');

    $lastAllocIssue = \App\Models\PatientJourneysAllocation::whereNotNull('bag_issue_no_unique')
        ->whereHas('patient', function ($q) use ($userBloodBank) {
            $q->whereRaw("LOWER(REPLACE(REPLACE(blood_bank_name, ' ', ''), '_', '')) = ?", [$userBloodBank]);
        })
        ->orderByRaw("CAST(SUBSTRING(bag_issue_no_unique, 3) AS UNSIGNED) DESC")
        ->value('bag_issue_no_unique');

    $maxNum = 0;
    if ($lastIssue && preg_match('/(\d+)/', $lastIssue, $m1)) {
        $maxNum = max($maxNum, (int)$m1[1]);
    }
    if ($lastAllocIssue && preg_match('/(\d+)/', $lastAllocIssue, $m2)) {
        $maxNum = max($maxNum, (int)$m2[1]);
    }

    // Normalization guard: If maxNum is abnormally high (> 1000 or inherited from global count), normalize to bank count
    if ($maxNum > ($bankIssuesCount + 50)) {
        $newNumber = $bankIssuesCount + 1;
    } else {
        $newNumber = max(1, $maxNum + 1);
    }

    $newIssueNo = 'I-' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);

    $patientJourney->update([
        'report_unique_issue_no' => $newIssueNo
    ]);
} else {
    $newIssueNo = $patientJourney->report_unique_issue_no ?? null;
}


// 🔥 STEP 2: Loop through allocations
$targetIssueDate = null;
$targetIssueTime = null;

if (!empty($request->bag_issue['allocations'])) {
    foreach ($request->bag_issue['allocations'] as $bag) {

        if (empty($bag['allocation_id'])) {
            continue;
        }

        $allocation = PatientJourneysAllocation::where('id', $bag['allocation_id'])
            ->where(function ($q) {
                $q->whereNotIn('allocation_status', ['returned', 'cancelled'])
                  ->orWhereNull('allocation_status');
            })
            ->first();

        if (!$allocation) {
            continue;
        }

        $userDateTime = !empty($bag['issue_date'])
            ? \Carbon\Carbon::parse($bag['issue_date'])
            : now();

        // If already issued, check if date was updated
        if ($allocation->bag_issue_at) {
            if (!empty($bag['issue_date'])) {
                $newDate = $userDateTime->format('Y-m-d H:i:s');
                $oldDate = \Carbon\Carbon::parse($allocation->bag_issue_at)->format('Y-m-d H:i:s');
                
                if ($newDate != $oldDate) {
                    $allocation->update([
                        'bag_issue_at' => $newDate
                    ]);
                }
            }
            $targetIssueDate = $userDateTime->format('Y-m-d');
            $targetIssueTime = $userDateTime->format('H:i:s');
            continue;
        }

        // ❌ Skip if bag number empty
        if (empty($bag['bag_number'])) {
            continue;
        }

        // ❌ Skip if visual inspection empty
        if (empty($bag['visual_inspection'])) {
            continue;
        }

        // ❌ Only allow if inspection = all
        if ($bag['visual_inspection'] !== 'all') {
            continue;
        }

        $finalIssueNo = $patientJourney->report_unique_issue_no ?? $allocation->bag_issue_no_unique ?? $newIssueNo;

        $allocation->update([
            'bag_issue_by' => Auth::id(),
            'bag_issue_at' => $userDateTime->format('Y-m-d H:i:s'),
            'bag_visual_inspection' => $bag['visual_inspection'],
            'allocation_step' => 6,
            'allocation_status' => 'issued',
            'bag_issue_no_unique' => $finalIssueNo
        ]);

        if ($allocation->sub_component_id) {
            \App\Models\BloodGroupBagSubComponent::where('id', $allocation->sub_component_id)
                ->update([
                    'bag_issue_no_unique' => $finalIssueNo
                ]);
        }

        $targetIssueDate = $userDateTime->format('Y-m-d');
        $targetIssueTime = $userDateTime->format('H:i:s');

        PatientComponentStatusHistory::create([
            'patient_id' => $allocation->patient_id,
            'patient_component_id' => $allocation->id,
            'action_type' => 'bag_issued',
            'old_status' => 'validated',
            'new_status' => 'issued',
            'remark' => 'Bag Issued',
            'action_by' => Auth::id(),
            'action_at' => now(),
            'bag_bar_code' => $allocation->bagbarcode
        ]);
    }
}


// 🔥 STEP 3: Update Journey Status
$updateData = [
    'status' => 'step6_done',
    'issued_by' => Auth::id(),
    'bag_issue_date' => $targetIssueDate ?: ($PatientJourney->bag_issue_date ?: $currentDate),
    'bag_issue_time' => $targetIssueTime ?: ($PatientJourney->bag_issue_time ?: $currentTime),
];

// WhatsApp Blood Issue Report Notification (if enabled)
try {
    $bloodBankUser = \App\Helpers\WhatsAppHelper::resolveBloodBankUser(auth()->user());
    if (\App\Helpers\WhatsAppHelper::canSend('wa_blood_issue_msg', auth()->user())) {
        $patient = Patient::find($PatientJourney->patient_id);
        if ($patient && $patient->mobile_number) {
            $patientFullName = trim(($patient->prefix ?? '') . ' ' . $patient->first_name . ' ' . ($patient->middle_name ?? '') . ' ' . ($patient->surname ?? ''));
            $bankTitle = $bloodBankUser ? ($bloodBankUser->blood_bank_name ?: $company) : $company;
            $issueNo = $patientJourney->report_unique_issue_no ?? ($newIssueNo ?? 'Issued');
            $issueReportUrl = route('patientIndex.isssue-report-qr', ['company' => $company, 'id' => $PatientJourney->id]);

            $issueMsg = "Dear {$patientFullName},\n"
                      . "Your Blood Component Issue Report ({$issueNo}) has been generated successfully by {$bankTitle}.\n"
                      . "You can view your Blood Issue Report here: {$issueReportUrl}\n\n"
                      . "— {$bankTitle}";

            \App\Helpers\WhatsAppHelper::send($patient->mobile_number, $issueMsg, null, auth()->user(), 'wa_blood_issue_msg');
        }
    }
} catch (\Exception $e) {
    \Illuminate\Support\Facades\Log::error('WhatsApp Blood Issue Error: ' . $e->getMessage());
}

break;

        // =====================================================
        // STEP 6 : Final Bag Issue
        // =====================================================
//   case 6:

// foreach ($request->bag_issue['allocations'] as $bag) {

//   $allocation = PatientJourneysAllocation::where('id', $bag['allocation_id'])
//      ->where(function ($q) {
//         $q->whereNotIn('allocation_status', ['returned', 'cancelled'])
//           ->orWhereNull('allocation_status');
//     })
//     ->first();

//     if(!$allocation){
//         continue;
//     }

//     // Skip if already issued
//     if($allocation->bag_issue_at){
//         continue;
//     }

//     // ❌ Skip if bag number empty
//     if(empty($bag['bag_number'])){
//         continue;
//     }

//     // ❌ Skip if visual inspection empty
//     if(empty($bag['visual_inspection'])){
//         continue;
//     }

//     // ❌ Only allow if inspection = all
//     if($bag['visual_inspection'] !== 'all'){
//         continue;
//     }

//     $allocation->update([
//         'bag_issue_by' => Auth::id(),
//         'bag_issue_at' => now(),
//         'bag_visual_inspection' => $bag['visual_inspection'],
//         'allocation_step' => 6,
//         'allocation_status' => 'issued'
//     ]);

//         PatientComponentStatusHistory::create([
//     'patient_id' => $allocation->patient_id,
//     'patient_component_id' => $allocation->id,
//     'action_type' => 'bag_issued',
//     'old_status' => 'validated',
//     'new_status' => 'issued',
//     'remark' => 'Bag Issued',
//     'action_by' => Auth::id(),
//     'action_at' => now(),
//      'bag_bar_code'=>  $allocation->bagbarcode
// ]);
// }

// $updateData = [
//     'status' => 'step6_done',
//     'issued_by' => Auth::id(),
//     'bag_issue_date' => $currentDate,
//     'bag_issue_time' => $currentTime,
// ];

// break;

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