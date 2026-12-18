<?php

namespace App\Http\Controllers\Setup\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Location;

class LocationController extends Controller
{
    /**
     * Listing
     */
    public function index()
    {
        $locations = Location::withCount('workProfiles')
            ->where('business_id', Auth::user()->active_business_id)
            ->latest()
            ->get();

        return view(
            'admin.setup.locations.index',
            compact('locations')
        );
    }

    /**
     * Create
     */
    public function create()
    {
        return view(
            'admin.setup.locations.create'
        );
    }

    /**
     * Store
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|max:255',
            'state' => 'required|max:255',
        ]);

        Location::create([

            'user_id' =>
                Auth::id(),

            'business_id' =>
                Auth::user()->active_business_id,

            'name' =>
                $request->name,

            'state' =>
                $request->state,

            'site_head' =>
                $request->site_head,

            'deputy_head' =>
                $request->deputy_head,

            'is_default' =>
                $request->has('is_default') ? 1 : 0,
        ]);

        return redirect()
            ->route('locations.index')
            ->with(
                'success',
                'Location Created Successfully.'
            );
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $location = Location::where(
            'business_id',
            Auth::user()->active_business_id
        )->findOrFail($id);

        return view(
            'admin.setup.locations.edit',
            compact('location')
        );
    }

    /**
     * Update
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|max:255',
            'state' => 'required|max:255',
        ]);

        $location = Location::where(
            'business_id',
            Auth::user()->active_business_id
        )->findOrFail($id);

        $location->update([

            'name' =>
                $request->name,

            'state' =>
                $request->state,

            'site_head' =>
                $request->site_head,

            'deputy_head' =>
                $request->deputy_head,

            'is_default' =>
                $request->has('is_default') ? 1 : 0,
        ]);

        return redirect()
            ->route('locations.index')
            ->with(
                'success',
                'Location Updated Successfully.'
            );
    }

    /**
     * Delete
     */
    public function destroy($id)
    {
        $businessId = session('business_id') ?: (Auth::user()?->active_business_id ?: session('active_business_id'));

        $query = Location::where('id', $id);
        if ($businessId) {
            $query->where('business_id', $businessId);
        }
        $location = $query->firstOrFail();

        if ($location->is_default) {
            return redirect()->route('locations.index')->with('error', 'Cannot delete the default location.');
        }

        // Reassign or detach work profiles safely
        try {
            $defaultLoc = Location::where('business_id', $businessId)->where('is_default', 1)->where('id', '!=', $id)->first();
            if ($defaultLoc) {
                \App\Models\EmployeeWorkProfile::where('location_id', $location->id)->update(['location_id' => $defaultLoc->id]);
            } else {
                \App\Models\EmployeeWorkProfile::where('location_id', $location->id)->update(['location_id' => null]);
            }
        } catch (\Exception $e) {}

        try {
            $location->delete();

            return redirect()
                ->route('locations.index')
                ->with(
                    'success',
                    'Location Deleted Successfully.'
                );
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('locations.index')
                ->with('error', 'Cannot delete this Location because employees, biometric devices, or policies are linked to it.');
        } catch (\Exception $e) {
            return redirect()
                ->route('locations.index')
                ->with('error', 'Failed to delete Location: ' . $e->getMessage());
        }
    }

    /**
     * Update Map Location via AJAX
     */
    public function updateMapLocation(Request $request, $id)
    {
        $request->validate([
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'name' => 'nullable|string',
        ]);

        $location = Location::where('business_id', Auth::user()->active_business_id)->findOrFail($id);

        $updateData = [
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ];

        if ($request->filled('name')) {
            $updateData['name'] = $request->name;
        }

        $location->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Map location updated successfully.',
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'name' => $location->name
        ]);
    }
}