<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::livewire('settings/profile', 'pages::settings.profile')->name('profile.edit');
});

Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
    Route::livewire('settings/site', 'pages::settings.site')->name('site.edit');
});
