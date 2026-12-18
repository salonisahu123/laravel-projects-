<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
use App\Models\Donor;
use App\Models\Camp;
use App\Models\PatientJourney;
use App\Models\ConsumablesStock;
use App\Models\DonorBloodStock;
use App\Models\BloodBankBanner;
use App\Models\DonorBloodGroupStockDetail;
use App\Models\DonorJourneyComponentsData;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Helpers\PermissionHelper;

use Carbon\Carbon;

class DashboardController extends Controller
{
    public function getVoluntaryDonorData($days)
{
  
    $endDate = now();
    $startDate = now()->subDays($days - 1);

    $data = \App\Models\Donor::selectRaw('DATE(created_at) as date, COUNT(*) as count')
        ->where('donor_type', 'VOLUNTARY')
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy('date')
        ->orderBy('date')
        ->get();
 
    return response()->json([
        'dates' => $data->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M')),
        'counts' => $data->pluck('count'),
    ]);
}

//     public function index($company)
//     {

//     // Patient details
//     $result = [];
// // Patient details
// $journeyPatients = PatientJourney::with('patient')->get()->keyBy('patient_id');

// // Get all registered patients (including those without journey)
// $allPatients = Patient::orderBy('created_at', 'desc')
//     ->get();

// // Merge data into one list
// $patient_detail = $allPatients->map(function ($patient) use ($journeyPatients) {
//     $patient->journey = $journeyPatients[$patient->id] ?? null; // attach journey if exists
//     return $patient;
// }); // 👈 this closing parenthesis and semicolon were missing

    
// $blood_stock =DonorBloodStock ::all();
//     // Count totals
//     $patientCount = Patient::where('status','active')->count();
//     $donorCount   = Donor::where('status','active')->count();
//     $campCount    = Camp::count();

//     // ---- Near to Expired Logic ----
//     $now = Carbon::now();
//     $startOfMonth = $now->copy()->startOfMonth();
//     $endOfMonth   = $now->copy()->endOfMonth();

//     $query = DonorBloodGroupStockDetail::with(['componentData' => function ($q) {
//             $q->select('id', 'component', 'expired_date', 'bagbarcode', 'mb_vol', 'available_vol');
//         }])
//         ->where('status', '!=', 'allocated')
//         ->whereHas('componentData', function ($q) {
//             $q->whereNotNull('expired_date');
//         });

//     // 1️⃣ Try to get entries expiring this month
//     $currentMonthData = (clone $query)
//         ->whereHas('componentData', function ($q) use ($startOfMonth, $endOfMonth) {
//             $q->whereBetween('expired_date', [$startOfMonth, $endOfMonth]);
//         })
//         ->orderBy(
//             DonorJourneyComponentsData::select('expired_date')
//                 ->whereColumn('donor_journey_components_datas.id', 'donor_blood_group_stock_details.component_data_id')
//                 ->limit(1)
//         )
//         ->take(5)
//         ->get();

//     // 2️⃣ If not enough, get next earliest expiry
//     if ($currentMonthData->count() < 5) {
//         $remainingCount = 5 - $currentMonthData->count();

//         $nextNearExpiry = (clone $query)
//             ->whereHas('componentData', function ($q) use ($endOfMonth) {
//                 $q->where('expired_date', '>', $endOfMonth);
//             })
//             ->orderBy(
//                 DonorJourneyComponentsData::select('expired_date')
//                     ->whereColumn('donor_journey_components_datas.id', 'donor_blood_group_stock_details.component_data_id')
//                     ->limit(1)
//             )
//             ->take($remainingCount)
//             ->get();

//         $nearToExpired = $currentMonthData->merge($nextNearExpiry);
//     } else {
//         $nearToExpired = $currentMonthData;
//     }

//     // 3️⃣ If still empty, show all unallocated
//     if ($nearToExpired->count() === 0) {
//         $nearToExpired = $query
//             ->orderBy(
//                 DonorJourneyComponentsData::select('expired_date')
//                     ->whereColumn('donor_journey_components_datas.id', 'donor_blood_group_stock_details.component_data_id')
//                     ->limit(1)
//             )
//             ->take(5)
//             ->get();
//     }

// $issues = ConsumablesStock::select(
//         'consumables_stocks.*',
//         'consumable_issues.issue_date'
//     )
//     ->leftJoin('consumable_issues', 'consumables_stocks.id', '=', 'consumable_issues.consumable_id')
//     ->whereColumn('consumables_stocks.quantity', '<', 'consumables_stocks.threshold')
//     ->orderBy('consumables_stocks.id', 'desc')
//     ->get();
     
     
//     //  ----------------------------------------------------------------------
//     $stocks = DonorBloodStock::with([
//     'stockDetails' => function ($q) {
//         $q->where('status', 'available')
//           ->whereHas('componentData', function ($cd) {
//               $cd->where('available_vol', '>', 0);
//           })
//           ->with(['componentData']);
//     },
// ])->get();



// // foreach ($stocks as $stock) {

// //     $bloodGroup = $stock->blood_group_name;
// //     $result[$bloodGroup] = [];

// //     foreach ($stock->stockDetails as $detail) {

// //         $component = $detail->componentData->component;  // PRBC / FFP / etc.

// //         if (!isset($result[$bloodGroup][$component])) {
// //             $result[$bloodGroup][$component] = 0;
// //         }

// //         // Increase count
// //         $result[$bloodGroup][$component]++;
// //     }
// // }
// foreach ($stocks as $stock) {

//     $bloodGroup = $stock->blood_group_name;
//     $result[$bloodGroup] = [];

//     foreach ($stock->stockDetails as $detail) {

//         // SAFELY get expired date
//         $expiredDate = $detail->componentData->expired_date ?? null;

//         // SKIP if expired
//         if ($expiredDate && $expiredDate < now()->toDateString()) {
//             continue; // <-- do not count expired bags
//         }

//         $component = $detail->componentData->component;  // PRBC / FFP / etc.

//         if (!isset($result[$bloodGroup][$component])) {
//             $result[$bloodGroup][$component] = 0;
//         }

//         $result[$bloodGroup][$component]++;
//     }
// }



//     // ---------------------------------

//     return view('dashboard', compact(
//         'blood_stock',
//         'patient_detail',
//         'patientCount',
//         'donorCount',
//         'campCount',
//         'nearToExpired',
//         'issues','result'
//     ));
//     }

// public function index($company = null)
// {
//     $user = auth()->user();
//     $isAdmin = strtolower($user->is_admin) === 'admin';

//     // If NOT admin → enforce the user's blood bank
//     if (!$isAdmin) {
//         $company = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

//     }

//     $result = [];

//     /* ---------------------------------------------------------
//      * 0. GET DONOR IDs FOR THIS BLOOD BANK (NON-ADMIN ONLY)
//      * --------------------------------------------------------- */
//     $relevantDonorIds = [];
//     if (!$isAdmin) {
//         $relevantDonorIds = Donor::where('blood_bank_name', $company)
//             ->pluck('id')
//             ->toArray();
//     }

//     /* ---------------------------------------------------------
//      * 1. PATIENTS + JOURNEY (DIRECT BLOOD BANK FILTER)
//      * --------------------------------------------------------- */
//     $allPatients = Patient::when(!$isAdmin, fn($q) => $q->where('blood_bank_name', $company))
//         ->orderBy('created_at', 'desc')
//         ->get();

//     $journeyPatients = PatientJourney::with('patient')
//         ->when(!$isAdmin, function ($q) use ($company) {
//             $q->whereHas('patient', fn($qp) => $qp->where('blood_bank_name', $company));
//         })
//         ->get()
//         ->keyBy('patient_id');

//     $patient_detail = $allPatients->map(function ($patient) use ($journeyPatients) {
//         $patient->journey = $journeyPatients[$patient->id] ?? null;
//         return $patient;
//     });


//     /* ---------------------------------------------------------
//      * 2. COUNTS
//      * --------------------------------------------------------- */
//     $patientCount = Patient::where('status', 'active')
//         ->when(!$isAdmin, fn($q) => $q->where('blood_bank_name', $company))
//         ->count();

//     $donorCount = Donor::where('status', 'active')
//         ->when(!$isAdmin, fn($q) => $q->where('blood_bank_name', $company))
//         ->count();

//     $campCount = Camp::when(!$isAdmin, fn($q) => $q->where('blood_bank_name', $company))
//         ->count();


//     /* ---------------------------------------------------------
//      * 3. LOW CONSUMABLES (DIRECT BLOOD BANK FILTER)
//      * --------------------------------------------------------- */
//     $issues = ConsumablesStock::select('consumables_stocks.*', 'consumable_issues.issue_date')
//         ->leftJoin('consumable_issues', 'consumables_stocks.id', '=', 'consumable_issues.consumable_id')
//         ->when(!$isAdmin, fn($q) => $q->where('consumables_stocks.blood_bank_name', $company))
//         ->whereColumn('consumables_stocks.quantity', '<', 'consumables_stocks.threshold')
//         ->orderBy('consumables_stocks.id', 'desc')
//         ->get();


//     /* ---------------------------------------------------------
//      * 4. NEAR-TO-EXPIRED BAGS
//      *    Filter via componentData → donor_id → donor.blood_bank_name
//      * --------------------------------------------------------- */
//     $now = Carbon::now();
//     $start = $now->startOfMonth();
//     $end   = $now->endOfMonth();

//     $baseQuery = DonorBloodGroupStockDetail::with(['componentData','donor'])
//         ->where('status', '!=', 'allocated')
//         ->whereHas('componentData', function ($cd) use ($isAdmin, $relevantDonorIds) {
//             $cd->whereNotNull('expired_date');
//             if (!$isAdmin) {
//                 $cd->whereIn('donor_id', $relevantDonorIds);
//             }
//         });

//     $orderByExpiry = DonorJourneyComponentsData::select('expired_date')
//         ->whereColumn('donor_journey_components_datas.id', 'donor_blood_group_stock_details.component_data_id')
//         ->limit(1);

//     // THIS MONTH
//     $currentMonth = (clone $baseQuery)
//         ->whereHas('componentData', function ($q) use ($start, $end, $isAdmin, $relevantDonorIds) {
//             $q->whereBetween('expired_date', [$start, $end]);
//             if (!$isAdmin) $q->whereIn('donor_id', $relevantDonorIds);
//         })
//         ->orderBy($orderByExpiry)
//         ->take(5)
//         ->get();

//     $nearToExpired = $currentMonth;

//     // NEXT EXPIRY
//     if ($currentMonth->count() < 5) {
//         $next = (clone $baseQuery)
//             ->whereHas('componentData', function ($q) use ($end, $isAdmin, $relevantDonorIds) {
//                 $q->where('expired_date', '>', $end);
//                 if (!$isAdmin) $q->whereIn('donor_id', $relevantDonorIds);
//             })
//             ->orderBy($orderByExpiry)
//             ->take(5 - $currentMonth->count())
//             ->get();

//         $nearToExpired = $currentMonth->merge($next);
//     }

//     // IF STILL EMPTY
//     if ($nearToExpired->count() === 0) {
//         $nearToExpired = (clone $baseQuery)
//             ->orderBy($orderByExpiry)
//             ->take(5)
//             ->get();
//     }


//     /* ---------------------------------------------------------
//      * 5. BLOOD STOCK SUMMARY (stockDetails → donor_id)
//      * --------------------------------------------------------- */
//     // $blood_stock = DonorBloodStock::all();
//     /* ---------------------------------------------------------
//  * 5. BLOOD STOCK SUMMARY + FILTER (stockDetails → donor → blood_bank_name)
//  * --------------------------------------------------------- */

// // ADMIN → see all stock
// if ($isAdmin) {

//     $blood_stock = DonorBloodStock::select('id', 'blood_group_name')
//         ->with(['stockDetails' => function ($q) {
//             $q->where('status', 'available')
//               ->whereHas('componentData', function ($cd) {
//                  $cd->where('available_vol', '>', 0)
//                     ->where(function ($q) {
//                         $q->whereNull('expired_date')
//                           ->orWhereDate('expired_date', '>=', Carbon::today());
//                     });
//               });
//         }])
//         ->withCount([
//             'stockDetails as stock_count' => function ($q) {
//                 $q->where('status', 'available')
//                   ->whereHas('componentData', function ($cd) {
//                       $cd->where('available_vol', '>', 0)
//                          ->where(function ($q) {
//                              $q->whereNull('expired_date')
//                               ->orWhereDate('expired_date', '>=', Carbon::today());
//                          });
//                   });
//             }
//         ])
//         ->get();
// }

// // NON-ADMIN → filter by donor.blood_bank_name
// else {

//     $blood_stock = DonorBloodStock::select('id', 'blood_group_name')
//         ->whereHas('stockDetails.componentData.donor', function ($q) use ($company) {
//             $q->where('blood_bank_name', $company);
//         })
//         ->with(['stockDetails' => function ($q) use ($company) {
//             $q->where('status', 'available')
//               ->whereHas('componentData', function ($cd) use ($company) {
//                  $cd->where('available_vol', '>', 0)
//                     ->where(function ($q) {
//                         $q->whereNull('expired_date')
//                           ->orWhereDate('expired_date', '>=', Carbon::today());
//                     })
//                     ->whereHas('donor', function ($d) use ($company) {
//                         $d->where('blood_bank_name', $company);
//                     });
//               });
//         }])
//         ->withCount([
//             'stockDetails as stock_count' => function ($q) use ($company) {
//                 $q->where('status', 'available')
//                   ->whereHas('componentData', function ($cd) use ($company) {
//                       $cd->where('available_vol', '>', 0)
//                          ->where(function ($q) {
//                              $q->whereNull('expired_date')
//                               ->orWhereDate('expired_date', '>=', Carbon::today());
//                          })
//                          ->whereHas('donor', function ($d) use ($company) {
//                              $d->where('blood_bank_name', $company);
//                          });
//                   });
//             }
//         ])
//         ->get();
// }



//     foreach ($blood_stock as $stock) {

//         $bloodGroup = $stock->blood_group_name;
//         if (!isset($result[$bloodGroup])) {
//             $result[$bloodGroup] = [];
//         }

//         $details = $stock->stockDetails()
//             ->where('status', 'available')
//             ->whereHas('componentData', function ($cd) use ($isAdmin, $relevantDonorIds) {
//                 $cd->where('available_vol', '>', 0);
//                 if (!$isAdmin) {
//                     $cd->whereIn('donor_id', $relevantDonorIds);
//                 }
//             })
//             ->with('componentData')
//             ->get();
            
          
 
//         foreach ($details as $detail) {
 
//             $expired = $detail->componentData->expired_date;
//             if ($expired && Carbon::parse($expired)->isPast()) continue;

//             $component = $detail->componentData->component;

//             if (!isset($result[$bloodGroup][$component])) {
//                 $result[$bloodGroup][$component] = 0;
//             }

//             $result[$bloodGroup][$component]++;
//         }
//     }

// $banners=BloodBankBanner::where('user_id',$user->id)->get();
//     /* ---------------------------------------------------------
//      * 6. RETURN VIEW
//      * --------------------------------------------------------- */
//     return view('dashboard', compact(
//         'blood_stock',
//         'patient_detail',
//         'patientCount',
//         'donorCount',
//         'campCount',
//         'nearToExpired',
//         'issues',
//         'result','banners'
//     ));
// }
public function index($company)
{
 $user = Auth::user();

$isSuperAdmin = strtolower($user->is_admin) === 'admin';
$isRoleAdmin  = strtolower($user->role_id) === 'admin';

// -------------------------------------------------
// PERMISSION RESOLUTION
// -------------------------------------------------

$patientScope = $isSuperAdmin ? 'all'
    : ($isRoleAdmin ? 'bank'
    : (PermissionHelper::check('patient_view_all') ? 'all'
    : (PermissionHelper::check('patient_view_bank') ? 'bank'
    : (PermissionHelper::check('patient_view_own') ? 'own' : 'none'))));
    
    $campScope = $isSuperAdmin ? 'all'
    : ($isRoleAdmin ? 'bank'
    : (PermissionHelper::check('camp_registration_view_all') ? 'all'
    : (PermissionHelper::check('camp_registration_view_bank') ? 'bank'
    : (PermissionHelper::check('camp_registration_view_own') ? 'own' : 'none'))));

$donorScope = $isSuperAdmin ? 'all'
    : ($isRoleAdmin ? 'bank'
    : (PermissionHelper::check('donor_view_all') ? 'all'
    : (PermissionHelper::check('donor_view_bank') ? 'bank'
    : (PermissionHelper::check('donor_view_own') ? 'own' : 'none'))));

$campScope = $isSuperAdmin ? 'all'
    : ($isRoleAdmin ? 'bank'
    : (PermissionHelper::check('camp_registration_view_all') ? 'all'
    : (PermissionHelper::check('camp_registration_view_bank') ? 'bank'
    : (PermissionHelper::check('camp_registration_view_own') ? 'own' : 'none'))));

$consumableScope = $isSuperAdmin ? 'all'
    : ($isRoleAdmin ? 'bank'
    : (PermissionHelper::check('consumbles_stock_view_all') ? 'all'
    : (PermissionHelper::check('consumbles_stock_view_bank') ? 'bank'
    : (PermissionHelper::check('consumbles_stock_view_own') ? 'own' : 'none'))));


    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

    // -------------------------------------------------
    // PATIENT DETAILS
    // -------------------------------------------------
$totalUnits = DB::table('camps')
->when($campScope === 'bank', fn($q) =>
            $q->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
        )
        ->when($campScope === 'own', fn($q) =>
            $q->where('user_id', $user->id)
        )
        ->sum('unit_collected');
        
    $journeyPatients = PatientJourney::with('patient')
        ->when($patientScope === 'bank', fn($q) =>
            $q->whereHas('patient', fn($p) =>
                $p->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
            )
        )
        ->when($patientScope === 'own', fn($q) =>
            $q->whereHas('patient', fn($p) =>
                $p->where('user_id', $user->id)
            )
        )
        ->get()
        ->keyBy('patient_id');

    $allPatients = Patient::orderBy('created_at', 'desc')
        ->when($patientScope === 'bank', fn($q) =>
            $q->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
        )
        ->when($patientScope === 'own', fn($q) =>
            $q->where('user_id', $user->id)
        )
        ->get();

    $patient_detail = $allPatients->map(function ($patient) use ($journeyPatients) {
        $patient->journey = $journeyPatients[$patient->id] ?? null;
        return $patient;
    });

    // -------------------------------------------------
    // COUNTS
    // -------------------------------------------------


    $patientCount = Patient::where('status', 'active')
        ->when($patientScope === 'bank', fn($q) =>
            $q->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
        )
        ->when($patientScope === 'own', fn($q) =>
            $q->where('user_id', $user->id)
        )
        ->count();

   $donorCount = Donor::where('status', 'active')
    ->where('donor_type', '!=', 'IMPORT DATA')
    ->when($donorScope === 'bank', function ($q) use ($userBank) {
        $q->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [strtolower($userBank)]
        );
    })
    ->when($donorScope === 'own', function ($q) use ($user) {
        $q->where('user_id', $user->id);
    })
    ->count();


