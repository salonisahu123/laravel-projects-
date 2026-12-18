<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

use App\Models\Product;
use App\Models\User;
use App\Models\DonorBloodGroupStockDetail;
use App\Models\DonorBloodStock;
use App\Models\ConsumablesStock;
use App\Models\ConsumableIssue;
use App\Helpers\PermissionHelper;


class inventorystockController extends Controller
{
    public function mainIndex(Request $request){
        
        return view('inventory.main-index');
    }
    
    //   public function consumableStockIndex(Request $request,$company){
        
    //      $consumables = ConsumablesStock::orderBy('id', 'desc')->get();
    //     return view('inventory.consumable-stock.index',compact('company','consumables'));
    // }
    
//     public function consumableStockIndex(Request $request, $company)
// {
//     $user = auth()->user();

//     $userBank = strtolower(str_replace(' ', '', $user->blood_bank_name));
//     $company  = strtolower(str_replace(' ', '', $company));

//     /**
//      * ------------------------------------------
//      * 1️⃣ SUPER ADMIN → FULL ACCESS
//      * ------------------------------------------
//      */
//     if (strtolower($user->is_admin) === 'admin') 
//     {
//         $consumables = ConsumablesStock::orderBy('id', 'desc')->get();

//         return view('inventory.consumable-stock.index', compact('company', 'consumables'));
//     }

//     /**
//      * ------------------------------------------
//      * 2️⃣ STAFF → NO PERMISSION ROW → BLOCK
//      * ------------------------------------------
//      */
//     if (!$user->permission) 
//     {
//         return view('inventory.consumable-stock.index', [
//             'consumables' => collect(),
//             'company'     => $company
//         ]);
//     }

//     /**
//      * ------------------------------------------
//      * 3️⃣ STAFF → View All
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('consumbles_stock_view_all')) 
//     {
//         $consumables = ConsumablesStock::orderBy('id', 'desc')->get();

//         return view('inventory.consumable-stock.index', compact('company', 'consumables'));
//     }

//     /**
//      * ------------------------------------------
//      * 4️⃣ STAFF → View Bank Level
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('consumbles_stock_view_bank')) 
//     {
//         $consumables = ConsumablesStock::whereRaw(
//                 "LOWER(REPLACE(blood_bank_name,' ','')) = ?", 
//                 [$userBank]
//             )
//             ->orderBy('id', 'desc')
//             ->get();

//         return view('inventory.consumable-stock.index', compact('company', 'consumables'));
//     }

//     /**
//      * ------------------------------------------
//      * 5️⃣ STAFF → View Own Only
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('consumbles_stock_view_own')) 
//     {
//         $consumables = ConsumablesStock::where('user_id', $user->id)
//             ->orderBy('id', 'desc')
//             ->get();

//         return view('inventory.consumable-stock.index', compact('company', 'consumables'));
//     }

//     /**
//      * ------------------------------------------
//      * 6️⃣ NO ACCESS → RETURN EMPTY LIST
//      * ------------------------------------------
//      */
//     return view('inventory.consumable-stock.index', [
//         'consumables' => collect(),
//         'company'     => $company
//     ]);
// }

    public function consumableStockIndex(Request $request, $company)
{
    $user = auth()->user();

    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
    $company  = strtolower(preg_replace('/\s+/', '', $company));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';

    /**
     * -------------------------------------------------
     * 🔐 SCOPE RESOLUTION
     * -------------------------------------------------
     */
    if ($isSuperAdmin) {
        $scope = 'all';
    } elseif ($isRoleAdmin) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('consumbles_stock_view_all')) {
        $scope = 'all';
    } elseif (PermissionHelper::check('consumbles_stock_view_bank')) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('consumbles_stock_view_own')) {
        $scope = 'own';
    } else {
        $scope = 'none';
    }

    /**
     * -------------------------------------------------
     * 📦 CONSUMABLE STOCK QUERY
     * -------------------------------------------------
     */
    $consumables = ConsumablesStock::query()
        ->when($scope === 'bank', fn($q) =>
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            )
        )
        ->when($scope === 'own', fn($q) =>
            $q->where('user_id', $user->id)
        )
        ->when($scope === 'none', fn($q) =>
            $q->whereRaw('1 = 0') // return empty
        )
        ->orderBy('id', 'desc')
        ->get();

    /**
     * -------------------------------------------------
     * VIEW
     * -------------------------------------------------
     */
    return view(
        'inventory.consumable-stock.index',
        compact('company', 'consumables')
    );
}

    // public function consumableStockCreate(Request $request,$company){
    //      $consumables = ConsumablesStock::orderBy('id', 'desc')->get();
    //      return view('inventory.consumable-stock.create',compact('company','consumables'));
    // }
