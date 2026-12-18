<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\RoleCategoryController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\JobSeekerController;
use App\Http\Controllers\Admin\JobSeekerProfileController;
use App\Http\Controllers\Admin\JobRecruiterController;
use App\Http\Controllers\Admin\JobListingController;
use App\Http\Controllers\Admin\AppliedJobController;
use App\Http\Controllers\Admin\PropertyCategoryController;
use App\Http\Controllers\Admin\PropertyConsultantController;
use App\Http\Controllers\Admin\PropertyListingController;
use App\Http\Controllers\Admin\AssetCategoryController;
use App\Http\Controllers\Admin\AssetSellerController;
use App\Http\Controllers\Admin\AssetBuyerController;
use App\Http\Controllers\Admin\AssetListingController;
use App\Http\Controllers\Admin\JobCategoryController;
use App\Http\Controllers\Admin\PropertyThemeController;
use App\Http\Controllers\Admin\LabelController;
use App\Http\Controllers\Admin\AssetTypeController;
use App\Http\Controllers\Admin\AssetSubcategoryController;
use App\Http\Controllers\Admin\PropertyRegistrationManagementController;
use App\Http\Controllers\Admin\AssetRegistrationManagementController;
use App\Http\Controllers\Admin\AssetBuyInterestManagementController;
use App\Http\Controllers\Admin\JobRoleController;
use App\Http\Controllers\Admin\AssetEnquiryManagementController;
use App\Http\Controllers\Admin\AdminPropertyEnquiryController;
use App\Http\Controllers\Admin\ProfileController;


// Frontend Controllers
use App\Http\Controllers\Frontend\VendorRegistrationController;
use App\Http\Controllers\Frontend\JobSeekerGoogleController;
use App\Http\Controllers\Frontend\RecruiterAuthController;
use App\Http\Controllers\Frontend\PropertyRegistrationController;
use App\Http\Controllers\Frontend\PropertyMarketplaceController;
use App\Http\Controllers\Frontend\AssetRegistrationController;
use App\Http\Controllers\Frontend\AssetMarketplaceController;
use App\Http\Controllers\Frontend\JobMarketplaceController;
use App\Http\Controllers\Frontend\JobApplicationController;
use App\Http\Controllers\Frontend\FrontendPropertyListingController;
use App\Http\Controllers\Frontend\FrontendAssetListingController;
use App\Http\Controllers\Frontend\AssetEnquiryController;
use App\Http\Controllers\Frontend\PropertyEnquiryController;
use App\Http\Controllers\Frontend\RegisterInterestController;
use App\Http\Controllers\Frontend\LookingToBuyController;


Route::get('/', function () {
    return redirect()->route('frontend.vendor.registration');
    
});

Route::get('/vendor-registration', [VendorRegistrationController::class, 'index'])->name('frontend.vendor.registration');
Route::get(
    '/vendor-registration',
    [VendorRegistrationController::class, 'index']
)->name('frontend.vendor.registration');

Route::prefix('vendor/onboarding')
    ->name('frontend.vendor.onboarding.')
    ->group(function () {
        Route::post(
            '/validate-step-one',
            [VendorRegistrationController::class, 'validateStepOne']
        )->name('step-one.validate');

        Route::post(
            '/profile',
            [VendorRegistrationController::class, 'validateStepOne']
        )->name('profile.save');

        Route::post(
            '/documents',
            [VendorRegistrationController::class, 'saveDocuments']
        )->name('documents.save');

        Route::post(
            '/submit',
            [VendorRegistrationController::class, 'submitReview']
        )->name('submit');
    });

//////////////////////////////////////////////////////////////////////////////////

Route::get('/sell-asset', [FrontendAssetListingController::class, 'create'])->name('sell-asset');

Route::get('/package-deals', [AssetMarketplaceController::class, 'packageDeals'])->name('package-deals');

Route::get('/browse-assets', [AssetMarketplaceController::class, 'index'])->name('browse-assets');

Route::get('/looking-to-buy', [LookingToBuyController::class, 'index'])->name('looking-to-buy');
Route::post('/looking-to-buy', [LookingToBuyController::class, 'store'])->name('looking-to-buy.store');
Route::get('/looking-to-buy/districts/{state}', [LookingToBuyController::class, 'getDistricts'])->name('looking-to-buy.districts');

Route::get('/project-matcher', [AssetMarketplaceController::class, 'projectMatcher'])->name('project-matcher');

//////////////////////////////////////////////////////////////////////////////////


