<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetBuyer;

class AssetBuyerController extends Controller
{
    public function index()
    {
        $assetBuyers = AssetBuyer::with('user')
            ->latest()
            ->get();

        return view('admin.hotel-assets.asset-buyers.index', compact('assetBuyers'));
    }
}