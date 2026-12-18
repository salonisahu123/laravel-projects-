<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\InquiryController;

use App\Http\Controllers\AdminController;

// Page Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/diaries', [PageController::class, 'diaries'])->name('diaries');
Route::get('/keychains', [PageController::class, 'keychains'])->name('keychains');
Route::get('/card-holders', [PageController::class, 'cardHolders'])->name('card-holders');
Route::get('/corporate', [PageController::class, 'corporate'])->name('corporate');
Route::get('/cakes', [PageController::class, 'cakes'])->name('cakes');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/curated', [PageController::class, 'curated'])->name('curated');
Route::get('/acrylic-products', [PageController::class, 'acrylicProducts'])->name('acrylic-products');
Route::get('/badges', [PageController::class, 'badges'])->name('badges');
Route::get('/best-sellers', [PageController::class, 'bestSellers'])->name('best-sellers');
Route::get('/bottles-tumblers', [PageController::class, 'bottlesTumblers'])->name('bottles-tumblers');
Route::get('/celebrity-hampers', [PageController::class, 'celebrityHampers'])->name('celebrity-hampers');
Route::get('/chocolates', [PageController::class, 'chocolates'])->name('chocolates');
Route::get('/client-gifting', [PageController::class, 'clientGifting'])->name('client-gifting');
Route::get('/custom-packaging', [PageController::class, 'customPackaging'])->name('custom-packaging');
Route::get('/display-stands', [PageController::class, 'displayStands'])->name('display-stands');
Route::get('/employee-appreciation', [PageController::class, 'employeeAppreciation'])->name('employee-appreciation');
Route::get('/employee-gifts', [PageController::class, 'employeeGifts'])->name('employee-gifts');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/flowers', [PageController::class, 'flowers'])->name('flowers');
Route::get('/germany', [PageController::class, 'germany'])->name('germany');
Route::get('/hampers', [PageController::class, 'hampers'])->name('hampers');
Route::get('/jute-bags', [PageController::class, 'juteBags'])->name('jute-bags');
Route::get('/wedding-event-gifts', [PageController::class, 'weddingEventGifts'])->name('wedding-event-gifts');
Route::get('/wooden-products', [PageController::class, 'woodenProducts'])->name('wooden-products');

// Legacy .html routes (301 Permanent Redirect for SEO preservation)
Route::get('/{slug}.html', function (string $slug) {
    if ($slug === 'index') {
        return redirect()->route('home', request()->query(), 301);
    }
    if (Route::has($slug)) {
        return redirect()->route($slug, request()->query(), 301);
    }
    return redirect()->route('home', [], 301);
})->where('slug', '[a-zA-Z0-9\-_]+');

// Inquiry Submission Route (Saves to database)
Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');

// Admin Authentication Routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Protected Admin CRM Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('inquiries');
    Route::get('/collections', [AdminController::class, 'collections'])->name('collections');
    
    // Home Page Dynamic Cards Manager
    Route::get('/cards', [App\Http\Controllers\AdminCardController::class, 'index'])->name('cards');
    Route::post('/cards', [App\Http\Controllers\AdminCardController::class, 'store'])->name('cards.store');
    Route::put('/cards/{card}', [App\Http\Controllers\AdminCardController::class, 'update'])->name('cards.update');
    Route::delete('/cards/{card}', [App\Http\Controllers\AdminCardController::class, 'destroy'])->name('cards.destroy');
    Route::patch('/cards/{card}/toggle', [App\Http\Controllers\AdminCardController::class, 'toggleActive'])->name('cards.toggle');

    // Diaries Catalog Manager (26 Masterpieces)
    Route::get('/diaries', [App\Http\Controllers\AdminDiaryController::class, 'index'])->name('diaries.index');
    Route::post('/diaries', [App\Http\Controllers\AdminDiaryController::class, 'store'])->name('diaries.store');
    Route::put('/diaries/{diary}', [App\Http\Controllers\AdminDiaryController::class, 'update'])->name('diaries.update');
    Route::delete('/diaries/{diary}', [App\Http\Controllers\AdminDiaryController::class, 'destroy'])->name('diaries.destroy');
    Route::patch('/diaries/{diary}/toggle', [App\Http\Controllers\AdminDiaryController::class, 'toggleActive'])->name('diaries.toggle');

    // Keychains Catalog Manager (20 Editions)
    Route::get('/keychains', [App\Http\Controllers\AdminKeychainController::class, 'index'])->name('keychains.index');
    Route::post('/keychains', [App\Http\Controllers\AdminKeychainController::class, 'store'])->name('keychains.store');
    Route::put('/keychains/{keychain}', [App\Http\Controllers\AdminKeychainController::class, 'update'])->name('keychains.update');
    Route::delete('/keychains/{keychain}', [App\Http\Controllers\AdminKeychainController::class, 'destroy'])->name('keychains.destroy');
    Route::patch('/keychains/{keychain}/toggle', [App\Http\Controllers\AdminKeychainController::class, 'toggleActive'])->name('keychains.toggle');

    // Card Holders Catalog Manager (12 Models)
    Route::get('/card-holders', [App\Http\Controllers\AdminCardHolderController::class, 'index'])->name('card-holders.index');
    Route::post('/card-holders', [App\Http\Controllers\AdminCardHolderController::class, 'store'])->name('card-holders.store');
    Route::put('/card-holders/{cardHolder}', [App\Http\Controllers\AdminCardHolderController::class, 'update'])->name('card-holders.update');
    Route::delete('/card-holders/{cardHolder}', [App\Http\Controllers\AdminCardHolderController::class, 'destroy'])->name('card-holders.destroy');
    Route::patch('/card-holders/{cardHolder}/toggle', [App\Http\Controllers\AdminCardHolderController::class, 'toggleActive'])->name('card-holders.toggle');

    Route::get('/inquiries/export', [AdminController::class, 'exportCsv'])->name('inquiries.export');
    Route::put('/inquiries/{inquiry}', [AdminController::class, 'update'])->name('inquiries.update');
    Route::patch('/inquiries/{inquiry}/status', [AdminController::class, 'updateStatus'])->name('inquiries.status');
    Route::delete('/inquiries/{inquiry}', [AdminController::class, 'destroy'])->name('inquiries.destroy');
});

