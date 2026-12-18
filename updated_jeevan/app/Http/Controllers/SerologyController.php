<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Models\BloodBankTest;
use Illuminate\Http\Request;
use App\Models\Donor;
use App\Models\DonorJourney;
use App\Models\DonorJourneyComponent;
use App\Models\DonorJourneyComponentsData;
use App\Models\DonorJourneyTtdMethod;
use App\Models\DonorJourneyTtdBag;
use App\Models\DonorJourneyTtdTest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Helpers\PermissionHelper;

class SerologyController extends Controller
{

public function deleteBag($id)
{ 
    try {
        $deleted = DB::table('donor_journey_components_datas')->where('id', $id)->delete();

        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'Bag deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Bag not found.'], 404);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Error: '.$e->getMessage()], 500);
    }
}

    // =========================
    // Start: validateTTD method
    // Update TTD tests and donor_journey validation date/time
    // =========================
  
    
public function validateTTD(Request $request)
{
  
    $bags = $request->input('bags', []);
     
    $donorJourneyIds = $request->input('tddvalidate_donor_journey_id', []);
    $validatedData = $request->input('tdd_validated', []);

    $userId = $request->input('technician') ?? ($validatedData['technician'] ?? Auth::id());
    $date = $request->input('date') ?? ($validatedData['date'] ?? Carbon::now()->format('Y-m-d'));
    $time = $request->input('time') ?? ($validatedData['time'] ?? Carbon::now()->format('H:i:s'));

    foreach ($bags as $index => $bagId) {
        $donorJourneyId = $donorJourneyIds[$index] ?? null;

        if (!$bagId || !$donorJourneyId) continue;

        // 1. Update TTD tests
        DonorJourneyTtdTest::where('donor_journey_data_id', $bagId)
            ->update([
                'validated_by'   => $userId,
                'validated_date' => $date,
                'validated_time' => $time,
            ]);

        // 2. Update parent donor_journey table
        DonorJourney::where('id', $donorJourneyId)
            ->update([
                'ttd_validation_date' => $date,
                'ttd_validation_time' => $time,
                'ttd_validated_by'=>Auth::id(),
            ]);

        // 3. Update expired_date based on donor's created_at
        $bag = DonorJourneyComponentsData::with('donor')->find($bagId);
        if ($bag && $bag->donor) {

    // Base date = donor created_at (as per your requirement)
    $createdDate = Carbon::parse($bag->donor->created_at);

   switch (strtoupper($bag->component)) {

    // 1 year validity (inclusive, minus 1 day)
    case 'FFP':
        $expiredDate = $createdDate
            ->copy()
            ->addYear()
            ->subDay()
            ->setTime(23, 59, 0);
        break;

    // 35 days inclusive → add 34 days
    case 'WHB':
        $expiredDate = $createdDate
            ->copy()
            ->addDays(34)
            ->setTime(23, 59, 0);
        break;

    // 42 days inclusive → add 41 days
    case 'PRBC':
        $expiredDate = $createdDate
            ->copy()
            ->addDays(41)
            ->setTime(23, 59, 0);
        break;

    // 5 days inclusive → add 4 days
    case 'PLATELETS':
    case 'PRP':
    case 'SDP':
    case 'RDP':
    default:
        $expiredDate = $createdDate
            ->copy()
            ->addDays(4)
            ->setTime(23, 59, 0);
        break;
}


    $bag->expired_date = $expiredDate;
    $bag->save();
}
       
      
    }

    // 4. Return updated components with related donorJourney + ttdTests
    $components = DonorJourneyComponentsData::with([
        'donorJourney',
        'donor',
        'parentComponent',
        'ttdTests'
    ])->whereIn('id', $bags)->get();

    return response()->json([
        'success' => true,
        'message' => 'TTD Validation completed successfully.',
        'components' => $components
    ]);
}



