<?php

use App\Http\Controllers\ReleaseController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('releases', 'releases')->name('releases');
Route::get('releases/{slug}/tracks/{trackSlug}', [ReleaseController::class, 'showTrack'])->where('trackSlug', '.*')->name('releases.tracks.show');
Route::get('releases/{slug}', [ReleaseController::class, 'show'])->name('releases.show');
Route::view('tracks', 'tracks')->name('tracks');

Route::get('sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');

Route::view('privacidad', 'pages.privacy')->name('privacy');
Route::view('terminos', 'pages.terms')->name('terms');

Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