//     public function consumableStockCreate(Request $request, $company)
// {
    

//     $user = auth()->user();
//     $userBank = strtolower(str_replace(' ', '', $user->blood_bank_name));
//     $company  = strtolower(str_replace(' ', '', $company));

//     /**
//      * ------------------------------------------
//      * 1️⃣ SUPER ADMIN → VIEW ALL
//      * ------------------------------------------
//      */
//     if (strtolower($user->is_admin) === 'admin') {
//         $consumables = ConsumablesStock::orderBy('id', 'desc')->get();
//         return view('inventory.consumable-stock.create', compact('company','consumables'));
//     }

//     /**
//      * ------------------------------------------
//      * 2️⃣ STAFF → VIEW ALL
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('consumbles_stock_view_all')) {
//         $consumables = ConsumablesStock::orderBy('id', 'desc')->get();
//     }
//     /**
//      * ------------------------------------------
//      * 3️⃣ STAFF → VIEW BANK LEVEL
//      * ------------------------------------------
//      */
//     elseif (PermissionHelper::check('consumbles_stock_view_bank')) {
//         $consumables = ConsumablesStock::whereRaw(
//                 "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
//                 [$userBank]
//             )
//             ->orderBy('id', 'desc')
//             ->get();
//     }
//     /**
//      * ------------------------------------------
//      * 4️⃣ STAFF → VIEW OWN
//      * ------------------------------------------
//      */
//     elseif (PermissionHelper::check('consumbles_stock_view_own')) {
//         $consumables = ConsumablesStock::where('user_id', $user->id)
//             ->orderBy('id', 'desc')
//             ->get();
//     }
//     /**
//      * ------------------------------------------
//      * 5️⃣ NO PERMISSION → EMPTY DATA
//      * ------------------------------------------
//      */
//     else {
//         $consumables = collect();
//     }

//     return view('inventory.consumable-stock.create', compact('company','consumables'));
// }
public function consumableStockCreate(Request $request, $company)
{
    $user = auth()->user();

    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
    $company  = strtolower(preg_replace('/\s+/', '', $company));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';

    /**
     * -------------------------------------------------
     * 🔐 SCOPE RESOLUTION
     * -------------------------------------------------
     */
    if ($isSuperAdmin) {
        // 1️⃣ SUPER ADMIN → ALL
        $scope = 'all';

    } elseif ($isRoleAdmin) {
        // 2️⃣ ROLE ADMIN → BANK
        $scope = 'bank';

    } elseif (PermissionHelper::check('consumbles_stock_view_all')) {
        $scope = 'all';

    } elseif (PermissionHelper::check('consumbles_stock_view_bank')) {
        $scope = 'bank';

    } elseif (PermissionHelper::check('consumbles_stock_view_own')) {
        $scope = 'own';

    } else {
        $scope = 'none';
    }

    /**
     * -------------------------------------------------
     * 📦 DATA FETCH (UNCHANGED BEHAVIOR)
     * -------------------------------------------------
     */
    $consumables = ConsumablesStock::query()
        ->when($scope === 'bank', fn($q) =>
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            )
        )
        ->when($scope === 'own', fn($q) =>
            $q->where('user_id', $user->id)
        )
        ->when($scope === 'none', fn($q) =>
            $q->whereRaw('1 = 0') // return empty
        )
        ->orderBy('id', 'desc')
        ->get();

    return view(
        'inventory.consumable-stock.create',
        compact('company', 'consumables')
    );
}


    /**
     * Display all Blood Bag Stocks.
     */
     
   

