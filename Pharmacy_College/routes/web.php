<?php

use App\Http\Controllers\Admin\AcademicController;
use App\Http\Controllers\Admin\ClubController;
use App\Http\Controllers\Admin\InfrastructureController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\WebsiteCmsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/about', fn () => app(PageController::class)->show('about'))->name('page.about');
Route::get('/academics', fn () => app(PageController::class)->show('academics'))->name('page.academics');
Route::get('/achievements', fn () => app(PageController::class)->show('achievements'))->name('page.achievements');
Route::get('/admissions', fn () => app(PageController::class)->show('admissions'))->name('page.admissions');
Route::get('/alumni', fn () => app(PageController::class)->show('alumni'))->name('page.alumni');
Route::get('/career', fn () => app(PageController::class)->show('career'))->name('page.career');
Route::get('/clubs', fn () => app(PageController::class)->show('clubs'))->name('page.clubs');
Route::get('/contact', fn () => app(PageController::class)->show('contact'))->name('page.contact');
Route::get('/courses', fn () => app(PageController::class)->show('courses'))->name('page.courses');
Route::get('/departments', fn () => app(PageController::class)->show('departments'))->name('page.departments');
Route::get('/downloads', fn () => app(PageController::class)->show('downloads'))->name('page.downloads');
Route::get('/erp', fn () => app(PageController::class)->show('erp'))->name('page.erp');
Route::get('/faculty-detail', fn () => app(PageController::class)->show('faculty-detail'))->name('page.faculty.detail');
Route::get('/faculty', fn () => app(PageController::class)->show('faculty'))->name('page.faculty');
Route::get('/iqac', fn () => app(PageController::class)->show('iqac'))->name('page.iqac');
Route::get('/life-at-srgi', fn () => app(PageController::class)->show('life-at-srgi'))->name('page.life');
Route::get('/nirf', fn () => app(PageController::class)->show('nirf'))->name('page.nirf');
Route::get('/placement', fn () => app(PageController::class)->show('placement'))->name('page.placement');
Route::get('/research', fn () => app(PageController::class)->show('research'))->name('page.research');