    $campCount = Camp::when($campScope === 'bank', fn($q) =>
            $q->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
        )
        ->when($campScope === 'own', fn($q) =>
            $q->where('user_id', $user->id)
        )
        ->count();


$blood_stock = DonorBloodStock::with([
    'stockDetails' => function ($q) use ($donorScope, $user, $userBank) {
        $q->when($donorScope === 'bank', function ($q) use ($userBank) {
            $q->whereHas('donor', function ($d) use ($userBank) {
                $d->whereRaw(
                    "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                    [$userBank]
                );
            });
        })
        ->when($donorScope === 'own', function ($q) use ($user) {
            $q->whereHas('donor', function ($d) use ($user) {
                $d->where('user_id', $user->id);
            });
        })
        ->with(['donor', 'componentData']);
    }
])->get();

// ✅ ADD THIS
$blood_stock->each(function ($stock) {
    $stock->stock_count = $stock->stockDetails->count();
});


    // -------------------------------------------------
    // NEAR TO EXPIRED (DONOR PERMISSION APPLIED)
    // -------------------------------------------------

    $now = Carbon::now();
    $startOfMonth = $now->copy()->startOfMonth();
    $endOfMonth   = $now->copy()->endOfMonth();

    $query = DonorBloodGroupStockDetail::with(['componentData', 'donor'])
        ->where('status', '!=', 'allocated')
        ->whereHas('componentData', fn($q) => $q->whereNotNull('expired_date'))
        ->when($donorScope === 'bank', fn($q) =>
            $q->whereHas('donor', fn($d) =>
                $d->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
            )
        )
        ->when($donorScope === 'own', fn($q) =>
            $q->whereHas('donor', fn($d) =>
                $d->where('user_id', $user->id)
            )
        );

