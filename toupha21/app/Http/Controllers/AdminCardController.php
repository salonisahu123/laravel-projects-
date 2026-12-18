<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomeCard;
use Illuminate\Support\Str;

class AdminCardController extends Controller
{
    /**
     * Map of available sections with human-friendly labels.
     */
    public static function getSectionMap(): array
    {
        return [
            'pillar'        => '4 Main Pillars (Core Specialties)',
            'diary'         => 'Executive Diaries Showcase (26 Masterpieces)',
            'keychain_card' => 'Featured Keychains & Card Holders',
            'combo'         => 'Signature 3-in-1 Executive Combos',
            'past_work'     => 'Our Past Work & Delivered Projects',
            'client'        => 'Our Esteemed Clients (Logos & Orgs)',
            'testimonial'   => 'Verified Client Testimonials',
            'team'          => 'Our Team Members (Leadership & Staff)',
        ];
    }

    /**
     * List all home cards with filter by section.
     */
    public function index(Request $request)
    {
        $sections = self::getSectionMap();
        $selectedSection = $request->query('section', 'all');

        $query = HomeCard::query();

        if ($selectedSection !== 'all' && array_key_exists($selectedSection, $sections)) {
            $query->where('section', $selectedSection);
        }

        if ($search = $request->query('search')) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('badge', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $cards = $query->orderBy('section')
                       ->orderBy('sort_order', 'asc')
                       ->paginate(20)
                       ->withQueryString();

        // Section counts for tab badges
        $counts = [];
        foreach ($sections as $key => $label) {
            $counts[$key] = HomeCard::where('section', $key)->count();
        }
        $totalCount = HomeCard::count();

        return view('admin.cards', compact('cards', 'sections', 'selectedSection', 'counts', 'totalCount'));
    }

    /**
     * Store a newly created home card.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'section'     => 'required|string',
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'badge'       => 'nullable|string|max:100',
            'price'       => 'nullable|string|max:100',
            'bulk_price'  => 'nullable|string|max:100',
            'link'        => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'sort_order'  => 'nullable|integer',
            'image_file'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url'   => 'nullable|string|max:500',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $uploadDir = public_path('uploads/cards');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $file = $request->file('image_file');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $imagePath = 'uploads/cards/' . $fileName;
        } elseif (!empty($validated['image_url'])) {
            $imagePath = trim($validated['image_url']);
        }

        HomeCard::create([
            'section'     => $validated['section'],
            'title'       => $validated['title'],
            'subtitle'    => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'badge'       => $validated['badge'] ?? null,
            'price'       => $validated['price'] ?? null,
            'bulk_price'  => $validated['bulk_price'] ?? null,
            'image'       => $imagePath,
            'link'        => $validated['link'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'sort_order'  => $validated['sort_order'] ?? 0,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.cards', ['section' => $validated['section']])
                         ->with('success', 'New card added successfully and published to website!');
    }

    /**
     * Update an existing home card.
     */
    public function update(Request $request, HomeCard $card)
    {
        $validated = $request->validate([
            'section'     => 'required|string',
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'badge'       => 'nullable|string|max:100',
            'price'       => 'nullable|string|max:100',
            'bulk_price'  => 'nullable|string|max:100',
            'link'        => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'sort_order'  => 'nullable|integer',
            'image_file'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_url'   => 'nullable|string|max:500',
        ]);

        $imagePath = $card->image;
        if ($request->hasFile('image_file')) {
            $uploadDir = public_path('uploads/cards');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $file = $request->file('image_file');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $imagePath = 'uploads/cards/' . $fileName;
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->input('image_url'));
        }

        $card->update([
            'section'     => $validated['section'],
            'title'       => $validated['title'],
            'subtitle'    => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'badge'       => $validated['badge'] ?? null,
            'price'       => $validated['price'] ?? null,
            'bulk_price'  => $validated['bulk_price'] ?? null,
            'image'       => $imagePath,
            'link'        => $validated['link'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'sort_order'  => $validated['sort_order'] ?? $card->sort_order,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->back()->with('success', 'Card updated successfully!');
    }

    /**
     * Toggle active state.
     */
    public function toggleActive(HomeCard $card)
    {
        $card->is_active = !$card->is_active;
        $card->save();

        return redirect()->back()->with('success', 'Card visibility updated to: ' . ($card->is_active ? 'Active' : 'Hidden'));
    }

    /**
     * Delete a card.
     */
    public function destroy(HomeCard $card)
    {
        $card->delete();

        return redirect()->back()->with('success', 'Card deleted successfully!');
    }
}