public function validateSingleTTD(Request $request ,$company)
{
    $donorJourneyId = $request->input('donor_journey_id');
    $validOrInvalid = strtolower($request->input('valid_or_invalid', 'valid'));
    $userId = $request->input('technician') ?: Auth::id();
    $date = $request->input('date') ?: now()->format('Y-m-d');
    $time = $request->input('time') ?: now()->format('H:i:s');

    if (!$donorJourneyId) {
        return response()->json([
            'success' => false,
            'message' => 'Missing donor_journey_id.'
        ], 422);
    }

    // 🔍 Fetch all components for this donor journey
    $components = DonorJourneyComponentsData::where('donor_journey_id', $donorJourneyId)->get();

    if ($components->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No component records found for this donor journey.'
        ], 404);
    }

    // 🔎 Fetch and check TTD tests across journey and components
    $tests = DonorJourneyTtdTest::where(function ($q) use ($donorJourneyId, $components) {
        $q->where('donor_journey_id', $donorJourneyId)
          ->orWhereIn('donor_journey_data_id', $components->pluck('id'));
    })->get();

    $hasReactive = $tests->contains(function ($test) {
        $result = strtolower(trim($test->test_result ?? ''));
        return in_array($result, ['positive', 'reactive']);
    });

    if ($validOrInvalid === 'valid' && $hasReactive) {
        return response()->json([
            'success' => false,
            'message' => 'Cannot validate — one or more TTD tests are reactive/positive.'
        ], 422);
    }

    // 🧪 Update TTD test validations
    DonorJourneyTtdTest::where(function ($q) use ($donorJourneyId, $components) {
        $q->where('donor_journey_id', $donorJourneyId)
          ->orWhereIn('donor_journey_data_id', $components->pluck('id'));
    })->update([
        'validated_by'   => $userId,
        'validated_date' => $date,
        'validated_time' => $time,
        'updated_at'     => now(),
    ]);

    // 🩸 Update each component
    foreach ($components as $component) {
        $component->valid_or_invalid = $validOrInvalid;
        $component->validated_by = $userId;
        $component->validated_date = $date;
        $component->validated_time = $time;

        // if ($validOrInvalid === 'valid') {
        //     // ✅ Set expiry date (based on component type)
        //     $createdDate = \Carbon\Carbon::parse($component->donor->created_at ?? now());

        //     switch (strtoupper($component->component)) {
        //         case 'FFP':  
        //             $component->expired_date = $createdDate->copy()->addYear()->subDay(); 
        //             break;
        //         case 'WHB':  
        //             $component->expired_date = $createdDate->copy()->addDays(35); 
        //             break;
        //         case 'PRBC': 
        //             $component->expired_date = $createdDate->copy()->addDays(42); 
        //             break;
        //         case 'PLATELETS':
        //         case 'PRP':
        //         case 'SDP':
        //         case 'RDP':
        //         default:     
        //             $component->expired_date = $createdDate->copy()->addDays(5);
        //     }

        //     $component->stock_wait = null; // no stock movement yet
        // }
        
        if ($validOrInvalid === 'valid') {

    $createdDate = \Carbon\Carbon::parse(
        $component->donor->created_at ?? now()
    );

    switch (strtoupper($component->component)) {

        case 'FFP':
            $component->expired_date = $createdDate
                ->copy()
                ->addYear()
                ->subDay()
                ->setTime(23, 59, 0);
            break;

        case 'WHB':
            $component->expired_date = $createdDate
                ->copy()
                ->addDays(34)
                ->setTime(23, 59, 0);
            break;

        case 'PRBC':
            $component->expired_date = $createdDate
                ->copy()
                ->addDays(41)
                ->setTime(23, 59, 0);
            break;

        case 'PLATELETS':
        case 'PRP':
        case 'SDP':
        case 'RDP':
        default:
            $component->expired_date = $createdDate
                ->copy()
                ->addDays(4)
                ->setTime(23, 59, 0);
    }

    $component->stock_wait = null;
}

        else {
            // ❌ If invalid, clear expiry and stock status, ensure available_vol is preserved for discard module
            $component->expired_date = null;
            $component->stock_wait = 'invalid';
            if (!$component->available_vol || $component->available_vol <= 0) {
                $component->available_vol = $component->mb_vol ?: 350;
            }

            // Remove from stock if it was previously moved
            $stockDetail = \App\Models\DonorBloodGroupStockDetail::where('bagbarcode', $component->bagbarcode)->first();
            if ($stockDetail) {
                $stockDetail->update(['status' => 'invalid']);
                $bloodStock = $stockDetail->bloodStock;
                if ($bloodStock) {
                    $barcodes = $bloodStock->stock_bagbarcode ?? [];
                    if (is_array($barcodes)) {
                        $barcodes = array_values(array_diff($barcodes, [$component->bagbarcode]));
                    }
                    $bloodStock->update([
                        'stock_count'      => max(0, $bloodStock->stock_count - 1),
                        'stock_bagbarcode' => $barcodes,
                    ]);
                }
            }
        }

        $component->save();
    }

    // 🧠 Update donor journey validation info
    DonorJourney::where('id', $donorJourneyId)->update([
        'ttd_validation_date' => $date,
        'ttd_validation_time' => $time,
        'ttd_bm_validate_date' => $date,
        'ttd_bm_validate_time' => $time,
        'ttd_validated_by'    => $userId,
    ]);



    return response()->json([
        'success' => true,
        'message' => $validOrInvalid === 'valid'
            ? 'All components validated successfully with expiry dates set.'
            : 'All components marked invalid successfully.',
             'redirect' => $validOrInvalid === 'invalid'
            ? route('donorSerology.DonorIndex', $company)
            : null,
    ]);
}


// public function storetest(Request $request)
// {
//   dd($request);
//     $validated = $request->validate([
//         'tests' => 'required|array|min:1',
//         'tests.*.test_type' => 'required|in:HIV,HCV,HBSAG,MP,VDRL,NAT',
//         'tests.*.method' => 'required|string|max:100',
//         'tests.*.test_result' => 'required|string|max:50',
//         'tests.*.test_donor_journey_id' => 'required|exists:donor_journeys,id',
//         'tests.*.test_donor_journey_data_id' => 'required|exists:donor_journey_components_datas,id',
//     ]);

//     $results = [];
//     $updatedDonorJourneyIds = [];

//     foreach ($validated['tests'] as $test) {

//         // Save or update this test
//         $results[] = DonorJourneyTtdTest::updateOrCreate(
//             [
//                 'donor_journey_id' => $test['test_donor_journey_id'],
//                 'donor_journey_data_id' => $test['test_donor_journey_data_id'],
//                 'test_type' => $test['test_type'],
//             ],
//             [
//                 'method' => $test['method'],
//                 'test_result' => $test['test_result'],
//             ]
//         );

//         $updatedDonorJourneyIds[] = $test['test_donor_journey_id'];

//         // Copy same result to similar children for that donor_journey_id
//         $similarChildren = DonorJourneyComponentsData::where('donor_journey_id', $test['test_donor_journey_id'])
//             ->where('id', '<>', $test['test_donor_journey_data_id'])
//             ->get();

//         foreach ($similarChildren as $child) {
//             $existing = DonorJourneyTtdTest::where('donor_journey_id', $child->donor_journey_id)
//                 ->where('donor_journey_data_id', $child->id)
//                 ->where('test_type', $test['test_type'])
//                 ->first();

//             if (!$existing) {
//                 $results[] = DonorJourneyTtdTest::create([
//                     'donor_journey_id' => $child->donor_journey_id,
//                     'donor_journey_data_id' => $child->id,
//                     'test_type' => $test['test_type'],
//                     'method' => $test['method'],
//                     'test_result' => $test['test_result'],
//                 ]);
//             }
//         }
//     }

//     $updatedDonorJourneyIds = array_unique($updatedDonorJourneyIds);

//     foreach ($updatedDonorJourneyIds as $journeyId) {
//         DonorJourney::where('id', $journeyId)->update([
//             'ttd_processing_date' => Carbon::now()->toDateString(),
//             'ttd_processing_time' => Carbon::now()->toTimeString(),
//             'ttd_test_by' => Auth::id(),
//         ]);
//     }

