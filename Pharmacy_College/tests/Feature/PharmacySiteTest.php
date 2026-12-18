<?php

namespace Tests\Feature;

use App\Models\AdmissionEnquiry;
use App\Models\Batch;
use App\Models\Club;
use App\Models\CmsBlockItem;
use App\Models\CollegeNotification;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Department;
use App\Models\Employee;
use App\Models\HeroBanner;
use App\Models\LabItem;
use App\Models\LibraryBook;
use App\Models\Location;
use App\Models\NoticeEvent;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Task;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\ClubSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\FacultyDirectorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PharmacySiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_main_public_pages_render_successfully(): void
    {
        $routes = [
            '/', '/about', '/academics', '/achievements', '/admissions',
            '/alumni', '/career', '/clubs', '/contact', '/courses',
            '/departments', '/downloads', '/erp', '/faculty-detail',
            '/faculty', '/iqac', '/life-at-srgi', '/nirf', '/placement', '/research',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_life_at_srgi_page_shows_reference_content_and_fourteen_photos(): void
    {
        $response = $this->get('/life-at-srgi')
            ->assertOk()
            ->assertSee('Experience Learning Beyond Classrooms')
            ->assertSee('PANACHE – Techno-Cultural &amp; Management Fest', false)
            ->assertSee('Unforgettable Star Nights')
            ->assertSee('14 Photos');

        $this->assertSame(14, substr_count($response->getContent(), 'class="srgi-gallery-item"'));
        $response->assertSee(asset('assets/efe at SRGI/Photo Gallery.jpg'), false)
            ->assertSee(asset('assets/efe at SRGI/Lab.jpg'), false)
            ->assertSee(asset('assets/efe at SRGI/694fd5dbb009d.jpg'), false);
    }

    public function test_clubs_page_shows_all_twenty_nine_clubs_with_local_logos(): void
    {
        $this->seed(ClubSeeder::class);

        $response = $this->get('/clubs')
            ->assertOk()
            ->assertSee('Student Clubs')
            ->assertSee('Technical &amp; Math', false)
            ->assertSee('Explore club')
            ->assertSee('css/clubs.css');

        $content = $response->getContent();

        $this->assertSame(29, substr_count($content, 'class="srgi-club-card"'));
        $this->assertSame(29, substr_count($content, '/assets/SRGI Clubs/'));
        $response->assertSee(asset('assets/SRGI Clubs/Aryabhatt Club.jpg'), false)
            ->assertSee(asset('assets/SRGI Clubs/Tech Gamers Club.jpg'), false)
            ->assertSee(route('page.clubs.show', ['slug' => 'aryabhatta-club']), false);
    }

    public function test_all_club_pages_render_successfully(): void
    {
        $this->seed(ClubSeeder::class);

        $clubFiles = glob(resource_path('views/pages/clubs/*.blade.php'));
        $this->assertNotEmpty($clubFiles);

        foreach (Club::query()->pluck('slug') as $slug) {
            $this->get("/clubs/{$slug}")->assertOk();
        }

        foreach ($clubFiles as $file) {
            $slug = basename($file, '.blade.php');
            $this->get("/clubs/{$slug}")->assertOk();
        }
    }

    public function test_aryabhatta_club_page_shows_reference_details_and_modules(): void
    {
        $this->seed(ClubSeeder::class);

        $response = $this->get('/clubs/aryabhatta-club')
            ->assertOk()
            ->assertSee(asset('assets/SRGI Clubs/Aryabhatt Club.jpg'), false)
            ->assertSee('Technical &amp; Math', false)
            ->assertSee('Department of Mathematics')
            ->assertSee('Making Mathematics Engaging, Logical &amp; Real-World Oriented', false)
            ->assertSee('Objectives of Aryabhatta Club')
            ->assertSee('Skill Development &amp; Strategic Planning', false)
            ->assertSee('Key Aryabhatta Activities &amp; Modules', false)
            ->assertSee('Primary Grades')
            ->assertSee('Secondary Grades')
            ->assertSee('Applied Mathematics')
            ->assertSee('Interactive Competitions')
            ->assertSee('Competitions &amp; Games', false)
            ->assertSee('Math Scavenger Hunts');

        $this->assertSame(
            3,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );
    }

    public function test_athlete_club_page_shows_reference_program_and_athletics_events(): void
    {
        $this->seed(ClubSeeder::class);

        $this->get('/clubs/athlete-club')
            ->assertOk()
            ->assertSee(asset('assets/SRGI Clubs/Athlete Club.jpg'), false)
            ->assertSee('Department of Physical Education &amp; Sports', false)
            ->assertSee('Developing Fundamental Movement, Speed &amp; Athletic Excellence', false)
            ->assertSee('Structure of Club Activities')
            ->assertSee('Regular Training Sessions (Technique, Fitness &amp; Speed)', false)
            ->assertSee('Track Events')
            ->assertSee('Race Walking:')
            ->assertSee('Jumping &amp; Elevation', false)
            ->assertSee('Javelin &amp; Discus', false)
            ->assertSee('Trail &amp; Cross Country', false);
    }

    public function test_cinematic_club_page_shows_reference_focus_and_activities(): void
    {
        $this->seed(ClubSeeder::class);

        $response = $this->get('/clubs/cinematic-club')
            ->assertOk()
            ->assertSee(asset('assets/SRGI Clubs/Cinematic Club.jpg'), false)
            ->assertSee('Department of Media &amp; Film Studies', false)
            ->assertSee('Core Focus Spectrum')
            ->assertSee('Curated Screenings')
            ->assertSee('Film Production')
            ->assertSee('Cinematography')
            ->assertSee('Digital Editing')
            ->assertSee('Industry Masterclasses')
            ->assertSee('Core Cinematic Club Activities')
            ->assertSee('Cinephile Forum')
            ->assertSee('Creative Studio')
            ->assertSee('Technical Labs')
            ->assertSee('Interactive Arena')
            ->assertSee('Industry Interface')
            ->assertSee('Critique &amp; Special Events', false)
            ->assertSee('Film Review Writing')
            ->assertSee('DaVinci Resolve')
            ->assertSee('Movie Trivia Quizzes')
            ->assertSee('Film Festival Submissions');

        $this->assertSame(
            6,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );
    }

    public function test_corporate_club_page_shows_reference_focus_and_business_activities(): void
    {
        $this->seed(ClubSeeder::class);

        $response = $this->get('/clubs/corporate-club')
            ->assertOk()
            ->assertSee(asset('assets/SRGI Clubs/Corporate Club.jpg'), false)
            ->assertSee('Department of Management Studies')
            ->assertSee('Practical Entrepreneurship, Leadership &amp; Financial Mastery', false)
            ->assertSee('Core Focus Spectrum')
            ->assertSee('Marketing Strategy')
            ->assertSee('FinTech')
            ->assertSee('Stock Trading')
            ->assertSee('Executive Leadership')
            ->assertSee('Key Business &amp; Corporate Activities', false)
            ->assertSee('Startups &amp; Ventures', false)
            ->assertSee('Strategy &amp; Branding', false)
            ->assertSee('FinTech &amp; Markets', false)
            ->assertSee('Executive Leadership')
            ->assertSee('Market Day / Trade Fairs')
            ->assertSee('Diamond Challenge format')
            ->assertSee('Financial Literacy Workshops')
            ->assertSee('Simulated Internships')
            ->assertSee('Business Magazine / Digest');

        $this->assertSame(
            4,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );
    }

    public function test_creativity_club_page_shows_reference_focus_and_creative_disciplines(): void
    {
        $this->seed(ClubSeeder::class);

        $response = $this->get('/clubs/creativity-club')
            ->assertOk()
            ->assertSee(asset('assets/SRGI Clubs/Creativity Club.jpg'), false)
            ->assertSee('Department of Fine Arts &amp; Innovation', false)
            ->assertSee('Igniting Imagination, Self-Expression &amp; Out-of-the-Box Thinking', false)
            ->assertSee('Core Focus Ecosystem')
            ->assertSee('Arts &amp; Crafts', false)
            ->assertSee('STEM &amp; Design Thinking', false)
            ->assertSee('Performing Arts')
            ->assertSee('Eco-Creativity &amp; Innovation', false)
            ->assertSee('Key Creative Disciplines &amp; Modules', false)
            ->assertSee('Visual Arts')
            ->assertSee('Design Thinking')
            ->assertSee('Eco-Friendly Arts')
            ->assertSee('Painting &amp; Drawing', false)
            ->assertSee('Polymer slime making')
            ->assertSee('shadow puppetry')
            ->assertSee('Recycled Paper Making');

        $this->assertSame(
            4,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );
    }

    public function test_club_seeder_persists_all_twenty_nine_directory_entries_and_is_repeatable(): void
    {
        $this->seed(ClubSeeder::class);
        $this->seed(ClubSeeder::class);

        $this->assertSame(29, Club::query()->count());

        $cinematicClub = Club::query()
            ->where('slug', 'cinematic-club')
            ->firstOrFail();

        $this->assertSame('Core Focus Spectrum', $cinematicClub->focus_badge);
        $this->assertSame('Curated Screenings', $cinematicClub->focus_areas[0]);
        $this->assertSame(6, count($cinematicClub->activities));
        $this->assertSame(3, count($cinematicClub->activities[0]['items']));
    }

    public function test_club_seeder_does_not_overwrite_dashboard_edits(): void
    {
        $this->seed(ClubSeeder::class);

        Club::query()
            ->where('slug', 'cinematic-club')
            ->update([
                'tagline' => 'Updated from the dashboard',
                'sort_order' => 20,
            ]);

        $this->seed(ClubSeeder::class);

        $this->assertSame(
            'Updated from the dashboard',
            Club::query()->where('slug', 'cinematic-club')->value('tagline')
        );
        $this->assertSame(
            20,
            Club::query()->where('slug', 'cinematic-club')->value('sort_order')
        );
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_cv_raman_details_and_preserves_later_edits(): void
    {
        $this->seed(ClubSeeder::class);

        $cvRamanClub = Club::query()->where('slug', 'cv-raman-club')->firstOrFail();
        $cvRamanClub->update([
            'overview' => '',
            'activities' => [],
            'tagline' => '',
        ]);

        $this->seed(ClubSeeder::class);

        $cvRamanClub->refresh();
        $this->assertSame('Department of Applied Sciences & Innovation', $cvRamanClub->department);
        $this->assertSame('Core Focus Ecosystem', $cvRamanClub->focus_badge);
        $this->assertSame('Experimental Research', $cvRamanClub->focus_areas[0]);
        $this->assertSame(6, count($cvRamanClub->activities));
        $this->assertSame(
            'Water Bottle Rockets: Aerodynamics, pressurized propulsion modeling, and launch-altitude challenges.',
            $cvRamanClub->activities[1]['items'][0]['text']
        );

        $this->get('/clubs/cv-raman-club')
            ->assertOk()
            ->assertSee('Nurturing Scientific Temper, Curiosity &amp; Innovation', false)
            ->assertSee('Key CV Raman Science Activities')
            ->assertSee('National Science Day')
            ->assertSee('Water Bottle Rockets')
            ->assertSee(asset('assets/SRGI Clubs/CV Raman Club.jpg'), false);

        $cvRamanClub->update(['tagline' => 'Updated from the dashboard']);
        $this->seed(ClubSeeder::class);

        $this->assertSame(
            'Updated from the dashboard',
            $cvRamanClub->fresh()->tagline
        );
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_dance_club_details_and_preserves_later_edits(): void
    {
        $this->seed(ClubSeeder::class);

        $danceClub = Club::query()->where('slug', 'dance-club')->firstOrFail();
        $danceClub->update([
            'overview' => '',
            'activities' => [],
            'tagline' => '',
        ]);

        $this->seed(ClubSeeder::class);

        $danceClub->refresh();
        $this->assertSame('Rhythm, Expression & Movement', $danceClub->tagline);
        $this->assertSame('Core Vision & Impact', $danceClub->overview_badge);
        $this->assertSame('Build confidence', $danceClub->focus_areas[0]);
        $this->assertSame(3, count($danceClub->activities));
        $this->assertSame(
            'Glow Stick / Blacklight Party: Enjoy a themed party with glow-in-the-dark paint or accessories.',
            $danceClub->activities[2]['items'][0]['text']
        );
        $this->assertTrue($danceClub->activities[2]['items'][0]['featured']);

        $response = $this->get('/clubs/dance-club')
            ->assertOk()
            ->assertSee('Top Dance Club Activities')
            ->assertSee('Fun &amp; Interactive Games', false)
            ->assertSee('Choreography Workshops')
            ->assertSee('Glow Stick / Blacklight Party')
            ->assertSee(asset('assets/SRGI Clubs/Dance Club.jpg'), false);

        $this->assertSame(
            3,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );

        $danceClub->update(['tagline' => 'Updated from the dashboard']);
        $this->seed(ClubSeeder::class);

        $this->assertSame('Updated from the dashboard', $danceClub->fresh()->tagline);
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_drama_club_details_and_preserves_later_edits(): void
    {
        $this->seed(ClubSeeder::class);

        $dramaClub = Club::query()->where('slug', 'drama-club')->firstOrFail();
        $dramaClub->update([
            'overview' => '',
            'activities' => [],
            'tagline' => '',
        ]);

        $this->seed(ClubSeeder::class);

        $dramaClub->refresh();
        $this->assertSame('Theatrical Arts & Creative Expression', $dramaClub->tagline);
        $this->assertSame('Core Purpose & Community', $dramaClub->overview_badge);
        $this->assertSame('Develop theatrical skills', $dramaClub->focus_areas[0]);
        $this->assertSame(3, count($dramaClub->activities));
        $this->assertSame(
            'Technical Workshops: Learn set design, makeup, costume design, lighting, and sound.',
            $dramaClub->activities[2]['items'][2]['text']
        );
        $this->assertTrue($dramaClub->activities[2]['items'][2]['featured']);

        $response = $this->get('/clubs/drama-club')
            ->assertOk()
            ->assertSee('Drama Club Activities')
            ->assertSee('Performances &amp; Production', false)
            ->assertSee('Street Plays (Nukkad Natak)')
            ->assertSee('Voice &amp; Diction Training', false)
            ->assertSee('Technical Workshops')
            ->assertSee(asset('assets/SRGI Clubs/Drama Club.jpg'), false);

        $this->assertSame(
            3,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );

        $dramaClub->update(['tagline' => 'Updated from the dashboard']);
        $this->seed(ClubSeeder::class);

        $this->assertSame('Updated from the dashboard', $dramaClub->fresh()->tagline);
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_entrepreneurs_club_details_and_preserves_later_edits(): void
    {
        $this->seed(ClubSeeder::class);

        $entrepreneursClub = Club::query()->where('slug', 'entrepreneurs-club')->firstOrFail();
        $entrepreneursClub->update([
            'overview' => '',
            'activities' => [],
            'tagline' => '',
        ]);

        $this->seed(ClubSeeder::class);

        $entrepreneursClub->refresh();
        $this->assertSame('Centre for Innovation & Enterprise', $entrepreneursClub->department);
        $this->assertSame('Focus Ecosystem', $entrepreneursClub->focus_badge);
        $this->assertSame('Ideation and problem discovery', $entrepreneursClub->focus_areas[0]);
        $this->assertSame(3, count($entrepreneursClub->activities));
        $this->assertSame(
            'Campus Pitch Tank / Shark Tank: Present ventures to angel investors, venture capitalists, and CXOs.',
            $entrepreneursClub->activities[1]['items'][0]['text']
        );
        $this->assertTrue($entrepreneursClub->activities[2]['items'][0]['featured']);

        $response = $this->get('/clubs/entrepreneurs-club')
            ->assertOk()
            ->assertSee('Ideate, Innovate &amp; Launch Breakthrough Ventures', false)
            ->assertSee('Key Entrepreneurs Club Activities')
            ->assertSee('Business Model Canvas (BMC)')
            ->assertSee('Campus Pitch Tank / Shark Tank')
            ->assertSee('48-Hour Startup Hackathons')
            ->assertSee(asset('assets/SRGI Clubs/Entrepreneurs Club.jpg'), false);

        $this->assertSame(
            3,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );

        $entrepreneursClub->update(['tagline' => 'Updated from the dashboard']);
        $this->seed(ClubSeeder::class);

        $this->assertSame('Updated from the dashboard', $entrepreneursClub->fresh()->tagline);
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_event_management_details_and_preserves_later_edits(): void
    {
        $this->seed(ClubSeeder::class);

        $eventManagementClub = Club::query()->where('slug', 'event-management-club')->firstOrFail();
        $eventManagementClub->update([
            'overview' => '',
            'activities' => [],
            'tagline' => '',
        ]);

        $this->seed(ClubSeeder::class);

        $eventManagementClub->refresh();
        $this->assertSame('Operational Portfolio', $eventManagementClub->activities_badge);
        $this->assertSame('Fundraising & social impact', $eventManagementClub->focus_areas[2]);
        $this->assertSame(6, count($eventManagementClub->activities));
        $this->assertSame(
            'Workshops & Seminars: Practice event budgeting, vendor negotiation, crisis control, time management, and networking.',
            $eventManagementClub->activities[0]['items'][0]['text']
        );
        $this->assertTrue($eventManagementClub->activities[2]['items'][0]['featured']);

        $response = $this->get('/clubs/event-management-club')
            ->assertOk()
            ->assertSee('Popular Event Management Club Activities')
            ->assertSee('Professional &amp; Educational', false)
            ->assertSee('Fundraising &amp; Social Impact', false)
            ->assertSee('Virtual &amp; Hybrid Formats', false)
            ->assertSee('Post-Event Audits &amp; Analytics', false)
            ->assertSee(asset('assets/SRGI Clubs/Event Management Club.jpg'), false);

        $this->assertSame(
            6,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );

        $eventManagementClub->update(['tagline' => 'Updated from the dashboard']);
        $this->seed(ClubSeeder::class);

        $this->assertSame('Updated from the dashboard', $eventManagementClub->fresh()->tagline);
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_food_and_nutrition_club_details_and_preserves_later_edits(): void
    {
        $this->seed(ClubSeeder::class);

        $foodAndNutritionClub = Club::query()->where('slug', 'food-and-nutrition-club')->firstOrFail();
        $foodAndNutritionClub->update([
            'overview' => '',
            'activities' => [],
            'tagline' => '',
        ]);

        $this->seed(ClubSeeder::class);

        $foodAndNutritionClub->refresh();
        $this->assertSame('Promoting Healthy Eating, Culinary Skills & Nutritional Awareness', $foodAndNutritionClub->tagline);
        $this->assertSame('Hands-on Learning & Healthy Living', $foodAndNutritionClub->overview_badge);
        $this->assertSame('Designed to be flexible for various age groups', $foodAndNutritionClub->focus_areas[0]);
        $this->assertSame(5, count($foodAndNutritionClub->activities));
        $this->assertSame(
            'Nutrition Relay / Hopscotch: Classifying food items into groups (Grains, Fruits, Vegetables, Protein, Dairy) while engaging in physical activity.',
            $foodAndNutritionClub->activities[0]['items'][0]['text']
        );
        $this->assertTrue($foodAndNutritionClub->activities[2]['items'][0]['featured']);

        $response = $this->get('/clubs/food-and-nutrition-club')
            ->assertOk()
            ->assertSee('Food &amp; Nutrition Club Activities', false)
            ->assertSee('Interactive Nutrition Games')
            ->assertSee('Culinary Skills &amp; Food Exploration', false)
            ->assertSee('Educational &amp; Practical Activities', false)
            ->assertSee('Community Engagement')
            ->assertSee('Activity Ideas by Theme')
            ->assertSee(asset('assets/SRGI Clubs/Food and Nutrition Club.jpg'), false);

        $this->assertSame(
            5,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );

        $foodAndNutritionClub->update(['tagline' => 'Updated from the dashboard']);
        $this->seed(ClubSeeder::class);

        $this->assertSame('Updated from the dashboard', $foodAndNutritionClub->fresh()->tagline);
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_humour_club_details_and_preserves_later_edits(): void
    {
        $this->seed(ClubSeeder::class);

        $humourClub = Club::query()->where('slug', 'humour-club')->firstOrFail();
        $humourClub->update([
            'overview' => '',
            'activities' => [],
            'tagline' => '',
        ]);

        $this->seed(ClubSeeder::class);

        $humourClub->refresh();
        $this->assertSame('Stand-Up, Improv & Creative Expression', $humourClub->tagline);
        $this->assertSame('De-Stress, Express Creativity & Build Community', $humourClub->overview_badge);
        $this->assertSame(4, count($humourClub->activities));
        $this->assertSame(
            'Regular, low-pressure opportunities for students to perform stand-up routines.',
            $humourClub->activities[0]['items'][0]['text']
        );
        $this->assertTrue($humourClub->activities[2]['items'][0]['featured']);

        $response = $this->get('/clubs/humour-club')
            ->assertOk()
            ->assertSee('Typical Activities and Events')
            ->assertSee('Open Mics &amp; Comedy Nights', false)
            ->assertSee('Laughter Yoga Sessions')
            ->assertSee('Workshops &amp; Competitions', false)
            ->assertSee('Social Media Content')
            ->assertSee(asset('assets/SRGI Clubs/Humour Club.jpg'), false);

        $this->assertSame(
            4,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );

        $humourClub->update(['tagline' => 'Updated from the dashboard']);
        $this->seed(ClubSeeder::class);

        $this->assertSame('Updated from the dashboard', $humourClub->fresh()->tagline);
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_innovation_club_details_and_preserves_later_edits(): void
    {
        $this->seed(ClubSeeder::class);

        $innovationClub = Club::query()->where('slug', 'innovation-club')->firstOrFail();
        $innovationClub->update([
            'overview' => '',
            'activities' => [],
            'tagline' => '',
        ]);

        $this->seed(ClubSeeder::class);

        $innovationClub->refresh();
        $this->assertSame('Creativity, Prototyping & Entrepreneurship', $innovationClub->tagline);
        $this->assertSame('Fostering Creative Thinkers & Technical Innovation', $innovationClub->overview_badge);
        $this->assertSame(8, count($innovationClub->activities));
        $this->assertSame(
            'Hosting regular sessions to generate new concepts and solve challenges.',
            $innovationClub->activities[0]['items'][0]['text']
        );
        $this->assertTrue($innovationClub->activities[3]['items'][0]['featured']);

        $response = $this->get('/clubs/innovation-club')
            ->assertOk()
            ->assertSee('Core Activities of Innovation Club')
            ->assertSee('Ideation &amp; Brainstorming', false)
            ->assertSee('Competitions &amp; Hackathons', false)
            ->assertSee('Industry &amp; Expert Interaction', false)
            ->assertSee('Startup Mentorship')
            ->assertSee(asset('assets/SRGI Clubs/Innovation Club.jpg'), false);

        $this->assertSame(
            8,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );

        $innovationClub->update(['tagline' => 'Updated from the dashboard']);
        $this->seed(ClubSeeder::class);

        $this->assertSame('Updated from the dashboard', $innovationClub->fresh()->tagline);
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_instrumental_club_details_and_preserves_later_edits(): void
    {
        $this->seed(ClubSeeder::class);

        $instrumentalClub = Club::query()->where('slug', 'instrumental-club')->firstOrFail();
        $instrumentalClub->update([
            'overview' => '',
            'activities' => [],
            'tagline' => '',
        ]);

        $this->seed(ClubSeeder::class);

        $instrumentalClub->refresh();
        $this->assertSame('Musical Skill, Ensemble Harmony & Relaxation', $instrumentalClub->tagline);
        $this->assertSame('Fostering Musical Craft & Ensemble Harmony', $instrumentalClub->overview_badge);
        $this->assertSame(6, count($instrumentalClub->activities));
        $this->assertSame(
            'Forming bands, orchestras, string ensembles, percussion groups, or jazz ensembles.',
            $instrumentalClub->activities[0]['items'][0]['text']
        );
        $this->assertTrue($instrumentalClub->activities[3]['items'][0]['featured']);

        $response = $this->get('/clubs/instrumental-club')
            ->assertOk()
            ->assertSee('Common Instrumental Activities &amp; Events', false)
            ->assertSee('Performance Groups')
            ->assertSee('Cultural &amp; Folk Music', false)
            ->assertSee('Recording &amp; Technical Skills', false)
            ->assertSee(asset('assets/SRGI Clubs/Instrumental Club.jpg'), false);

        $this->assertSame(
            6,
            substr_count($response->getContent(), 'class="club-pillar-item-card"')
        );

        $instrumentalClub->update(['tagline' => 'Updated from the dashboard']);
        $this->seed(ClubSeeder::class);

        $this->assertSame('Updated from the dashboard', $instrumentalClub->fresh()->tagline);
        $this->assertSame(29, Club::query()->count());
    }

    public function test_club_seeder_populates_and_renders_leadership_literature_marketing_and_media_clubs(): void
    {
        $this->seed(ClubSeeder::class);

        $expectedClubs = [
            'leadership-club' => [
                'activities_title' => 'Key Leadership Activities',
                'activity_count' => 6,
                'first_activity' => 'Organizing Events & Competitions',
                'first_item' => 'Students gain experience in project management, budgeting, and marketing',
                'logo_path' => 'assets/SRGI Clubs/Leadership Club.jpg',
            ],
            'literature-club' => [
                'activities_title' => 'Core Literary Club Activities',
                'activity_count' => 6,
                'first_activity' => 'Reading and Discussion',
                'first_item' => 'Book clubs, literature circles, reading aloud sessions, and author studies.',
                'logo_path' => 'assets/SRGI Clubs/Literature Club.jpg',
            ],
            'marketing-club' => [
                'activities_title' => 'Marketing Club Activities',
                'activity_count' => 4,
                'first_activity' => 'Creative and Advertising Activities',
                'first_item' => 'Ad-Mad Shows: Teams create and perform humorous or innovative advertisements',
                'logo_path' => 'assets/SRGI Clubs/Marketing Club.jpg',
            ],
            'media-club' => [
                'activities_title' => 'Core Media Club Activities',
                'activity_count' => 4,
                'first_activity' => 'Content Creation & Production',
                'first_item' => 'Short Film Making: Producing original short films and documentaries.',
                'logo_path' => 'assets/SRGI Clubs/Media Club.jpg',
            ],
        ];

        foreach ($expectedClubs as $slug => $expectedClub) {
            $club = Club::query()->where('slug', $slug)->firstOrFail();
            $this->assertSame($expectedClub['activity_count'], count($club->activities));
            $this->assertSame($expectedClub['activities_title'], $club->activities_title);
            $this->assertSame($expectedClub['logo_path'], $club->logo_path);

            $response = $this->get("/clubs/{$slug}")
                ->assertOk()
                ->assertSee($expectedClub['activities_title'])
                ->assertSee($expectedClub['first_activity'])
                ->assertSee($expectedClub['first_item']);

            $this->assertSame(
                $expectedClub['activity_count'],
                substr_count($response->getContent(), 'class="club-pillar-item-card"')
            );
        }

        Club::query()
            ->where('slug', 'media-club')
            ->update(['tagline' => 'Updated from the dashboard']);

        $this->seed(ClubSeeder::class);

        $this->assertSame(
            'Updated from the dashboard',
            Club::query()->where('slug', 'media-club')->value('tagline')
        );
    }

    public function test_club_seeder_populates_and_renders_six_additional_clubs(): void
    {
        $this->seed(ClubSeeder::class);

        $expectedClubs = [
            'meditation-club' => [
                'activities_title' => 'Meditation Club Activities',
                'activity_count' => 4,
                'first_activity' => 'Core Meditation Practices',
                'first_item' => 'Body Scan Meditation: Participants lie down and systematically bring awareness to different body parts',
                'logo_path' => 'assets/SRGI Clubs/Meditation Club.jpg',
            ],
            'research-and-analytics-club' => [
                'activities_title' => 'Core Activities of Analytics Clubs',
                'activity_count' => 6,
                'first_activity' => 'Workshops & Training',
                'first_item' => 'Conducting hands-on workshops on tools like Python, R, SQL, Tableau, Power BI, and Excel.',
                'logo_path' => 'assets/SRGI Clubs/Research and Analytic Club.jpg',
            ],
            'saksharta-club' => [
                'activities_title' => 'Saksharta Club Activities & Initiatives',
                'activity_count' => 6,
                'first_activity' => 'Voter Registration Drives',
                'first_item' => 'Organising help desks and awareness campaigns to assist eligible students in registering as voters.',
                'logo_path' => 'assets/SRGI Clubs/Saksharta Club.jpg',
            ],
            'sampurna-club' => [
                'activities_title' => 'Core Personality Development Activities',
                'activity_count' => 6,
                'first_activity' => 'Communication & Public Speaking',
                'first_item' => 'Training in spoken English, storytelling, debate, and seminars on professional etiquette.',
                'logo_path' => 'assets/SRGI Clubs/Sampurna Club.jpg',
            ],
            'singing-club' => [
                'activities_title' => 'Core Activities of Singing Club',
                'activity_count' => 6,
                'first_activity' => 'Vocal Training & Riyaz',
                'first_item' => 'Daily riyaz routines, pitch correction, breath control, and vocal range expansion exercises.',
                'logo_path' => 'assets/SRGI Clubs/Singing Club.jpg',
            ],
            'social-media-club' => [
                'activities_title' => 'Core Activities of Social Media Club',
                'activity_count' => 6,
                'first_activity' => 'Content Creation & Design',
                'first_item' => 'Graphic designing, reel creation, viral short-form video production, and storytelling across Instagram, YouTube, and LinkedIn.',
                'logo_path' => 'assets/SRGI Clubs/Social Media Club.jpg',
            ],
            'social-welfare-club' => [
                'activities_title' => 'Key Activities of Social Welfare Club',
                'activity_count' => 6,
                'first_activity' => 'Community Health and Service',
                'first_item' => 'Organizing free medical checkups, blood donation camps, and supporting local orphanages or shelters.',
                'logo_path' => 'assets/SRGI Clubs/Social Welfare Club.jpg',
            ],
            'sports-club' => [
                'activities_title' => 'Key Sports Club Activities',
                'activity_count' => 6,
                'first_activity' => 'Intramural & Inter-College Tournaments',
                'first_item' => 'Hosting competitions for cricket, football, basketball, and volleyball, as well as sports meets (e.g., Dr. Abdul Kalam Sports Fests).',
                'logo_path' => 'assets/SRGI Clubs/Sports Club.jpg',
            ],
            'sustainable-agriculture-club' => [
                'activities_title' => 'Key Activities of Sustainable Agriculture Club',
                'activity_count' => 6,
                'first_activity' => 'Organic Farming & Composting',
                'first_item' => 'Training in organic farming methods, vermicomposting, bio-fertilizers, and zero-budget natural farming practices.',
                'logo_path' => 'assets/SRGI Clubs/Sustainable Agriculture Club.jpg',
            ],
            'tech-gamers-club' => [
                'activities_title' => 'Core Activities of Tech Gamers Club',
                'activity_count' => 6,
                'first_activity' => 'E-sports and Tournaments',
                'first_item' => "Organizing inter-hostel or inter-college tournaments (Hostel Rivals & The King's Cup) for popular titles like Valorant, BGMI, League of Legends, and Tekken.",
                'logo_path' => 'assets/SRGI Clubs/Tech Gamers Club.jpg',
            ],
        ];

        foreach ($expectedClubs as $slug => $expectedClub) {
            $club = Club::query()->where('slug', $slug)->firstOrFail();
            $this->assertSame($expectedClub['activity_count'], count($club->activities));
            $this->assertSame($expectedClub['activities_title'], $club->activities_title);
            $this->assertSame($expectedClub['logo_path'], $club->logo_path);

            $response = $this->get("/clubs/{$slug}")
                ->assertOk()
                ->assertSee($expectedClub['activities_title'])
                ->assertSee($expectedClub['first_activity'])
                ->assertSee($expectedClub['first_item']);

            $this->assertSame(
                $expectedClub['activity_count'],
                substr_count($response->getContent(), 'class="club-pillar-item-card"')
            );
        }

        Club::query()
            ->where('slug', 'meditation-club')
            ->update(['tagline' => 'Updated from the dashboard']);

        $this->seed(ClubSeeder::class);

        $this->assertSame(
            'Updated from the dashboard',
            Club::query()->where('slug', 'meditation-club')->value('tagline')
        );
    }

    public function test_super_admin_can_create_edit_and_deactivate_a_club(): void
    {
        $role = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
        $admin = User::factory()->create([
            'role_id' => $role->id,
            'user_type' => 'admin',
            'is_active' => true,
        ]);

        $payload = $this->validClubInput();

        $this->actingAs($admin)
            ->get(route('admin.clubs.create'))
            ->assertOk()
            ->assertSee('Add Student Club');

        $this->actingAs($admin)
            ->post(route('admin.clubs.store'), $payload)
            ->assertRedirect(route('admin.clubs.index'))
            ->assertSessionHas('success');

        $club = Club::query()->where('slug', 'robotics-club')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.clubs.edit', $club))
            ->assertOk()
            ->assertSee('Edit Robotics Club');
        $this->assertSame(['Robotics', 'Automation'], $club->focus_areas);
        $this->assertSame(
            [
                ['text' => 'Build prototypes', 'featured' => true],
                ['text' => 'Enter competitions', 'featured' => true],
            ],
            $club->activities[0]['items']
        );

        $payload['name'] = 'Robotics & Innovation Club';
        $payload['slug'] = 'robotics-innovation-club';
        $payload['activities'][0]['items_text'] = "Build prototypes\n* Host demos";

        $this->actingAs($admin)
            ->put(route('admin.clubs.update', $club), $payload)
            ->assertRedirect(route('admin.clubs.index'));

        $club->refresh();
        $this->assertSame('Robotics & Innovation Club', $club->name);
        $this->assertSame('Host demos', $club->activities[0]['items'][1]['text']);

        $this->get('/clubs/robotics-innovation-club')
            ->assertOk()
            ->assertSee('Robotics &amp; Innovation Club', false)
            ->assertSee('Host demos');

        $this->actingAs($admin)
            ->patch(route('admin.clubs.status', $club))
            ->assertRedirect(route('admin.clubs.index'));

        $this->assertFalse($club->fresh()->is_active);
        $this->get('/clubs')->assertDontSee('Robotics &amp; Innovation Club', false);
        $this->get('/clubs/robotics-innovation-club')->assertNotFound();

        $this->actingAs($admin)
            ->get(route('admin.clubs.index'))
            ->assertOk()
            ->assertSee('Delete');

        $this->actingAs($admin)
            ->delete(route('admin.clubs.destroy', $club))
            ->assertRedirect(route('admin.clubs.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
    }

    public function test_non_super_admin_cannot_manage_clubs(): void
    {
        $role = Role::create(['name' => 'Faculty', 'slug' => 'faculty']);
        $faculty = User::factory()->create(['role_id' => $role->id]);
        $this->seed(ClubSeeder::class);
        $club = Club::query()->firstOrFail();

        $this->actingAs($faculty)
            ->get(route('admin.clubs.index'))
            ->assertForbidden();

        $this->actingAs($faculty)
            ->post(route('admin.clubs.store'), $this->validClubInput())
            ->assertForbidden();

        $this->actingAs($faculty)
            ->delete(route('admin.clubs.destroy', $club))
            ->assertForbidden();

        $this->assertDatabaseHas('clubs', ['id' => $club->id]);
    }

    public function test_club_form_rejects_invalid_slugs_and_unexpected_activity_fields(): void
    {
        $role = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
        $admin = User::factory()->create(['role_id' => $role->id]);
        $payload = $this->validClubInput();
        $payload['slug'] = 'Robotics Club';
        $payload['activities'][0]['is_active'] = true;

        $this->actingAs($admin)
            ->from(route('admin.clubs.create'))
            ->post(route('admin.clubs.store'), $payload)
            ->assertRedirect(route('admin.clubs.create'))
            ->assertSessionHasErrors(['slug', 'activities.0']);

        $this->assertDatabaseMissing('clubs', ['slug' => 'Robotics Club']);

        $payload = $this->validClubInput();
        $payload['activities'][0]['items_text'] = '* ';

        $this->actingAs($admin)
            ->from(route('admin.clubs.create'))
            ->post(route('admin.clubs.store'), $payload)
            ->assertRedirect(route('admin.clubs.create'))
            ->assertSessionHasErrors(['activities.0.items_text']);

        $payload = $this->validClubInput();
        $payload['logo_path'] = 'javascript:alert(1)';

        $this->actingAs($admin)
            ->from(route('admin.clubs.create'))
            ->post(route('admin.clubs.store'), $payload)
            ->assertRedirect(route('admin.clubs.create'))
            ->assertSessionHasErrors(['logo_path']);
    }

    public function test_public_faculty_api_only_lists_active_teaching_staff(): void
    {
        $faculty = Employee::create([
            'employee_code' => 'FAC-TEST-001',
            'name' => 'Active Faculty',
            'staff_type' => 'teaching',
            'is_active' => true,
        ]);

        Employee::create([
            'employee_code' => 'FAC-TEST-002',
            'name' => 'Active Lab Technician',
            'staff_type' => 'lab_staff',
            'is_active' => true,
        ]);

        Employee::create([
            'employee_code' => 'FAC-TEST-003',
            'name' => 'Inactive Faculty',
            'staff_type' => 'teaching',
            'is_active' => false,
        ]);

        $this->get('/faculty')
            ->assertOk()
            ->assertSee('Active Faculty')
            ->assertSee('Active Lab Technician')
            ->assertDontSee('Inactive Faculty');

        $this->getJson('/api/public/faculty')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => $faculty->name]);
    }

    public function test_admin_can_upload_faculty_photo_and_publish_updated_profile_details(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@pimrbhopal.ac.in')->firstOrFail();
        $department = Department::firstOrFail();
        $photoPath = null;

        try {
            $this->actingAs($admin)
                ->post('/admin/faculty', [
                    'employee_code' => 'PHOTO-TEST-001',
                    'name' => 'Dynamic Faculty Member',
                    'email' => 'dynamic.faculty@example.com',
                    'phone' => '9876543210',
                    'staff_type' => 'teaching',
                    'designation' => 'Assistant Professor',
                    'qualification' => 'M.Pharm, Ph.D.',
                    'specialization' => 'Pharmaceutics',
                    'department_id' => $department->id,
                    'experience_years' => 4,
                    'publications' => 5,
                    'patents' => 1,
                    'bio' => 'Dynamic profile biography.',
                    'is_active' => '1',
                    'photo_file' => UploadedFile::fake()->image('dynamic-faculty.png'),
                ])
                ->assertRedirect()
                ->assertSessionHasNoErrors();

            $employee = Employee::query()
                ->where('employee_code', 'PHOTO-TEST-001')
                ->firstOrFail();
            $photoPath = $employee->photo;

            $this->assertNotNull($photoPath);
            $this->assertStringStartsWith('uploads/faculty/', $photoPath);
            $this->assertFileExists(public_path($photoPath));

            $this->actingAs($admin)
                ->put("/admin/faculty/{$employee->id}", [
                    'employee_code' => $employee->employee_code,
                    'name' => 'Updated Dynamic Faculty',
                    'staff_type' => 'teaching',
                    'designation' => 'Associate Professor',
                    'qualification' => 'M.Pharm, Ph.D.',
                    'specialization' => 'Pharmacology',
                    'department_id' => $department->id,
                    'experience_years' => 6,
                    'publications' => 8,
                    'patents' => 2,
                    'bio' => 'Updated profile biography.',
                    'is_active' => '1',
                ])
                ->assertRedirect()
                ->assertSessionHasNoErrors();

            $this->assertDatabaseHas('employees', [
                'id' => $employee->id,
                'name' => 'Updated Dynamic Faculty',
                'photo' => $photoPath,
                'specialization' => 'Pharmacology',
                'publications' => 8,
                'patents' => 2,
                'bio' => 'Updated profile biography.',
            ]);

            $this->get('/faculty')
                ->assertOk()
                ->assertSee('Updated Dynamic Faculty')
                ->assertSee(asset($photoPath), false);

            $this->getJson('/api/public/faculty')
                ->assertOk()
                ->assertJsonFragment([
                    'name' => 'Updated Dynamic Faculty',
                    'photo' => $photoPath,
                    'specialization' => 'Pharmacology',
                    'bio' => 'Updated profile biography.',
                ]);
        } finally {
            if ($photoPath !== null && File::exists(public_path($photoPath))) {
                File::delete(public_path($photoPath));
            }
        }
    }

    public function test_faculty_directory_seeder_is_repeatable_and_populates_the_reference_list(): void
    {
        $this->seed(FacultyDirectorySeeder::class);
        $this->seed(FacultyDirectorySeeder::class);

        $this->getJson('/api/public/faculty')
            ->assertOk()
            ->assertJsonCount(22)
            ->assertJsonPath('0.name', 'Dr. Vivek Tomar')
            ->assertJsonFragment([
                'name' => 'Dr. Vivek Tomar',
                'photo' => 'assets/faculty/dr_vivek_tomar.png',
            ]);
    }

    public function test_legacy_html_urls_redirect_cleanly(): void
    {
        $this->get('/index.html')->assertStatus(301)->assertRedirect('/');
        $this->get('/about.html')->assertStatus(301)->assertRedirect('/about');
        $this->get('/clubs/aryabhatta-club.html')->assertStatus(301)->assertRedirect('/clubs/aryabhatta-club');
    }

    public function test_enquiry_and_contact_forms_persist_to_database(): void
    {
        $this->postJson('/enquiries', [
            'student_name' => 'Aman Verma',
            'phone' => '9876543210',
            'email' => 'aman@example.com',
            'course_name' => 'B.Pharm',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('admission_enquiries', [
            'student_name' => 'Aman Verma',
            'course_name' => 'B.Pharm',
            'status' => 'new',
        ]);

        $this->postJson('/contact', [
            'name' => 'Priya Singh',
            'phone' => '9123456789',
            'email' => 'priya@example.com',
            'message' => 'Need hostel details for D.Pharm.',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Priya Singh',
            'email' => 'priya@example.com',
        ]);
    }

    public function test_pimr_pharmacy_dashboard_and_all_admin_modules_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/dashboard')->assertRedirect('/login');

        $admin = User::where('email', 'admin@pimrbhopal.ac.in')->firstOrFail();
        $student = Student::firstOrFail();

        $adminPages = [
            '/dashboard',
            '/admin/pending-tasks',
            '/admin/locations',
            '/admin/departments',
            '/admin/courses',
            '/admin/clubs',
            '/admin/enquiries',
            '/admin/students',
            "/admin/students/{$student->id}/id-card",
            '/admin/faculty',
            '/admin/lab-inventory',
            '/admin/library',
            '/admin/tasks',
            '/admin/tickets',
            '/admin/notices',
            '/admin/roles',
        ];

        foreach ($adminPages as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertSee('Manage Clubs')
            ->assertSee(route('admin.clubs.index'), false);

        $this->actingAs($admin)
            ->get('/admin/clubs')
            ->assertSee('Aryabhatta Club')
            ->assertSee('Athlete Club');

        // Verify enquiry status update + conversion to student
        $enquiry = AdmissionEnquiry::firstOrFail();
        $this->actingAs($admin)
            ->post("/admin/enquiries/{$enquiry->id}/convert")
            ->assertRedirect();

        $this->assertDatabaseHas('admission_enquiries', [
            'id' => $enquiry->id,
            'status' => 'admitted',
        ]);
        $this->assertDatabaseHas('students', [
            'enquiry_id' => $enquiry->id,
            'name' => $enquiry->student_name,
        ]);
    }

    public function test_notification_center_creates_reads_and_clears_alerts(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@pimrbhopal.ac.in')->firstOrFail();

        // Submitting a website enquiry pushes a live notification
        $this->postJson('/enquiries', [
            'student_name' => 'Riya Tiwari',
            'phone' => '9876501234',
            'email' => 'riya@example.com',
            'course_name' => 'D.Pharm',
        ])->assertOk();

        $this->assertDatabaseHas('college_notifications', [
            'type' => 'enquiry',
            'title' => 'New Lead: Riya Tiwari',
            'read_at' => null,
        ]);

        // Fetch JSON feed
        $feed = $this->actingAs($admin)->getJson('/admin/notifications')->assertOk();
        $firstId = $feed->json('items.0.id');
        $initialAll = $feed->json('counts.all');
        $this->assertGreaterThan(0, $feed->json('unread_count'));
        $this->assertSame($feed->json('unread_count'), $initialAll);

        // Mark single notification read
        $this->actingAs($admin)
            ->postJson("/admin/notifications/{$firstId}/read")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertNotNull(CollegeNotification::findOrFail($firstId)->read_at);

        $afterSingleFeed = $this->actingAs($admin)->getJson('/admin/notifications')->assertOk();
        $this->assertSame($initialAll - 1, $afterSingleFeed->json('counts.all'));

        // Mark all read
        $this->actingAs($admin)
            ->postJson('/admin/notifications/read-all')
            ->assertOk()
            ->assertJson(['success' => true, 'unread_count' => 0]);

        $afterAllFeed = $this->actingAs($admin)->getJson('/admin/notifications')->assertOk();
        $this->assertSame(0, $afterAllFeed->json('counts.all'));
        $this->assertSame(0, $afterAllFeed->json('counts.enquiry'));

        // Clear read notifications
        $this->actingAs($admin)
            ->deleteJson('/admin/notifications/clear-read')
            ->assertOk()
            ->assertJson(['success' => true, 'unread_count' => 0]);
    }

    public function test_roles_and_permissions_console_supports_crud_and_cloning(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@pimrbhopal.ac.in')->firstOrFail();
        $superAdminRole = Role::where('slug', 'super-admin')->firstOrFail();

        // Render Roles & Access Governance console
        $this->actingAs($admin)->get('/admin/roles')
            ->assertOk()
            ->assertSee('Roles &amp; Access Governance (RBAC)', false)
            ->assertSee('Role Directory');

        // Create role cloned from super-admin
        $this->actingAs($admin)->post('/admin/roles', [
            'name' => 'Exam Controller',
            'clone_from_role_id' => $superAdminRole->id,
        ])->assertRedirect();

        $examRole = Role::where('slug', 'exam-controller')->firstOrFail();
        $this->assertSame($superAdminRole->permissions()->count(), $examRole->permissions()->count());

        // Rename role and update subset of permissions
        $this->actingAs($admin)->put("/admin/roles/{$examRole->id}", [
            'name' => 'Chief Exam Controller',
        ])->assertRedirect();

        $examRole->refresh();
        $this->assertSame('Chief Exam Controller', $examRole->name);

        $firstPermId = Permission::firstOrFail()->id;
        $this->actingAs($admin)->post("/admin/roles/{$examRole->id}/permissions", [
            'permissions' => [$firstPermId],
        ])->assertRedirect();

        $this->assertSame([$firstPermId], $examRole->permissions()->pluck('permissions.id')->all());

        // Delete unassigned custom role cleanly
        $this->actingAs($admin)->delete("/admin/roles/{$examRole->id}")->assertRedirect();
        $this->assertDatabaseMissing('roles', ['id' => $examRole->id]);
    }

    public function test_admin_entries_immediately_appear_on_public_website(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@pimrbhopal.ac.in')->firstOrFail();
        $dept = Department::firstOrFail();

        // 1. Add a new Lab AND a new Campus Block in Admin Locations
        $this->actingAs($admin)->post('/admin/locations', [
            'name' => 'Biotech Drug Discovery Lab',
            'code' => 'LAB-BIO-99',
            'location_type' => 'laboratory',
            'capacity' => 40,
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/locations', [
            'name' => 'Clinical Pharmacy Wing',
            'code' => 'BLK-99',
            'location_type' => 'campus_block',
            'capacity' => 120,
        ])->assertRedirect();

        // 2. Add a new Department in Admin Departments
        $this->actingAs($admin)->post('/admin/departments', [
            'dept_name' => 'Clinical Pharmacology Wing',
            'dept_code' => 'CPW',
        ])->assertRedirect();

        // 3. Add a new Course in Admin Courses
        $this->actingAs($admin)->post('/admin/courses', [
            'name' => 'Master of Pharmacy Pharmaceutics',
            'short_name' => 'M.Pharm Test',
            'code' => 'MP-901',
            'duration_years' => 2,
            'total_semesters' => 4,
            'intake_capacity' => 18,
            'affiliation' => 'RGPV Bhopal',
            'approval_body' => 'PCI New Delhi',
        ])->assertRedirect();

        // 4. Add a new Faculty member in Admin Faculty
        $this->actingAs($admin)->post('/admin/faculty', [
            'employee_code' => 'PIMR-FAC-099',
            'name' => 'Dr. Ananya Sharma',
            'email' => 'ananya.sharma@pimrbhopal.ac.in',
            'staff_type' => 'teaching',
            'designation' => 'Associate Professor',
            'qualification' => 'M.Pharm, Ph.D.',
            'department_id' => $dept->id,
            'experience_years' => 9,
        ])->assertRedirect()->assertSessionHasNoErrors();

        // 5. Publish a new Notice in Admin Notices
        $this->actingAs($admin)->post('/admin/notices', [
            'title' => 'GPAT 2027 Orientation Session Scheduled',
            'event_type' => 'seminar',
            'description' => 'Mandatory orientation for final year B.Pharm students.',
            'is_public' => 1,
        ])->assertRedirect();

        $createdCourse = Course::where('code', 'MP-901')->firstOrFail();
        $createdCourseBatch = Batch::where('course_id', $createdCourse->id)->firstOrFail();
        $createdLab = Location::where('code', 'LAB-BIO-99')->firstOrFail();

        // 6. Add a new Subject under the created Course
        $this->actingAs($admin)->post('/admin/subjects', [
            'course_id' => $createdCourse->id,
            'department_id' => $dept->id,
            'semester_no' => 1,
            'subject_code' => 'MP101T',
            'subject_name' => 'Modern Pharmaceutics Delivery',
            'subject_type' => 'theory',
            'credits' => 4,
        ])->assertRedirect()->assertSessionHasNoErrors();

        // 7. Add a new Book in Admin Digital Library
        $this->actingAs($admin)->post('/admin/library', [
            'isbn' => '978-81-8445-999-1',
            'title' => 'Remington Science and Practice of Pharmacy',
            'author' => 'Loyd V. Allen Jr.',
            'publisher' => 'Pharmaceutical Press',
            'course_id' => $createdCourse->id,
            'total_copies' => 12,
            'shelf_location' => 'RACK-A1',
            'is_digital' => 1,
            'digital_url' => 'https://example.com/remington-ebook',
        ])->assertRedirect()->assertSessionHasNoErrors();

        // 8. Add a new Instrument in Admin Lab Inventory
        $this->actingAs($admin)->post('/admin/lab-inventory', [
            'location_id' => $createdLab->id,
            'department_id' => $dept->id,
            'item_code' => 'INS-HPLC-99',
            'name' => 'Gradient HPLC Analytical System',
            'category' => 'instrument',
            'quantity' => 2,
            'unit' => 'units',
            'min_stock_alert' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        // 9. Enroll a new Student in Admin Students and verify Student Count updates live on Home
        $beforeStudentsCount = Student::count();
        $this->actingAs($admin)->post('/admin/students', [
            'name' => 'Karan Malhotra',
            'course_id' => $createdCourse->id,
            'batch_id' => $createdCourseBatch->id,
            'current_semester' => 1,
            'phone' => '9876543201',
            'email' => 'karan.malhotra@example.com',
            'admission_date' => now()->toDateString(),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $expectedStudents = $beforeStudentsCount + 1;

        // 10. Submit an Enquiry from public website against the newly added Course & verify in Admin Enquiries
        $this->postJson('/enquiries', [
            'student_name' => 'Sneha Dubey',
            'phone' => '9876509988',
            'email' => 'sneha.dubey@example.com',
            'course_name' => 'M.Pharm Test',
        ])->assertOk()->assertJson(['success' => true]);

        $this->actingAs($admin)->get('/admin/enquiries')
            ->assertOk()
            ->assertSee('Sneha Dubey')
            ->assertSee('M.Pharm Test');

        // Verify ALL newly added entries appear immediately across public website pages
        $this->get('/')
            ->assertOk()
            ->assertSee('Biotech Drug Discovery Lab')
            ->assertSee('Master of Pharmacy Pharmaceutics')
            ->assertSee('Dr. Ananya Sharma')
            ->assertSee('GPAT 2027 Orientation Session Scheduled')
            ->assertSee($expectedStudents.'+');

        $this->get('/courses')
            ->assertOk()
            ->assertSee('Master of Pharmacy Pharmaceutics')
            ->assertSee('MP-901')
            ->assertSee('Modern Pharmaceutics Delivery');

        $this->get('/departments')
            ->assertOk()
            ->assertSee('Clinical Pharmacology Wing')
            ->assertSee('Biotech Drug Discovery Lab')
            ->assertSee('Clinical Pharmacy Wing')
            ->assertSee('Gradient HPLC Analytical System');

        $this->get('/academics')
            ->assertOk()
            ->assertSee('Modern Pharmaceutics Delivery')
            ->assertSee('Remington Science and Practice of Pharmacy')
            ->assertSee('Gradient HPLC Analytical System');

        $this->get('/admissions')
            ->assertOk()
            ->assertSee('Master of Pharmacy Pharmaceutics')
            ->assertSee('Submit Admission Enquiry');

        $this->get('/downloads')
            ->assertOk()
            ->assertSee('GPAT 2027 Orientation Session Scheduled')
            ->assertSee('Remington Science and Practice of Pharmacy');

        $this->get('/faculty')
            ->assertOk()
            ->assertSee('Dr. Ananya Sharma');

        $this->getJson('/api/public/faculty')
            ->assertOk()
            ->assertJsonCount(Employee::where('is_active', true)->where('staff_type', 'teaching')->count())
            ->assertJsonFragment(['name' => 'Dr. Ananya Sharma']);
    }

    public function test_website_cms_updates_hero_about_placement_and_testimonials_live(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@pimrbhopal.ac.in')->firstOrFail();

        $this->actingAs($admin)->get('/admin/website-cms')
            ->assertOk()
            ->assertSee('Website CMS');

        // 1. Add a new Hero Banner (including a >255 char image URL) and verify save popup renders
        $longUrl = 'https://example.com/'.str_repeat('a', 300).'.jpg';
        $this->actingAs($admin)->followingRedirects()->post('/admin/website-cms/banners', [
            'subtitle' => 'New Campus Drive 2026',
            'title' => 'Global Pharma Research Summit',
            'description' => 'National symposium hosted by PIMR Pharmacy.',
            'image_url' => $longUrl,
            'features' => 'PCI Recognized, Live Labs',
            'primary_btn_label' => 'Register Now',
            'primary_btn_url' => '/admissions',
            'is_active' => 1,
        ])->assertOk()
            ->assertSee('globalFlashModal', false)
            ->assertSee('Swal.fire', false)
            ->assertSee('Hero banner added and published live.');

        // 2. Save About & Leadership Settings
        $this->actingAs($admin)->post('/admin/website-cms/about', [
            'about_heading' => 'PIMR Pharmacy Flagship Hub',
            'about_subheading' => 'Innovative Pharma Education',
            'about_para_1' => 'Updated institutional overview directly from CMS.',
            'about_years' => '20+',
            'about_pills' => 'PCI Accredited, ISO Quality',
            'chairman_name' => 'Dr. Davish Jain',
            'chairman_role' => 'Chairman',
            'chairman_message' => 'Chairman CMS statement updated live.',
            'director_name' => 'Dr. Reenu Yadav',
            'director_role' => 'Principal & Professor',
            'director_message' => 'Director CMS message updated live.',
        ])->assertRedirect()->assertSessionHasNoErrors();

        // 3. Save Placement Metrics & Add Recruiter
        $this->actingAs($admin)->post('/admin/website-cms/placement', [
            'placement_rate' => '98%',
            'placement_rate_label' => 'Campus Placements',
            'placement_highest_pkg' => '₹14.0 LPA',
            'placement_partners_count' => '65+ Companies',
            'placement_training_title' => 'Industrial Cell',
            'placement_training_subtitle' => 'Pharma Visits',
            'placement_skills_title' => 'Career Readiness',
            'placement_skills_subtitle' => 'Mock Interviews',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/website-cms/recruiters', [
            'company_name' => 'Biocon Biologics',
            'package_info' => '₹8.4 LPA',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        // 4. Add a new Student Testimonial
        $this->actingAs($admin)->post('/admin/website-cms/testimonials', [
            'student_name' => 'Meera Kulkarni',
            'program_batch' => 'B.Pharm • Biocon Scholar',
            'quote' => 'The hands-on HPLC training made all the difference.',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        // 5. Update Home Sections (Why Choose Us, Approvals, Research Tabs & Overview, Campus Life)
        $this->actingAs($admin)->post('/admin/website-cms/home-sections', [
            'return_tab' => 'research_item',
            'research_heading' => 'Pharmaceutical R&D Cell',
            'research_description' => 'Live CMS research hub summary.',
            'research_btn_label' => 'Explore Research',
            'research_btn_url' => '/research',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/website-cms/blocks', [
            'section' => 'why_choose',
            'title' => 'AI Formulation Labs',
            'description' => 'Modern computational pharmacy facilities.',
            'icon' => 'fa-solid fa-microscope',
            'color_variant' => 'card-blue',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/website-cms/blocks', [
            'section' => 'approval',
            'title' => 'NAAC Accredited Pharmacy Wing',
            'badge' => 'National Recognition',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/website-cms/blocks', [
            'section' => 'research_item',
            'group_label' => 'Clinical Trials',
            'badge' => 'ICMR Collaboration',
            'title' => 'Herbal Drug Efficacy Study',
            'description' => 'Funded translational pharmacology study.',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/website-cms/blocks', [
            'section' => 'campus_life',
            'title' => 'Pharma Hackathon Club',
            'icon' => 'fa-solid fa-laptop-medical',
            'action_label' => 'Join Club',
            'action_url' => '/clubs',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        // Verify ALL updates appear live on Home (/), /about, and /placement
        $this->get('/')
            ->assertOk()
            ->assertSee('Global Pharma Research Summit')
            ->assertSee('PIMR Pharmacy Flagship Hub')
            ->assertSee('98%')
            ->assertSee('₹14.0 LPA')
            ->assertSee('Biocon Biologics')
            ->assertSee('Meera Kulkarni')
            ->assertSee('AI Formulation Labs')
            ->assertSee('NAAC Accredited Pharmacy Wing')
            ->assertSee('Pharmaceutical R&D Cell')
            ->assertSee('Clinical Trials')
            ->assertSee('Herbal Drug Efficacy Study')
            ->assertSee('Pharma Hackathon Club');

        $this->get('/about')
            ->assertOk()
            ->assertSee('PIMR Pharmacy Flagship Hub')
            ->assertSee('Updated institutional overview directly from CMS.')
            ->assertSee('Chairman CMS statement updated live.')
            ->assertSee('AI Formulation Labs');

        $this->get('/placement')
            ->assertOk()
            ->assertSee('98%')
            ->assertSee('₹14.0 LPA')
            ->assertSee('Biocon Biologics');

        // 6. Update Contact & Social Media Settings via Website CMS and verify live on /contact + layout
        $this->actingAs($admin)->get('/admin/website-cms?tab=contact')
            ->assertOk()
            ->assertSee('Save Contact &amp; Social', false);

        $this->actingAs($admin)->post('/admin/website-cms/contact', [
            'contact_banner_subtitle' => '24x7 Pharmacy Admission Desk',
            'contact_banner_title' => 'REACH SRGI PHARMACY',
            'contact_banner_tagline' => 'Live CMS Contact Tagline Updated.',
            'contact_helpline_label' => 'Admissions Desk :',
            'contact_helpline' => '+91 9111222333',
            'contact_tollfree' => '1800-123-7464',
            'contact_email' => 'admissions.cms@srgipharmacy.ac.in',
            'contact_general_email' => 'office.cms@srgipharmacy.ac.in',
            'contact_address' => 'New Pharmacy Academic Block, NH-75 Gwalior Road, Jhansi - 284419',
            'contact_map_url' => 'https://maps.google.com/?q=SRGI+Jhansi+Updated',
            'contact_map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!test-cms-embed',
            'contact_facebook_url' => 'https://facebook.com/srgipharmacy',
            'contact_instagram_url' => 'https://instagram.com/srgipharmacy',
            'contact_linkedin_url' => 'https://linkedin.com/school/srgipharmacy',
            'contact_youtube_url' => 'https://youtube.com/@srgipharmacy',
            'contact_form_heading' => 'Ask Admission Team',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/contact')
            ->assertOk()
            ->assertSee('24x7 Pharmacy Admission Desk')
            ->assertSee('REACH SRGI PHARMACY')
            ->assertSee('Live CMS Contact Tagline Updated.')
            ->assertSee('Admissions Desk :')
            ->assertSee('+91 9111222333')
            ->assertSee('1800-123-7464')
            ->assertSee('admissions.cms@srgipharmacy.ac.in')
            ->assertSee('office.cms@srgipharmacy.ac.in')
            ->assertSee('New Pharmacy Academic Block, NH-75 Gwalior Road, Jhansi - 284419')
            ->assertSee('https://maps.google.com/?q=SRGI+Jhansi+Updated')
            ->assertSee('https://www.google.com/maps/embed?pb=!1m18!1m12!test-cms-embed')
            ->assertSee('https://facebook.com/srgipharmacy')
            ->assertSee('Ask Admission Team');

        // 7. Update Achievements Banner/Lead & Add a new Achievement Card via Website CMS -> live on /achievements
        $this->actingAs($admin)->get('/admin/website-cms?tab=achievement')
            ->assertOk()
            ->assertSee('Achievements &amp; Awards', false)
            ->assertSee('Add Achievements &amp; Awards Item', false);

        $this->actingAs($admin)->post('/admin/website-cms/home-sections', [
            'return_tab' => 'achievement',
            'achievements_banner_subtitle' => 'NATIONAL PHARMACY HONORS',
            'achievements_banner_title' => 'SRGI Distinctions 2026',
            'achievements_banner_tagline' => 'Live CMS Achievements Tagline.',
            'achievements_feature_badge' => 'Center of Pharmacy Excellence',
            'achievements_feature_title' => 'SRGI College of Pharmacy Honors',
            'achievements_feature_lead' => 'Updated live achievements institutional lead summary.',
            'achievements_feature_pills' => 'PCI Accredited, GPAT Champions',
            'achievements_cta_heading' => 'Share Your Pharmacy Laurel',
            'achievements_cta_description' => 'Send your certificate to the CMS desk.',
            'achievements_cta_btn_label' => 'Notify Us',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/website-cms/blocks', [
            'section' => 'achievement',
            'group_key' => 'student',
            'group_label' => 'GPAT Topper',
            'badge' => '2026',
            'title' => 'All India Rank 12 in GPAT 2026',
            'description' => 'National distinction achieved by M.Pharm scholar at SRGI.',
            'icon' => 'fa-solid fa-medal',
            'color_variant' => 'card-green',
            'action_label' => 'NBEMS India',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/achievements')
            ->assertOk()
            ->assertSee('NATIONAL PHARMACY HONORS')
            ->assertSee('SRGI Distinctions 2026')
            ->assertSee('Center of Pharmacy Excellence')
            ->assertSee('GPAT Champions')
            ->assertSee('All India Rank 12 in GPAT 2026')
            ->assertSee('data-cat="student"', false)
            ->assertSee('NBEMS India')
            ->assertSee('Biocon Biologics')
            ->assertSee('Share Your Pharmacy Laurel');

        // 8. Update Our Gallery Heading & Add Photo/Video Gallery items via Website CMS -> live on /
        $this->actingAs($admin)->get('/admin/website-cms?tab=gallery')
            ->assertOk()
            ->assertSee('Our Gallery')
            ->assertSee('Add Our Gallery Item');

        $this->actingAs($admin)->post('/admin/website-cms/home-sections', [
            'return_tab' => 'gallery',
            'gallery_heading' => 'SRGI Visual Showcase',
            'gallery_description' => 'Updated live gallery subtitle from CMS.',
            'gallery_btn_label' => 'Explore Campus Life',
            'gallery_btn_url' => '/life-at-srgi',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/website-cms/blocks', [
            'section' => 'gallery',
            'group_key' => 'photo',
            'title' => 'Pharmacognosy Herbal Showcase',
            'image_url' => '/assets/home%20page/campus_cop.webp',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/website-cms/blocks', [
            'section' => 'gallery',
            'group_key' => 'video',
            'title' => 'Convocation Day Highlight Film',
            'image_url' => '/assets/home%20page/campus_students.jpg',
            'action_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('SRGI Visual Showcase')
            ->assertSee('Updated live gallery subtitle from CMS.')
            ->assertSee('Explore Campus Life')
            ->assertSee('Pharmacognosy Herbal Showcase')
            ->assertSee('Convocation Day Highlight Film')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ');

        // 9. Update Life at SRGI Content & Add 15th Photo via Website CMS -> live on /life-at-srgi
        $this->actingAs($admin)->get('/admin/website-cms?tab=life_gallery')
            ->assertOk()
            ->assertSee('Life at SRGI')
            ->assertSee('Add Life at SRGI Item');

        $this->actingAs($admin)->post('/admin/website-cms/home-sections', [
            'return_tab' => 'life_gallery',
            'life_hero_eyebrow' => 'Experience Vibrant Pharmacy Campus',
            'life_gallery_title' => 'Campus Snapshots 2026',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/website-cms/blocks', [
            'section' => 'life_gallery',
            'title' => 'Pharmacy Herbal Garden Walk',
            'image_url' => 'assets/efe at SRGI/Photo Gallery.jpg',
            'is_active' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/life-at-srgi')
            ->assertOk()
            ->assertSee('Experience Vibrant Pharmacy Campus')
            ->assertSee('Campus Snapshots 2026')
            ->assertSee('15 Photos')
            ->assertSee('Pharmacy Herbal Garden Walk');
    }

    public function test_public_pages_use_exact_case_home_page_asset_urls(): void
    {
        $this->seed(DatabaseSeeder::class);

        HeroBanner::query()->first()?->update([
            'image_url' => '/assets/home%20page/69158a4319bc6.jpg',
        ]);

        CmsBlockItem::where('section', 'gallery')->first()?->update([
            'image_url' => '/assets/home page/69158a4319bc6.jpg',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('/assets/Home%20page/', false)
            ->assertDontSee('/assets/home%20page/', false)
            ->assertDontSee('/assets/home page/', false);

        $this->get('/about')
            ->assertOk()
            ->assertSee('assets/Home page/', false)
            ->assertDontSee('assets/home page/', false)
            ->assertDontSee('/assets/home%20page/', false);
    }

    public function test_admin_can_edit_and_delete_courses_and_subjects_safely(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::first();

        // Create an empty test course & subject
        $this->actingAs($admin)->post('/admin/courses', [
            'name' => 'Temp Test Course',
            'short_name' => 'TTC',
            'code' => 'TTC01',
            'duration_years' => 2,
            'total_semesters' => 4,
            'intake_capacity' => 40,
            'affiliation' => 'RGPV, Bhopal',
            'approval_body' => 'PCI, New Delhi',
            'eligibility' => '10+2 Science',
            'status' => 1,
        ])->assertRedirect();

        $course = Course::where('code', 'TTC01')->firstOrFail();

        // Update the course and verify live on /admissions
        $this->actingAs($admin)->put("/admin/courses/{$course->id}", [
            'name' => 'Updated Test Course',
            'short_name' => 'UTC',
            'code' => 'TTC01',
            'duration_years' => 3,
            'total_semesters' => 6,
            'intake_capacity' => 75,
            'affiliation' => 'RGPV, Bhopal',
            'approval_body' => 'PCI, New Delhi',
            'eligibility' => '10+2 PCB',
            'status' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get('/admissions')->assertOk()->assertSee('Updated Test Course')->assertSee('75 Seats');

        // Add, edit, and delete a subject
        $this->actingAs($admin)->post('/admin/subjects', [
            'course_id' => $course->id,
            'semester_no' => 1,
            'subject_code' => 'UT101',
            'subject_name' => 'Initial Subject',
            'subject_type' => 'theory',
            'credits' => 4,
        ])->assertRedirect();

        $subject = Subject::where('subject_code', 'UT101')->firstOrFail();

        $this->actingAs($admin)->put("/admin/subjects/{$subject->id}", [
            'course_id' => $course->id,
            'semester_no' => 2,
            'subject_code' => 'UT102',
            'subject_name' => 'Updated Subject',
            'subject_type' => 'both',
            'credits' => 5,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'subject_code' => 'UT102', 'subject_name' => 'Updated Subject']);

        $this->actingAs($admin)->delete("/admin/subjects/{$subject->id}")->assertRedirect();
        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);

        // Delete empty course cleanly
        $this->actingAs($admin)->delete("/admin/courses/{$course->id}")->assertRedirect();
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);

        // Course with enrolled students must be protected against deletion
        $courseWithStudents = Course::whereHas('students')->first();
        if ($courseWithStudents) {
            $this->actingAs($admin)->delete("/admin/courses/{$courseWithStudents->id}")->assertRedirect()->assertSessionHas('error');
            $this->assertDatabaseHas('courses', ['id' => $courseWithStudents->id]);
        }

        // Delete Enquiry, Student, and Ticket records cleanly
        $enquiry = AdmissionEnquiry::first();
        if ($enquiry) {
            $this->actingAs($admin)->delete("/admin/enquiries/{$enquiry->id}")->assertRedirect()->assertSessionHas('success');
            $this->assertDatabaseMissing('admission_enquiries', ['id' => $enquiry->id]);
        }

        $student = Student::first();
        if ($student) {
            $this->actingAs($admin)->delete("/admin/students/{$student->id}")->assertRedirect()->assertSessionHas('success');
            $this->assertDatabaseMissing('students', ['id' => $student->id]);
        }

        $ticket = Ticket::first();
        if ($ticket) {
            $this->actingAs($admin)->delete("/admin/tickets/{$ticket->id}")->assertRedirect()->assertSessionHas('success');
            $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
        }

    }

    public function test_all_ten_admin_modules_support_edit_and_render_edit_modals(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::first();

        $loc = Location::firstOrFail();
        $dept = Department::firstOrFail();
        $emp = Employee::firstOrFail();
        $enq = AdmissionEnquiry::firstOrFail();
        $stu = Student::firstOrFail();
        $labItem = LabItem::firstOrFail();
        $book = LibraryBook::firstOrFail();
        $task = Task::firstOrFail();
        $ticket = Ticket::firstOrFail();
        $notice = NoticeEvent::firstOrFail();

        // Check every admin page renders its edit modal cleanly
        foreach ([
            '/admin/locations' => 'editLocationModal',
            '/admin/departments' => 'editDeptModal',
            '/admin/faculty' => 'editFacultyModal',
            '/admin/enquiries' => 'editEnquiryModal',
            '/admin/students' => 'editStudentModal',
            '/admin/lab-inventory' => 'editLabItemModal',
            '/admin/library' => 'editBookModal',
            '/admin/tasks' => 'editTaskModal',
            '/admin/tickets' => 'editTicketModal',
            '/admin/notices' => 'editNoticeModal',
        ] as $url => $modalId) {
            $this->actingAs($admin)->get($url)->assertOk()->assertSee($modalId, false);
        }

        // Exercise PUT update endpoints across all 10 resources
        $this->actingAs($admin)->put("/admin/locations/{$loc->id}", [
            'name' => 'Edited Pharma Lab',
            'code' => $loc->code,
            'location_type' => 'laboratory',
            'capacity' => 55,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('locations', ['id' => $loc->id, 'name' => 'Edited Pharma Lab']);

        $this->actingAs($admin)->put("/admin/departments/{$dept->id}", [
            'dept_name' => 'Edited Pharmaceutics Dept',
            'dept_code' => $dept->dept_code,
            'location_id' => $loc->id,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('departments', ['id' => $dept->id, 'dept_name' => 'Edited Pharmaceutics Dept']);

        $this->actingAs($admin)->put("/admin/faculty/{$emp->id}", [
            'employee_code' => $emp->employee_code,
            'name' => 'Dr. Edited Faculty',
            'staff_type' => $emp->staff_type,
            'designation' => 'Professor',
            'department_id' => $dept->id,
            'experience_years' => 12,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('employees', ['id' => $emp->id, 'name' => 'Dr. Edited Faculty']);

        $this->actingAs($admin)->put("/admin/enquiries/{$enq->id}", [
            'student_name' => 'Edited Applicant',
            'phone' => '9988776655',
            'course_id' => $enq->course_id,
            'source' => 'walk_in',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('admission_enquiries', ['id' => $enq->id, 'student_name' => 'Edited Applicant']);

        $this->actingAs($admin)->put("/admin/students/{$stu->id}", [
            'name' => 'Edited Student',
            'course_id' => $stu->course_id,
            'batch_id' => $stu->batch_id,
            'current_semester' => 2,
            'phone' => '9988776644',
            'admission_date' => now()->toDateString(),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('students', ['id' => $stu->id, 'name' => 'Edited Student']);

        $this->actingAs($admin)->put("/admin/lab-inventory/{$labItem->id}", [
            'location_id' => $labItem->location_id,
            'department_id' => $labItem->department_id,
            'item_code' => $labItem->item_code,
            'name' => 'Edited Spectrophotometer',
            'category' => 'instrument',
            'quantity' => 5,
            'unit' => 'units',
            'min_stock_alert' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('lab_items', ['id' => $labItem->id, 'name' => 'Edited Spectrophotometer']);

        $this->actingAs($admin)->put("/admin/library/{$book->id}", [
            'title' => 'Edited Pharmacology Text',
            'total_copies' => 20,
            'available_copies' => 15,
            'is_digital' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('library_books', ['id' => $book->id, 'title' => 'Edited Pharmacology Text']);

        $this->actingAs($admin)->put("/admin/tasks/{$task->id}", [
            'task_category_id' => $task->task_category_id,
            'title' => 'Edited Compliance Task',
            'priority' => 'high',
            'status' => 'in_progress',
            'from_date' => now()->toDateString(),
            'to_date' => now()->addDays(2)->toDateString(),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Edited Compliance Task']);

        $this->actingAs($admin)->put("/admin/tickets/{$ticket->id}", [
            'title' => 'Edited Lab Ticket',
            'subject' => 'Updated Issue Subject',
            'ticket_type' => 'lab_issue',
            'priority' => 'high',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'title' => 'Edited Lab Ticket']);

        $this->actingAs($admin)->put("/admin/notices/{$notice->id}", [
            'title' => 'Edited Pharma Seminar Notice',
            'event_type' => 'seminar',
            'is_public' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('notices_events', ['id' => $notice->id, 'title' => 'Edited Pharma Seminar Notice']);
    }

    public function test_website_forms_arrive_in_admin_and_admin_data_shows_on_website(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::first();

        // 1. Website -> Software: Submit /admissions form & sticky modal
        $this->post('/enquiries', [
            'student_name' => 'Live Website Applicant',
            'phone' => '9876501234',
            'email' => 'live.applicant@example.com',
            'course_name' => 'B.Pharm',
            'stream' => 'PCB 91% Bhopal',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->postJson('/enquiries', [
            'student_name' => 'Sticky Modal Lead',
            'phone' => '9876501235',
            'email' => 'sticky.lead@example.com',
            'course_name' => 'D.Pharm',
        ])->assertOk()->assertJson(['success' => true]);

        // 2. Website -> Software: Submit /contact direct message
        $this->postJson('/contact', [
            'name' => 'Contact Form Visitor',
            'phone' => '9876501236',
            'email' => 'visitor@example.com',
            'message' => 'Need hostel & fee brochure.',
        ])->assertOk()->assertJson(['success' => true]);

        // Verify ALL website submissions show inside Admin Panel (/admin/enquiries)
        $this->actingAs($admin)->get('/admin/enquiries')
            ->assertOk()
            ->assertSee('Live Website Applicant')
            ->assertSee('Sticky Modal Lead')
            ->assertSee('Contact Form Visitor')
            ->assertSee('Need hostel &amp; fee brochure.', false);

        // Delete ContactMessage cleanly from Admin
        $contactMsg = ContactMessage::where('name', 'Contact Form Visitor')->firstOrFail();
        $this->actingAs($admin)->delete("/admin/contact-messages/{$contactMsg->id}")->assertRedirect();
        $this->assertDatabaseMissing('contact_messages', ['id' => $contactMsg->id]);

        // 3. Software -> Website: Add Course, Notice, CMS Block & verify live on Website
        $this->actingAs($admin)->post('/admin/courses', [
            'name' => 'Live Sync Diploma Pharma',
            'short_name' => 'LSDP',
            'code' => 'LSDP99',
            'duration_years' => 2,
            'total_semesters' => 4,
            'intake_capacity' => 50,
            'affiliation' => 'RGPV, Bhopal',
            'approval_body' => 'PCI, New Delhi',
            'status' => 1,
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/notices', [
            'title' => 'Live Sync Pharma Symposium 2026',
            'event_type' => 'notice',
            'event_date' => now()->toDateString(),
            'description' => 'Sync test notice.',
        ])->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Live Sync Diploma Pharma')
            ->assertSee('Live Sync Pharma Symposium 2026');

        $this->get('/admissions')
            ->assertOk()
            ->assertSee('Live Sync Diploma Pharma');

        // Delete the test course and confirm it disappears from Website immediately
        $syncCourse = Course::where('code', 'LSDP99')->firstOrFail();
        $this->actingAs($admin)->delete("/admin/courses/{$syncCourse->id}")->assertRedirect();
        $this->get('/admissions')->assertOk()->assertDontSee('Live Sync Diploma Pharma');
    }

    /**
     * @return array<string, mixed>
     */
    private function validClubInput(): array
    {
        return [
            'name' => 'Robotics Club',
            'slug' => 'robotics-club',
            'category' => 'Technology',
            'department' => 'Department of Engineering',
            'department_label' => 'Engineering',
            'hero_icon' => 'fa-solid fa-robot',
            'tagline' => 'Build and innovate together.',
            'logo_path' => 'assets/SRGI Clubs/Robotics Club.jpg',
            'emblem_footer' => 'Robotics Club',
            'seo_title' => 'Robotics Club | SRGI',
            'seo_description' => 'Robotics club details.',
            'seo_keywords' => 'robotics, engineering',
            'overview_badge' => 'About the Club',
            'overview' => 'Members build and test robotics projects.',
            'focus_badge' => 'Focus Areas',
            'focus_title' => 'Explore Robotics',
            'focus_areas_text' => "Robotics\nAutomation",
            'activities_badge' => 'What We Do',
            'activities_title' => 'Club Activities',
            'activities_description' => 'Hands-on projects and competitions.',
            'activities' => [
                [
                    'badge' => 'Projects',
                    'badge_icon' => 'fa-solid fa-gears',
                    'title' => 'Build and Compete',
                    'title_icon' => 'fa-solid fa-robot',
                    'items_text' => "* Build prototypes\n* Enter competitions",
                ],
            ],
            'sort_order' => 1,
            'is_active' => '1',
        ];
    }
}