public function index($company)
{
    $user = Auth::user();

    $company = strtolower(preg_replace('/\s+/', '', $company));

    // Permissions
    $canViewAll  = PermissionHelper::check('donor_view_all') ||
                   strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_view_bank') ||
                   strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_view_own');

    // Base Query
    $query = DonorBloodGroupStockDetail::with([
        'bloodStock',
        'donor',
        'componentData',
        'donorJourney',
        'component',
        'patientAllocations',
        'subComponents'
    ])->where('status','available');

    // Apply permission filters via donor relation
    if ($canViewAll) {

        // ✅ SUPER ADMIN → ALL STOCK
        $stocks = $query->get();

    } elseif ($canViewBank) {

        // ✅ ADMIN ROLE → SAME BLOOD BANK
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

        $stocks = $query->whereHas('donor', function ($q) use ($userBank) {
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        })->get();

    } elseif ($canViewOwn) {

        // ✅ VIEW ONLY OWN DONORS
        $stocks = $query->whereHas('donor', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->get();

    } else {

        // ❌ NO PERMISSION
        $stocks = collect();
    }

    // Blood group labels
    $bloodGroups = [
        'A+'  => 'A Rh Positive',
        'A-'  => 'A Rh Negative',
        'B+'  => 'B Rh Positive',
        'B-'  => 'B Rh Negative',
        'AB+' => 'AB Rh Positive',
        'AB-' => 'AB Rh Negative',
        'O+'  => 'O Rh Positive',
        'O-'  => 'O Rh Negative',
        'A'   => 'A Rh Du Positive',
    ];

    // Group by blood group (safe fallback)
    $grouped = $stocks->groupBy(function ($stock) {
        return optional($stock->componentData)->blood_group ?? 'Unknown';
    });

    $componentSummary = [];



foreach ($grouped as $bg => $items) {

    $componentCounts = $items->groupBy(function ($item) {
        return optional($item->componentData)->component ?? 'Unknown';
    })->map(function ($compItems) {
        return $compItems->count();
    });

    $componentSummary[$bg] = $componentCounts;
}

    // Ensure all blood groups exist
    foreach ($bloodGroups as $bg => $label) {
        if (!isset($grouped[$bg])) {
            $grouped[$bg] = collect();
        }
    }

    return view('inventory.index', compact('grouped', 'bloodGroups', 'componentSummary','company'));
}

//   public function index($company)
// {
//     // Load all stock details with relationships
//     $stocks = DonorBloodGroupStockDetail::with([
//         'bloodStock',
//         'donor',
//         'componentData',
//         'donorJourney',
//         'component',
//         'patientAllocations',
//         'subComponents'
//     ])->get();

//     // Blood group labels
//     $bloodGroups = [
//         'A+' => 'A Rh Positive',
//         'A-' => 'A Rh Negative',
//         'B+' => 'B Rh Positive',
//         'B-' => 'B Rh Negative',
//         'AB+' => 'AB Rh Positive',
//         'AB-' => 'AB Rh Negative',
//         'O+' => 'O Rh Positive',
//         'O-' => 'O Rh Negative',
//         'A'  => 'A Rh Du Positive',
//     ];

//     // Group by blood group, fallback to "Unknown" if componentData missing
//     $grouped = $stocks->groupBy(function ($stock) {
//         return optional($stock->componentData)->blood_group ?? 'Unknown';
//     });

//     // Ensure all defined blood groups exist in grouped, even if empty
//     foreach ($bloodGroups as $bg => $label) {
//         if (!isset($grouped[$bg])) {
//             $grouped[$bg] = collect(); // empty collection
//         }
//     }

//     return view('inventory.index', compact('grouped', 'bloodGroups', 'company'));
// }


    /**
     * Optional: view single bag detail
     */
//   public function show($company, $id)
// {
//     $stock = DonorBloodStock::with([
//         'stockDetails.bloodStock',
//         'stockDetails.donor',
//         'stockDetails.componentData',
//         'stockDetails.donorJourney',
//         'stockDetails.component',
//         'stockDetails.patientAllocations',
//         'stockDetails.subComponents'
//     ])->findOrFail($id);

//     // Blood group labels
//     $bloodGroups = [
//         'A+' => 'A Rh Positive',
//         'A-' => 'A Rh Negative',
//         'B+' => 'B Rh Positive',
//         'B-' => 'B Rh Negative',
//         'AB+' => 'AB Rh Positive',
//         'AB-' => 'AB Rh Negative',
//         'O+' => 'O Rh Positive',
//         'O-' => 'O Rh Negative',
//         'A'  => 'A Rh Du Positive',
//     ];

//     // Group stock details by blood group
//     $grouped = $stock->stockDetails->groupBy(function ($item) {
//         return $item->componentData->blood_group ?? 'Unknown';
//     });

//     return view('inventory.show', compact('stock', 'company', 'bloodGroups', 'grouped'));
// }



public function show($company, $id)
{
    /* ---------------------------------------------
     | Normalize Company Name
     |---------------------------------------------*/
    $normalizedCompany = strtolower(str_replace(' ', '', $company));

    $getBloodBank = User::whereRaw(
        "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
        [$normalizedCompany]
    )
    ->where('role_id', 'admin')
    ->first();

    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', $company));
    $today = Carbon::now();

    /* ---------------------------------------------
     | Permissions
     |---------------------------------------------*/
    $canViewAll  = PermissionHelper::check('donor_view_all') ||
                   strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_view_bank') ||
                   strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_view_own');

    /* ---------------------------------------------
     | Load Stock (ONLY AVAILABLE + NOT EXPIRED)
     |---------------------------------------------*/
    // $stock = DonorBloodStock::with([
    //     'stockDetails' => function ($query) use ($today) {
    //         $query
    //             ->where('status', 'available')

    //             // ✅ exclude expired components
    //             ->whereHas('componentData', function ($q) use ($today) {
    //                 $q->where('expired_date', '>', $today);
    //             })

    //             // ❌ exclude allocated sub-components
    //             ->whereDoesntHave('subComponents', function ($q) {
    //                 $q->where('status', 'allocated');
    //             });
    //     },
    //     'stockDetails.donor',
    //     'stockDetails.componentData',
    //     'stockDetails.bloodStock',
    //     'stockDetails.donorJourney',
    //     'stockDetails.component',
    //     'stockDetails.patientAllocations',
    //     'stockDetails.subComponents'
    // ])->findOrFail($id);


$stock = DonorBloodStock::with([
    'stockDetails' => function ($query) use ($today) {
        $query
            ->where('status', 'available')

            // ✅ exclude expired or invalid components
            ->whereHas('componentData', function ($q) use ($today) {
                $q->where('expired_date', '>', $today)
                  ->where('valid_or_invalid', '!=', 'invalid');
            })

            // ❌ exclude allocated sub-components
            ->whereDoesntHave('subComponents', function ($q) {
                $q->where('status', 'allocated');
            })

            // ✅ ORDER BY BAG BARCODE
            ->orderByRaw("
                SUBSTRING_INDEX(bagbarcode, '-', 1),
                CAST(SUBSTRING(SUBSTRING_INDEX(bagbarcode, '-', 1), 5) AS UNSIGNED),
                SUBSTRING_INDEX(SUBSTRING_INDEX(bagbarcode, '-', 2), '-', -1),
                CAST(SUBSTRING_INDEX(bagbarcode, '-', -1) AS UNSIGNED)
            ");
    },
    'stockDetails.donor',
    'stockDetails.componentData',
    'stockDetails.bloodStock',
    'stockDetails.donorJourney',
    'stockDetails.component',
    'stockDetails.patientAllocations',
    'stockDetails.subComponents'
])->findOrFail($id);

    /* ---------------------------------------------
     | Permission-Based Filtering
     |---------------------------------------------*/
    if (! $canViewAll) {

        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

        $filteredDetails = $stock->stockDetails->filter(function ($detail) use (
            $user,
            $userBank,
            $canViewBank,
            $canViewOwn
        ) {
            if (! $detail->donor) {
                return false;
            }

            $donor = $detail->donor;

            // ✅ BANK VIEW
            if ($canViewBank) {
                return strtolower(preg_replace('/\s+/', '', $donor->blood_bank_name)) === $userBank;
            }

            // ✅ OWN VIEW
            if ($canViewOwn) {
                return $donor->user_id == $user->id;
            }

            return false;
        });

        if ($filteredDetails->isEmpty()) {
            abort(403, 'You do not have permission to view this inventory record.');
        }

        $stock->setRelation('stockDetails', $filteredDetails);
    }

    /* ---------------------------------------------
     | Blood Group Labels
     |---------------------------------------------*/
    $bloodGroups = [
        'A+'  => 'A Rh Positive',
        'A-'  => 'A Rh Negative',
        'B+'  => 'B Rh Positive',
        'B-'  => 'B Rh Negative',
        'AB+' => 'AB Rh Positive',
        'AB-' => 'AB Rh Negative',
        'O+'  => 'O Rh Positive',
        'O-'  => 'O Rh Negative',
        'A'   => 'A Rh Du Positive',
    ];

    /* ---------------------------------------------
     | Group Stock by Blood Group
     |---------------------------------------------*/
    $grouped = $stock->stockDetails->groupBy(function ($item) {
        return optional($item->componentData)->blood_group ?? 'Unknown';
    });

    // dd($grouped); // ← use only for debugging

    return view('inventory.show', compact(
        'stock',
        'company',
        'bloodGroups',
        'grouped',
        'getBloodBank'
    ));
}




// public function show($company, $id)
// {
    
//     $normalizedCompany = strtolower(str_replace(' ', '', $company));

// $getBloodBank = User::whereRaw(
//         "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
//         [$normalizedCompany]
//     )
//     ->where('role_id', 'admin')
//     ->first();


//     $user = Auth::user();

//     $company = strtolower(preg_replace('/\s+/', '', $company));
    

//     // 🔐 Permissions
//     $canViewAll  = PermissionHelper::check('donor_view_all') ||
//                   strtolower($user->is_admin) === 'admin';

//     $canViewBank = PermissionHelper::check('donor_view_bank') ||
//                   strtolower($user->role_id) === 'admin';

//     $canViewOwn  = PermissionHelper::check('donor_view_own');

//     // Load stock
//     $stock = DonorBloodStock::with([
//         'stockDetails.donor',
//         'stockDetails.componentData',
//         'stockDetails.bloodStock',
//         'stockDetails.donorJourney',
//         'stockDetails.component',
//         'stockDetails.patientAllocations',
//         'stockDetails.subComponents'
//     ])->findOrFail($id);

//     /**
//      * 🔐 FILTER STOCK DETAILS (THIS WAS MISSING)
//      */
//     if (! $canViewAll) {

//         $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name));

//         $filteredDetails = $stock->stockDetails->filter(function ($detail) use (
//             $user,
//             $userBank,
//             $canViewBank,
//             $canViewOwn
//         ) {
//             if (! $detail->donor) {
//                 return false;
//             }

//             $donor = $detail->donor;

//             // ✅ BANK VIEW
//             if ($canViewBank) {
//                 return strtolower(preg_replace('/\s+/', '', $donor->blood_bank_name)) === $userBank;
//             }

//             // ✅ OWN VIEW
//             if ($canViewOwn) {
//                 return $donor->user_id == $user->id;
//             }

//             return false;
//         });

//         // ❌ No visible stock after filtering
//         if ($filteredDetails->isEmpty()) {
//             abort(403, 'You do not have permission to view this inventory record.');
//         }

//         // ✅ REPLACE stockDetails with filtered data
//         $stock->setRelation('stockDetails', $filteredDetails);
//     }

//     // Blood group labels
//     $bloodGroups = [
//         'A+'  => 'A Rh Positive',
//         'A-'  => 'A Rh Negative',
//         'B+'  => 'B Rh Positive',
//         'B-'  => 'B Rh Negative',
//         'AB+' => 'AB Rh Positive',
//         'AB-' => 'AB Rh Negative',
//         'O+'  => 'O Rh Positive',
//         'O-'  => 'O Rh Negative',
//         'A'   => 'A Rh Du Positive',
//     ];

//     /**
//      * ✅ GROUP ONLY FILTERED STOCK
//      */
//     $grouped = $stock->stockDetails->groupBy(function ($item) {
//         return optional($item->componentData)->blood_group ?? 'Unknown';
//     });
// dd($grouped);
//     return view('inventory.show', compact('stock', 'company', 'bloodGroups', 'grouped','getBloodBank'));
// }




//  public function store(Request $request, $company)
//     {
//         dd($request);
//         // Validate at least one product_name exists
//         $request->validate([
//             'product_name.*' => 'required|string',
//             'quantity.*' => 'required|numeric|min:1',
//         ]);

//         $count = count($request->product_name);

//         for ($i = 0; $i < $count; $i++) {
//             ConsumablesStock::create([
//                 'blood_bank_name'   => $company,
//                 'product_name'   => $request->product_name[$i],
//                 'invoice_no'     => $request->invoice_no[$i] ?? null,
//                 'invoice_date'   => $request->invoice_date[$i] ?? null,
//                 'quantity'       => $request->quantity[$i] ?? 0,
//                 'batch_number'   => $request->batch_number[$i] ?? null,
//                 'expiry'         => $request->expiry[$i] ?? null,
//                 'manufacturer'   => $request->manufacturer[$i] ?? null,
//                 'purchased_from' => $request->purchased_from[$i] ?? null,
//                 'threshold'      => $request->threshold[$i] ?? 0,
//                 'balance'        => $request->balance[$i] ?? 0,
//             ]);
//         }

//         return redirect()->route('inventory.consumableStockIndex', ['company' => $company])->with('success', 'Consumables stock saved successfully!');
//     }

public function store(Request $request, $company)
{
    // Validate at least one product_name exists
   $request->validate([
    'product_name.*' => 'required|string',
    'quantity.*' => 'required|numeric|min:1',
], [
    'product_name.*.required' => 'Please select a product before saving.',
    'product_name.*.string'   => 'Invalid product name format.',
    
    'quantity.*.required'     => 'Quantity is required.',
    'quantity.*.numeric'      => 'Quantity must be a numeric value.',
    'quantity.*.min'          => 'Quantity must be at least 1.',
]);

    // REMOVE empty rows if user added blank row
    $cleanRows = collect($request->product_name)
        ->map(function ($_, $i) use ($request) {
            return [
                'product_name'   => $request->product_name[$i],
                'invoice_no'     => $request->invoice_no[$i] ?? null,
                'invoice_date'   => $request->invoice_date[$i] ?? null,
                'quantity'       => $request->quantity[$i] ?? 0,
                'batch_number'   => $request->batch_number[$i] ?? null,
                'expiry'         => $request->expiry[$i] ?? null,
                'manufacturer'   => $request->manufacturer[$i] ?? null,
                'purchased_from' => $request->purchased_from[$i] ?? null,
                'threshold'      => $request->threshold[$i] ?? 0,
            ];
        })
        ->filter(fn ($r) => !empty($r['product_name'])); // remove null/empty rows

    foreach ($cleanRows as $row) {
        ConsumablesStock::create([
            'blood_bank_name' => $company,
            'product_name'    => $row['product_name'],
            'invoice_no'      => $row['invoice_no'],
            'invoice_date'    => $row['invoice_date'],
            'quantity'        => $row['quantity'],
            'batch_number'    => $row['batch_number'],
            'expiry'          => $row['expiry'],
            'manufacturer'    => $row['manufacturer'],
            'purchased_from'  => $row['purchased_from'],
            'threshold'       => $row['threshold'],
            'balance'         => $row['quantity'], // auto balance = quantity
        ]);
    }

    return redirect()
        ->route('inventory.consumableStockCreate', ['company' => $company])
        ->with('success', 'Consumables stock saved successfully!');
}

    
    public function edit($company, $id)
{
    $consumable = ConsumablesStock::findOrFail($id);
    return view('inventory.consumable-stock.edit', compact('consumable', 'company'));
}

public function update(Request $request, $company, $id)
{
    $request->validate([
        'product_name' => 'required|string|max:255',
        'invoice_no' => 'nullable|string|max:255',
        'invoice_date' => 'nullable|date',
        'quantity' => 'required|integer|min:1',
        'batch_number' => 'nullable|string|max:255',
        'expiry' => 'nullable|date',
        'manufacturer' => 'nullable|string|max:255',
        'purchased_from' => 'nullable|string|max:255',
        'threshold' => 'nullable|integer|min:0',
        'balance' => 'nullable|integer|min:0',
    ]);

    $consumable = ConsumablesStock::findOrFail($id);
    $consumable->update($request->all());

    return redirect()
        ->route('inventory.consumableStockIndex', $company)
        ->with('success', 'Consumable stock updated successfully!');
}

    public function showconsumableStock($company, $id)
{
    $consumable = ConsumablesStock::findOrFail($id);
    return view('inventory.consumable-stock.show', compact('consumable', 'company'));
}

    
public function destroy($company,$id)
{
    $item = \App\Models\ConsumablesStock::findOrFail($id);
    $item->delete();

    return redirect()->route('inventory.consumableStockIndex', ['company' => $company])->with('success', 'Consumable deleted successfully!');
}

// app/Http/Controllers/ConsumableIssueController.php
// public function issueStockIndex($company)
// {
//     $issues = DB::table('consumable_issues')
//         ->join('consumables_stocks', 'consumable_issues.consumable_id', '=', 'consumables_stocks.id')
//         ->select(
//             'consumable_issues.*',
//             'consumables_stocks.product_name'
//         )
//         ->where('consumable_issues.blood_bank_name', $company)
//         ->orderBy('consumable_issues.id', 'desc')
//         ->get();
//  $consumables = ConsumablesStock::where('blood_bank_name', $company)->get();
//     return view('inventory.consumable-stock.issue-stock.index', compact('issues', 'company','consumables'));
// }


// public function issueStockIndex($company)
// {
//     $user = auth()->user();
//     $userBank = strtolower(str_replace(' ', '', $user->blood_bank_name));
//     $company  = strtolower(str_replace(' ', '', $company));

//     /**
//      * ------------------------------------------
//      * 1️⃣ SUPER ADMIN → VIEW ALL ISSUES
//      * ------------------------------------------
//      */
//     if (strtolower($user->is_admin) === 'admin') 
//     {
//         $issues = DB::table('consumable_issues')
//             ->join('consumables_stocks', 'consumable_issues.consumable_id', '=', 'consumables_stocks.id')
//             ->select('consumable_issues.*', 'consumables_stocks.product_name')
//             ->orderBy('consumable_issues.id', 'desc')
//             ->get();

//         $consumables = ConsumablesStock::orderBy('id','desc')->get();

//         return view('inventory.consumable-stock.issue-stock.index', compact('issues','company','consumables'));
//     }

//     /**
//      * ------------------------------------------
//      * 2️⃣ STAFF → CHECK PERMISSION ROW
//      * ------------------------------------------
//      */
//     if (!$user->permission) 
//     {
//         return view('inventory.consumable-stock.issue-stock.index', [
//             'issues'      => collect(),
//             'consumables' => collect(),
//             'company'     => $company
//         ]);
//     }

//     /**
//      * ------------------------------------------
//      * 3️⃣ STAFF → VIEW ALL
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('issue_consumbles_stock_view_all')) 
//     {
//         $issues = DB::table('consumable_issues')
//             ->join('consumables_stocks', 'consumable_issues.consumable_id', '=', 'consumables_stocks.id')
//             ->select('consumable_issues.*', 'consumables_stocks.product_name')
//             ->orderBy('consumable_issues.id', 'desc')
//             ->get();

//         $consumables = ConsumablesStock::orderBy('id','desc')->get();

//         return view('inventory.consumable-stock.issue-stock.index', compact('issues','company','consumables'));
//     }

//     /**
//      * ------------------------------------------
//      * 4️⃣ STAFF → VIEW BANK ONLY
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('issue_consumbles_stock_view_bank')) 
//     {
//         $issues = DB::table('consumable_issues')
//             ->join('consumables_stocks', 'consumable_issues.consumable_id', '=', 'consumables_stocks.id')
//             ->select('consumable_issues.*', 'consumables_stocks.product_name')
//             ->whereRaw("LOWER(REPLACE(consumable_issues.blood_bank_name,' ','')) = ?", [$userBank])
//             ->orderBy('consumable_issues.id', 'desc')
//             ->get();