//     return response()->json([
//         'status' => 'success',
//         'message' => 'TTD test successfully !',
//         'data' => $results,
//     ], 201);
// }
// public function storetest(Request $request)
// {
//     // ✅ Relax validation (do NOT force component id)
//     $validated = $request->validate([
//         'tests' => 'required|array|min:1',
//         'tests.*.test_type' => 'required|in:HIV,HCV,HBSAG,MP,VDRL,NAT',
//         'tests.*.method' => 'required|string|max:100',
//         'tests.*.test_result' => 'required|string|max:50',
//         'tests.*.test_donor_journey_id' => 'required|exists:donor_journeys,id',
//         'tests.*.test_donor_journey_data_id' => 'nullable',
//     ]);

//     $results = [];
//     $updatedDonorJourneyIds = [];

//     foreach ($validated['tests'] as $test) {

//         // ✅ Check journey + validated rule
//         $journey = DonorJourney::where('id', $test['test_donor_journey_id'])
//             ->whereNull('ttd_validated_by')
//             ->first();

//         // ❌ Skip if already validated
//         if (!$journey) {
//             continue;
//         }

//         /**
//          * ==============================
//          * CASE 1: donor_journey_data_id IS NULL
//          * → Apply to ALL components
//          * ==============================
//          */
//         if (is_null($test['test_donor_journey_data_id'])) {

//             $components = DonorJourneyComponentsData::where(
//                 'donor_journey_id',
//                 $test['test_donor_journey_id']
//             )->get();

//             foreach ($components as $component) {

//                 $results[] = DonorJourneyTtdTest::updateOrCreate(
//                     [
//                         'donor_journey_id' => $component->donor_journey_id,
//                         'donor_journey_data_id' => $component->id,
//                         'test_type' => $test['test_type'],
//                     ],
//                     [
//                         'method' => $test['method'],
//                         'test_result' => $test['test_result'],
//                     ]
//                 );
//             }
//         }

//         /**
//          * ==============================
//          * CASE 2: donor_journey_data_id EXISTS
//          * → Normal behavior (your original logic)
//          * ==============================
//          */
//         else {

//             $results[] = DonorJourneyTtdTest::updateOrCreate(
//                 [
//                     'donor_journey_id' => $test['test_donor_journey_id'],
//                     'donor_journey_data_id' => $test['test_donor_journey_data_id'],
//                     'test_type' => $test['test_type'],
//                 ],
//                 [
//                     'method' => $test['method'],
//                     'test_result' => $test['test_result'],
//                 ]
//             );

//             // Copy same result to similar children
//             $similarChildren = DonorJourneyComponentsData::where(
//                     'donor_journey_id',
//                     $test['test_donor_journey_id']
//                 )
//                 ->where('id', '<>', $test['test_donor_journey_data_id'])
//                 ->get();

//             foreach ($similarChildren as $child) {

//                 DonorJourneyTtdTest::updateOrCreate(
//                     [
//                         'donor_journey_id' => $child->donor_journey_id,
//                         'donor_journey_data_id' => $child->id,
//                         'test_type' => $test['test_type'],
//                     ],
//                     [
//                         'method' => $test['method'],
//                         'test_result' => $test['test_result'],
//                     ]
//                 );
//             }
//         }

//         $updatedDonorJourneyIds[] = $test['test_donor_journey_id'];
//     }

//     // ✅ Update journey metadata
//     foreach (array_unique($updatedDonorJourneyIds) as $journeyId) {
//         DonorJourney::where('id', $journeyId)->update([
//             'ttd_processing_date' => Carbon::now()->toDateString(),
//             'ttd_processing_time' => Carbon::now()->toTimeString(),
//             'ttd_test_by' => Auth::id(),
//         ]);
//     }

//     return response()->json([
//         'status' => 'success',
//         'message' => 'TTD test successfully!',
//         'data' => $results,
//     ], 201);
// }