Route::get('/candidates', function () {
    return view('frontend.jobs.partials.tab-section.candidates');
})->name('candidates');

Route::get('/match', function () {
    return view('frontend.jobs.partials.tab-section.match');
})->name('match');


Route::get('/view-report-match', function () {
    return view('frontend.jobs.partials.tab-section.viewreportmatch');
})->name('viewreportmatch');

Route::get('/jobs/tab-section', function () {
    return view('frontend.jobs.partials.tab-section.index');
})->name('jobs.tab-section');

Route::get('/verification-inspection', [AssetMarketplaceController::class, 'verificationInspection'])->name('verification-inspection');



Route::get('/register-interest', [RegisterInterestController::class, 'index'])->name('register-interest');
Route::post('/register-interest', [RegisterInterestController::class, 'store'])->name('register-interest.store');
Route::get('/register-interest/districts/{state}', [RegisterInterestController::class, 'getDistricts'])->name('register-interest.districts');

Route::get('/how-it-works', function () {
    return view('frontend.property.partials.how-it-work.index');
})->name('how-it-works');

/*=====================================================
| Brand & Insights
=====================================================*/

Route::get('/brand/overview', function () {
    return view('frontend.brand.overview');
})->name('brand.overview');

Route::get('/brand/operating-models', function () {
    return view('frontend.brand.operating-models');
})->name('brand.operating-models');

Route::get('/brand/who-controls-what', function () {
    return view('frontend.brand.who-controls-what');
})->name('brand.who-controls-what');

Route::get('/brand/indian-brands', function () {
    return view('frontend.brand.indian-brands');
})->name('brand.indian-brands');

Route::get('/brand/international-brands', function () {
    return view('frontend.brand.international-brands');
})->name('brand.international-brands');

Route::get('/brand/soft-brands', function () {
    return view('frontend.brand.soft-brands');
})->name('brand.soft-brands');

Route::get('/brand/brand-fit-score', function () {
    return view('frontend.brand.brand-fit-score');
})->name('brand.brand-fit-score');

Route::get('/brand/clauses-red-flags', function () {
    return view('frontend.brand.clauses-red-flags');
})->name('brand.clauses-red-flags');

Route::get('/brand/expert-review', function () {
    return view('frontend.brand.expert-review');
})->name('brand.expert-review');

// Job Seeker Profile Management Routes
Route::prefix('my-profile')->name('my-profile.')->group(function () {
    Route::get('/', [JobSeekerProfileController::class, 'index'])->name('index');
    Route::get('/view', [JobSeekerProfileController::class, 'show'])->name('show');
    Route::post('/save', [JobSeekerProfileController::class, 'saveProfile'])->name('save');
    Route::post('/achievements', [JobSeekerProfileController::class, 'storeAchievement'])->name('achievements.store');
    Route::delete('/achievements/{id}', [JobSeekerProfileController::class, 'deleteAchievement'])->name('achievements.destroy');
});

// 
Route::get('/human-talent', function () {
    return view('frontend.human-talent.index');
})->name('human-talent');


Route::get('/user-signup', function () {
    return view('frontend.user_login.user-signup');
})->name('user.signup');
Route::get('/user-login', function () {
    return view('frontend.user_login.userlogin');
})->name('user.login');
Route::get('/', function () {
    return view('frontend.home.index');
})->name('home');

Route::get('/about', function () {
    return view('frontend.about.index');
})->name('about');

Route::get('/brand', function () {
    return view('frontend.brand.index');
})->name('brand');
Route::get('/contact', function () {
    return view('frontend.contact.index');
})->name('contact');
Route::get('/viabilities', function () {
    return view('frontend.viabilities.index');
})->name('viabilities');

Route::get('/subsidyy', function () {
    return view('frontend.subsidyy.index');
})->name('subsidyy');

Route::get('/projectplaning', function () {
    $allVendors = \App\Models\User::where('registration_type', 'vendor')
        ->orWhere('user_slug', 'vendor')
        ->with([
            'vendorDetail.category',
            'vendorDetail.state',
            'vendorDetail.serviceGeography',
            'vendorDetail.hospitalityExperience',
            'vendorDetail.hotelCategory',
            'vendorDetail.projectSize',
            'vendorDetail.luxuryLevel',
            'vendorDocument',
            'vendorReview'
        ])
        ->orderBy('id', 'asc')
        ->get();

    return view('frontend.projectplaning.index', compact('allVendors'));
})->name('projectplaning');

