<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonorJourneyComponentsData;
use App\Models\DonorBloodStock;
use App\Models\DonorJourney;
use Illuminate\Support\Facades\Auth;
use App\Models\DonorBloodGroupStockDetail;

class DonorBloodStockController extends Controller
{
// public function moveToStock(Request $request)
// {
//     $bagId = $request->input('bag_id');
//     if (!$bagId) {
//         return response()->json(['success' => false, 'message' => 'Bag ID is required.'], 422);
//     }

//     $bag = DonorJourneyComponentsData::with('donorJourney')->find($bagId);
//     if (!$bag) {
//         return response()->json(['success' => false, 'message' => 'Bag not found.'], 404);
//     }

//     $bloodGroup = $bag->donorJourney->blood_group ?? null;
//     if (!$bloodGroup) {
//         return response()->json(['success' => false, 'message' => 'Blood group not defined for this bag.'], 422);
//     }

//     // Update or create stock
//     $stock = DonorBloodStock::firstOrCreate(
//         ['blood_group_name' => $bloodGroup],
//         ['stock_count' => 0, 'stock_bagbarcode' => []]
//     );

//     $stockBagbarcodes = $stock->stock_bagbarcode ?? [];
//     if (!in_array($bag->bagbarcode, $stockBagbarcodes)) {
//         $stockBagbarcodes[] = $bag->bagbarcode;
//     }
//     $stock->stock_bagbarcode = $stockBagbarcodes;
//     $stock->stock_count = count($stockBagbarcodes);
//     $stock->save();

//     // Create stock detail entry
//     DonorBloodGroupStockDetail::create([
//         'blood_stock_id'    => $stock->id,
//         'donor_id'          => $bag->donor_id,
//         'donor_journey_id'  => $bag->donor_journey_id,
//         'bagbarcode'        => $bag->bagbarcode,
//         'component_id'      => $bag->component_id,
//         'component_data_id' => $bag->id,
//         'status'            => 'available',
//     ]);

//     // Update bag as moved
//     $bag->valid_or_invalid = 'moved';
//     $bag->stock_wait = 'moved';
//     $bag->save();

//     // ✅ Update DonorJourney TTD validation if all components are moved or invalid
//     $components = DonorJourneyComponentsData::where('donor_journey_id', $bag->donor_journey_id)->get();
//     $allDone = $components->every(fn($c) => $c->stock_wait === 'moved' || $c->valid_or_invalid === 'invalid');

//     if ($allDone) {
//         $donorJourney = $bag->donorJourney;
//         if ($donorJourney) {
//             $donorJourney->ttd_validation_date = now()->format('Y-m-d');
//             $donorJourney->ttd_validation_time = now()->format('H:i:s');
//             $donorJourney->save();
//         }
//     }

//     return response()->json([
//         'success' => true,
//         'message' => "Bag {$bag->bagbarcode} moved to stock successfully.",
//         'stock_count' => $stock->stock_count
//     ]);
// }

// public function moveToStock(Request $request)
// {
    
//     $bagIds = $request->input('bag_ids'); // Expecting array of IDs

//     if (!is_array($bagIds) || count($bagIds) === 0) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Bag IDs are required.'
//         ], 422);
//     }

//     $movedBags = [];

//     foreach ($bagIds as $bagId) {
//         $bag = DonorJourneyComponentsData::with('donorJourney')->find($bagId);
//         if (!$bag) {
//             continue; // Skip missing bags
//         }

//         // Skip if bag is invalid
//         if ($bag->valid_or_invalid === 'invalid') {
//             continue;
//         }

//         $bloodGroup = $bag->donorJourney->blood_group ?? null;
//         if (!$bloodGroup) {
//             continue; // Skip if blood group missing
//         }

//         // Update or create stock
//         $stock = DonorBloodStock::firstOrCreate(
//             ['blood_group_name' => $bloodGroup],
//             ['stock_count' => 0, 'stock_bagbarcode' => []]
//         );

//         $stockBagbarcodes = $stock->stock_bagbarcode ?? [];
//         if (!in_array($bag->bagbarcode, $stockBagbarcodes)) {
//             $stockBagbarcodes[] = $bag->bagbarcode;
//         }

//         $stock->stock_bagbarcode = $stockBagbarcodes;
//         $stock->stock_count = count($stockBagbarcodes);
//         $stock->save();

//         // Create stock detail entry
//         DonorBloodGroupStockDetail::create([
//             'blood_stock_id'    => $stock->id,
//             'donor_id'          => $bag->donor_id,
//             'donor_journey_id'  => $bag->donor_journey_id,
//             'bagbarcode'        => $bag->bagbarcode,
//             'component_id'      => $bag->component_id,
//             'component_data_id' => $bag->id,
//             'status'            => 'available',
//         ]);

//         // Update bag as moved
//         $bag->valid_or_invalid = 'moved';
//         $bag->stock_wait = 'moved';
//           $bag->available_vol = $bag->mb_vol;
//         $bag->save();

//         $movedBags[] = $bag->bagbarcode;

//         // Update DonorJourney TTD validation if all components are done
//         $components = DonorJourneyComponentsData::where('donor_journey_id', $bag->donor_journey_id)->get();
//         $allDone = $components->every(fn($c) => $c->stock_wait === 'moved' || $c->valid_or_invalid === 'invalid');

//         if ($allDone) {
//             $donorJourney = $bag->donorJourney;
//             if ($donorJourney) {
//                 $now = now();
//                 $donorJourney->ttd_validation_date = $now->format('Y-m-d');
//                 $donorJourney->ttd_validation_time = $now->format('H:i:s');
//                 $donorJourney->save();
//             }
//         }
//     }

//     if (empty($movedBags)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'No valid bags were moved to stock.'
//         ], 422);
//     }

//     return response()->json([
//         'success' => true,
//         'message' => "Bags moved to stock successfully: " . implode(', ', $movedBags),
//         'moved_bags' => $movedBags
//     ]);
// }

public function moveToStock(Request $request)
{
    $bagIds = $request->input('bag_ids'); // Expecting array of component IDs

    if (!is_array($bagIds) || count($bagIds) === 0) {
        return response()->json([
            'success' => false,
            'message' => 'Bag IDs are required.'
        ], 422);
    }

    $userId = Auth::id();
    $now = now();
    $date = $now->format('Y-m-d');
    $time = $now->format('H:i:s');

    $movedBags = [];
    $processedJourneyIds = [];

    // Fetch all component records for provided IDs
    $components = DonorJourneyComponentsData::with('donorJourney')
        ->whereIn('id', $bagIds)
        ->get();

    if ($components->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No components found for provided bag IDs.'
        ], 404);
    }

    foreach ($components as $component) {
        $donorJourneyId = $component->donor_journey_id;

        // Skip if already processed this donor journey
        if (in_array($donorJourneyId, $processedJourneyIds)) {
            continue;
        }

        // ✅ Fetch all sibling components under the same donor journey
        $siblings = DonorJourneyComponentsData::with('donorJourney')
            ->where('donor_journey_id', $donorJourneyId)
            ->get();

        foreach ($siblings as $bag) {
            // Strictly ONLY move bags that have been explicitly validated as 'valid'
            if ($bag->valid_or_invalid !== 'valid') {
                continue;
            }

            // Safety check: ensure no reactive/positive TTD tests exist for this component or journey
            $hasReactive = \App\Models\DonorJourneyTtdTest::where(function($q) use ($bag, $donorJourneyId) {
                $q->where('donor_journey_data_id', $bag->id)
                  ->orWhere('donor_journey_id', $donorJourneyId);
            })->where(function($q) {
                $q->whereRaw("LOWER(TRIM(test_result)) IN ('reactive', 'positive')");
            })->exists();

            if ($hasReactive) {
                continue;
            }

            $bloodGroup = $bag->donorJourney->blood_group ?? null;
            if (!$bloodGroup) {
                continue;
            }

            // ✅ Create or update stock record
            $stock = DonorBloodStock::firstOrCreate(
                ['blood_group_name' => $bloodGroup],
                ['stock_count' => 0, 'stock_bagbarcode' => []]
            );

            $stockBagbarcodes = $stock->stock_bagbarcode ?? [];
            if (!in_array($bag->bagbarcode, $stockBagbarcodes)) {
                $stockBagbarcodes[] = $bag->bagbarcode;
            }

            $stock->stock_bagbarcode = $stockBagbarcodes;
            $stock->stock_count = count($stockBagbarcodes);
            $stock->save();

            // ✅ Create stock detail record
            DonorBloodGroupStockDetail::updateOrCreate(
                [
                    'bagbarcode' => $bag->bagbarcode,
                    'donor_journey_id' => $donorJourneyId,
                ],
                [
                    'blood_stock_id'    => $stock->id,
                    'donor_id'          => $bag->donor_id,
                    'component_id'      => $bag->component_id,
                    'component_data_id' => $bag->id,
                    'status'            => 'available',
                ]
            );

            // ✅ Update component status
            $bag->valid_or_invalid = 'moved';
            $bag->stock_wait = 'moved';
            $bag->available_vol = $bag->mb_vol;
            $bag->save();

            $movedBags[] = $bag->bagbarcode;
        }

        // ✅ Update donor journey record when all components moved
        $donorJourney = DonorJourney::find($donorJourneyId);
        if ($donorJourney) {
            $donorJourney->ttd_moved_by = $userId;
            $donorJourney->ttd_validation_date = $date;
            $donorJourney->ttd_validation_time = $time;
            $donorJourney->save();
        }

        $processedJourneyIds[] = $donorJourneyId;
    }

    if (empty($movedBags)) {
        return response()->json([
            'success' => false,
            'message' => 'No valid components were moved to stock.'
        ], 422);
    }

    return response()->json([
        'success' => true,
        'message' => "Bags moved to stock successfully: " . implode(', ', $movedBags),
        'moved_bags' => $movedBags
    ]);
}


}
