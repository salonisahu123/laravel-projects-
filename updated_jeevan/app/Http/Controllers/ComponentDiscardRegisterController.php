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

    $componentsQuery = DonorJourneyComponentsData::with('donor')
        // Exclude completely discarded bags (bio_medical_discard)
        ->whereNotIn('id', function ($q) {
            $q->select('component_data_id')
              ->from('component_discard_registers')
              ->where('discard_type', 'bio_medical_discard');
        })
        // Allow bags with available_vol > 0 OR bags that are only autoclaved
        ->where(function($query) {
            $query->where('available_vol', '>', 0)
                  ->orWhereIn('id', function($q2) {
                      $q2->select('component_data_id')
                         ->from('component_discard_registers')
                         ->where('discard_type', 'autoclave_discard');
                  });
        });

    if (!$search) {
        // Auto-show invalid or expired bags when no search is typed
        $componentsQuery->where(function ($q) {
            $q->where('valid_or_invalid', 'invalid')
              ->orWhere(function ($q2) {
                  $q2->whereNotNull('expired_date')
                     ->whereDate('expired_date', '<=', Carbon::today());
              });
        })->where(function ($q) {
            $q->whereNull('expired_date')
              ->orWhereDate('expired_date', '<=', Carbon::today())
              ->orWhereBetween('expired_date', [Carbon::today(), Carbon::today()->addDays(30)]);
        });
    } elseif (strlen($search) < 3) {
        return response()->json(['results' => []]);
    } else {
        // Normal search across all bags
        $componentsQuery->where('bagbarcode', 'LIKE', "%{$search}%");
    }

    $userBank  = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    $canViewAll  = PermissionHelper::check('donor_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_view_own');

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

    $components = $componentsQuery->limit(20)->get();

    $autoclavedIds = \App\Models\ComponentDiscardRegister::whereIn('component_data_id', $components->pluck('id'))
        ->where('discard_type', 'autoclave_discard')
        ->pluck('component_data_id')
        ->toArray();

    $results = $components->map(function ($component) use ($autoclavedIds) {

        $bg = $component->blood_group;
        $vol = $component->mb_vol;
        $isAutoclaved = in_array($component->id, $autoclavedIds);

        $reactiveTest = \App\Models\DonorJourneyTtdTest::where(function($q) use ($component) {
                $q->where('donor_journey_data_id', $component->id)
                  ->orWhere('donor_journey_id', $component->donor_journey_id);
            })
            ->whereIn('test_result', ['Reactive', 'reactive', 'Positive', 'positive'])
            ->first();

        $suggestedReason = null;
        if ($reactiveTest) {
            $tType = strtoupper(trim($reactiveTest->test_type ?? ''));
            if (str_contains($tType, 'HIV')) {
                $suggestedReason = 'TTI - HIV';
            } elseif (str_contains($tType, 'HBS') || str_contains($tType, 'HBV')) {
                $suggestedReason = 'TTI - HBsAG';
            } elseif (str_contains($tType, 'HCV')) {
                $suggestedReason = 'TTI - HCV';
            } elseif (str_contains($tType, 'VDRL') || str_contains($tType, 'SYPH')) {
                $suggestedReason = 'TTI - VDRL';
            } elseif (str_contains($tType, 'MP') || str_contains($tType, 'MAL')) {
                $suggestedReason = 'TTI - Malaria';
            } else {
                $suggestedReason = 'TTI';
            }
        } elseif ($component->expired_date && Carbon::parse($component->expired_date)->isPast()) {
            $suggestedReason = 'Expiry';
        }

        if ($isAutoclaved) {
            $status = 'Autoclaved (Pending Bio-Medical)';
        } elseif ($component->valid_or_invalid === 'invalid') {
            $status = $suggestedReason ? 'Invalid (' . $suggestedReason . ')' : 'Invalid';
        } else {
            $status = $component->expired_date
                ? 'Exp: ' . Carbon::parse($component->expired_date)->format('d M Y')
                : 'Valid';
        }

        $rawCollectionDate = $component->collection_date ?? optional($component->donor)->donation_date ?? optional($component->donor)->created_at;
        $formattedCollectionDate = $rawCollectionDate ? Carbon::parse($rawCollectionDate)->format('Y-m-d') : '';

        return [
            'id'   => $component->id,
            'text' => "{$component->bagbarcode} - {$bg} - {$vol} ml | {$status}",

            // extra data
            'barcode'          => $component->bagbarcode,
            'group'            => $bg,
            'vol'              => $vol,
            'collection_date'  => $formattedCollectionDate,
            'autoclaved'       => $isAutoclaved,
            'suggested_reason' => $suggestedReason,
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

        // ❌ completely discarded components (bio medical)
        ->whereNotIn('id', function ($q) {
            $q->select('component_data_id')
              ->from('component_discard_registers')
              ->where('discard_type', 'bio_medical_discard');
        })

        // ❌ only INVALID components
        ->where(function ($q) {
    $q->where('valid_or_invalid', 'invalid')   // TTI Reactive
      ->orWhere(function ($q2) {
          $q2->whereNotNull('expired_date')    // Expired
             ->whereDate('expired_date', '<=', Carbon::today());
      });
      })


        // ❌ available volume must be > 0 OR autoclaved
        ->where(function($query) {
            $query->where('available_vol', '>', 0)
                  ->orWhereIn('id', function($q2) {
                      $q2->select('component_data_id')
                         ->from('component_discard_registers')
                         ->where('discard_type', 'autoclave_discard');
                  });
        })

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

    $autoclavedIds = \App\Models\ComponentDiscardRegister::whereIn('component_data_id', $components->pluck('id'))
        ->where('discard_type', 'autoclave_discard')
        ->pluck('component_data_id')
        ->toArray();

    foreach ($components as $component) {
        $reactiveTest = \App\Models\DonorJourneyTtdTest::where(function($q) use ($component) {
                $q->where('donor_journey_data_id', $component->id)
                  ->orWhere('donor_journey_id', $component->donor_journey_id);
            })
            ->whereIn('test_result', ['Reactive', 'reactive', 'Positive', 'positive'])
            ->first();

        $suggestedReason = null;
        if ($reactiveTest) {
            $tType = strtoupper(trim($reactiveTest->test_type ?? ''));
            if (str_contains($tType, 'HIV')) {
                $suggestedReason = 'TTI - HIV';
            } elseif (str_contains($tType, 'HBS') || str_contains($tType, 'HBV')) {
                $suggestedReason = 'TTI - HBsAG';
            } elseif (str_contains($tType, 'HCV')) {
                $suggestedReason = 'TTI - HCV';
            } elseif (str_contains($tType, 'VDRL') || str_contains($tType, 'SYPH')) {
                $suggestedReason = 'TTI - VDRL';
            } elseif (str_contains($tType, 'MP') || str_contains($tType, 'MAL')) {
                $suggestedReason = 'TTI - Malaria';
            } else {
                $suggestedReason = 'TTI';
            }
        } elseif ($component->expired_date && Carbon::parse($component->expired_date)->isPast()) {
            $suggestedReason = 'Expiry';
        }
        $rawCollectionDate = $component->collection_date ?? optional($component->donor)->donation_date ?? optional($component->donor)->created_at;
        $component->collection_date_formatted = $rawCollectionDate ? Carbon::parse($rawCollectionDate)->format('Y-m-d') : '';
        $component->suggested_reason = $suggestedReason;
    }

    return view('report-analytics.Discard-component.create', compact(
        'components',
        'company',
        'autoclavedIds'
    ));
}




public function store(Request $request, $company)
{
    /* ================= BASE VALIDATION ================= */
    $request->validate([
        'component_data_id' => 'required|exists:donor_journey_components_datas,id',
        'discard_type'      => 'required|in:autoclave_discard,bio_medical_discard',
        'discard_reason'    => 'required|string',
        'discard_date'      => 'required|date',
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

    if (\App\Models\ComponentDiscardRegister::where('component_data_id', $request->component_data_id)
        ->where('discard_type', $request->discard_type)
        ->exists()) {
        return back()->withErrors(['discard_type' => 'This component has already been processed for ' . ucwords(str_replace('_', ' ', $request->discard_type))])->withInput();
    }

    DB::transaction(function () use ($request, $user) {

        /* ================= FETCH SUBMITTED COMPONENT ================= */
        $submittedComponent = DonorJourneyComponentsData::findOrFail($request->component_data_id);

        /* ================= FETCH SIBLINGS OR SINGLE COMPONENT ================= */
        $isInvalid = $submittedComponent->valid_or_invalid === 'invalid';

        if (str_starts_with($request->discard_reason, 'TTI') || $request->discard_reason === 'TTI' || $isInvalid) {
            $componentsToProcess = DonorJourneyComponentsData::with([
                'donor',
                'parentComponent'
            ])->where('donor_journey_id', $submittedComponent->donor_journey_id)->get();
        } else {
            $componentsToProcess = collect([$submittedComponent]);
        }

        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
        $discardQuery = ComponentDiscardRegister::where('discard_type', $request->discard_type);
        if (!empty($userBank)) {
            $discardQuery->whereRaw(
                "LOWER(REPLACE(blood_bank_name, ' ', '')) = ?",
                [$userBank]
            );
        } else {
            $discardQuery->where('user_id', $user->id);
        }

        $existingCount = (clone $discardQuery)->count();
        $lastDiscardNo = (clone $discardQuery)->max('discard_no');

        // If max is abnormally high compared to count (e.g. inherited from global or other discard types), normalize to count
        if ($lastDiscardNo && $lastDiscardNo > ($existingCount + 5)) {
            $currentDiscardNo = $existingCount;
        } else {
            $currentDiscardNo = ($lastDiscardNo ? (int)$lastDiscardNo : $existingCount);
        }

        foreach ($componentsToProcess as $componentData) {
            // Skip if already in discard register for THIS discard_type
            if (ComponentDiscardRegister::where('component_data_id', $componentData->id)
                ->where('discard_type', $request->discard_type)
                ->exists()) {
                continue;
            }

            $currentDiscardNo++;

            /* ================= INSERT DISCARD REGISTER ================= */
            $discardEntry = ComponentDiscardRegister::create([
                'user_id'           => $user->id,
                'blood_bank_name'   => $user->blood_bank_name,
                'discard_no'        => $currentDiscardNo,
                'discard_type'      => $request->discard_type,
                'component_name'    => $componentData->parentComponent->name ?? $componentData->component,
                'reason'            => $request->discard_reason,
                'remark'            => $request->remark,
                'bagbarcode'        => $componentData->bagbarcode,
                'donor_id'          => $componentData->donor_id,
                'component_id'      => $componentData->component_id,
                'component_data_id' => $componentData->id,

                /* ===== AUTOCLAVE FIELDS ===== */
                'validated_by'      => $request->discard_type === 'autoclave_discard'
                                        ? $request->validated_by : null,
                'auto_clave_start'  => $request->discard_type === 'autoclave_discard'
                                        ? $request->auto_clave_start : null,
                'auto_clave_end'    => $request->discard_type === 'autoclave_discard'
                                        ? $request->auto_clave_end : null,

                /* ===== BIO MEDICAL FIELDS ===== */
                'collection_date'   => $request->discard_type === 'bio_medical_discard'
                                        ? ($request->collection_date ?: ($componentData->collection_date ?? optional($componentData->donor)->donation_date ?? optional($componentData->donor)->created_at))
                                        : null,
                'handed_over_to_mpcc_by' => $request->discard_type === 'bio_medical_discard'
                                        ? $request->handed_over_to_mpcc_by : null,
                'waste_discharging_incharge' => $request->discard_type === 'bio_medical_discard'
                                        ? $request->waste_discharging_incharge : null,
            ]);

            // Set the selected discard date as created_at
            $discardDateStr = $request->discard_date . ' ' . Carbon::now()->format('H:i:s');
            $discardEntry->created_at = Carbon::parse($discardDateStr);
            $discardEntry->save();

            /* ================= UPDATE COMPONENT DATA ================= */
            $componentData->update([
                'valid_or_invalid' => 'invalid',
                'stock_wait'       => 'invalid',
                'available_vol'    => 0,
            ]);

            /* ================= UPDATE STOCK DETAIL ================= */
            $stockDetail = \App\Models\DonorBloodGroupStockDetail::where('bagbarcode', $componentData->bagbarcode)->first();

            if ($stockDetail) {
                $stockDetail->update(['status' => 'invalid']);
                $bloodStock = $stockDetail->bloodStock;

                if ($bloodStock) {
                    $barcodes = $bloodStock->stock_bagbarcode ?? [];
                    if (is_array($barcodes)) {
                        $barcodes = array_values(array_diff($barcodes, [$componentData->bagbarcode]));
                    }

                    $bloodStock->update([
                        'stock_count'      => max(0, $bloodStock->stock_count - 1),
                        'stock_bagbarcode' => $barcodes,
                    ]);
                }
            }
        }
    });

    return redirect()
        ->route('component.discard.create', ['company' => $company])
        ->with('success', 'All components from this donor journey have been discarded successfully');
}

}