Route::get('/clubs/{slug}', [PageController::class, 'club'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('page.clubs.show');

Route::get('/api/public/faculty', [PageController::class, 'facultyJson'])->name('api.public.faculty');

/*
|--------------------------------------------------------------------------
| Legacy .html Redirects (Backward Compatibility)
|--------------------------------------------------------------------------
*/
Route::redirect('/index.html', '/', 301);
Route::get('/clubs/{slug}.html', fn (string $slug) => redirect("/clubs/{$slug}", 301))
    ->where('slug', '[a-z0-9\-]+');
Route::get('/{page}.html', fn (string $page) => redirect("/{$page}", 301))
    ->where('page', '[a-z0-9\-]+');

/*
|--------------------------------------------------------------------------
| Public Form Submissions (MySQL Persistence)
|--------------------------------------------------------------------------
*/
Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiries.store');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| ERP Auth
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| PIMR Bhopal Pharmacy College Dashboard & Modules
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/pending-tasks', [DashboardController::class, 'pendingTasks'])->name('admin.pending-tasks');

    Route::patch('/enquiries/{enquiry}/status', [EnquiryController::class, 'updateStatus'])->name('enquiries.status');

    // Infrastructure & RBAC
    Route::get('/admin/locations', [InfrastructureController::class, 'locations'])->name('admin.locations.index');
    Route::post('/admin/locations', [InfrastructureController::class, 'storeLocation'])->name('admin.locations.store');
    Route::put('/admin/locations/{location}', [InfrastructureController::class, 'updateLocation'])->name('admin.locations.update');
    Route::delete('/admin/locations/{location}', [InfrastructureController::class, 'destroyLocation'])->name('admin.locations.destroy');

    Route::get('/admin/departments', [InfrastructureController::class, 'departments'])->name('admin.departments.index');
    Route::post('/admin/departments', [InfrastructureController::class, 'storeDepartment'])->name('admin.departments.store');
    Route::put('/admin/departments/{department}', [InfrastructureController::class, 'updateDepartment'])->name('admin.departments.update');
    Route::delete('/admin/departments/{department}', [InfrastructureController::class, 'destroyDepartment'])->name('admin.departments.destroy');

    Route::get('/admin/faculty', [InfrastructureController::class, 'faculty'])->name('admin.faculty.index');
    Route::post('/admin/faculty', [InfrastructureController::class, 'storeFaculty'])->name('admin.faculty.store');
    Route::put('/admin/faculty/{employee}', [InfrastructureController::class, 'updateFaculty'])->name('admin.faculty.update');
    Route::delete('/admin/faculty/{employee}', [InfrastructureController::class, 'destroyFaculty'])->name('admin.faculty.destroy');

    Route::get('/admin/roles', [InfrastructureController::class, 'roles'])->name('admin.roles.index');
    Route::post('/admin/roles', [InfrastructureController::class, 'storeRole'])->name('admin.roles.store');
    Route::put('/admin/roles/{role}', [InfrastructureController::class, 'updateRole'])->name('admin.roles.update');
    Route::delete('/admin/roles/{role}', [InfrastructureController::class, 'destroyRole'])->name('admin.roles.destroy');
    Route::post('/admin/roles/{role}/permissions', [InfrastructureController::class, 'syncRolePermissions'])->name('admin.roles.permissions');

    // Academics, Enquiries & Students
    Route::get('/admin/courses', [AcademicController::class, 'courses'])->name('admin.courses.index');
    Route::post('/admin/courses', [AcademicController::class, 'storeCourse'])->name('admin.courses.store');
    Route::put('/admin/courses/{course}', [AcademicController::class, 'updateCourse'])->name('admin.courses.update');
    Route::delete('/admin/courses/{course}', [AcademicController::class, 'destroyCourse'])->name('admin.courses.destroy');
    Route::resource('/admin/clubs', ClubController::class)
        ->except(['show'])
        ->names('admin.clubs');
    Route::patch('/admin/clubs/{club}/status', [ClubController::class, 'toggleStatus'])->name('admin.clubs.status');
    Route::post('/admin/subjects', [AcademicController::class, 'storeSubject'])->name('admin.subjects.store');
    Route::put('/admin/subjects/{subject}', [AcademicController::class, 'updateSubject'])->name('admin.subjects.update');
    Route::delete('/admin/subjects/{subject}', [AcademicController::class, 'destroySubject'])->name('admin.subjects.destroy');

    Route::get('/admin/enquiries', [AcademicController::class, 'enquiries'])->name('admin.enquiries.index');
    Route::post('/admin/enquiries', [AcademicController::class, 'storeEnquiryAdmin'])->name('admin.enquiries.store');
    Route::put('/admin/enquiries/{enquiry}', [AcademicController::class, 'updateEnquiryAdmin'])->name('admin.enquiries.update');
    Route::post('/admin/enquiries/{enquiry}/convert', [AcademicController::class, 'convertEnquiry'])->name('admin.enquiries.convert');
    Route::delete('/admin/enquiries/{enquiry}', [AcademicController::class, 'destroyEnquiry'])->name('admin.enquiries.destroy');
    Route::delete('/admin/contact-messages/{contactMessage}', [AcademicController::class, 'destroyContactMessage'])->name('admin.contact-messages.destroy');

    Route::get('/admin/students', [AcademicController::class, 'students'])->name('admin.students.index');
    Route::post('/admin/students', [AcademicController::class, 'storeStudent'])->name('admin.students.store');
    Route::put('/admin/students/{student}', [AcademicController::class, 'updateStudent'])->name('admin.students.update');
    Route::get('/admin/students/{student}/id-card', [AcademicController::class, 'idCard'])->name('admin.students.id-card');
    Route::delete('/admin/students/{student}', [AcademicController::class, 'destroyStudent'])->name('admin.students.destroy');

    // Labs, Library, Tasks, Tickets & Notices
    Route::get('/admin/lab-inventory', [OperationsController::class, 'labInventory'])->name('admin.lab-inventory.index');
    Route::post('/admin/lab-inventory', [OperationsController::class, 'storeLabItem'])->name('admin.lab-inventory.store');
    Route::put('/admin/lab-inventory/{labItem}', [OperationsController::class, 'updateLabItem'])->name('admin.lab-inventory.update');
    Route::delete('/admin/lab-inventory/{labItem}', [OperationsController::class, 'destroyLabItem'])->name('admin.lab-inventory.destroy');

    Route::get('/admin/library', [OperationsController::class, 'library'])->name('admin.library.index');
    Route::post('/admin/library', [OperationsController::class, 'storeBook'])->name('admin.library.store');
    Route::put('/admin/library/{book}', [OperationsController::class, 'updateBook'])->name('admin.library.update');
    Route::delete('/admin/library/{book}', [OperationsController::class, 'destroyBook'])->name('admin.library.destroy');

    Route::get('/admin/tasks', [OperationsController::class, 'tasks'])->name('admin.tasks.index');
    Route::post('/admin/tasks', [OperationsController::class, 'storeTask'])->name('admin.tasks.store');
    Route::put('/admin/tasks/{task}', [OperationsController::class, 'updateTask'])->name('admin.tasks.update');
    Route::patch('/admin/tasks/{task}/status', [OperationsController::class, 'updateTaskStatus'])->name('admin.tasks.status');
    Route::delete('/admin/tasks/{task}', [OperationsController::class, 'destroyTask'])->name('admin.tasks.destroy');

    Route::get('/admin/tickets', [OperationsController::class, 'tickets'])->name('admin.tickets.index');
    Route::post('/admin/tickets', [OperationsController::class, 'storeTicket'])->name('admin.tickets.store');
    Route::put('/admin/tickets/{ticket}', [OperationsController::class, 'updateTicket'])->name('admin.tickets.update');
    Route::patch('/admin/tickets/{ticket}/status', [OperationsController::class, 'updateTicketStatus'])->name('admin.tickets.status');
    Route::delete('/admin/tickets/{ticket}', [OperationsController::class, 'destroyTicket'])->name('admin.tickets.destroy');

    Route::get('/admin/notices', [OperationsController::class, 'notices'])->name('admin.notices.index');
    Route::post('/admin/notices', [OperationsController::class, 'storeNotice'])->name('admin.notices.store');
    Route::put('/admin/notices/{notice}', [OperationsController::class, 'updateNotice'])->name('admin.notices.update');
    Route::delete('/admin/notices/{notice}', [OperationsController::class, 'destroyNotice'])->name('admin.notices.destroy');

    // Real-time Notification Center API
    Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('admin.notifications.index');
    Route::post('/admin/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('admin.notifications.read');
    Route::post('/admin/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('admin.notifications.read-all');
    Route::delete('/admin/notifications/clear-read', [NotificationController::class, 'clearRead'])->name('admin.notifications.clear-read');

    // Website CMS (Hero Banners, About, Placement, Testimonials)
    Route::get('/admin/website-cms', [WebsiteCmsController::class, 'index'])->name('admin.cms.index');
    Route::post('/admin/website-cms/banners', [WebsiteCmsController::class, 'storeBanner'])->name('admin.cms.banners.store');
    Route::put('/admin/website-cms/banners/{banner}', [WebsiteCmsController::class, 'updateBanner'])->name('admin.cms.banners.update');
    Route::delete('/admin/website-cms/banners/{banner}', [WebsiteCmsController::class, 'destroyBanner'])->name('admin.cms.banners.destroy');
    Route::post('/admin/website-cms/about', [WebsiteCmsController::class, 'saveAbout'])->name('admin.cms.about.save');
    Route::post('/admin/website-cms/placement', [WebsiteCmsController::class, 'savePlacement'])->name('admin.cms.placement.save');
    Route::post('/admin/website-cms/contact', [WebsiteCmsController::class, 'saveContact'])->name('admin.cms.contact.save');
    Route::post('/admin/website-cms/recruiters', [WebsiteCmsController::class, 'storeRecruiter'])->name('admin.cms.recruiters.store');
    Route::delete('/admin/website-cms/recruiters/{recruiter}', [WebsiteCmsController::class, 'destroyRecruiter'])->name('admin.cms.recruiters.destroy');
    Route::post('/admin/website-cms/testimonials', [WebsiteCmsController::class, 'storeTestimonial'])->name('admin.cms.testimonials.store');
    Route::put('/admin/website-cms/testimonials/{testimonial}', [WebsiteCmsController::class, 'updateTestimonial'])->name('admin.cms.testimonials.update');
    Route::delete('/admin/website-cms/testimonials/{testimonial}', [WebsiteCmsController::class, 'destroyTestimonial'])->name('admin.cms.testimonials.destroy');
    Route::post('/admin/website-cms/home-sections', [WebsiteCmsController::class, 'saveHomeSections'])->name('admin.cms.home-sections.save');
    Route::post('/admin/website-cms/blocks', [WebsiteCmsController::class, 'storeBlockItem'])->name('admin.cms.blocks.store');
    Route::put('/admin/website-cms/blocks/{blockItem}', [WebsiteCmsController::class, 'updateBlockItem'])->name('admin.cms.blocks.update');
    Route::delete('/admin/website-cms/blocks/{blockItem}', [WebsiteCmsController::class, 'destroyBlockItem'])->name('admin.cms.blocks.destroy');
});
