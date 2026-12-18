<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Models\ComponentDiscardRegister;
use App\Models\DonorJourneyComponentsData;
use App\Models\Donor;
use App\Models\User;
use App\Helpers\PermissionHelper;

class ComponentDiscardRegisterController extends Controller
{
    
    public function search(Request $request, $company)
{
    $search = $request->get('q'); // select2 sends `q`
    $user   = auth()->user();

    if (!$search || strlen($search) < 3) {
        return response()->json(['results' => []]);
    }

    $components = DonorJourneyComponentsData::with('donor')
        ->where('available_vol', '>', 0)

        // 🔍 Search by barcode
        ->where('bagbarcode', 'LIKE', "%{$search}%")

        // ❗ DO NOT restrict expiry here
        // This allows leakage / QNS discard
        ->whereNotIn('id', function ($q) {
            $q->select('component_data_id')
              ->from('component_discard_registers');
        })

        ->limit(20)
        ->get();

    $results = $components->map(function ($component) {

        $bg = $component->blood_group;
        $vol = $component->mb_vol;

        $status = $component->expired_date
            ? 'Exp: ' . Carbon::parse($component->expired_date)->format('d M Y')
            : 'Valid';

        return [
            'id'   => $component->id,
            'text' => "{$component->bagbarcode} - {$bg} - {$vol} ml | {$status}",

            // extra data
            'barcode'         => $component->bagbarcode,
            'group'           => $bg,
            'vol'             => $vol,
            'collection_date' => optional($component->donor)->created_at,
        ];
    });

    return response()->json([
        'results' => $results
    ]);
}

    /* =====================================================
     | CREATE
     ===================================================== */
   public function create($company)
{
    $user = auth()->user();

    $company   = strtolower(preg_replace('/\s+/', '', $company));
    $userBank  = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    /* ================= Permissions ================= */
    $canViewAll  = PermissionHelper::check('donor_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_view_own');

    /* ================= Base Component Query ================= */
    $componentsQuery = DonorJourneyComponentsData::with([
            'donor',
            'parentComponent',
            'donorJourney'
        ])

        // ❌ already discarded components
        ->whereNotIn('id', function ($q) {
            $q->select('component_data_id')
              ->from('component_discard_registers');
        })

        // ❌ only INVALID components
        ->where(function ($q) {
    $q->where('valid_or_invalid', 'invalid')   // TTI Reactive
      ->orWhere(function ($q2) {
          $q2->whereNotNull('expired_date')    // Expired
             ->whereDate('expired_date', '<=', Carbon::today());
      });
      })


        // ❌ available volume must be > 0
        ->where('available_vol', '>', 0)

        // ❌ expired OR expiring within 30 days
       ->where(function ($q) {
    $q->whereNull('expired_date') // ✅ include NULL expiry
      ->orWhereDate('expired_date', '<=', Carbon::today())
      ->orWhereBetween(
            'expired_date',
            [Carbon::today(), Carbon::today()->addDays(30)]
      );
});


    /* ================= DONOR-BASED PERMISSION FILTER ================= */
    if ($canViewAll) {

        // ✅ All donors → all components

    } elseif ($canViewBank) {

        // ✅ Only donors of same blood bank
        $componentsQuery->whereHas('donor', function ($q) use ($userBank) {
            $q->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        });

    } elseif ($canViewOwn) {

        // ✅ Only donors created by logged-in user
        $componentsQuery->whereHas('donor', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });

    } else {

        // ❌ No donor permission → no components
        $componentsQuery->whereRaw('1 = 0');
    }

    $components = $componentsQuery
        ->orderBy('expired_date', 'asc')
        ->get();

    return view('report-analytics.Discard-component.create', compact(
        'components',
        'company'
    ));
}




public function store(Request $request, $company)
{
    /* ================= BASE VALIDATION ================= */
    $request->validate([
        'component_data_id' => 'required|exists:donor_journey_components_datas,id',
        'discard_type'      => 'required|in:autoclave_discard,bio_medical_discard',
     'discard_reson'     => 'required|string',   // ✅ CHANGE HERE
        'remark'            => 'nullable|string',
    ]);

    /* ================= CONDITIONAL VALIDATION ================= */
    if ($request->discard_type === 'autoclave_discard') {
        $request->validate([
            'auto_clave_start' => 'required',
            'auto_clave_end'   => 'required',
            'validated_by'     => 'required|exists:users,id',
        ]);
    }

    if ($request->discard_type === 'bio_medical_discard') {
        $request->validate([
            'collection_date'             => 'required',
            'handed_over_to_mpcc_by'      => 'required|string|max:255',
            'waste_discharging_incharge'  => 'required|exists:users,id',
        ]);
    }

    $user = auth()->user();

    DB::transaction(function () use ($request, $user) {

        /* ================= FETCH COMPONENT ================= */
        $componentData = DonorJourneyComponentsData::with([
            'donor',
            'parentComponent'
        ])->findOrFail($request->component_data_id);

        /* ================= INSERT DISCARD REGISTER ================= */
        ComponentDiscardRegister::create([
            'user_id'           => $user->id,
            'blood_bank_name'   => $user->blood_bank_name,

            'discard_type'      => $request->discard_type,
            'component_name'    => $componentData->parentComponent->name
                                    ?? $componentData->component,

            'reason'            => $request->discard_reson,
            'remark'            => $request->remark,

            'bagbarcode'        => $componentData->bagbarcode,

            'donor_id'          => $componentData->donor_id,
            'component_id'      => $componentData->component_id,
            'component_data_id' => $componentData->id,

            /* ===== AUTOCLAVE FIELDS ===== */
            'validated_by'      => $request->discard_type === 'autoclave_discard'
                                    ? $request->validated_by
                                    : null,

            'auto_clave_start'  => $request->discard_type === 'autoclave_discard'
                                    ? $request->auto_clave_start
                                    : null,

            'auto_clave_end'    => $request->discard_type === 'autoclave_discard'
                                    ? $request->auto_clave_end
                                    : null,

            /* ===== BIO MEDICAL FIELDS ===== */
            'collection_date'   => $request->discard_type === 'bio_medical_discard'
                                    ? $request->collection_date
                                    : null,

            'handed_over_to_mpcc_by'
                                => $request->discard_type === 'bio_medical_discard'
                                    ? $request->handed_over_to_mpcc_by
                                    : null,

            'waste_discharging_incharge'
                                => $request->discard_type === 'bio_medical_discard'
                                    ? $request->waste_discharging_incharge
                                    : null,
        ]);

        /* ================= UPDATE COMPONENT DATA ================= */
        $componentData->update([
            'valid_or_invalid' => 'invalid',
            'stock_wait'       => 'invalid',
            'available_vol'    => 0,
        ]);

        /* ================= UPDATE STOCK DETAIL ================= */
        $stockDetail = \App\Models\DonorBloodGroupStockDetail::where(
            'bagbarcode',
            $componentData->bagbarcode
        )->first();

        if ($stockDetail) {

            $stockDetail->update(['status' => 'invalid']);

            $bloodStock = $stockDetail->bloodStock;

            if ($bloodStock) {
                $barcodes = $bloodStock->stock_bagbarcode ?? [];

                if (is_array($barcodes)) {
                    $barcodes = array_values(
                        array_diff($barcodes, [$componentData->bagbarcode])
                    );
                }

                $bloodStock->update([
                    'stock_count'      => max(0, $bloodStock->stock_count - 1),
                    'stock_bagbarcode' => $barcodes,
                ]);
            }
        }
    });

    return redirect()
        ->route('component.discard.create', ['company' => $company])
        ->with('success', 'Component discarded successfully');
}

}
