<?php

namespace App\Services;

use App\Models\CmsBlockItem;
use App\Models\Course;
use App\Models\Department;
use App\Models\Employee;
use App\Models\HeroBanner;
use App\Models\LabItem;
use App\Models\LibraryBook;
use App\Models\Location;
use App\Models\NoticeEvent;
use App\Models\Recruiter;
use App\Models\SiteSetting;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Testimonial;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PublicSiteDataService
{
    public static function getPublicCourses(): Collection
    {
        if (! Schema::hasTable('courses')) {
            return collect();
        }

        return Course::where('status', true)
            ->with(['subjects' => fn ($q) => $q->with('department')->orderBy('semester_no')->orderBy('id')])
            ->withCount('subjects')
            ->orderBy('id')
            ->get();
    }

    public static function getPublicDepartments(): Collection
    {
        if (! Schema::hasTable('departments')) {
            return collect();
        }

        return Department::with('location')
            ->withCount('employees')
            ->orderBy('dept_name')
            ->get();
    }

    public static function getPublicLabs(): Collection
    {
        if (! Schema::hasTable('locations')) {
            return collect();
        }

        return Location::where('location_type', 'laboratory')
            ->where('status', true)
            ->orderByDesc('id')
            ->get();
    }

    public static function getPublicFacilities(): Collection
    {
        if (! Schema::hasTable('locations')) {
            return collect();
        }

        return Location::where('location_type', '!=', 'laboratory')
            ->where('status', true)
            ->orderByDesc('id')
            ->get();
    }

    public static function getPublicFaculty(): Collection
    {
        if (! Schema::hasTable('employees')) {
            return collect();
        }

        return Employee::with('department')
            ->where('is_active', true)
            ->where('staff_type', 'teaching')
            ->orderBy('id')
            ->get();
    }

    public static function getPublicNotices(int $limit = 20): Collection
    {
        if (! Schema::hasTable('notices_events')) {
            return collect();
        }

        return NoticeEvent::with(['course', 'department'])
            ->where('is_public', true)
            ->latest('id')
            ->take($limit)
            ->get();
    }

    public static function getPublicSubjects(): Collection
    {
        if (! Schema::hasTable('subjects')) {
            return collect();
        }

        return Subject::with(['course', 'department'])
            ->orderBy('course_id')
            ->orderBy('semester_no')
            ->orderByDesc('id')
            ->get();
    }

    public static function getPublicLibraryBooks(): Collection
    {
        if (! Schema::hasTable('library_books')) {
            return collect();
        }

        return LibraryBook::with('course')
            ->latest('id')
            ->get();
    }

    public static function getPublicLabItems(): Collection
    {
        if (! Schema::hasTable('lab_items')) {
            return collect();
        }

        return LabItem::with(['location', 'department'])
            ->where('condition_status', '!=', 'expired')
            ->latest('id')
            ->get();
    }

    public static function getStrengthStats(): array
    {
        return [
            'students' => Schema::hasTable('students') ? Student::count() : 0,
            'faculty' => Schema::hasTable('employees')
                ? Employee::where('is_active', true)->where('staff_type', 'teaching')->count()
                : 0,
            'labs' => Schema::hasTable('locations') ? Location::where('location_type', 'laboratory')->where('status', true)->count() : 0,
            'courses' => Schema::hasTable('courses') ? Course::where('status', true)->count() : 0,
            'books' => Schema::hasTable('library_books') ? LibraryBook::count() : 0,
        ];
    }

    public static function getHeroBanners(): Collection
    {
        if (! Schema::hasTable('hero_banners')) {
            return collect();
        }

        return HeroBanner::where('is_active', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get()
            ->map(function (HeroBanner $banner): HeroBanner {
                $banner->image_url = self::normalizeAssetCase($banner->image_url);

                return $banner;
            });
    }

    public static function getPublicTestimonials(): Collection
    {
        if (! Schema::hasTable('testimonials')) {
            return collect();
        }

        return Testimonial::where('is_active', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();
    }

    public static function getPublicRecruiters(): Collection
    {
        if (! Schema::hasTable('recruiters')) {
            return collect();
        }

        return Recruiter::where('is_active', true)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();
    }

    public static function getSiteSettings(): array
    {
        if (! Schema::hasTable('site_settings')) {
            return [];
        }

        return SiteSetting::getMap();
    }

    public static function getCmsBlocks(): array
    {
        if (! Schema::hasTable('cms_block_items')) {
            return [];
        }

        return CmsBlockItem::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (CmsBlockItem $item): CmsBlockItem {
                $item->image_url = self::normalizeAssetCase($item->image_url);

                return $item;
            })
            ->groupBy('section')
            ->all();
    }

    private static function normalizeAssetCase(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return $url;
        }

        return str_replace(['/assets/home page/', '/assets/home%20page/', 'assets/home page/', 'assets/home%20page/'], ['/assets/Home page/', '/assets/Home%20page/', 'assets/Home page/', 'assets/Home%20page/'], $url);
    }

    public static function getHomeData(): array
    {
        $notices = self::getPublicNotices(16);

        return [
            'publicNotices' => $notices,
            'latestNewsNotices' => $notices->whereIn('event_type', ['notice', 'exam'])->values(),
            'announcementNotices' => $notices->whereIn('event_type', ['seminar', 'workshop', 'ideathon'])->values(),
            'courses' => self::getPublicCourses(),
            'faculty' => self::getPublicFaculty()->sortByDesc('id')->values(),
            'labs' => self::getPublicLabs(),
            'facilities' => self::getPublicFacilities(),
            'departments' => self::getPublicDepartments(),
            'books' => self::getPublicLibraryBooks(),
            'labItems' => self::getPublicLabItems(),
            'heroBanners' => self::getHeroBanners(),
            'testimonials' => self::getPublicTestimonials(),
            'recruiters' => self::getPublicRecruiters(),
            'cmsBlocks' => self::getCmsBlocks(),
            'siteSettings' => self::getSiteSettings(),
            'stats' => self::getStrengthStats(),
        ];
    }

    /**
     * Build faculty JSON payload strictly synced 1:1 with MySQL employees table
     * so Website count and Admin Dashboard count always match identically.
     */
    public static function getFacultyPayload(): array
    {
        $dbFaculty = self::getPublicFaculty();

        return $dbFaculty->map(function (Employee $emp) {
            $deptName = $emp->department?->dept_name ?? ($emp->specialization ?: 'Department of Pharmacy');
            $category = self::resolveFacultyCategory($deptName, $emp->designation);
            $parts = preg_split('/\s+/', trim((string) $emp->name)) ?: [];
            $initials = '';
            foreach (array_slice($parts, 0, 2) as $part) {
                $initials .= Str::upper(Str::substr($part, 0, 1));
            }

            return [
                'id' => 10000 + $emp->id,
                'db_id' => $emp->id,
                'name' => $emp->name,
                'initials' => $initials ?: 'FM',
                'position' => $emp->designation ?: 'Faculty Member',
                'qualification' => $emp->qualification ?: 'M.Pharm',
                'specialization' => $emp->specialization ?: $deptName,
                'department' => $deptName,
                'experience' => ($emp->experience_years ?? 0).'yr',
                'experienceYears' => (int) ($emp->experience_years ?? 0),
                'photo' => $emp->photo ? ltrim($emp->photo, '/') : null,
                'category' => $category,
                'employee_code' => $emp->employee_code ?: ('SRGI-PH-'.$emp->id),
                'email' => $emp->email ?: 'srgi.directorph@gmail.com',
                'phone' => $emp->phone ?: '+91 9889032645',
                'bio' => $emp->bio ?: "{$emp->name} serves as {$emp->designation} in {$deptName} at SR Group of Institutions (College of Pharmacy), Jhansi, contributing actively to student mentorship, laboratory instruction, and pharmaceutical research.",
                'researchInterests' => array_values(array_filter(array_map('trim', explode(',', (string) $emp->specialization)))),
                'publications' => (int) ($emp->publications ?? 0),
                'patents' => (int) ($emp->patents ?? 0),
                'subjects' => [$deptName.' Core Modules', 'Pharmaceutical Practicals'],
                'is_db' => true,
            ];
        })->values()->all();
    }

    /**
     * @return list<array{name: string, initials: string, position: string, staffType: string, qualification: string, specialization: string, department: string, experience: string, photo: ?string}>
     */
    public static function getPublicStaffPayload(): array
    {
        if (! Schema::hasTable('employees')) {
            return [];
        }

        return Employee::with('department')
            ->where('is_active', true)
            ->whereIn('staff_type', ['lab_staff', 'non_teaching'])
            ->orderBy('id')
            ->get()
            ->map(function (Employee $employee): array {
                $department = $employee->department?->dept_name
                    ?? ($employee->specialization ?: 'Department of Pharmacy');
                $parts = preg_split('/\s+/', trim((string) $employee->name)) ?: [];
                $initials = '';

                foreach (array_slice($parts, 0, 2) as $part) {
                    $initials .= Str::upper(Str::substr($part, 0, 1));
                }

                return [
                    'name' => $employee->name,
                    'initials' => $initials ?: 'ST',
                    'position' => $employee->designation ?: 'Staff Member',
                    'staffType' => $employee->staff_type === 'lab_staff' ? 'Laboratory Staff' : 'Support Staff',
                    'qualification' => $employee->qualification ?: '-',
                    'specialization' => $employee->specialization ?: $department,
                    'department' => $department,
                    'experience' => ($employee->experience_years ?? 0).' yrs',
                    'photo' => $employee->photo ? ltrim($employee->photo, '/') : null,
                ];
            })
            ->values()
            ->all();
    }

    private static function resolveFacultyCategory(string $deptName, ?string $designation): string
    {
        $haystack = Str::lower($deptName.' '.($designation ?? ''));
        if (Str::contains($haystack, ['principal', 'director', 'hod', 'head'])) {
            return 'leadership';
        }
        if (Str::contains($haystack, 'pharmaceutics')) {
            return 'pharmaceutics';
        }
        if (Str::contains($haystack, 'pharmacology')) {
            return 'pharmacology';
        }
        if (Str::contains($haystack, 'pharmacognosy')) {
            return 'pharmacognosy';
        }
        if (Str::contains($haystack, ['chem', 'analysis'])) {
            return 'chemistry';
        }

        return 'pharmaceutics';
    }
}