    // $nearToExpired = (clone $query)
    //     ->whereHas('componentData', fn($q) =>
    //         $q->whereBetween('expired_date', [$startOfMonth, $endOfMonth])
    //     )
    //     ->take(5)
    //     ->get();

$nearToExpired = (clone $query)
    ->whereHas('componentData', function ($q) use ($startOfMonth, $endOfMonth) {
        $q->whereBetween('expired_date', [$startOfMonth, $endOfMonth])
          ->where('available_vol', '!=', 0);   // ✅ key condition
    })
    ->take(5)
    ->get();

    // -------------------------------------------------
    // CONSUMABLE ISSUES
    // -------------------------------------------------

    // $issues = ConsumablesStock::select(
    //         'consumables_stocks.*',
    //         'consumable_issues.issue_date'
    //     )
    //     ->leftJoin('consumable_issues', 'consumables_stocks.id', '=', 'consumable_issues.consumable_id')
    //     ->whereColumn('consumables_stocks.quantity', '<', 'consumables_stocks.threshold')
    //     ->when($consumableScope === 'bank', fn($q) =>
    //         $q->whereRaw("LOWER(REPLACE(consumables_stocks.blood_bank_name,' ','')) = ?", [$userBank])
    //     )
    //     ->when($consumableScope === 'own', fn($q) =>
    //         $q->where('consumables_stocks.user_id', $user->id)
    //     )
    //     ->orderBy('consumables_stocks.id', 'desc')
    //     ->get();
    
 
    
// $issues = ConsumablesStock::select(
//         'consumables_stocks.*',
//         'consumable_issues.issue_date',
//         'users.blood_bank_name as original_blood_bank_name'
//     )
//     ->leftJoin(
//         'consumable_issues',
//         'consumables_stocks.id',
//         '=',
//         'consumable_issues.consumable_id'
//     )
//     ->leftJoin('users', function ($join) {
//         $join->on(
//             DB::raw("LOWER(REPLACE(users.blood_bank_name, ' ', ''))"),
//             '=',
//             'consumables_stocks.blood_bank_name'
//         );
//     })
//     ->whereColumn(
//         'consumables_stocks.quantity',
//         '<',
//         'consumables_stocks.threshold'
//     )

