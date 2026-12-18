<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetCategory;
use App\Models\AssetSubcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AssetSubcategoryController extends Controller
{
    private function checkSuperAdmin(): void
    {
        $user = auth()->user();

        abort_unless($user, 401, 'Unauthenticated.');

        $isSuperAdmin = $user->roles()
            ->where('roles.slug', 'super-admin')
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->exists();

        abort_unless(
            $isSuperAdmin,
            403,
            'You are not authorized to manage asset subcategories.'
        );
    }

    public function index(Request $request)
    {
        $this->checkSuperAdmin();

        $assetCategories = AssetCategory::where('status', true)
            ->orderBy('name')
            ->get();

        $assetSubcategories = AssetSubcategory::with('category')
            ->orderByDesc('id')
            ->get();

        $editAssetSubcategory = null;

        if ($request->filled('edit')) {
            $editAssetSubcategory = AssetSubcategory::findOrFail(
                $request->integer('edit')
            );
        }

        return view(
            'admin.asset-subcategories.index',
            compact(
                'assetCategories',
                'assetSubcategories',
                'editAssetSubcategory'
            )
        );
    }

    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'asset_category_id' => [
                'required',
                'integer',
                'exists:asset_categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('asset_subcategories', 'name')
                    ->where(
                        fn ($query) => $query->where(
                            'asset_category_id',
                            $request->asset_category_id
                        )
                    ),
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        AssetSubcategory::create([
            'asset_category_id' => $validated['asset_category_id'],

            'name' => trim($validated['name']),

            'slug' => $this->makeUniqueSlug(
                $validated['name'],
                $validated['asset_category_id']
            ),

            'status' => (bool) $validated['status'],
        ]);

        return redirect()
            ->route('asset-subcategories.index')
            ->with(
                'success',
                'Asset subcategory added successfully.'
            );
    }

    public function update(
        Request $request,
        AssetSubcategory $assetSubcategory
    ) {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'asset_category_id' => [
                'required',
                'integer',
                'exists:asset_categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('asset_subcategories', 'name')
                    ->where(
                        fn ($query) => $query->where(
                            'asset_category_id',
                            $request->asset_category_id
                        )
                    )
                    ->ignore($assetSubcategory->id),
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        $assetSubcategory->update([
            'asset_category_id' => $validated['asset_category_id'],

            'name' => trim($validated['name']),

            'slug' => $this->makeUniqueSlug(
                $validated['name'],
                $validated['asset_category_id'],
                $assetSubcategory->id
            ),

            'status' => (bool) $validated['status'],
        ]);

        return redirect()
            ->route('asset-subcategories.index')
            ->with(
                'success',
                'Asset subcategory updated successfully.'
            );
    }

    public function toggleStatus(
        AssetSubcategory $assetSubcategory
    ) {
        $this->checkSuperAdmin();

        $assetSubcategory->update([
            'status' => !$assetSubcategory->status,
        ]);

        return back()->with(
            'success',
            'Asset subcategory status updated successfully.'
        );
    }

    public function destroy(
        AssetSubcategory $assetSubcategory
    ) {
        $this->checkSuperAdmin();

        if ($assetSubcategory->assetListings()->exists()) {
            return back()->with(
                'error',
                'This asset subcategory cannot be deleted because asset listings are assigned to it.'
            );
        }

        $assetSubcategory->delete();

        return back()->with(
            'success',
            'Asset subcategory deleted successfully.'
        );
    }

    private function makeUniqueSlug(
        string $name,
        int $assetCategoryId,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name) ?: 'asset-subcategory';
        $slug = $baseSlug;
        $counter = 1;

        while (
            AssetSubcategory::where(
                'asset_category_id',
                $assetCategoryId
            )
                ->where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where(
                        'id',
                        '!=',
                        $ignoreId
                    )
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}