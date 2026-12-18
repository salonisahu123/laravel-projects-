<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyTheme;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PropertyThemeController extends Controller
{
    /**
     * Only Super Admin can manage property themes.
     */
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
            'You are not authorized to manage property themes.'
        );
    }

    /**
     * Show theme list and add/edit form.
     */
    public function index(Request $request)
    {
        $this->checkSuperAdmin();

        $propertyThemes = PropertyTheme::orderByDesc('id')->get();

        $editPropertyTheme = null;

        if ($request->filled('edit')) {
            $editPropertyTheme = PropertyTheme::findOrFail(
                $request->integer('edit')
            );
        }

        return view(
            'admin.property-themes.index',
            compact(
                'propertyThemes',
                'editPropertyTheme'
            )
        );
    }

    /**
     * Save new property theme.
     */
    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:property_themes,name',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        PropertyTheme::create([
            'name' => trim($validated['name']),
            'slug' => $this->makeUniqueSlug(
                $validated['name']
            ),
            'status' => (bool) $validated['status'],
        ]);

        return redirect()
            ->route('property-themes.index')
            ->with(
                'success',
                'Property theme added successfully.'
            );
    }

    /**
     * Update property theme.
     */
    public function update(
        Request $request,
        PropertyTheme $propertyTheme
    ) {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('property_themes', 'name')
                    ->ignore($propertyTheme->id),
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        $propertyTheme->update([
            'name' => trim($validated['name']),
            'slug' => $this->makeUniqueSlug(
                $validated['name'],
                $propertyTheme->id
            ),
            'status' => (bool) $validated['status'],
        ]);

        return redirect()
            ->route('property-themes.index')
            ->with(
                'success',
                'Property theme updated successfully.'
            );
    }

    /**
     * Active/inactive property theme.
     */
    public function toggleStatus(PropertyTheme $propertyTheme)
    {
        $this->checkSuperAdmin();

        $propertyTheme->update([
            'status' => !$propertyTheme->status,
        ]);

        return back()->with(
            'success',
            'Property theme status updated successfully.'
        );
    }

    /**
     * Delete property theme.
     */
    public function destroy(PropertyTheme $propertyTheme)
    {
        $this->checkSuperAdmin();

        if ($propertyTheme->propertyListings()->exists()) {
            return back()->with(
                'error',
                'This property theme cannot be deleted because properties are assigned to it.'
            );
        }

        $propertyTheme->delete();

        return back()->with(
            'success',
            'Property theme deleted successfully.'
        );
    }

    /**
     * Generate a unique slug.
     */
    private function makeUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name) ?: 'property-theme';
        $slug = $baseSlug;
        $counter = 1;

        while (
            PropertyTheme::where('slug', $slug)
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