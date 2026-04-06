<?php

use App\Http\Controllers\ReleaseController;
use App\Http\Controllers\SitemapController;
use App\Livewire\Admin\Releases;
use App\Livewire\Admin\Stores;
use App\Livewire\Admin\Tracks;
use Illuminate\Support\Facades\Route;

// Public routes cached by `CacheResponse` middleware
Route::middleware([\App\Http\Middleware\CacheResponse::class])->group(function () {
    Route::view('/', 'welcome')->name('home');
    Route::view('releases', 'releases')->name('releases');
    Route::get('releases/{slug}', [ReleaseController::class, 'show'])->name('releases.show');
    Route::view('tracks', 'tracks')->name('tracks');
    Route::get('tracks/{slug}', [ReleaseController::class, 'showTrack'])->where('slug', '.*')->name('tracks.show');

    Route::get('sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');

    Route::view('privacidad', 'pages.privacy')->name('privacy');
    Route::view('terminos', 'pages.terms')->name('terms');
});

Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
    Route::view('/', 'dashboard')->name('dashboard');
    Route::get('lanzamientos', Releases::class)->name('admin.releases');
    Route::get('canciones', Tracks::class)->name('admin.tracks');
    Route::get('plataformas', Stores::class)->name('admin.stores');
    Route::get('usuarios', \App\Livewire\Admin\Users::class)->name('admin.users');
});

require __DIR__.'/settings.php';