    /* =====================================================
     | PERMISSIONS
     ===================================================== */

    // ->when($consumableScope === 'bank', function ($q) use ($userBank) {
    //     $q->where(
    //         'consumables_stocks.blood_bank_name',
    //         $userBank // already normalized
    //     );
    // })

    // ->when($consumableScope === 'own', function ($q) use ($user) {
    //     $q->where(
    //         'consumables_stocks.user_id',
    //         $user->id
    //     );
    // })

    // ->orderBy('consumables_stocks.id', 'desc')
    // ->get();

$issues = ConsumablesStock::select(
        'consumables_stocks.*',
        'consumable_issues.issue_date',
        'users.blood_bank_name as original_blood_bank_name'
    )
    ->leftJoin(
        'consumable_issues',
        'consumables_stocks.id',
        '=',
        'consumable_issues.consumable_id'
    )
    ->leftJoin('users', function ($join) {
        $join->on(
            DB::raw("LOWER(REPLACE(users.blood_bank_name, ' ', ''))"),
            '=',
            'consumables_stocks.blood_bank_name'
        )
        ->where('users.is_admin', 'Blood_Bank'); // ✅ key fix
    })
    ->whereColumn(
        'consumables_stocks.quantity',
        '<',
        'consumables_stocks.threshold'
    )

