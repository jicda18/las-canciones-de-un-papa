<?php

use App\Models\Store;

it('returns logo_path when it is a valid url', function () {
    $store = Store::factory()->make([
        'logo_path' => 'https://example.com/logo.png',
    ]);

    expect($store->logo)->toBe('https://example.com/logo.png');
});

it('returns default logo when logo_path is not a valid url', function () {
    $store = Store::factory()->make([
        'logo_path' => 'not-a-url',
    ]);

    expect($store->logo)->toBe(asset('images/logo.png'));
});

it('returns default logo when logo_path is null', function () {
    $store = Store::factory()->make([
        'logo_path' => null,
    ]);

    expect($store->logo)->toBe(asset('images/logo.png'));
});
