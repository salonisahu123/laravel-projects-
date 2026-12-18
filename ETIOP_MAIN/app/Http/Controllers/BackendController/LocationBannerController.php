<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LocationBanner;
use App\Models\Shop;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LocationBannerController extends Controller
{
    
   public function apiIndex(Request $request)
{
    // Get optional location filter from query parameter
    $location = strtolower($request->query('location')); // Convert to lowercase to match DB

    // Query banners, optionally filter by location
    $banners = LocationBanner::when($location, function ($query, $location) {
        return $query->where('location', $location);
    })->orderBy('id', 'desc')->get();

    // Map the banners to include full asset URL
    $data = $banners->map(function ($banner) {
        return [
            'id' => $banner->id,
            'banner_name' => $banner->banner_name,
            'location' => ucfirst($banner->location),
            'banner_url' => $banner->banner_doc ? asset($banner->banner_doc) : null,
            'created_at' => $banner->created_at->toDateTimeString(),
        ];
    });

    return response()->json([
        'status' => 'success',
        'data' => $data
    ]);
}

    public function index()
    {
        $banners = LocationBanner::orderBy('id', 'desc')->get();
        return view('backend.location_banner.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'banner_name' => 'required|string|max:255',
            'banner_doc' => 'required|file|image',
            'location' => 'required|string',
        ]);

        $file = $request->file('banner_doc');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $filename);

        LocationBanner::create([
            'banner_name' => $request->banner_name,
            'banner_doc' => 'images/' . $filename,
            'location' => strtolower($request->location),
            'owner_id' => Auth::id(),
        ]);

        return redirect()->route('location-banner.index')->with('success', 'Location Banner created successfully!');
    }

    public function edit($id)
    {
        $banner = LocationBanner::findOrFail($id);
        $locations = Shop::select('city')->distinct()->get()->pluck('city')->map(fn($c) => strtolower($c));
        return view('backend.location_banner.edit', compact('banner', 'locations'));
    }

    public function update(Request $request, $id)
    {
    
        $banner = LocationBanner::findOrFail($id);

        $request->validate([
            'banner_name' => 'required|string|max:255',
            'banner_doc' => 'nullable',
            'location' => 'required',
        ]);

        if ($request->hasFile('banner_doc')) {
            if (Storage::exists($banner->banner_doc)) {
                Storage::delete($banner->banner_doc);
            }
            $file = $request->file('banner_doc');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $banner->banner_doc = 'images/' . $filename;
        }

        $banner->banner_name = $request->banner_name;
        $banner->location = strtolower($request->location);
        $banner->save();

        return redirect()->route('location-banner.index')->with('success', 'Location Banner updated successfully!');
    }

    public function destroy($id)
    {
        $banner = LocationBanner::findOrFail($id);

        if (Storage::exists($banner->banner_doc)) {
            Storage::delete($banner->banner_doc);
        }

        $banner->delete();

        return redirect()->route('location-banner.index')->with('success', 'Location Banner deleted successfully!');
    }
}