//         $consumables = ConsumablesStock::whereRaw(
//                 "LOWER(REPLACE(blood_bank_name,' ','')) = ?", 
//                 [$userBank]
//             )
//             ->get();

//         return view('inventory.consumable-stock.issue-stock.index', compact('issues','company','consumables'));
//     }

//     /**
//      * ------------------------------------------
//      * 5️⃣ STAFF → VIEW OWN ONLY
//      * ------------------------------------------
//      */
//     if (PermissionHelper::check('issue_consumbles_stock_view_own')) 
//     {
//         $issues = DB::table('consumable_issues')
//             ->join('consumables_stocks', 'consumable_issues.consumable_id', '=', 'consumables_stocks.id')
//             ->select('consumable_issues.*', 'consumables_stocks.product_name')
//             ->where('consumable_issues.user_id', $user->id)
//             ->orderBy('consumable_issues.id', 'desc')
//             ->get();

//         $consumables = ConsumablesStock::where('user_id', $user->id)->get();

//         return view('inventory.consumable-stock.issue-stock.index', compact('issues','company','consumables'));
//     }

//     /**
//      * ------------------------------------------
//      * 6️⃣ NO PERMISSION → RETURN NOTHING
//      * ------------------------------------------
//      */
//     return view('inventory.consumable-stock.issue-stock.index', [
//         'issues'      => collect(),
//         'company'     => $company,
//         'consumables' => collect()
//     ]);
// }