public function storetest(Request $request)
{
    $validated = $request->validate([
        'tests' => 'required|array|min:1',
        'tests.*.test_type' => 'required|in:HIV,HCV,HBSAG,MP,VDRL,NAT',
        'tests.*.method' => 'required|string|max:100',
        'tests.*.test_result' => 'required|string|max:50',
        'tests.*.test_donor_journey_id' => 'required|exists:donor_journeys,id',
        'tests.*.test_donor_journey_data_id' => 'nullable',
    ]);

    $results = [];

    DB::transaction(function () use ($request, $validated, &$results) {
        // Group submitted tests by [journey_id][test_type] to prevent a non-reactive row
        // from accidentally overwriting a reactive row in multi-bag submissions.
        $resolvedTests = [];
        foreach ($validated['tests'] as $test) {
            $jId = $test['test_donor_journey_id'];
            $tType = strtoupper(trim($test['test_type']));
            $res = trim($test['test_result'] ?? '');
            $method = trim($test['method'] ?? '');
            $isReactive = in_array(strtolower($res), ['positive', 'reactive']);

            if (!isset($resolvedTests[$jId][$tType])) {
                $resolvedTests[$jId][$tType] = [
                    'test_type' => $tType,
                    'method' => $method,
                    'test_result' => $res,
                    'has_reactive' => $isReactive,
                ];
            } else {
                // If any component/bag was marked Reactive, the entire sample is Reactive
                if ($isReactive && !$resolvedTests[$jId][$tType]['has_reactive']) {
                    $resolvedTests[$jId][$tType]['test_result'] = $res;
                    $resolvedTests[$jId][$tType]['has_reactive'] = true;
                    if (!empty($method)) {
                        $resolvedTests[$jId][$tType]['method'] = $method;
                    }
                }
            }
        }

        foreach ($resolvedTests as $journeyId => $testsByType) {
            $journey = DonorJourney::where('id', $journeyId)
                ->lockForUpdate()
                ->first();

            if (!$journey) {
                continue;
            }

            $components = DonorJourneyComponentsData::where('donor_journey_id', $journeyId)->get();

            foreach ($testsByType as $tType => $testData) {
                // Delete existing test of this type across all components of this journey
                DonorJourneyTtdTest::where('donor_journey_id', $journeyId)
                    ->where('test_type', $tType)
                    ->delete();

                foreach ($components as $component) {
                    $component->valid_or_invalid = null;
                    $component->save();

                    $results[] = DonorJourneyTtdTest::create([
                        'donor_journey_id' => $journeyId,
                        'donor_journey_data_id' => $component->id,
                        'test_type' => $tType,
                        'method' => $testData['method'],
                        'test_result' => $testData['test_result'],
                    ]);
                }
            }

            $journey->update([
                'ttd_processing_date' => $request->input('ttd_processing_date') ?: ($request->input('date') ?: now()->toDateString()),
                'ttd_processing_time' => $request->input('ttd_processing_time') ?: ($request->input('time') ?: now()->toTimeString()),
                'ttd_test_by' => auth()->id(),
            ]);
        }
    });

    return response()->json([
        'status' => 'success',
        'message' => 'TTD tests replaced successfully',
        'data' => $results,
    ], 201);
}

    public function storeJourney(Request $request, $company)
{
    $validated = $request->validate([
        'donor_id' => 'required|exists:donors,id',
        'blood_group.method' => 'required|string|max:50',
        'blood_group.blood_group' => 'required|string|max:10',

        'blood_group.cell.anti_a' => 'nullable|string|max:5',
        'blood_group.cell.anti_b' => 'nullable|string|max:5',
        'blood_group.cell.anti_ab' => 'nullable|string|max:5',
        'blood_group.cell.anti_d1' => 'nullable|string|max:5',
        'blood_group.cell.anti_d2' => 'nullable|string|max:5',
        'blood_group.cell.anti_a1' => 'nullable|string|max:5',
        'blood_group.cell.anti_h' => 'nullable|string|max:5',

        'blood_group.weakd.igg_m1' => 'nullable|string|max:5',
        'blood_group.weakd.igg_m2' => 'nullable|string|max:5',
        'blood_group.weakd.igg_m' => 'nullable|string|max:5',

        'blood_group.reverse.a_cell' => 'nullable|string|max:5',
        'blood_group.reverse.b_cell' => 'nullable|string|max:5',
        'blood_group.reverse.o_cell' => 'nullable|string|max:5',

        // Antibody Screening
        'antibody_option' => 'nullable|in:one,three',
        'antibody_one_dropdown' => 'nullable|string|max:5',
        'antibody_three_dropdown_1' => 'nullable|string|max:5',
        'antibody_three_dropdown_2' => 'nullable|string|max:5',
        'antibody_three_dropdown_3' => 'nullable|string|max:5',

        'blood_group.date' => 'required|date',
        'blood_group.time' => 'required',
        'blood_group.remark' => 'nullable|string',
    ]);

    DB::transaction(function () use ($request) {

        $data = [
            'validated_by' => auth()->id() ?? null,

            'method' => $request->input('blood_group.method'),
            'blood_group' => $request->input('blood_group.blood_group'),

            'anti_a' => $request->input('blood_group.cell.anti_a'),
            'anti_b' => $request->input('blood_group.cell.anti_b'),
            'anti_ab' => $request->input('blood_group.cell.anti_ab'),
            'anti_d1' => $request->input('blood_group.cell.anti_d1'),
            'anti_d2' => $request->input('blood_group.cell.anti_d2'),
            'anti_a1' => $request->input('blood_group.cell.anti_a1'),
            'anti_h' => $request->input('blood_group.cell.anti_h'),

            'igg_m1' => $request->input('blood_group.weakd.igg_m1'),
            'igg_m2' => $request->input('blood_group.weakd.igg_m2'),
            'igg_m' => $request->input('blood_group.weakd.igg_m'),

            'a_cell' => $request->input('blood_group.reverse.a_cell'),
            'b_cell' => $request->input('blood_group.reverse.b_cell'),
            'o_cell' => $request->input('blood_group.reverse.o_cell'),

            // Antibody Screening
            'antibody_option' => $request->input('antibody_option'),
            'antibody_1' => $request->input('antibody_one_dropdown') ?: $request->input('antibody_three_dropdown_1'),
            'antibody_2' => $request->input('antibody_three_dropdown_2'),
            'antibody_3' => $request->input('antibody_three_dropdown_3'),

            'blood_group_date' => $request->input('blood_group.date'),
            'blood_group_time' => $request->input('blood_group.time'),
            'blood_group_remark' => $request->input('blood_group.remark'),

            'component_type' => null,
            'component_subtype' => null,
            'component_bag_count' => null,
            'ttd_processing' => null,
            'ttd_validate' => null,

            'blood_group_test_by' => Auth::id(),
        ];

        // Update the specified journey, or current incomplete journey, or create a new one for repeat donors
        $existing = null;
        if ($request->filled('donor_journey_id')) {
            $existing = DonorJourney::find($request->input('donor_journey_id'));
        }
        if (!$existing) {
            $existing = DonorJourney::where('donor_id', $request->donor_id)
                ->whereNull('ttd_validation_date')
                ->whereNull('ttd_validation_time')
                ->first();
        }
        if (!$existing) {
            $existing = DonorJourney::where('donor_id', $request->donor_id)->latest()->first();
        }

        if ($existing) {
            $existing->update($data);
        } else {
            $data['donor_id'] = $request->donor_id;
            DonorJourney::create($data);
        }
    });

    if ($request->expectsJson()) {
        return response()->json(['success' => true]);
    }

    return redirect()->back()->with('success', 'Blood Group Testing Successfully!');
}

    // =========================
    // End: storeJourney method
    // =========================


    // =========================
    // Start: validateDonor method
    // Update donor journey validation information
    // =========================
    public function validateDonor(Request $request, $company)
    {
        $validated = $request->validate([
            'donor_id' => 'required|exists:donors,id',
            'donor_journey_id' => 'nullable|exists:donor_journeys,id',
            'validated_by' => 'required|exists:users,id',
            'validate.date' => 'required|date',
            'validate.time' => 'required',
        ]);

        DB::transaction(function () use ($request) {
            $data = [
                'validated_by' => $request->input('validated_by'),
                'blood_group_validate_date' => $request->input('validate.date'),
                'blood_group_validate_time' => $request->input('validate.time'),
                'blood_group_validated_by'=>Auth::id(),
            ];

            if ($request->donor_journey_id) {
                $journey = DonorJourney::find($request->donor_journey_id);
                if ($journey) {
                    $journey->update($data);
                }
            } else {
                $data['donor_id'] = $request->donor_id;
                DonorJourney::create($data);
            }
        });

        return response()->json(['success' => true, 'message' => 'Blood Group validated successfully!']);
    }
    // =========================
    // End: validateDonor method
    // =========================




