<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveClubRequest;
use App\Models\Club;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;

class ClubController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Club::class);

        $clubs = Club::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.clubs.index', compact('clubs'));
    }

    public function create(): View
    {
        Gate::authorize('create', Club::class);

        return view('admin.clubs.form', [
            'club' => new Club,
            'activities' => [],
            'isEditing' => false,
        ]);
    }

    public function store(SaveClubRequest $request): RedirectResponse
    {
        $data = $this->clubData($request);
        $data['sort_order'] ??= (Club::max('sort_order') ?? 0) + 1;

        $club = Club::create($data);

        return redirect()
            ->route('admin.clubs.index')
            ->with('success', "{$club->name} added to the club directory.");
    }

    public function edit(Club $club): View
    {
        Gate::authorize('update', $club);

        return view('admin.clubs.form', [
            'club' => $club,
            'activities' => $club->activities ?? [],
            'isEditing' => true,
        ]);
    }

    public function update(SaveClubRequest $request, Club $club): RedirectResponse
    {
        $data = $this->clubData($request);
        $data['sort_order'] ??= $club->sort_order;
        $club->update($data);

        return redirect()
            ->route('admin.clubs.index')
            ->with('success', "{$club->name} updated.");
    }

    public function toggleStatus(Club $club): RedirectResponse
    {
        Gate::authorize('update', $club);

        $club->update(['is_active' => ! $club->is_active]);

        $message = $club->is_active
            ? "{$club->name} is active on the website."
            : "{$club->name} is hidden from the website.";

        return redirect()->route('admin.clubs.index')->with('success', $message);
    }

    public function destroy(Club $club): RedirectResponse
    {
        Gate::authorize('delete', $club);

        $clubName = $club->name;
        $logoPath = (string) ($club->logo_path ?? '');

        if ($logoPath !== '' && str_starts_with($logoPath, 'uploads/clubs/')) {
            $fullPath = public_path($logoPath);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        $club->delete();

        return redirect()
            ->route('admin.clubs.index')
            ->with('success', "{$clubName} deleted from the club directory.");
    }

    /**
     * @return array<string, mixed>
     */
    private function clubData(SaveClubRequest $request): array
    {
        $data = $request->validated();
        $data['focus_areas'] = $this->splitLines($data['focus_areas_text']);
        unset($data['focus_areas_text'], $data['logo_file']);

        $data['activities'] = array_values(array_map(function (array $activity): array {
            return [
                'badge' => $activity['badge'],
                'badge_icon' => $activity['badge_icon'],
                'title' => $activity['title'],
                'title_icon' => $activity['title_icon'],
                'items' => array_map(static function (string $line): array {
                    $featured = str_starts_with($line, '* ');

                    return [
                        'text' => $featured ? substr($line, 2) : $line,
                        'featured' => $featured,
                    ];
                }, $this->splitLines($activity['items_text'])),
            ];
        }, $data['activities']));

        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');

            if (! $file instanceof UploadedFile) {
                throw new RuntimeException('The uploaded club logo could not be read.');
            }

            $data['logo_path'] = $this->storeLogo($file);
        }

        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }

    /**
     * @return list<string>
     */
    private function splitLines(string $text): array
    {
        $lines = preg_split('/\R/u', $text) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line): bool => $line !== ''));
    }

    private function storeLogo(UploadedFile $file): string
    {
        $directory = public_path('uploads/clubs');

        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Unable to create the club logo upload directory.');
        }

        $fileName = $file->hashName();
        $file->move($directory, $fileName);

        return "uploads/clubs/{$fileName}";
    }
}