public function issueStockIndex($company)
{
    $user = auth()->user();

    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
    $company  = strtolower(preg_replace('/\s+/', '', $company));

    $isSuperAdmin = strtolower($user->is_admin) === 'admin';
    $isRoleAdmin  = strtolower($user->role_id) === 'admin';

    /**
     * -------------------------------------------------
     * 🔐 SCOPE RESOLUTION
     * -------------------------------------------------
     */
    if ($isSuperAdmin) {
        $scope = 'all';
    } elseif ($isRoleAdmin) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('issue_consumbles_stock_view_all')) {
        $scope = 'all';
    } elseif (PermissionHelper::check('issue_consumbles_stock_view_bank')) {
        $scope = 'bank';
    } elseif (PermissionHelper::check('issue_consumbles_stock_view_own')) {
        $scope = 'own';
    } else {
        $scope = 'none';
    }

    /**
     * -------------------------------------------------
     * 📦 ISSUES QUERY
     * -------------------------------------------------
     */
    $issuesQuery = DB::table('consumable_issues')
        ->join(
            'consumables_stocks',
            'consumable_issues.consumable_id',
            '=',
            'consumables_stocks.id'
        )
        ->select(
            'consumable_issues.*',
            'consumables_stocks.product_name',
            'consumables_stocks.quantity as available_qty'
        )
        ->orderBy('consumable_issues.id', 'desc');

    if ($scope === 'bank') {
        $issuesQuery->whereRaw(
            "LOWER(REPLACE(consumable_issues.blood_bank_name,' ','')) = ?",
            [$userBank]
        );
    } elseif ($scope === 'own') {
        $issuesQuery->where('consumable_issues.user_id', $user->id);
    } elseif ($scope === 'none') {
        $issuesQuery->whereRaw('1 = 0'); // return empty
    }

    $issues = $issuesQuery->get();

    /**
     * -------------------------------------------------
     * 📦 CONSUMABLES QUERY
     * -------------------------------------------------
     */
    $consumablesQuery = ConsumablesStock::query()
        ->orderBy('id', 'desc');

    if ($scope === 'bank') {
        $consumablesQuery->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        );
    } elseif ($scope === 'own') {
        $consumablesQuery->where('user_id', $user->id);
    } elseif ($scope === 'none') {
        $consumablesQuery->whereRaw('1 = 0');
    }

    $consumables = $consumablesQuery->get();

    /**
     * -------------------------------------------------
     * VIEW
     * -------------------------------------------------
     */
    return view(
        'inventory.consumable-stock.issue-stock.index',
        compact('issues', 'company', 'consumables')
    );
}