    // --------------------
    // PERMISSIONS
    // --------------------
    ->when($consumableScope === 'bank', function ($q) use ($userBank) {
        $q->where('consumables_stocks.blood_bank_name', $userBank);
    })

    ->when($consumableScope === 'own', function ($q) use ($user) {
        $q->where('consumables_stocks.user_id', $user->id);
    })

    ->orderBy('consumables_stocks.id', 'desc')
    ->get();


    // -------------------------------------------------
    // STOCK MATRIX (DONOR PERMISSION APPLIED)
    // -------------------------------------------------

    $stocks = DonorBloodStock::with([
        'stockDetails' => function ($q) use ($donorScope, $user, $userBank) {

            $q->where('status', 'available')
              ->whereHas('componentData', fn($cd) =>
                  $cd->where('available_vol', '>', 0)
              )
              ->when($donorScope === 'bank', fn($q) =>
                  $q->whereHas('donor', fn($d) =>
                      $d->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$userBank])
                  )
              )
              ->when($donorScope === 'own', fn($q) =>
                  $q->whereHas('donor', fn($d) =>
                      $d->where('user_id', $user->id)
                  )
              )
              ->with(['componentData', 'donor']);
        },
    ])->get();

    $result = [];

    foreach ($stocks as $stock) {
        $bloodGroup = $stock->blood_group_name;
        $result[$bloodGroup] = [];

        foreach ($stock->stockDetails as $detail) {

            $expiredDate = $detail->componentData->expired_date ?? null;
            if ($expiredDate && $expiredDate < now()->toDateString()) {
                continue;
            }

            $component = $detail->componentData->component;

            if (!isset($result[$bloodGroup][$component])) {
                $result[$bloodGroup][$component] = 0;
            }

            $result[$bloodGroup][$component]++;
        }
    }

    // $banners = BloodBankBanner::where('user_id', $user->id)->get();
    
  