public function Componentinitial(Request $request)
{

    // ---------------- VALIDATION ----------------
    $validated = $request->validate([
        'donor_id' => 'required|exists:donors,id',
        'donor_journey_id' => 'required|exists:donor_journeys,id',
        'component_processing.component_type' => 'required|string',
        'component_processing.bag_count' => 'required|integer|min:1',
        'component_processing.max_process_hrs' => 'required|integer|min:1',
        'component_processing.bag_type' => 'required|string',
        'component_processing.machine' => 'nullable|string',
        'component_processing.date' => 'required|date',
        'component_processing.time' => 'required',
        'component_processing.technician' => 'required|exists:users,id',
        'mb_vol' => 'array',
        'mb_vol.*' => 'numeric|min:0',
        'result' => 'array',
        'result.*' => 'in:yes,no',
    ]);

    // ---------------- INPUTS ----------------
    $data = $request->input('component_processing');
    $donor = Donor::find($request->donor_id);
    $childMbVols = $request->input('mb_vol', []);
    $childResults = $request->input('result', []);

    // Split e.g. "PRBC + FFP + RDP"
    $componentTypes = array_map('trim', explode('+', $data['component_type']));

    // ---------------- VOLUME MATRIX ----------------
    $componentVolumes = [

        'WHB' => [
             'SINGLE_350' => 350,
            'DS_350' => 350,
            'DS_450' => 450,
            'TBS_350' => 350,
            'TBS_450' => 450,
            'QBS_350' => 350,
            'QBS_450' => 450,
        ],

        'PRBC' => [
            'DS_350' => 300,
            'DS_450' => 350,
            'TBS_350' => 300,
            'TBS_450' => 350,
            'QBS_350' => 300,
            'QBS_450' => 350,
        ],

        'LDPRBC' => [
            'DS_350' => 300,
            'DS_450' => 350,
            'TBS_350' => 300,
            'TBS_450' => 350,
            'QBS_350' => 300,
            'QBS_450' => 350,
        ],

        'FFP' => [
            'DS_350' => 200,
            'DS_450' => 200,
            'TBS_350' => 200,
            'TBS_450' => 200,
            'QBS_350' => 200,
            'QBS_450' => 200,
        ],

        'PRP' => [
            'DS_350' => 200,
            'DS_450' => 200,
            'TBS_350' => 200,
            'TBS_450' => 200,
            'QBS_350' => 200,
            'QBS_450' => 200,
        ],

        'SDP' => [
            'SDP_250'=>'250',
            'DS_350' => 200,
            'DS_450' => 200,
            'TBS_350' => 200,
            'TBS_450' => 200,
            'QBS_350' => 200,
            'QBS_450' => 200,
        ],

        'RDP' => [
            'DS_350' => 0,
            'DS_450' => 0,
            'TBS_350' => 70,
            'TBS_450' => 70,
            'QBS_350' => 70,
            'QBS_450' => 70,
        ],
    ];

    DB::transaction(function () use ($request, $data, $donor, $componentTypes, $childMbVols, $childResults, $componentVolumes) {

        // ------------------------------------------------------
        // 1️⃣ CREATE OR UPDATE PARENT COMPONENT
        // ------------------------------------------------------
        $parentComponent = DonorJourneyComponent::updateOrCreate(
            [
                'donor_journey_id' => $request->donor_journey_id,
                'donor_id' => $request->donor_id,
            ],
            [
                'component_type' => $data['component_type'],
                'component_subtype' => $data['component_subtype'] ?? null,
                'bag_count' => $data['bag_count'],
                'component_max_process_hrs' => $data['max_process_hrs'],
                'component_bag_type' => $data['bag_type'],
                'component_machine' => $data['machine'],
                'component_date' => $data['date'],
                'component_time' => $data['time'],
                'component_technician' => $data['technician'],
            ]
        );

        // ------------------------------------------------------
        // 2️⃣ GET EXISTING CHILD COMPONENTS
        // ------------------------------------------------------
        $existingChildren = DonorJourneyComponentsData::where('component_id', $parentComponent->id)
            ->get()
            ->keyBy('component');

        // ------------------------------------------------------
        // 3️⃣ DETERMINE AUTO BAG TYPE
        // ------------------------------------------------------
        $bagType = match (count($componentTypes)) {
            1 => 'SINGLE_350',
            2 => 'DS_350',
            3 => 'TBS_350',
            4 => 'DS_450',
            5 => 'QBS_350',
            6 => 'QBS_450',
            default => $data['bag_type'],
        };

        $bagTypeValue = $data['bag_type'] ?? $bagType;

        // ------------------------------------------------------
        // 4️⃣ NEW VOLUME FUNCTION
        // ------------------------------------------------------
        $getDefaultVolume = function ($type, $bagTypeValue) use ($componentVolumes) {

            $type = strtoupper(trim($type));

            if (!isset($componentVolumes[$type])) {
                return 0;
            }

            return $componentVolumes[$type][$bagTypeValue] ?? 0;
        };

        // ------------------------------------------------------
        // 5️⃣ BARCODE GENERATION
        // ------------------------------------------------------
        $lastBarcode = DonorJourneyComponentsData::orderBy('id', 'desc')->value('bagbarcode');
        $serial = $lastBarcode ? intval(substr($lastBarcode, -3)) + 1 : 1;
        $serialPadded = substr($donor->unique_number, strrpos($donor->unique_number, '-') + 1);
        $year = date('y');

        // ------------------------------------------------------
        // 6️⃣ LOOP CHILD COMPONENTS
        // ------------------------------------------------------
        $newComponents = [];

        foreach ($componentTypes as $type) {

            $type = trim($type);

            // NEW default volume
            $defaultMbVol = $getDefaultVolume($type, $bagTypeValue);

            $componentCode = strtoupper($type === 'PRBC' ? 'RBC' : substr($type, 0, 3));

            if (preg_match('/Aliqout\s*([A-D])/i', $type, $m)) {
                $componentCode .= '-' . strtoupper($m[1]);
            }
            
                $company= strtolower(str_replace(' ', '', Auth::user()->blood_bank_name));
            
$getBloodBank = User::whereRaw("
        LOWER(REPLACE(blood_bank_name, ' ', '')) = ?
    ", [ strtolower(str_replace(' ', '', $company)) ])
    ->select('donor_id_prefix')
    ->first();

    $prefix_value = $getBloodBank->donor_id_prefix ?? 'PVB';
    
            $bagbarcode = "{$prefix_value}{$year}-{$componentCode}-{$serialPadded}";
            $newComponents[] = $type;

            if (isset($existingChildren[$type])) {

                $existing = $existingChildren[$type];

                $existing->update([
                    'bag_count' => $data['bag_count'],
                    'component_max_process_hrs' => $data['max_process_hrs'],
                    'component_bag_type' => $bagType,
                    'component_machine' => $data['machine'],
                    'mb_vol' => $childMbVols[$existing->id] ?? $defaultMbVol,
                    'available_vol' => $childMbVols[$existing->id] ?? $defaultMbVol,
                    'result' => $childResults[$existing->id] ?? $existing->result,
                    'bagbarcode' => $bagbarcode,
                ]);

            } else {

                DonorJourneyComponentsData::create([
                    'component_id' => $parentComponent->id,
                    'donor_journey_id' => $request->donor_journey_id,
                    'donor_id' => $request->donor_id,
                    'component' => $type,
                    'bag_count' => $data['bag_count'],
                    'component_max_process_hrs' => $data['max_process_hrs'],
                    'component_bag_type' => $bagType,
                    'component_machine' => $data['machine'],
                    'collection_date' => $donor->created_at->toDateString(),
                    'collection_time' => $donor->created_at->toTimeString(),
                    'gender' => $donor->gender,
                    'segment_tube_no' => $donor->segment,
                    'mb_vol' => $defaultMbVol,
                    'available_vol' => $defaultMbVol,
                    'bagbarcode' => $bagbarcode,
                    'result' => 'yes',
                    'component_technician' => $data['technician'],
                ]);
            }
        }

        // ------------------------------------------------------
        // 7️⃣ DELETE REMOVED CHILD COMPONENTS
        // ------------------------------------------------------
        $toDelete = $existingChildren->keys()->diff($newComponents);

        DonorJourneyComponentsData::where('component_id', $parentComponent->id)
            ->whereIn('component', $toDelete)
            ->delete();
    });

    return response()->json([
        'success' => true,
        'message' => 'Component added succesfully!'
    ]);
}


public function updateChildMbVol(Request $request, $company)
{
    // Validate request
    $validated = $request->validate([
        'component_child' => 'required|array',
        'component_child.*' => 'integer',
        'mb_vol' => 'required|array',
        'mb_vol.*' => 'numeric|min:0',
    ]);

    try {
        foreach ($validated['component_child'] as $childId) {
            if (isset($validated['mb_vol'][$childId])) {
                DB::table('donor_journey_components_datas') // <- exact table name
                    ->where('id', $childId)
                    ->update([
                        'mb_vol' => $validated['mb_vol'][$childId],
                        'updated_at' => now()
                    ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'MB Volumes updated successfully!'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error updating MB Volumes: ' . $e->getMessage()
        ], 500);
    }
}




    // =========================
    // End: Componentinitial method
    // =========================


public function ComponentStatus(Request $request)
{
    
    // Validate donor journey IDs
    $validated = $request->validate([
        'donor_journey_ids'   => 'required|array',
        'donor_journey_ids.*' => 'exists:donor_journeys,id',
    ]);

    // Extract PLT & HB from request
    $plt = $request->input('component_processing.plt');
    $hb  = $request->input('component_processing.hb');

    // Convert empty or null to 0
    $plt = ($plt !== null && $plt !== '') ? $plt : 0;
    $hb  = ($hb !== null && $hb !== '') ? $hb : 0;

    $updated = 0;

    foreach ($validated['donor_journey_ids'] as $donorJourneyId) {

        $parentComponent = DonorJourneyComponent::where('donor_journey_id', $donorJourneyId)->first();

        if ($parentComponent) {

            // -----------------------------
            // Update component data
            // -----------------------------
            $parentComponent->update([
                'status'        => 'complete',
              
            ]);

            // -----------------------------
            // Update timestamps in journeys
            // -----------------------------
            DonorJourney::where('id', $donorJourneyId)->update([
                'component_plt' => $plt,
                'component_hb'  => $hb,
                'component_processing_date' => $request->input('component_processing.date') ?: ($request->input('date') ?: now()->toDateString()),
                'component_processing_time' => $request->input('component_processing.time') ?: ($request->input('time') ?: now()->toTimeString()),
            ]);

            $updated++;
        }
    }

    // -----------------------------
    // Return Response
    // -----------------------------
    if ($updated > 0) {
        return response()->json([
            'success' => true,
            'message' => "$updated donor journey(s) updated successfully!"
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'No components found for the provided donor journeys.'
    ], 404);
}




    // =========================
    // End: ComponentStatus method
    // =========================




    
    public function indexView($company)
    {
        return view('testing_serology.index');
    }
    






    /**
     * Fetch donor list data (for datatable or ajax request)
     */
//  public function DonorIndex()
// {
//     $donors = Donor::whereDoesntHave('donorJourneys', function ($query) {
//         $query->whereNotNull('ttd_validation_date')
//               ->whereNotNull('ttd_validation_time');
//     })
//     ->orderBy('id', 'desc')
//     ->get();
    
  

//     return view('testing_serology.donor-journey.index', compact('donors'));
// }
// public function DonorIndex()
// {
//     $user = auth()->user();
//     $isAdmin = strtolower($user->is_admin) === 'admin';
           
//     $company = $isAdmin ? request('company') : strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

//     $donors = Donor::when(!$isAdmin, function ($q) use ($company) {
//             $q->where('blood_bank_name', $company);
//         })
//         ->whereDoesntHave('donorJourneys', function ($query) {
//             $query->whereNotNull('ttd_validation_date')
//                   ->whereNotNull('ttd_validation_time');
//         })
//         ->orderBy('id', 'desc')
//         ->get();

//     return view('testing_serology.donor-journey.index', compact('donors', 'company'));
// }

public function DonorIndex($company)
{
    $user = auth()->user();

    $company  = strtolower(preg_replace('/\s+/', '', request('company')));
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));


    /* =====================================================
     | Permissions (SAME STYLE AS loanDetailsIndex)
     ===================================================== */
    $canViewAll  = PermissionHelper::check('donor_journey_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_journey_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_journey_view_own');
    
      

    /* =====================================================
     | Base Query
     * ✅ FIXED: Remove donors from serology list when their LATEST journey is
     *   fully concluded:
     *   (A) ttd_moved_by is set (stock moved), OR
     *   (B) ttd_validated_by is set (validated as valid OR marked invalid)
     *
     * We use whereDoesntHave scoped to the LATEST journey only, so that
     * repeat donors (who have an old validated journey + a new pending journey)
     * still appear correctly in the list.
     *
     * PREVIOUS BUG: The old complex OR/whereDoesntHave with childComponents
     * failed to remove Reactive→Invalid bags from the list because the OR
     * logic didn't correctly cover all-invalid component cases.
     ===================================================== */
    $donorQuery = Donor::where('step', 'completed')
        ->where('donor_type', '!=', 'IMPORT DATA')
        ->where(function ($query) {
            // 1. Newly registered donors who have not started testing yet (0 journeys)
            $query->whereDoesntHave('donorJourneys')
            // 2. OR donors who have a pending/in-progress journey (not yet validated or stock moved)
            ->orWhereHas('donorJourneys', function ($q) {
                $q->whereNull('ttd_validated_by')
                  ->whereNull('ttd_moved_by');
            });
        });

    /* =====================================================
     | Apply Permission Scope
     ===================================================== */
    if ($canViewAll) {

        // no restriction

    } elseif ($canViewBank) {

        $donorQuery->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        );
        

    } elseif ($canViewOwn) {

        $donorQuery->where('user_id', $user->id);
        

    } else {

        $donorQuery->whereRaw('1 = 0'); // no access
    }

    $donors = $donorQuery
        ->orderBy('id', 'desc')
        ->get();


    return view('testing_serology.donor-journey.index', compact('donors', 'company'));
}

public function CompletedDonorIndex($company)
{
    $user = auth()->user();

    $company  = strtolower(preg_replace('/\s+/', '', request('company') ?? ''));
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    /* =====================================================
     | Permissions
     ===================================================== */
    $canViewAll  = PermissionHelper::check('donor_journey_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_journey_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_journey_view_own');

    /* =====================================================
     | Base Query (ONLY completed + single journey)
     ===================================================== */
    $donorQuery = Donor::where('step', 'completed')
        ->whereHas('donorJourneys', function ($q) {
            $q->whereNotNull('ttd_validated_by');
        })
        ->has('donorJourneys', '>=', 1);

    /* =====================================================
     | Permission Scope
     ===================================================== */
    if ($canViewAll) {
        // no restriction
    } elseif ($canViewBank) {
        $donorQuery->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        );
    } elseif ($canViewOwn) {
        $donorQuery->where('user_id', $user->id);
    } else {
        $donorQuery->whereRaw('1 = 0');
    }

    $donors = $donorQuery
        ->where('donor_type','!=','IMPORT DATA')
        ->with('donorJourneys')
        ->orderBy('id', 'asc')
        ->get();

    return view(
        'report-analytics.completed-journey.donorjourney.index',
        compact('donors', 'company')
    );
}


    /**
     * Show create donor form
     */
