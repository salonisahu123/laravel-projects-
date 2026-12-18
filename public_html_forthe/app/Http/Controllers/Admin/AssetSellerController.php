<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetSeller;

class AssetSellerController extends Controller
{
    public function index()
    {
        $assetSellers = AssetSeller::with('user')
            ->withCount('assetListings')
            ->latest()
            ->get();

        return view('admin.hotel-assets.asset-sellers.index', compact('assetSellers'));
    }
}