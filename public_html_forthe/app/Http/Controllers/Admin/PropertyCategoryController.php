<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyCategoryController extends Controller
{
    private function checkPropertyAccess(): void
    {
        $user = auth()->user();

        $hasAccess = $user->roles()
            ->wherePivot('status', true)
            ->where('roles.status', true)
            ->where(function ($query) {
                $query->where('roles.slug', 'super-admin')
                    ->orWhereHas('roleCategory', function ($categoryQuery) {
                        $categoryQuery->where('slug', 'hotel-property')
                            ->where('status', true);
                    });
            })
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'You are not authorized to manage property categories.'
        );
    }

        public function index(Request $request)
    {
        $this->checkPropertyAccess();

        $propertyCategories = PropertyCategory::orderBy('id', 'desc')->get();

        $editPropertyCategory = null;

        if ($request->filled('edit')) {
            $editPropertyCategory = PropertyCategory::where('id', $request->edit)->first();

            if (!$editPropertyCategory) {
                return redirect()
                    ->route('property-categories.index')
                    ->with('error', 'Property category not found.');
            }
        }

        return view('admin.property-categories.index', compact(
            'propertyCategories',
            'editPropertyCategory'
        ));
    }

    public function create()
    {
        return redirect()->route('property-categories.index');
    }

    public function store(Request $request)
    {
        $this->checkPropertyAccess();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:property_categories,name',
            ],
            'status' => ['required', 'boolean'],
        ]);

        PropertyCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('property-categories.index')
            ->with('success', 'Property category added successfully.');
    }

    public function edit(PropertyCategory $propertyCategory)
    {
        return redirect()->route('property-categories.index', [
            'edit' => $propertyCategory->id,
        ]);
    }

    public function update(Request $request, PropertyCategory $propertyCategory)
    {
        $this->checkPropertyAccess();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:property_categories,name,' . $propertyCategory->id,
            ],
            'status' => ['required', 'boolean'],
        ]);

        $propertyCategory->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()
            ->route('property-categories.index')
            ->with('success', 'Property category updated successfully.');
    }

    public function destroy(PropertyCategory $propertyCategory)
    {
        $this->checkPropertyAccess();

        $propertyCategory->delete();

        return back()->with('success', 'Property category deleted successfully.');
    }
}