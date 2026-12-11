<?php

use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/search', SearchController::class)->name('search');

Route::get('/claim', [ClaimController::class, 'create'])->name('claim.create');
Route::post('/claim', [ClaimController::class, 'store'])->middleware('throttle:6,1')->name('claim.store');

// County -> Town -> Groomer hierarchy (PRD §7.1). Keep these LAST: they are catch-all shaped.
Route::get('/{county}', [DirectoryController::class, 'county'])->name('counties.show');
Route::get('/{county}/{town}', [DirectoryController::class, 'town'])->name('towns.show');
Route::get('/{county}/{town}/{groomer}', [DirectoryController::class, 'groomer'])->name('groomers.show');
Route::post('/{county}/{town}/{groomer}/enquire', [DirectoryController::class, 'enquire'])
    ->middleware('throttle:6,1')->name('groomers.enquire');
