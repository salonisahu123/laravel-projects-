<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CardHolder;
use Illuminate\Support\Str;

class AdminCardHolderController extends Controller
{
    /**
     * List all card holders with category filtering and search.
     */
    public function index(Request $request)
    {
        $categories = CardHolder::categories();
        $selectedCategory = $request->query('category', 'all');

        $query = CardHolder::query();

        if ($selectedCategory !== 'all' && array_key_exists($selectedCategory, $categories)) {
            $query->where('category', $selectedCategory);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('badge', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('specs', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $cardHolders = $query->orderBy('sort_order', 'asc')
                             ->orderBy('id', 'asc')
                             ->paginate(24)
                             ->withQueryString();

        $counts = [];
        foreach ($categories as $key => $label) {
            $counts[$key] = CardHolder::where('category', $key)->count();
        }
        $totalCount = CardHolder::count();
        $activeCount = CardHolder::where('is_active', true)->count();

        return view('admin.card_holders', compact(
            'cardHolders',
            'categories',
            'selectedCategory',
            'counts',
            'totalCount',
            'activeCount'
        ));
    }

    /**
     * Store a newly created card holder.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|in:' . implode(',', array_keys(CardHolder::categories())),
            'badge'        => 'nullable|string|max:100',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url'    => 'nullable|string|max:500',
            'description'  => 'nullable|string|max:1000',
            'specs'        => 'nullable|string|max:500',
            'retail_price' => 'nullable|string|max:50',
            'bulk_price'   => 'nullable|string|max:50',
            'inquiry_text' => 'nullable|string|max:1000',
            'sort_order'   => 'nullable|integer',
            'is_active'    => 'nullable|boolean',
        ]);

        $imagePath = 'assets/Card Hoder Desgin/cardholder_wave_black_steel.png';

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/card_holders');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imagePath = 'uploads/card_holders/' . $filename;
        } elseif (!empty($validated['image_url'])) {
            $imagePath = $validated['image_url'];
        }

        CardHolder::create([
            'title'        => $validated['title'],
            'category'     => $validated['category'],
            'badge'        => $validated['badge'] ?? null,
            'image'        => $imagePath,
            'description'  => $validated['description'] ?? null,
            'specs'        => $validated['specs'] ?? null,
            'retail_price' => $validated['retail_price'] ?? null,
            'bulk_price'   => $validated['bulk_price'] ?? null,
            'inquiry_text' => $validated['inquiry_text'] ?? null,
            'sort_order'   => $validated['sort_order'] ?? 0,
            'is_active'    => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.card-holders.index')
                         ->with('success', 'Card Holder created successfully!');
    }

    /**
     * Update the specified card holder.
     */
    public function update(Request $request, CardHolder $cardHolder)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|in:' . implode(',', array_keys(CardHolder::categories())),
            'badge'        => 'nullable|string|max:100',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url'    => 'nullable|string|max:500',
            'description'  => 'nullable|string|max:1000',
            'specs'        => 'nullable|string|max:500',
            'retail_price' => 'nullable|string|max:50',
            'bulk_price'   => 'nullable|string|max:50',
            'inquiry_text' => 'nullable|string|max:1000',
            'sort_order'   => 'nullable|integer',
            'is_active'    => 'nullable|boolean',
        ]);

        $imagePath = $cardHolder->image;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/card_holders');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);

            if (str_starts_with($cardHolder->image, 'uploads/card_holders/') && file_exists(public_path($cardHolder->image))) {
                @unlink(public_path($cardHolder->image));
            }

            $imagePath = 'uploads/card_holders/' . $filename;
        } elseif (!empty($validated['image_url'])) {
            $imagePath = $validated['image_url'];
        }

        $cardHolder->update([
            'title'        => $validated['title'],
            'category'     => $validated['category'],
            'badge'        => $validated['badge'] ?? null,
            'image'        => $imagePath,
            'description'  => $validated['description'] ?? null,
            'specs'        => $validated['specs'] ?? null,
            'retail_price' => $validated['retail_price'] ?? null,
            'bulk_price'   => $validated['bulk_price'] ?? null,
            'inquiry_text' => $validated['inquiry_text'] ?? null,
            'sort_order'   => $validated['sort_order'] ?? 0,
            'is_active'    => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.card-holders.index')
                         ->with('success', 'Card Holder updated successfully!');
    }

    /**
     * Toggle the active status of a card holder.
     */
    public function toggleActive(CardHolder $cardHolder)
    {
        $cardHolder->is_active = !$cardHolder->is_active;
        $cardHolder->save();

        if (request()->wantsJson()) {
            return response()->json([
                'success'   => true,
                'is_active' => $cardHolder->is_active,
            ]);
        }

        return redirect()->back()->with('success', 'Status toggled successfully!');
    }

    /**
     * Delete the specified card holder.
     */
    public function destroy(CardHolder $cardHolder)
    {
        if (str_starts_with($cardHolder->image, 'uploads/card_holders/') && file_exists(public_path($cardHolder->image))) {
            @unlink(public_path($cardHolder->image));
        }

        $cardHolder->delete();

        return redirect()->route('admin.card-holders.index')
                         ->with('success', 'Card Holder deleted successfully!');
    }
}