//     public function DonorCreate(Request $request, $company, $id)
// {
//     $donorID = $id; // get donor ID from URL
//     $donor = Donor::find($donorID); // fetch donor from DB

//     // Get the first DonorJourney for this donor with null ttd_validation_date & ttd_validation_time
//     $donorJourney = DonorJourney::where('donor_id', $donorID)->with(['components.children','donor','ttdTests'])
//         ->whereNull('ttd_validation_date')
//         ->whereNull('ttd_validation_time')
//         ->first();
        

//         $allValidatedDonorJourney = DonorJourney::whereNotNull('blood_group_validate_date')
//     ->whereNotNull('blood_group_validate_time')
//     ->whereNull('component_processing_date')->with(['components.children','donor'])
//     ->get();
    
//      $allComponentDonorJourney = DonorJourney::whereNotNull('component_processing_date')
//     ->whereNotNull('component_processing_time')
//     ->whereNull('ttd_processing_date')->with(['components.children','donor','ttdTests'])
//     ->get();
    
//     $alltestDonorJourney = DonorJourney::whereNotNull('ttd_processing_date')
//     ->whereNotNull('ttd_processing_time')
//     ->whereNull('ttd_validation_date')->with(['components.children','donor','ttdTests'])
//     ->get();

//   $allDonorJourneys = DonorJourney::with(['components.children.ttdTests'])
//         ->whereNotNull('ttd_processing_date')
//         ->whereNotNull('ttd_processing_time')
//         ->whereNull('ttd_validation_date')
//         ->get();