$normalizedBankName = strtolower(str_replace(' ', '', $user->blood_bank_name));

if (strtolower($user->is_admin) === 'admin') {

    $banners = BloodBankBanner::where('user_id', $user->id)->get();

} else {

    $bloodBankUser = User::whereRaw(
        "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
        [$normalizedBankName]
    )
    ->whereRaw("LOWER(is_admin) = 'blood_bank'")
    ->first();

    $banners = $bloodBankUser
        ? BloodBankBanner::where('user_id', $bloodBankUser->id)->get()
        : collect();
}


// 

// =====================================================
// NEW BLOOD STOCK SUMMARY (T / U LOGIC)
// =====================================================

$bloodStockSummary = [];

$journeys = \App\Models\DonorJourney::with([
        'componentsData.patientAllocations',
        'componentsData',
        'donor'
    ])
    ->when($donorScope === 'bank', function ($q) use ($userBank) {
        $q->whereHas('donor', function ($d) use ($userBank) {
            $d->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        });
    })
    ->when($donorScope === 'own', function ($q) use ($user) {
        $q->whereHas('donor', function ($d) use ($user) {
            $d->where('user_id', $user->id);
        });
    })
    ->get();


foreach ($journeys as $journey) {

    // ✅ 1. NORMALIZE BLOOD GROUP (MAIN FIX)
    $bloodGroup = strtoupper(
    preg_replace('/[\s\x{00A0}]+/u', '', $journey->blood_group)
);

    foreach ($journey->componentsData as $componentData) {

        // ✅ 2. CLEAN COMPONENT NAME
        $component = strtoupper(trim($componentData->component ?? 'UNKNOWN'));

        if (!isset($bloodStockSummary[$bloodGroup])) {
            $bloodStockSummary[$bloodGroup] = [];
        }

        if (!isset($bloodStockSummary[$bloodGroup][$component])) {
            $bloodStockSummary[$bloodGroup][$component] = [
                'T' => 0,
                'U' => 0
            ];
        }

        // 🔍 CHECK STOCK
        $inStock = \App\Models\DonorBloodGroupStockDetail::where(
                'component_data_id',
                $componentData->id
            )
            ->where('status', 'available')
            ->exists();

        if ($inStock) {
            $bloodStockSummary[$bloodGroup][$component]['T']++;
        } elseif (is_null($componentData->valid_or_invalid)) {
            $bloodStockSummary[$bloodGroup][$component]['U']++;
        }
    }
}

// =====================================================
// NORMALIZE COMPONENTS (IMPORTANT FIX)
// =====================================================

$allComponents = collect($bloodStockSummary)
    ->flatMap(fn($items) => array_keys($items))
    ->filter(function ($component) {
        return stripos($component, 'Aliqout') === false;
    })
    ->unique()
    ->values()
    ->toArray();

// Fill missing components with 0
foreach ($bloodStockSummary as $bg => $components) {
    foreach ($allComponents as $comp) {
        if (!isset($bloodStockSummary[$bg][$comp])) {
            $bloodStockSummary[$bg][$comp] = [
                'T' => 0,
                'U' => 0
            ];
        }
    }

    // Optional: sort components for consistent order
    ksort($bloodStockSummary[$bg]);
}

    // -------------------------------------------------
    // VIEW
    // -------------------------------------------------

    return view('dashboard', compact('totalUnits',
        'banners',
        'blood_stock',
        'patient_detail',
        'patientCount',
        'donorCount',
        'campCount',
        'nearToExpired',
        'issues',
        'result',  'bloodStockSummary','allComponents'
    ));
}



}
