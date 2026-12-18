<?php

namespace App\Http\Requests;

use App\Models\Club;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveClubRequest extends FormRequest
{
    public function authorize(): bool
    {
        $club = $this->route('club');

        if ($club instanceof Club) {
            return $this->user()?->can('update', $club) ?? false;
        }

        return $this->user()?->can('create', Club::class) ?? false;
    }

    public function rules(): array
    {
        $club = $this->route('club');
        $uniqueSlug = Rule::unique('clubs', 'slug');

        if ($club instanceof Club) {
            $uniqueSlug->ignore($club->id);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:150', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $uniqueSlug],
            'category' => ['required', 'string', 'max:150'],
            'department' => ['required', 'string', 'max:255'],
            'department_label' => ['required', 'string', 'max:255'],
            'hero_icon' => ['required', 'string', 'max:100'],
            'tagline' => ['required', 'string', 'max:255'],
            'logo_path' => [
                Rule::requiredIf(! $this->hasFile('logo_file')),
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($this->hasFile('logo_file')) {
                        return;
                    }

                    $logoPath = trim((string) $value);
                    $scheme = parse_url($logoPath, PHP_URL_SCHEME);

                    if ($scheme === null && ! str_starts_with($logoPath, '//')) {
                        return;
                    }

                    if (
                        ! in_array(strtolower((string) $scheme), ['http', 'https'], true)
                        || filter_var($logoPath, FILTER_VALIDATE_URL) === false
                    ) {
                        $fail('The logo path must be a relative file path or a valid HTTP(S) URL.');
                    }
                },
            ],
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
            'emblem_footer' => ['required', 'string', 'max:150'],
            'seo_title' => ['required', 'string', 'max:255'],
            'seo_description' => ['required', 'string', 'max:1000'],
            'seo_keywords' => ['required', 'string', 'max:1000'],
            'overview_badge' => ['required', 'string', 'max:150'],
            'overview' => ['required', 'string'],
            'focus_badge' => ['required', 'string', 'max:150'],
            'focus_title' => ['required', 'string', 'max:255'],
            'focus_areas_text' => [
                'required',
                'string',
                'max:3000',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($this->splitLines((string) $value) === []) {
                        $fail('Add at least one focus area.');
                    }
                },
            ],
            'activities_badge' => ['required', 'string', 'max:150'],
            'activities_title' => ['required', 'string', 'max:255'],
            'activities_description' => ['required', 'string', 'max:1000'],
            'activities' => ['required', 'array', 'min:1', 'max:12'],
            'activities.*' => ['required', 'array:badge,badge_icon,title,title_icon,items_text'],
            'activities.*.badge' => ['required', 'string', 'max:150'],
            'activities.*.badge_icon' => ['required', 'string', 'max:100'],
            'activities.*.title' => ['required', 'string', 'max:255'],
            'activities.*.title_icon' => ['required', 'string', 'max:100'],
            'activities.*.items_text' => [
                'required',
                'string',
                'max:10000',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! $this->hasActivityItems((string) $value)) {
                        $fail('Add at least one activity item in each module.');
                    }
                },
            ],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return list<string>
     */
    private function splitLines(string $text): array
    {
        $lines = preg_split('/\R/u', $text) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line): bool => $line !== ''));
    }

    private function hasActivityItems(string $text): bool
    {
        foreach ($this->splitLines($text) as $line) {
            if ($line === '*') {
                continue;
            }

            $item = str_starts_with($line, '* ') ? trim(substr($line, 2)) : $line;

            if ($item !== '') {
                return true;
            }
        }

        return false;
    }
}