//     // Flatten all child components (bags)
//     $allBags = $allDonorJourneys->flatMap(function($journey) {
//     return $journey->components->flatMap(function($component) {
//         return $component->children->map(function($child) {
//             $child->ttdTests = $child->ttdTests ?? collect(); // ensure always a collection
//             return $child;
//         });
//     });
// });


//     // Group by method pattern across test types
//     $groupedBags = $allBags->groupBy(function($bag) {
//         $pattern = collect($bag->ttdTests)->mapWithKeys(fn($t) => [$t->test_type => $t->method]);
//         return json_encode($pattern); // all bags with same methods go together
//     });


//     return view(
//         'testing_serology.donor-journey.update-donor-testing',
//         compact('company', 'donor', 'donorID', 'donorJourney','allValidatedDonorJourney','allComponentDonorJourney','allDonorJourneys','groupedBags')
//     );
// }


public function DonorCreate(Request $request, $company, $id)
{
    $user = auth()->user();

    $donorID = $id;
    $donor   = Donor::find($donorID);

    /* =====================================================
     | Permissions (SAME PATTERN AS index)
     ===================================================== */
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    $canViewAll  = PermissionHelper::check('donor_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_view_own');

    /* =====================================================
     | Permission Scope (Reusable)
     ===================================================== */
    $donorPermissionScope = function ($query) use (
        $canViewAll,
        $canViewBank,
        $canViewOwn,
        $user,
        $userBank
    ) {
        if ($canViewAll) {
            return;
        }

        if ($canViewBank) {
            $query->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        } elseif ($canViewOwn) {
            $query->where('user_id', $user->id);
        } else {
            $query->whereRaw('1 = 0');
        }
    };

    /* =====================================================
     | Donor Journey Queries (FUNCTIONALITY UNCHANGED)
     ===================================================== */

    // Current Donor Journey
    $donorJourney = DonorJourney::where('donor_id', $donorID)
        ->whereNull('ttd_moved_by')
        ->whereHas('donor', $donorPermissionScope)
        ->with(['components.children', 'donor', 'ttdTests'])
        ->first();

    if (!$donorJourney) {
        $donorJourney = DonorJourney::where('donor_id', $donorID)
            ->whereHas('donor', $donorPermissionScope)
            ->with(['components.children', 'donor', 'ttdTests'])
            ->latest()
            ->first();
    }

    // Blood Group Validated
    $allValidatedDonorJourney = DonorJourney::whereNotNull('blood_group_validate_date')
        ->whereNotNull('blood_group_validate_time')
        ->whereNull('component_processing_date')
        ->whereHas('donor', $donorPermissionScope)
        ->with(['components.children', 'donor'])
        ->get();

    // Component Processing
    $allComponentDonorJourney = DonorJourney::whereNotNull('component_processing_date')
        ->whereNotNull('component_processing_time')
        ->whereNull('ttd_processing_date')
        ->whereHas('donor', $donorPermissionScope)
        ->with(['components.children', 'donor', 'ttdTests'])
        ->get();

    // TTD Testing
    $alltestDonorJourney = DonorJourney::whereNotNull('ttd_processing_date')
        ->whereNotNull('ttd_processing_time')
        ->whereNull('ttd_validation_date')
        ->whereHas('donor', $donorPermissionScope)
        ->with(['components.children', 'donor', 'ttdTests'])
        ->get();

    // Used for Bags Grouping (Include this donor's journey if TTD processing is done, unvalidated or validated until moved to stock)
    $allDonorJourneys = DonorJourney::with(['components.children.ttdTests', 'components.children.validatedBy'])
        ->where('donor_id', $donorID)
        ->whereNotNull('ttd_processing_date')
        ->whereNotNull('ttd_processing_time')
        ->whereHas('donor', $donorPermissionScope)
        ->get();

    /* =====================================================
     | Bags Grouping Logic (UNCHANGED)
     ===================================================== */
    $allBags = $allDonorJourneys->flatMap(function ($journey) {
        return $journey->components->flatMap(function ($component) {
            return $component->children->map(function ($child) {
                $child->ttdTests = $child->ttdTests ?? collect();
                return $child;
            });
        });
    });

    $groupedBags = $allBags->groupBy(function ($bag) {
        $pattern = collect($bag->ttdTests)
            ->mapWithKeys(fn ($t) => [$t->test_type => $t->method]);

        return json_encode($pattern);
    });

    return view(
        'testing_serology.donor-journey.update-donor-testing',
        compact(
            'company',
            'donor',
            'donorID',
            'donorJourney',
            'allValidatedDonorJourney',
            'allComponentDonorJourney',
            'allDonorJourneys',
            'groupedBags'
        )
    );
}

