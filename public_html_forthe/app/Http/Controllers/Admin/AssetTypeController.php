<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AssetTypeController extends Controller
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
            'You are not authorized to manage asset types.'
        );
    }

    public function index(Request $request)
    {
        $this->checkSuperAdmin();

        $assetTypes = AssetType::orderByDesc('id')->get();

        $editAssetType = null;

        if ($request->filled('edit')) {
            $editAssetType = AssetType::findOrFail(
                $request->integer('edit')
            );
        }

        return view(
            'admin.asset-types.index',
            compact(
                'assetTypes',
                'editAssetType'
            )
        );
    }

    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:asset_types,name',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        AssetType::create([
            'name' => trim($validated['name']),

            'slug' => $this->makeUniqueSlug(
                $validated['name']
            ),

            'status' => (bool) $validated['status'],
        ]);

        return redirect()
            ->route('asset-types.index')
            ->with(
                'success',
                'Asset type added successfully.'
            );
    }

    public function update(
        Request $request,
        AssetType $assetType
    ) {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('asset_types', 'name')
                    ->ignore($assetType->id),
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        $assetType->update([
            'name' => trim($validated['name']),

            'slug' => $this->makeUniqueSlug(
                $validated['name'],
                $assetType->id
            ),

            'status' => (bool) $validated['status'],
        ]);

        return redirect()
            ->route('asset-types.index')
            ->with(
                'success',
                'Asset type updated successfully.'
            );
    }

    public function toggleStatus(AssetType $assetType)
    {
        $this->checkSuperAdmin();

        $assetType->update([
            'status' => !$assetType->status,
        ]);

        return back()->with(
            'success',
            'Asset type status updated successfully.'
        );
    }

    public function destroy(AssetType $assetType)
    {
        $this->checkSuperAdmin();

        if ($assetType->assetListings()->exists()) {
            return back()->with(
                'error',
                'This asset type cannot be deleted because asset listings are assigned to it.'
            );
        }

        $assetType->delete();

        return back()->with(
            'success',
            'Asset type deleted successfully.'
        );
    }

    private function makeUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name) ?: 'asset-type';
        $slug = $baseSlug;
        $counter = 1;

        while (
            AssetType::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) =>
                        $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}