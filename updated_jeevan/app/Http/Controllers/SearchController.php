<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonorJourney;
use App\Models\DonorJourneyComponentsData;

class SearchController extends Controller
{
    public function searchUnit(Request $request, $company)
    {
        $query = $request->input('q');
        
        if (!$query) {
            return redirect()->back()->with('error', 'Please enter a Unit ID or Barcode to search.');
        }

        $user = auth()->user();
        $isSuperAdmin = $user && strtolower($user->is_admin) === 'admin';
        $userBloodBank = $user ? $user->blood_bank_name : null;

        // Try searching by unique_number in Donor
        $donorQuery = \App\Models\Donor::where('unique_number', $query);
        
        if (!$isSuperAdmin && $userBloodBank) {
            $donorQuery->where('blood_bank_name', $userBloodBank);
        }
        
        $donor = $donorQuery->first();
        
        if ($donor) {
            $donorJourney = DonorJourney::with([
                'donor',
                'ttdTests',
                'componentsData' => function($q) {
                    $q->with(['patientAllocations.patient', 'parentComponent', 'discardRegister', 'ttdTests']);
                }
            ])->where('donor_id', $donor->id)->latest('id')->first();
            
            // If the donor is in progress and has no journey yet, create a dummy one
            if (!$donorJourney) {
                $donorJourney = new DonorJourney();
                $donorJourney->setRelation('donor', $donor);
                $donorJourney->setRelation('componentsData', collect([]));
                $donorJourney->setRelation('ttdTests', collect([]));
                $donorJourney->blood_group = $donor->blood_group;
            }
        } else {
            $donorJourney = null;
        }

        // If not found by unique_number, try searching by bagbarcode in DonorJourneyComponentsData
        if (!$donorJourney) {
            $componentDataQuery = DonorJourneyComponentsData::where('bagbarcode', $query);
            
            if (!$isSuperAdmin && $userBloodBank) {
                $componentDataQuery->whereHas('donor', function($q) use ($userBloodBank) {
                    $q->where('blood_bank_name', $userBloodBank);
                });
            }
            
            $componentData = $componentDataQuery->first();
            if ($componentData) {
                $donorJourney = DonorJourney::with([
                    'donor',
                    'ttdTests',
                    'componentsData' => function($q) {
                        $q->with(['patientAllocations.patient', 'parentComponent', 'discardRegister', 'ttdTests']);
                    }
                ])->where('id', $componentData->donor_journey_id)->first();
            }
        }

        if (!$donorJourney) {
            return redirect()->back()->with('error', 'No unit found with the given Unit ID or Barcode.');
        }

        return view('search.unit-details', compact('donorJourney', 'query', 'company'));
    }
}
