<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Label;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LabelController extends Controller
{
    /**
     * Only Super Admin can manage labels.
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
            'You are not authorized to manage labels.'
        );
    }

    /**
     * Show label list and add/edit form.
     */
    public function index(Request $request)
    {
        $this->checkSuperAdmin();

        $labels = Label::orderByDesc('id')->get();

        $editLabel = null;

        if ($request->filled('edit')) {
            $editLabel = Label::findOrFail(
                $request->integer('edit')
            );
        }

        return view(
            'admin.labels.index',
            compact(
                'labels',
                'editLabel'
            )
        );
    }

    /**
     * Save new label.
     */
    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:labels,name',
            ],

            'applies_to' => [
                'required',
                Rule::in([
                    'property',
                    'asset',
                    'both',
                ]),
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        Label::create([
            'name' => trim($validated['name']),

            'slug' => $this->makeUniqueSlug(
                $validated['name']
            ),

            'applies_to' => $validated['applies_to'],

            'status' => (bool) $validated['status'],
        ]);

        return redirect()
            ->route('labels.index')
            ->with(
                'success',
                'Label added successfully.'
            );
    }

    /**
     * Update label.
     */
    public function update(
        Request $request,
        Label $label
    ) {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('labels', 'name')
                    ->ignore($label->id),
            ],

            'applies_to' => [
                'required',
                Rule::in([
                    'property',
                    'asset',
                    'both',
                ]),
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        $label->update([
            'name' => trim($validated['name']),

            'slug' => $this->makeUniqueSlug(
                $validated['name'],
                $label->id
            ),

            'applies_to' => $validated['applies_to'],

            'status' => (bool) $validated['status'],
        ]);

        return redirect()
            ->route('labels.index')
            ->with(
                'success',
                'Label updated successfully.'
            );
    }

    /**
     * Active/inactive label.
     */
    public function toggleStatus(Label $label)
    {
        $this->checkSuperAdmin();

        $label->update([
            'status' => !$label->status,
        ]);

        return back()->with(
            'success',
            'Label status updated successfully.'
        );
    }

    /**
     * Delete label.
     */
    public function destroy(Label $label)
    {
        $this->checkSuperAdmin();

        $isAssigned = DB::table('labelables')
            ->where('label_id', $label->id)
            ->exists();

        if ($isAssigned) {
            return back()->with(
                'error',
                'This label cannot be deleted because it is assigned to a property or asset.'
            );
        }

        $label->delete();

        return back()->with(
            'success',
            'Label deleted successfully.'
        );
    }

    /**
     * Generate unique slug.
     */
    private function makeUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name) ?: 'label';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Label::where('slug', $slug)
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