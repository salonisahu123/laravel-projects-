<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Services\PublicSiteDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.index', PublicSiteDataService::getHomeData());
    }

    public function show(string $page): View
    {
        $allowed = [
            'about', 'academics', 'achievements', 'admissions', 'alumni',
            'career', 'clubs', 'contact', 'courses', 'departments',
            'downloads', 'erp', 'faculty-detail', 'faculty', 'iqac',
            'life-at-srgi', 'nirf', 'placement', 'research',
        ];

        abort_unless(in_array($page, $allowed, true), 404);

        $data = match ($page) {
            'about' => [
                'siteSettings' => PublicSiteDataService::getSiteSettings(),
                'cmsBlocks' => PublicSiteDataService::getCmsBlocks(),
                'stats' => PublicSiteDataService::getStrengthStats(),
            ],
            'clubs' => [
                'clubs' => Club::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(),
            ],
            'placement' => [
                'siteSettings' => PublicSiteDataService::getSiteSettings(),
                'recruiters' => PublicSiteDataService::getPublicRecruiters(),
            ],
            'courses' => [
                'courses' => PublicSiteDataService::getPublicCourses(),
                'departments' => PublicSiteDataService::getPublicDepartments(),
            ],
            'admissions' => [
                'courses' => PublicSiteDataService::getPublicCourses(),
                'stats' => PublicSiteDataService::getStrengthStats(),
            ],
            'academics' => [
                'courses' => PublicSiteDataService::getPublicCourses(),
                'departments' => PublicSiteDataService::getPublicDepartments(),
                'subjects' => PublicSiteDataService::getPublicSubjects(),
                'books' => PublicSiteDataService::getPublicLibraryBooks(),
                'labs' => PublicSiteDataService::getPublicLabs(),
                'labItems' => PublicSiteDataService::getPublicLabItems(),
            ],
            'departments' => [
                'departments' => PublicSiteDataService::getPublicDepartments(),
                'labs' => PublicSiteDataService::getPublicLabs(),
                'facilities' => PublicSiteDataService::getPublicFacilities(),
                'labItems' => PublicSiteDataService::getPublicLabItems(),
                'courses' => PublicSiteDataService::getPublicCourses(),
            ],
            'downloads' => [
                'books' => PublicSiteDataService::getPublicLibraryBooks(),
                'publicNotices' => PublicSiteDataService::getPublicNotices(15),
                'courses' => PublicSiteDataService::getPublicCourses(),
            ],
            'faculty' => [
                'facultyPayload' => PublicSiteDataService::getFacultyPayload(),
                'staffPayload' => PublicSiteDataService::getPublicStaffPayload(),
                'departments' => PublicSiteDataService::getPublicDepartments(),
            ],
            'faculty-detail' => [
                'facultyPayload' => PublicSiteDataService::getFacultyPayload(),
                'departments' => PublicSiteDataService::getPublicDepartments(),
            ],
            'contact' => [
                'siteSettings' => PublicSiteDataService::getSiteSettings(),
            ],
            'achievements' => [
                'siteSettings' => PublicSiteDataService::getSiteSettings(),
                'cmsBlocks' => PublicSiteDataService::getCmsBlocks(),
                'recruiters' => PublicSiteDataService::getPublicRecruiters(),
                'labsCount' => max(10, PublicSiteDataService::getPublicLabs()->count()),
            ],
            'life-at-srgi' => [
                'siteSettings' => PublicSiteDataService::getSiteSettings(),
                'cmsBlocks' => PublicSiteDataService::getCmsBlocks(),
            ],
            default => [],
        };

        return view("pages.{$page}", $data);
    }

    public function club(string $slug): View
    {
        abort_unless(preg_match('/^[a-z0-9\-]+$/', $slug) === 1, 404);

        $club = Club::query()->where('slug', $slug)->first();

        if ($club !== null) {
            abort_unless($club->is_active, 404);

            if (! empty($club->activities)) {
                return view('pages.club-detail', compact('club'));
            }
        }

        $viewName = "pages.clubs.{$slug}";
        abort_unless(view()->exists($viewName), 404);

        return view($viewName);
    }

    public function facultyJson(): JsonResponse
    {
        return response()->json(PublicSiteDataService::getFacultyPayload());
    }
}