Route::get('/projectplaning/vendor-planing', function () {
    return view('frontend.projectplaning.vendor-planing');
})->name('projectplaning.vendor-planing');
Route::get(
    '/property-registration',
    [PropertyRegistrationController::class, 'index']
)->name('frontend.property.registration');

Route::post(
    '/property-registration',
    [PropertyRegistrationController::class, 'store']
)->name('frontend.property.registration.store');

Route::get(
    '/property-registration/districts/{state}',
    [PropertyRegistrationController::class, 'getDistricts']
)->name('frontend.property.registration.districts');

Route::get(
    '/properties',
    [PropertyMarketplaceController::class, 'index']
)->name('frontend.property.marketplace');

Route::post('/property-access-requests', [PropertyEnquiryController::class, 'store'])->name('frontend.property-access-requests.store');

  Route::get(
    '/properties/districts/{state}',
    [PropertyMarketplaceController::class, 'getDistricts']
)->name('frontend.property.districts');

//////////////////////////////////////////////////////////////////////////////////
Route::get(
    '/asset-registration',
    [AssetRegistrationController::class, 'index']
)->name('frontend.asset.registration');

Route::post(
    '/asset-registration',
    [AssetRegistrationController::class, 'store']
)->name('frontend.asset.registration.store');

Route::get(
    '/asset-registration/districts/{state}',
    [AssetRegistrationController::class, 'getDistricts']
)->name('frontend.asset.registration.districts');

Route::get(
    '/assets',
    [AssetMarketplaceController::class, 'index']
)->name('frontend.asset.marketplace');

Route::post(
    '/asset-listings',
    [FrontendAssetListingController::class, 'store']
)
    ->middleware('auth')
    ->name('frontend.asset-listings.store');
    
Route::post('/asset-enquiries', [AssetEnquiryController::class, 'store'])->name('frontend.asset-enquiries.store');

Route::get(
    '/jobs',
    [JobMarketplaceController::class, 'index']
)->name('frontend.job.marketplace');

// Job Seeker Routes
Route::prefix('job-seeker')->name('job-seeker.')->group(function () {
    Route::middleware('guest:job_seeker')->group(function () {
        Route::get('/login', [JobSeekerGoogleController::class, 'login'])
            ->name('login');

        Route::get('/google/redirect', [JobSeekerGoogleController::class, 'redirectToGoogle'])
            ->name('google.redirect');

        Route::get('/google/callback', [JobSeekerGoogleController::class, 'handleGoogleCallback'])
            ->name('google.callback');
    });

    Route::middleware('auth:job_seeker')->group(function () {
        Route::post('/logout', [JobSeekerGoogleController::class, 'logout'])
            ->name('logout');
    });
});

// Job Apply Route
Route::post(
    '/jobs/{jobListing}/apply',
    [JobApplicationController::class, 'store']
)->name('frontend.jobs.apply');

Route::middleware('auth:web,job_seeker')
    ->prefix('job-portal')
    ->name('job-portal.')
    ->group(function () {
        Route::get(
            '/applied-jobs',
            [AppliedJobController::class, 'index']
        )->name('applied-jobs.index');
    });
    
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware('auth:web,job_seeker')
    ->name('dashboard');

Route::middleware('auth:web,job_seeker')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/get-districts-by-state', [ProfileController::class, 'getDistricts'])->name('profile.get-districts');
});    

// Recruiter Registration
Route::get('/recruiter/register', [RecruiterAuthController::class, 'register'])->name('recruiter.register');
Route::post('/recruiter/register', [RecruiterAuthController::class, 'storeRegister'])->name('recruiter.register.store');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginCheck'])->name('login.check');
    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password');
    Route::post('/forgot-password', [AuthController::class, 'forgotPasswordCheck'])->name('forgot.password.check');
});

