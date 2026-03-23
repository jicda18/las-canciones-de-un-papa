<?php

use App\Models\Release;
use App\Models\Track;

it('filters releases of type album (more than 1 track)', function () {
    $album = Release::factory()->create();
    Track::factory()->count(3)->create(['release_id' => $album->id]);

    $single = Release::factory()->create();
    Track::factory()->create(['release_id' => $single->id]);

    $results = Release::query()->ofType('album')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($album->id);
});

it('filters releases of type single (1 or fewer tracks)', function () {
    $album = Release::factory()->create();
    Track::factory()->count(3)->create(['release_id' => $album->id]);

    $single = Release::factory()->create();
    Track::factory()->create(['release_id' => $single->id]);

    $noTracks = Release::factory()->create();

    $results = Release::query()->ofType('single')->get();

    expect($results)->toHaveCount(2)
        ->and($results->pluck('id')->toArray())->toContain($single->id, $noTracks->id);
});