public function CompletedDonorView(Request $request, $company, $id)
{
    $user = auth()->user();

    /* ===============================
     | Normalize Company / Bank
     =============================== */
    $company  = strtolower(preg_replace('/\s+/', '', $company));
    $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

    /* ===============================
     | Permissions
     =============================== */
    $canViewAll  = PermissionHelper::check('donor_view_all')
                    || strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('donor_view_bank')
                    || strtolower($user->role_id) === 'admin';

    $canViewOwn  = PermissionHelper::check('donor_view_own');

    /* ===============================
     | Permission Scope
     =============================== */
    $donorPermissionScope = function ($query) use (
        $canViewAll, $canViewBank, $canViewOwn, $user, $userBank
    ) {
        if ($canViewAll) return;

        if ($canViewBank) {
            $query->whereRaw(
                "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
                [$userBank]
            );
        } elseif ($canViewOwn) {
            $query->where('user_id', $user->id);
        } else {
            $query->whereRaw('1 = 0');
        }
    };

    /* ===============================
     | DONOR + ALL JOURNEYS DATA
     =============================== */
    $donor = Donor::where('id', $id)
        ->tap($donorPermissionScope)
        ->with([
            'donorJourneys' => function ($q) {
                $q->orderBy('id', 'asc')
                  ->with([
                      // Core relations
                      'components.children.ttdTests',
                      'componentsData.donor',
                      'ttdTests',

                      // User relations
                      'bloodGroupTestedBy',
                      'bloodGroupValidatedBy',
                      'ttdTestedBy',
                      'ttdValidatedBy',
                      'ttdMovedBy',
                  ]);
            },
            'user'
        ])
        ->firstOrFail();

    return view(
        'report-analytics.completed-journey.donorjourney.view',
        compact('company', 'donor')
    );
}



    /**
     * Store new donor record
     */
    public function storeDonorJourney(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'blood_group' => 'required|string|max:5',
            'mobile' => 'required|string|max:15',
            // add other fields as per your donor table
        ]);

        $donor = Donor::create([
            'name' => $request->name,
            'age' => $request->age,
            'blood_group' => $request->blood_group,
            'mobile' => $request->mobile,
            // map other fields
        ]);

        return redirect()->route('donorSerology.indexDonorView')
                         ->with('success', 'Donor added successfully.');
    }



    
}