// Auth Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Role Categories
    Route::prefix('role-categories')->name('role-categories.')->group(function () {
        Route::get('/', [RoleCategoryController::class, 'index'])->name('index');
        Route::post('/', [RoleCategoryController::class, 'store'])->name('store');
        Route::put('/{roleCategory}', [RoleCategoryController::class, 'update'])->name('update');
        Route::patch('/{roleCategory}/toggle-status', [RoleCategoryController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{roleCategory}', [RoleCategoryController::class, 'destroy'])->name('destroy');
    });

    // Roles
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::post('/', [RoleController::class, 'store'])->name('store');
        Route::put('/{role}', [RoleController::class, 'update'])->name('update');
        Route::patch('/{role}/toggle-status', [RoleController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
    });

    // Permissions
    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::get('/create', [PermissionController::class, 'create'])->name('create');
        Route::post('/', [PermissionController::class, 'store'])->name('store');
        Route::get('/{role}', [PermissionController::class, 'show'])->name('show');
        Route::get('/{role}/edit', [PermissionController::class, 'edit'])->name('edit');
        Route::put('/{role}', [PermissionController::class, 'update'])->name('update');
        Route::delete('/{role}', [PermissionController::class, 'destroy'])->name('destroy');
    });

    // Vendor Management
      Route::prefix('vendors')->name('vendors.')->group(function () {
        Route::get('/', [VendorController::class, 'index'])->name('index');
        Route::get('/create', [VendorController::class, 'create'])->name('create');
        Route::post('/', [VendorController::class, 'store'])->name('store');
        Route::get('/{vendor}', [VendorController::class, 'show'])->name('show');
        Route::get('/{vendor}/edit', [VendorController::class, 'edit'])->name('edit');
        Route::put('/{vendor}', [VendorController::class, 'update'])->name('update');
        Route::put('/{vendor}/status', [VendorController::class, 'updateStatus'])->name('status.update');
        Route::put('/{vendor}/review', [VendorController::class, 'updateReview'])->name('review.update');
        Route::patch('/{vendor}/toggle-status', [VendorController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{vendor}', [VendorController::class, 'destroy'])->name('destroy');
    });

    // Property Categories
    Route::prefix('property-categories')->name('property-categories.')->group(function () {
        Route::get('/', [PropertyCategoryController::class, 'index'])->name('index');
        Route::post('/', [PropertyCategoryController::class, 'store'])->name('store');
        Route::put('/{propertyCategory}', [PropertyCategoryController::class, 'update'])->name('update');
        Route::delete('/{propertyCategory}', [PropertyCategoryController::class, 'destroy'])->name('destroy');
    });

    // Labels
    Route::prefix('labels')->name('labels.')->group(function () {
        Route::get('/', [LabelController::class, 'index'])->name('index');
        Route::post('/', [LabelController::class, 'store'])->name('store');
        Route::put('/{label}', [LabelController::class, 'update'])->name('update');
        Route::patch('/{label}/toggle-status', [LabelController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{label}', [LabelController::class, 'destroy'])->name('destroy');
    });

    // Property Themes
    Route::prefix('property-themes')->name('property-themes.')->group(function () {
        Route::get('/', [PropertyThemeController::class, 'index'])->name('index');
        Route::post('/', [PropertyThemeController::class, 'store'])->name('store');
        Route::put('/{propertyTheme}', [PropertyThemeController::class, 'update'])->name('update');
        Route::patch('/{propertyTheme}/toggle-status', [PropertyThemeController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{propertyTheme}', [PropertyThemeController::class, 'destroy'])->name('destroy');
    });

    // Hotel Property
    Route::prefix('hotel-property')->name('hotel-property.')->group(function () {
        Route::get('/consultants', [PropertyConsultantController::class, 'index'])->name('consultants.index');
        Route::get('/property-listings/districts/{state}', [PropertyListingController::class, 'districtsByState'])->name('property-listings.districts-by-state');
        Route::patch('/property-listings/{propertyListing}/status',[PropertyListingController::class, 'updateStatus'])->name('property-listings.status');
        Route::get('/property-listings', [PropertyListingController::class, 'index'])->name('property-listings.index');
        Route::get('/property-listings/create', [PropertyListingController::class, 'create'])->name('property-listings.create');
        Route::post('/property-listings', [PropertyListingController::class, 'store'])->name('property-listings.store');
        Route::get('/property-listings/{propertyListing}', [PropertyListingController::class, 'show'])->name('property-listings.show');
        Route::get('/property-listings/{propertyListing}/edit', [PropertyListingController::class, 'edit'])->name('property-listings.edit');
        Route::put('/property-listings/{propertyListing}', [PropertyListingController::class, 'update'])->name('property-listings.update');
        Route::delete('/property-listings/{propertyListing}', [PropertyListingController::class, 'destroy'])->name('property-listings.destroy');
        
        Route::get('/property-enquiries', [AdminPropertyEnquiryController::class, 'index'])->name('property-enquiries.index');
        Route::get('/property-enquiries/{propertyAccessRequest}', [AdminPropertyEnquiryController::class, 'show'])->name('property-enquiries.show');
        Route::patch('/property-enquiries/{propertyAccessRequest}/status', [AdminPropertyEnquiryController::class, 'updateStatus'])->name('property-enquiries.status');
        Route::delete('/property-enquiries/{propertyAccessRequest}', [AdminPropertyEnquiryController::class, 'destroy'])->name('property-enquiries.destroy');
    });

    // Property Registrations
    Route::prefix('property-registrations')
        ->name('property-registrations.')
        ->group(function () {

            Route::get(
                '/',
                [PropertyRegistrationManagementController::class, 'index']
            )->name('index');

            Route::get(
                '/{propertyRegistration}',
                [PropertyRegistrationManagementController::class, 'show']
            )->name('show');

            Route::put(
                '/{propertyRegistration}/status',
                [PropertyRegistrationManagementController::class, 'updateStatus']
            )->name('status.update');

            Route::delete(
                '/{propertyRegistration}',
                [PropertyRegistrationManagementController::class, 'destroy']
            )->name('destroy');
        });

    // Register Interests
    Route::prefix('property-interests')
        ->name('property-interests.')
        ->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminPropertyInterestController::class, 'index'])->name('index');
            Route::get('/{propertyInterest}', [\App\Http\Controllers\Admin\AdminPropertyInterestController::class, 'show'])->name('show');
            Route::delete('/{propertyInterest}', [\App\Http\Controllers\Admin\AdminPropertyInterestController::class, 'destroy'])->name('destroy');
        });

    Route::prefix('asset-categories')->name('asset-categories.')->group(function () {
        Route::get('/', [AssetCategoryController::class, 'index'])->name('index');
        Route::post('/', [AssetCategoryController::class, 'store'])->name('store');
        Route::put('/{assetCategory}', [AssetCategoryController::class, 'update'])->name('update');
        Route::delete('/{assetCategory}', [AssetCategoryController::class, 'destroy'])->name('destroy');
    });

    // Asset Subcategories
    Route::prefix('asset-subcategories')->name('asset-subcategories.')->group(function () {
        Route::get('/', [AssetSubcategoryController::class, 'index'])->name('index');
        Route::post('/', [AssetSubcategoryController::class, 'store'])->name('store');
        Route::put('/{assetSubcategory}', [AssetSubcategoryController::class, 'update'])->name('update');
        Route::patch('/{assetSubcategory}/toggle-status', [AssetSubcategoryController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{assetSubcategory}', [AssetSubcategoryController::class, 'destroy'])->name('destroy');
    });

    // Asset Types
    Route::prefix('asset-types')->name('asset-types.')->group(function () {
        Route::get('/', [AssetTypeController::class, 'index'])->name('index');
        Route::post('/', [AssetTypeController::class, 'store'])->name('store');
        Route::put('/{assetType}', [AssetTypeController::class, 'update'])->name('update');
        Route::patch('/{assetType}/toggle-status', [AssetTypeController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{assetType}', [AssetTypeController::class, 'destroy'])->name('destroy');
    });

    // Hotel Assets
    Route::prefix('hotel-assets')->name('hotel-assets.')->group(function () {
        Route::get('/asset-sellers', [AssetSellerController::class, 'index'])->name('asset-sellers.index');
        Route::get('/asset-buyers', [AssetBuyerController::class, 'index'])->name('asset-buyers.index');

        Route::get('/asset-listings', [AssetListingController::class, 'index'])->name('asset-listings.index');
        Route::get('/asset-listings/create', [AssetListingController::class, 'create'])->name('asset-listings.create');
        Route::post('/asset-listings', [AssetListingController::class, 'store'])->name('asset-listings.store');
        Route::get('/asset-listings/{assetListing}', [AssetListingController::class, 'show'])->name('asset-listings.show');
        Route::get('/asset-listings/{assetListing}/edit', [AssetListingController::class, 'edit'])->name('asset-listings.edit');
        Route::put('/asset-listings/{assetListing}', [AssetListingController::class, 'update'])->name('asset-listings.update');
        Route::patch('/asset-listings/{assetListing}/status',[AssetListingController::class, 'updateStatus'])->name('asset-listings.status');
        Route::delete('/asset-listings/{assetListing}', [AssetListingController::class, 'destroy'])->name('asset-listings.destroy');
        Route::get('/districts/{state}', [AssetListingController::class, 'getDistricts'])->name('districts');
        
        Route::get('/asset-enquiries', [AssetEnquiryManagementController::class, 'index'])->name('asset-enquiries.index');
        Route::get('/asset-enquiries/{assetEnquiry}', [AssetEnquiryManagementController::class, 'show'])->name('asset-enquiries.show');
        Route::patch('/asset-enquiries/{assetEnquiry}/status', [AssetEnquiryManagementController::class, 'updateStatus'])->name('asset-enquiries.status');
        Route::delete('/asset-enquiries/{assetEnquiry}', [AssetEnquiryManagementController::class, 'destroy'])->name('asset-enquiries.destroy');
    });

    // Asset Registrations
    Route::prefix('asset-registrations')
        ->name('asset-registrations.')
        ->group(function () {

            Route::get(
                '/',
                [AssetRegistrationManagementController::class, 'index']
            )->name('index');

            Route::get(
                '/{assetRegistration}',
                [AssetRegistrationManagementController::class, 'show']
            )->name('show');

            Route::put(
                '/{assetRegistration}/status',
                [AssetRegistrationManagementController::class, 'updateStatus']
            )->name('status.update');

            Route::delete(
                '/{assetRegistration}',
                [AssetRegistrationManagementController::class, 'destroy']
            )->name('destroy');
        });

    // Asset Buy Interests (Looking To Buy)
    Route::prefix('asset-buy-interests')
        ->name('asset-buy-interests.')
        ->group(function () {
            Route::get('/', [AssetBuyInterestManagementController::class, 'index'])->name('index');
            Route::get('/{assetBuyInterest}', [AssetBuyInterestManagementController::class, 'show'])->name('show');
            Route::delete('/{assetBuyInterest}', [AssetBuyInterestManagementController::class, 'destroy'])->name('destroy');
        });

    // Job Portal
    Route::prefix('job-portal')->name('job-portal.')->group(function () {
        Route::get('/job-seekers', [JobSeekerController::class, 'index'])->name('job-seekers.index');
        Route::get('/job-recruiters', [JobRecruiterController::class, 'index'])->name('job-recruiters.index');
        Route::get('/job-recruiters/{jobRecruiter}', [JobRecruiterController::class, 'show'])->name('job-recruiters.show');
        Route::put('/job-recruiters/{jobRecruiter}/status', [JobRecruiterController::class, 'updateStatus'])->name('job-recruiters.status');
        Route::delete('/job-recruiters/{jobRecruiter}', [JobRecruiterController::class, 'destroy'])->name('job-recruiters.destroy');

        Route::get('/job-categories', [JobCategoryController::class, 'index'])->name('job-categories.index');
        Route::post('/job-categories', [JobCategoryController::class, 'store'])->name('job-categories.store');
        Route::put('/job-categories/{jobCategory}', [JobCategoryController::class, 'update'])->name('job-categories.update');
        Route::patch('/job-categories/{jobCategory}/toggle-status', [JobCategoryController::class, 'toggleStatus'])->name('job-categories.toggle-status');
        Route::delete('/job-categories/{jobCategory}', [JobCategoryController::class, 'destroy'])->name('job-categories.destroy');
        
        Route::get('/job-roles', [JobRoleController::class, 'index'])->name('job-roles.index');
        Route::post('/job-roles', [JobRoleController::class, 'store'])->name('job-roles.store');
        Route::put('/job-roles/{jobRole}', [JobRoleController::class, 'update'])->name('job-roles.update');
        Route::patch('/job-roles/{jobRole}/toggle-status', [JobRoleController::class, 'toggleStatus'])->name('job-roles.toggle-status');
        Route::delete('/job-roles/{jobRole}', [JobRoleController::class, 'destroy'])->name('job-roles.destroy');

        Route::get('/job-listings', [JobListingController::class, 'index'])->name('job-listings.index');
        Route::get('/job-listings/create', [JobListingController::class, 'create'])->name('job-listings.create');
        Route::post('/job-listings', [JobListingController::class, 'store'])->name('job-listings.store');
        Route::get('/job-listings/{jobListing}', [JobListingController::class, 'show'])->name('job-listings.show');
        Route::get('/job-listings/{jobListing}/edit', [JobListingController::class, 'edit'])->name('job-listings.edit');
        Route::put('/job-listings/{jobListing}', [JobListingController::class, 'update'])->name('job-listings.update');
        Route::put('/job-listings/{jobListing}/status', [JobListingController::class, 'updateStatus'])->name('job-listings.status');
        Route::delete('/job-listings/{jobListing}', [JobListingController::class, 'destroy'])->name('job-listings.destroy');

        
    });
    
     Route::post(
        '/property-listings',
        [FrontendPropertyListingController::class, 'store']
    )->name('frontend.property-listings.store');
    
    
});


