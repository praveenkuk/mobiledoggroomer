<?php

use App\Http\Controllers\Account\ListingController as AccountListingController;
use App\Http\Controllers\Admin\ClaimController as AdminClaimController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\ListingController as AdminListingController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/search', SearchController::class)->name('search');

Route::get('/claim', [ClaimController::class, 'create'])->name('claim.create');
Route::post('/claim', [ClaimController::class, 'store'])->middleware('throttle:6,1')->name('claim.store');
Route::get('/add-business', [BusinessController::class, 'create'])->name('business.create');
Route::post('/add-business', [BusinessController::class, 'store'])->middleware('throttle:6,1')->name('business.store');

Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/cookies', [PageController::class, 'cookies'])->name('cookies');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Sign in (groomers and the admin)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->middleware('throttle:8,1')->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin: claims and enquiries inbox
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/claims', [AdminClaimController::class, 'index'])->name('claims');
    Route::post('/claims/{claim}/approve', [AdminClaimController::class, 'approve'])->name('claims.approve');
    Route::post('/claims/{claim}/reject', [AdminClaimController::class, 'reject'])->name('claims.reject');
    Route::get('/submissions', [AdminSubmissionController::class, 'index'])->name('submissions');
    Route::post('/submissions/{submission}/approve', [AdminSubmissionController::class, 'approve'])->name('submissions.approve');
    Route::post('/submissions/{submission}/reject', [AdminSubmissionController::class, 'reject'])->name('submissions.reject');
    Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads');
    Route::patch('/leads/{lead}', [AdminLeadController::class, 'update'])->name('leads.update');
    Route::get('/listings', [AdminListingController::class, 'index'])->name('listings');
    Route::get('/listings/{groomer}', [AdminListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{groomer}', [AdminListingController::class, 'update'])->name('listings.update');
});

// Groomer account: edit own listing, see own enquiries
Route::middleware(['auth', 'role:groomer'])->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountListingController::class, 'dashboard'])->name('dashboard');
    Route::get('/listing/{groomer}', [AccountListingController::class, 'edit'])->name('edit');
    Route::put('/listing/{groomer}', [AccountListingController::class, 'update'])->name('update');
    Route::get('/leads', [AccountListingController::class, 'leads'])->name('leads');
    Route::patch('/leads/{lead}', [AccountListingController::class, 'updateLead'])->name('leads.update');
    Route::get('/password', [AccountListingController::class, 'password'])->name('password');
    Route::put('/password', [AccountListingController::class, 'updatePassword'])->name('password.update');
});

// County -> Town -> Groomer hierarchy (PRD §7.1). Keep these LAST: they are catch-all shaped.
Route::get('/{county}', [DirectoryController::class, 'county'])->name('counties.show');
Route::get('/{county}/{town}', [DirectoryController::class, 'town'])->name('towns.show');
Route::get('/{county}/{town}/{groomer}', [DirectoryController::class, 'groomer'])->name('groomers.show');
Route::post('/{county}/{town}/{groomer}/enquire', [DirectoryController::class, 'enquire'])
    ->middleware('throttle:6,1')->name('groomers.enquire');
