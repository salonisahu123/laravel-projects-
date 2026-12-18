<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keychain;
use Illuminate\Support\Str;

class AdminKeychainController extends Controller
{
    /**
     * List all keychains with category filtering and search.
     */
    public function index(Request $request)
    {
        $categories = Keychain::categories();
        $selectedCategory = $request->query('category', 'all');

        $query = Keychain::query();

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

        $keychains = $query->orderBy('sort_order', 'asc')
                           ->orderBy('id', 'asc')
                           ->paginate(20)
                           ->withQueryString();

        $counts = [];
        foreach ($categories as $key => $label) {
            $counts[$key] = Keychain::where('category', $key)->count();
        }
        $totalCount = Keychain::count();
        $activeCount = Keychain::where('is_active', true)->count();

        return view('admin.keychains', compact(
            'keychains',
            'categories',
            'selectedCategory',
            'counts',
            'totalCount',
            'activeCount'
        ));
    }

    /**
     * Store a newly created keychain.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|in:leather,metal,acrylic,wooden,utility',
            'badge'        => 'nullable|string|max:100',
            'image_file'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_path'   => 'nullable|string|max:255',
            'price'        => 'nullable|string|max:100',
            'link'         => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'inquiry_text' => 'nullable|string',
            'sort_order'   => 'nullable|integer',
            'is_active'    => 'nullable|boolean',
        ]);

        $imagePath = 'assets/Leather_Loop_Key Ring.png';

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'keychain_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/keychains');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $file->move($destination, $filename);
            $imagePath = 'uploads/keychains/' . $filename;
        } elseif (!empty($request->image_path)) {
            $imagePath = $request->image_path;
        }

        Keychain::create([
            'title'        => $validated['title'],
            'category'     => $validated['category'],
            'badge'        => $validated['badge'] ?? null,
            'image'        => $imagePath,
            'price'        => $validated['price'] ?? null,
            'link'         => $validated['link'] ?? null,
            'description'  => $validated['description'] ?? null,
            'inquiry_text' => $validated['inquiry_text'] ?? null,
            'sort_order'   => $request->input('sort_order', Keychain::max('sort_order') + 1),
            'is_active'    => $request->has('is_active'),
        ]);

        return redirect()->route('admin.keychains.index', ['category' => $validated['category']])
            ->with('success', "Keychain '{$validated['title']}' added successfully!");
    }

    /**
     * Update an existing keychain.
     */
    public function update(Request $request, Keychain $keychain)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|in:leather,metal,acrylic,wooden,utility',
            'badge'        => 'nullable|string|max:100',
            'image_file'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_path'   => 'nullable|string|max:255',
            'price'        => 'nullable|string|max:100',
            'link'         => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'inquiry_text' => 'nullable|string',
            'sort_order'   => 'nullable|integer',
            'is_active'    => 'nullable|boolean',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'keychain_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/keychains');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $file->move($destination, $filename);
            $keychain->image = 'uploads/keychains/' . $filename;
        } elseif (!empty($request->image_path)) {
            $keychain->image = $request->image_path;
        }

        $keychain->title = $validated['title'];
        $keychain->category = $validated['category'];
        $keychain->badge = $validated['badge'] ?? null;
        $keychain->price = $validated['price'] ?? null;
        $keychain->link = $validated['link'] ?? null;
        $keychain->description = $validated['description'] ?? null;
        $keychain->inquiry_text = $validated['inquiry_text'] ?? null;
        $keychain->sort_order = $request->input('sort_order', $keychain->sort_order);
        $keychain->is_active = $request->has('is_active');
        $keychain->save();

        return redirect()->back()->with('success', "Keychain #{$keychain->id} '{$keychain->title}' updated successfully!");
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleActive(Keychain $keychain)
    {
        $keychain->is_active = !$keychain->is_active;
        $keychain->save();

        $status = $keychain->is_active ? 'Activated' : 'Deactivated';
        return redirect()->back()->with('success', "Keychain #{$keychain->id} has been {$status}!");
    }

    /**
     * Delete a keychain.
     */
    public function destroy(Keychain $keychain)
    {
        $title = $keychain->title;
        $keychain->delete();

        return redirect()->back()->with('success', "Keychain '{$title}' deleted successfully!");
    }
}
