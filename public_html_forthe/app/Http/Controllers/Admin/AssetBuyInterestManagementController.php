<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetBuyInterest;
use App\Models\LtbCategoryFamily;
use App\Models\LtbCondition;
use App\Models\LtbProjectType;
use App\Models\LtbKeysRange;
use App\Models\LtbBudgetRange;
use App\Models\LtbTimeline;
use Illuminate\Http\Request;

class AssetBuyInterestManagementController extends Controller
{
    /**
     * Display a listing of Looking To Buy requests.
     */
    public function index(Request $request)
    {
        $query = AssetBuyInterest::with(['state', 'district']);

        if ($request->filled('review_status')) {
            $query->where('review_status', $request->review_status);
        }

        $interests = $query->latest()->get();

        // Helper maps for display
        $categoryFamiliesMap = LtbCategoryFamily::pluck('name', 'id')->toArray();
        $conditionsMap = LtbCondition::pluck('name', 'id')->toArray();
        $projectTypesMap = LtbProjectType::pluck('name', 'id')->toArray();

        return view(
            'admin.asset-buy-interests.index',
            compact('interests', 'categoryFamiliesMap', 'conditionsMap', 'projectTypesMap')
        );
    }

    /**
     * Display the specified Looking To Buy request.
     */
    public function show(AssetBuyInterest $assetBuyInterest)
    {
        $assetBuyInterest->load(['state', 'district']);

        // Resolve Category Families
        $catIds = array_filter(array_map('trim', explode(',', $assetBuyInterest->category_family ?? '')));
        $categoryFamilyNames = LtbCategoryFamily::whereIn('id', $catIds)->pluck('name')->toArray();

        // Resolve Conditions
        $condIds = array_filter(array_map('trim', explode(',', $assetBuyInterest->condition ?? '')));
        $conditionNames = LtbCondition::whereIn('id', $condIds)->pluck('name')->toArray();

        // Resolve Project Type
        $projectType = LtbProjectType::find($assetBuyInterest->project_type)?->name ?? $assetBuyInterest->project_type;

        // Resolve Keys Range
        $keysRange = LtbKeysRange::find($assetBuyInterest->keys)?->name ?? $assetBuyInterest->keys;

        // Resolve Budget Range
        $budgetRange = LtbBudgetRange::find($assetBuyInterest->budget)?->name ?? $assetBuyInterest->budget;

        // Resolve Timeline
        $timeline = LtbTimeline::find($assetBuyInterest->timeline)?->name ?? $assetBuyInterest->timeline;

        return view(
            'admin.asset-buy-interests.show',
            compact(
                'assetBuyInterest',
                'categoryFamilyNames',
                'conditionNames',
                'projectType',
                'keysRange',
                'budgetRange',
                'timeline'
            )
        );
    }

    /**
     * Remove the specified Looking To Buy request from storage.
     */
    public function destroy(AssetBuyInterest $assetBuyInterest)
    {
        $assetBuyInterest->delete();

        return redirect()
            ->route('asset-buy-interests.index')
            ->with('success', 'Looking to Buy interest deleted successfully.');
    }
}
