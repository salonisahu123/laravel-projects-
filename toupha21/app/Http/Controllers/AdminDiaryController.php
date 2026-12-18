<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Diary;
use Illuminate\Support\Str;

class AdminDiaryController extends Controller
{
    /**
     * Display all diaries with category filters.
     */
    public function index(Request $request)
    {
        $categories = Diary::categories();
        $selectedCategory = $request->query('category', 'all');

        $query = Diary::query();

        if ($selectedCategory !== 'all' && array_key_exists($selectedCategory, $categories)) {
            $query->where('category', $selectedCategory);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('badge', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $diaries = $query->orderBy('sort_order', 'asc')
                         ->orderBy('id', 'asc')
                         ->paginate(20)
                         ->withQueryString();

        // Count per category
        $counts = [];
        foreach ($categories as $key => $label) {
            $counts[$key] = Diary::where('category', $key)->count();
        }
        $totalCount = Diary::count();
        $activeCount = Diary::where('is_active', true)->count();

        return view('admin.diaries', compact(
            'diaries',
            'categories',
            'selectedCategory',
            'counts',
            'totalCount',
            'activeCount'
        ));
    }

    /**
     * Store a newly created diary item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => 'required|string|in:wood,suede,gold,corduroy,geometric,executive,utility',
            'badge'          => 'nullable|string|max:100',
            'image_file'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_path'     => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'specs'          => 'nullable|string',
            'retail_price'   => 'nullable|string|max:50',
            'original_price' => 'nullable|string|max:50',
            'bulk_price'     => 'nullable|string|max:50',
            'inquiry_text'   => 'nullable|string',
            'sort_order'     => 'nullable|integer',
            'is_active'      => 'nullable|boolean',
        ]);

        $imagePath = 'assets/NOTEBOOKS IMAGE/diary_heather_grey_wood_clasp.png';

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'diary_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/diaries');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $file->move($destination, $filename);
            $imagePath = 'uploads/diaries/' . $filename;
        } elseif (!empty($request->image_path)) {
            $imagePath = $request->image_path;
        }

        // Process specs into json array if provided
        $specsJson = null;
        if (!empty($request->specs)) {
            $tags = array_filter(array_map('trim', explode(',', $request->specs)));
            $specsJson = json_encode(array_values($tags));
        }

        Diary::create([
            'title'          => $validated['title'],
            'category'       => $validated['category'],
            'badge'          => $validated['badge'] ?? null,
            'image'          => $imagePath,
            'description'    => $validated['description'] ?? null,
            'specs'          => $specsJson,
            'retail_price'   => $validated['retail_price'] ?? null,
            'original_price' => $validated['original_price'] ?? null,
            'bulk_price'     => $validated['bulk_price'] ?? null,
            'inquiry_text'   => $validated['inquiry_text'] ?? null,
            'sort_order'     => $request->input('sort_order', Diary::max('sort_order') + 1),
            'is_active'      => $request->has('is_active'),
        ]);

        return redirect()->route('admin.diaries.index', ['category' => $validated['category']])
            ->with('success', "New diary '{$validated['title']}' created successfully!");
    }

    /**
     * Update an existing diary.
     */
    public function update(Request $request, Diary $diary)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => 'required|string|in:wood,suede,gold,corduroy,geometric,executive,utility',
            'badge'          => 'nullable|string|max:100',
            'image_file'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_path'     => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'specs'          => 'nullable|string',
            'retail_price'   => 'nullable|string|max:50',
            'original_price' => 'nullable|string|max:50',
            'bulk_price'     => 'nullable|string|max:50',
            'inquiry_text'   => 'nullable|string',
            'sort_order'     => 'nullable|integer',
            'is_active'      => 'nullable|boolean',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'diary_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/diaries');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $file->move($destination, $filename);
            $diary->image = 'uploads/diaries/' . $filename;
        } elseif (!empty($request->image_path)) {
            $diary->image = $request->image_path;
        }

        if ($request->has('specs')) {
            if (empty($request->specs)) {
                $diary->specs = null;
            } else {
                $tags = array_filter(array_map('trim', explode(',', $request->specs)));
                $diary->specs = json_encode(array_values($tags));
            }
        }

        $diary->title = $validated['title'];
        $diary->category = $validated['category'];
        $diary->badge = $validated['badge'] ?? null;
        $diary->description = $validated['description'] ?? null;
        $diary->retail_price = $validated['retail_price'] ?? null;
        $diary->original_price = $validated['original_price'] ?? null;
        $diary->bulk_price = $validated['bulk_price'] ?? null;
        $diary->inquiry_text = $validated['inquiry_text'] ?? null;
        $diary->sort_order = $request->input('sort_order', $diary->sort_order);
        $diary->is_active = $request->has('is_active');
        $diary->save();

        return redirect()->back()->with('success', "Diary #{$diary->id} '{$diary->title}' updated successfully!");
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleActive(Diary $diary)
    {
        $diary->is_active = !$diary->is_active;
        $diary->save();

        $status = $diary->is_active ? 'Activated' : 'Deactivated';
        return redirect()->back()->with('success', "Diary #{$diary->id} has been {$status}!");
    }

    /**
     * Delete a diary item.
     */
    public function destroy(Diary $diary)
    {
        $title = $diary->title;
        $diary->delete();

        return redirect()->back()->with('success', "Diary '{$title}' deleted successfully!");
    }
}