// issue stock
 public function createIssueStock($company)
    {
        $consumables = ConsumablesStock::where('blood_bank_name', $company)->get();
        return view('inventory.consumable-stock.issue-stock.create', compact('consumables', 'company'));
    }

    public function storeIssueStock(Request $request, $company)
    {
        $request->validate([
            'product_id' => 'required|exists:consumables_stocks,id',
            'issue_qty' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();
        try {
            $stock = ConsumablesStock::findOrFail($request->product_id);

            if ($stock->quantity < $request->issue_qty) {
                return back()->withErrors(['issue_qty' => 'Insufficient stock available.']);
            }

            // Deduct from stock
            $stock->quantity -= $request->issue_qty;
            $stock->save();

            // Record issue
            ConsumableIssue::create([
                'blood_bank_name' => $company,
                'consumable_id' => $stock->id,
                'issue_qty' => $request->issue_qty,
                'issue_date' => now(),
                'remarks' => $request->remarks,
            ]);

            DB::commit();
            return redirect()->back()
                ->with('success', 'Stock issued successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
    
    // Save new product
    public function storeProduct(Request $request, $company)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $exists = \App\Models\Product::where('company', $company)
            ->whereRaw('LOWER(name) = ?', [strtolower(trim($request->name))])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'This Product already exists in the list.'
            ], 422);
        }

        $product = Product::create([
            'user_id' => auth()->id(),
            'company' => $company,
            'name' => $request->name
        ]);

        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }

    // Load all products
    public function listProduct($company)
    {
        return Product::orderBy('name')
                      ->get();
    }
}
