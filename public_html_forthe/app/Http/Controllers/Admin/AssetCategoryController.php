<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AssetCategoryController extends Controller
{
    private function checkAssetAccess(): void
    {
        $user = auth()->user();

        $hasAccess = $user->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where(function ($query) {
                $query->where('roles.slug', 'super-admin')
                    ->orWhereHas('roleCategory', function ($categoryQuery) {
                        $categoryQuery->where('slug', 'hotel-assets')
                            ->where('status', true);
                    });
            })
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'You are not authorized to manage asset categories.'
        );
    }

    public function index(Request $request)
    {
        $this->checkAssetAccess();

        $assetCategories = AssetCategory::orderBy('id', 'desc')->get();

        $editAssetCategory = null;

        if ($request->filled('edit')) {
            $editAssetCategory = AssetCategory::where('id', $request->edit)->first();

            if (!$editAssetCategory) {
                return redirect()
                    ->route('asset-categories.index')
                    ->with('error', 'Asset category not found.');
            }
        }

        return view('admin.asset-categories.index', compact(
            'assetCategories',
            'editAssetCategory'
        ));
    }
    public function create()
    {
        return redirect()->route('asset-categories.index');
    }

    public function store(Request $request)
    {
        $this->checkAssetAccess();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:asset_categories,name',
            ],
            'status' => ['required', 'boolean'],
        ]);

        AssetCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('asset-categories.index')
            ->with('success', 'Asset category added successfully.');
    }

    public function edit(AssetCategory $assetCategory)
    {
        return redirect()->route('asset-categories.index', [
            'edit' => $assetCategory->id,
        ]);
    }

    public function update(Request $request, AssetCategory $assetCategory)
    {
        $this->checkAssetAccess();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:asset_categories,name,' . $assetCategory->id,
            ],
            'status' => ['required', 'boolean'],
        ]);

        $assetCategory->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('asset-categories.index')
            ->with('success', 'Asset category updated successfully.');
    }

    public function destroy(AssetCategory $assetCategory)
    {
        $this->checkAssetAccess();

        $assetCategory->delete();

        return back()->with('success', 'Asset category deleted successfully.');
    }
}