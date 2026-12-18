<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsBlockItem;
use App\Models\HeroBanner;
use App\Models\Recruiter;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WebsiteCmsController extends Controller
{
    public function index(Request $request): View
    {
        $banners = HeroBanner::orderBy('sort_order')->latest('id')->get();
        $testimonials = Testimonial::orderBy('sort_order')->latest('id')->get();
        $recruiters = Recruiter::orderBy('sort_order')->latest('id')->get();
        $blockItems = CmsBlockItem::orderBy('sort_order')->orderBy('id')->get()->groupBy('section');
        $blockSections = CmsBlockItem::SECTIONS;
        $settings = SiteSetting::getMap();
        $activeTab = $request->query('tab', 'banners');

        return view('admin.cms.index', compact(
            'banners',
            'testimonials',
            'recruiters',
            'blockItems',
            'blockSections',
            'settings',
            'activeTab'
        ));
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $data = $this->validateBanner($request);
        $data['image_url'] = $this->resolveImageInput($request, 'banners', $data['image_url'] ?? null, '/assets/pharmacy_campus_building.jpg');
        unset($data['image_file']);
        $data['sort_order'] = $data['sort_order'] ?? (HeroBanner::max('sort_order') ?? 0) + 1;
        $data['is_active'] = $request->boolean('is_active', true);

        HeroBanner::create($data);

        return redirect()->route('admin.cms.index', ['tab' => 'banners'])->with('success', 'Hero banner added and published live.');
    }

    public function updateBanner(Request $request, HeroBanner $banner): RedirectResponse
    {
        $data = $this->validateBanner($request);
        $data['image_url'] = $this->resolveImageInput($request, 'banners', $data['image_url'] ?? null, $banner->image_url);
        unset($data['image_file']);
        $data['is_active'] = $request->boolean('is_active');
        $banner->update($data);

        return redirect()->route('admin.cms.index', ['tab' => 'banners'])->with('success', 'Hero banner updated live.');
    }

    public function destroyBanner(HeroBanner $banner): RedirectResponse
    {
        $banner->delete();

        return redirect()->route('admin.cms.index', ['tab' => 'banners'])->with('success', 'Hero banner removed.');
    }

    public function saveAbout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'about_heading' => ['required', 'string', 'max:255'],
            'about_subheading' => ['required', 'string', 'max:255'],
            'about_para_1' => ['required', 'string'],
            'about_para_2' => ['nullable', 'string'],
            'about_para_3' => ['nullable', 'string'],
            'about_years' => ['required', 'string', 'max:20'],
            'about_pills' => ['nullable', 'string', 'max:500'],
            'chairman_name' => ['required', 'string', 'max:150'],
            'chairman_role' => ['required', 'string', 'max:150'],
            'chairman_message' => ['required', 'string'],
            'director_name' => ['required', 'string', 'max:150'],
            'director_role' => ['required', 'string', 'max:150'],
            'director_message' => ['required', 'string'],
        ]);

        SiteSetting::setMany('about', $data);

        return redirect()->route('admin.cms.index', ['tab' => 'about'])->with('success', 'About College & Leadership messages updated on Home and /about.');
    }

    public function savePlacement(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'placement_rate' => ['required', 'string', 'max:40'],
            'placement_rate_label' => ['required', 'string', 'max:100'],
            'placement_highest_pkg' => ['required', 'string', 'max:60'],
            'placement_partners_count' => ['required', 'string', 'max:60'],
            'placement_training_title' => ['required', 'string', 'max:120'],
            'placement_training_subtitle' => ['required', 'string', 'max:150'],
            'placement_skills_title' => ['required', 'string', 'max:120'],
            'placement_skills_subtitle' => ['required', 'string', 'max:150'],
        ]);

        SiteSetting::setMany('placement', $data);

        return redirect()->route('admin.cms.index', ['tab' => 'placement'])->with('success', 'Placement statistics updated on Home and /placement.');
    }

    public function saveContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'contact_banner_subtitle' => ['required', 'string', 'max:120'],
            'contact_banner_title' => ['required', 'string', 'max:120'],
            'contact_banner_tagline' => ['required', 'string', 'max:255'],
            'contact_helpline_label' => ['required', 'string', 'max:80'],
            'contact_helpline' => ['required', 'string', 'max:80'],
            'contact_tollfree' => ['nullable', 'string', 'max:80'],
            'contact_email' => ['required', 'email', 'max:120'],
            'contact_general_email' => ['nullable', 'email', 'max:120'],
            'contact_address' => ['required', 'string', 'max:400'],
            'contact_map_url' => ['required', 'string', 'max:500'],
            'contact_map_embed' => ['required', 'string', 'max:1200'],
            'contact_facebook_url' => ['nullable', 'string', 'max:255'],
            'contact_instagram_url' => ['nullable', 'string', 'max:255'],
            'contact_linkedin_url' => ['nullable', 'string', 'max:255'],
            'contact_youtube_url' => ['nullable', 'string', 'max:255'],
            'contact_form_heading' => ['required', 'string', 'max:120'],
        ]);

        foreach ($data as $key => $value) {
            if ($value === null) {
                $data[$key] = '';
            }
        }

        SiteSetting::setMany('contact', $data);

        return redirect()->route('admin.cms.index', ['tab' => 'contact'])->with('success', 'Contact & Social Media details updated live on /contact.');
    }

    public function storeRecruiter(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'logo_url' => ['nullable', 'string', 'max:20000'],
            'package_info' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? (Recruiter::max('sort_order') ?? 0) + 1;
        $data['is_active'] = $request->boolean('is_active', true);

        Recruiter::create($data);

        return redirect()->route('admin.cms.index', ['tab' => 'placement'])->with('success', 'Recruiter partner added live.');
    }

    public function destroyRecruiter(Recruiter $recruiter): RedirectResponse
    {
        $recruiter->delete();

        return redirect()->route('admin.cms.index', ['tab' => 'placement'])->with('success', 'Recruiter removed.');
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:150'],
            'program_batch' => ['required', 'string', 'max:150'],
            'quote' => ['required', 'string'],
            'photo_url' => ['nullable', 'string', 'max:20000'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? (Testimonial::max('sort_order') ?? 0) + 1;
        $data['is_active'] = $request->boolean('is_active', true);

        Testimonial::create($data);

        return redirect()->route('admin.cms.index', ['tab' => 'testimonials'])->with('success', 'Student testimonial published live.');
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:150'],
            'program_batch' => ['required', 'string', 'max:150'],
            'quote' => ['required', 'string'],
            'photo_url' => ['nullable', 'string', 'max:20000'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $testimonial->update($data);

        return redirect()->route('admin.cms.index', ['tab' => 'testimonials'])->with('success', 'Student testimonial updated live.');
    }

    public function destroyTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.cms.index', ['tab' => 'testimonials'])->with('success', 'Testimonial removed.');
    }

    public function saveHomeSections(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'return_tab' => ['nullable', 'string', Rule::in(array_keys(CmsBlockItem::SECTIONS))],
            'why_choose_heading' => ['nullable', 'string', 'max:255'],
            'approvals_heading' => ['nullable', 'string', 'max:255'],
            'research_heading' => ['nullable', 'string', 'max:255'],
            'research_description' => ['nullable', 'string'],
            'research_btn_label' => ['nullable', 'string', 'max:80'],
            'research_btn_url' => ['nullable', 'string', 'max:255'],
            'campus_life_heading' => ['nullable', 'string', 'max:255'],
            'gallery_heading' => ['nullable', 'string', 'max:255'],
            'gallery_description' => ['nullable', 'string', 'max:500'],
            'gallery_btn_label' => ['nullable', 'string', 'max:80'],
            'gallery_btn_url' => ['nullable', 'string', 'max:255'],
            'achievements_banner_subtitle' => ['nullable', 'string', 'max:120'],
            'achievements_banner_title' => ['nullable', 'string', 'max:120'],
            'achievements_banner_tagline' => ['nullable', 'string', 'max:255'],
            'achievements_feature_badge' => ['nullable', 'string', 'max:120'],
            'achievements_feature_title' => ['nullable', 'string', 'max:200'],
            'achievements_feature_lead' => ['nullable', 'string', 'max:1000'],
            'achievements_feature_pills' => ['nullable', 'string', 'max:500'],
            'achievements_cta_heading' => ['nullable', 'string', 'max:200'],
            'achievements_cta_description' => ['nullable', 'string', 'max:500'],
            'achievements_cta_btn_label' => ['nullable', 'string', 'max:80'],
            'achievements_cta_btn_url' => ['nullable', 'string', 'max:255'],
            'life_hero_eyebrow' => ['nullable', 'string', 'max:150'],
            'life_hero_title' => ['nullable', 'string', 'max:150'],
            'life_section_label' => ['nullable', 'string', 'max:120'],
            'life_section_title' => ['nullable', 'string', 'max:180'],
            'life_section_description' => ['nullable', 'string', 'max:600'],
            'life_panache_title' => ['nullable', 'string', 'max:180'],
            'life_panache_intro' => ['nullable', 'string', 'max:800'],
            'life_gallery_label' => ['nullable', 'string', 'max:120'],
            'life_gallery_title' => ['nullable', 'string', 'max:180'],
            'life_gallery_description' => ['nullable', 'string', 'max:500'],
            'life_cta_label' => ['nullable', 'string', 'max:120'],
            'life_cta_title' => ['nullable', 'string', 'max:180'],
            'life_cta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $returnTab = $data['return_tab'] ?? 'research_item';
        unset($data['return_tab']);

        $achievementKeys = [
            'achievements_banner_subtitle',
            'achievements_banner_title',
            'achievements_banner_tagline',
            'achievements_feature_badge',
            'achievements_feature_title',
            'achievements_feature_lead',
            'achievements_feature_pills',
            'achievements_cta_heading',
            'achievements_cta_description',
            'achievements_cta_btn_label',
            'achievements_cta_btn_url',
        ];
        $lifeKeys = [
            'life_hero_eyebrow',
            'life_hero_title',
            'life_section_label',
            'life_section_title',
            'life_section_description',
            'life_panache_title',
            'life_panache_intro',
            'life_gallery_label',
            'life_gallery_title',
            'life_gallery_description',
            'life_cta_label',
            'life_cta_title',
            'life_cta_description',
        ];
        $nonHomeKeys = array_merge($achievementKeys, $lifeKeys);
        $achievementData = array_filter(
            array_intersect_key($data, array_flip($achievementKeys)),
            fn ($val) => $val !== null && $val !== ''
        );
        $lifeData = array_filter(
            array_intersect_key($data, array_flip($lifeKeys)),
            fn ($val) => $val !== null && $val !== ''
        );
        $homeData = array_filter(
            array_diff_key($data, array_flip($nonHomeKeys)),
            fn ($val) => $val !== null && $val !== ''
        );

        if (! empty($homeData)) {
            SiteSetting::setMany('home_sections', $homeData);
        }
        if (! empty($achievementData)) {
            SiteSetting::setMany('achievements', $achievementData);
        }
        if (! empty($lifeData)) {
            SiteSetting::setMany('life_srgi', $lifeData);
        }

        return redirect()->route('admin.cms.index', ['tab' => $returnTab])->with('success', 'Section heading & overview updated live on website.');
    }

    public function storeBlockItem(Request $request): RedirectResponse
    {
        $data = $this->validateBlockItem($request);
        $section = $data['section'];
        $defaultIcon = CmsBlockItem::SECTIONS[$section]['default_item_icon'] ?? 'fa-solid fa-star';

        $data['image_url'] = $this->resolveImageInput($request, 'cms', $data['image_url'] ?? null, null);
        unset($data['image_file']);
        $data['icon'] = ! empty($data['icon']) ? $data['icon'] : $defaultIcon;
        if (! empty($data['group_key'])) {
            $data['group_key'] = Str::slug($data['group_key']);
            if ($section === 'gallery' && empty($data['group_label'])) {
                $data['group_label'] = $data['group_key'] === 'video' ? 'Video Gallery' : 'Photo Gallery';
            }
        } else {
            $data['group_key'] = ! empty($data['group_label']) ? Str::slug($data['group_label']) : null;
        }
        $data['sort_order'] = $data['sort_order'] ?? (CmsBlockItem::where('section', $section)->max('sort_order') ?? 0) + 1;
        $data['is_active'] = $request->boolean('is_active', true);

        CmsBlockItem::create($data);

        $sectionName = CmsBlockItem::SECTIONS[$section]['label'] ?? 'Section';

        return redirect()->route('admin.cms.index', ['tab' => $section])->with('success', "{$sectionName} item added and published live.");
    }

    public function updateBlockItem(Request $request, CmsBlockItem $blockItem): RedirectResponse
    {
        $data = $this->validateBlockItem($request, false);
        $data['image_url'] = $this->resolveImageInput($request, 'cms', $data['image_url'] ?? null, $blockItem->image_url);
        unset($data['image_file']);
        if (! empty($data['group_key'])) {
            $data['group_key'] = Str::slug($data['group_key']);
            if ($blockItem->section === 'gallery') {
                $data['group_label'] = $data['group_key'] === 'video' ? 'Video Gallery' : 'Photo Gallery';
            }
        } elseif (array_key_exists('group_label', $data)) {
            $data['group_key'] = ! empty($data['group_label']) ? Str::slug($data['group_label']) : $blockItem->group_key;
        }
        $data['is_active'] = $request->boolean('is_active');

        $blockItem->update($data);

        $sectionName = CmsBlockItem::SECTIONS[$blockItem->section]['label'] ?? 'Section';

        return redirect()->route('admin.cms.index', ['tab' => $blockItem->section])->with('success', "{$sectionName} item updated live.");
    }

    public function destroyBlockItem(CmsBlockItem $blockItem): RedirectResponse
    {
        $section = $blockItem->section;
        $blockItem->delete();

        return redirect()->route('admin.cms.index', ['tab' => $section])->with('success', 'Item removed from website.');
    }

    private function validateBanner(Request $request): array
    {
        return $request->validate([
            'subtitle' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:20000'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'features' => ['nullable', 'string', 'max:500'],
            'primary_btn_label' => ['nullable', 'string', 'max:80'],
            'primary_btn_url' => ['nullable', 'string', 'max:255'],
            'secondary_btn_label' => ['nullable', 'string', 'max:80'],
            'secondary_btn_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);
    }

    private function validateBlockItem(Request $request, bool $requireSection = true): array
    {
        return $request->validate([
            'section' => $requireSection
                ? ['required', 'string', Rule::in(array_keys(CmsBlockItem::SECTIONS))]
                : ['sometimes', 'string', Rule::in(array_keys(CmsBlockItem::SECTIONS))],
            'title' => ['required', 'string', 'max:255'],
            'group_key' => ['nullable', 'string', 'max:80'],
            'group_label' => ['nullable', 'string', 'max:150'],
            'badge' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image_url' => ['nullable', 'string', 'max:20000'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'color_variant' => ['nullable', 'string', 'max:50'],
            'action_label' => ['nullable', 'string', 'max:80'],
            'action_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);
    }

    private function resolveImageInput(Request $request, string $folder, ?string $submittedUrl, ?string $fallbackUrl): ?string
    {
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $dir = public_path("uploads/{$folder}");
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $name = Str::singular($folder).'_'.time().'_'.Str::random(6).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $name);

            return "/uploads/{$folder}/{$name}";
        }

        return ! empty($submittedUrl) ? $submittedUrl : $fallbackUrl;
    }
}
