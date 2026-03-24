<?php

namespace App\Http\Controllers;

use App\Models\Release;
use App\Models\Track;
use Illuminate\View\View;

class ReleaseController extends Controller
{
    public function show(string $slug): View
    {
        $release = Release::whereSlug($slug)
            ->with(['tracks.links.store' => fn ($query) => $query->orderBy('position')])
            ->with(['links.store' => fn ($query) => $query->orderBy('position')])
            ->firstOrFail();

        // Generate JSON-LD schema for MusicAlbum
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'MusicAlbum',
            'name' => $release->title,
            'description' => $release->description,
            'image' => $release->cover,
            'datePublished' => $release->release_date->toIso8601String(),
            'byArtist' => [
                '@type' => 'MusicGroup',
                'name' => 'Las Canciones de un Papá',
                'url' => route('home'),
            ],
            'recordLabel' => [
                '@type' => 'Organization',
                'name' => 'CRUXYS MUSIC',
            ],
            'track' => $release->tracks->map(fn ($track) => [
                '@type' => 'MusicRecording',
                'name' => $track->title,
                'duration' => 'PT'.intval($track->duration).'M',
                'position' => $track->position,
            ])->toArray(),
        ];

        $schemaJson = json_encode($schema);

        return view('releases.show', compact('release', 'schemaJson'));
    }

    public function showTrack(string $releaseSlug, string $trackSlug): View
    {
        $release = Release::whereSlug($releaseSlug)->firstOrFail();

        $track = Track::whereSlug($trackSlug)
            ->whereReleaseId($release->id)
            ->with(['links.store' => fn ($query) => $query->orderBy('position')])
            ->firstOrFail();

        // Generate JSON-LD schema for MusicRecording
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'MusicRecording',
            'name' => $track->title,
            'description' => $track->description,
            'image' => $track->cover,
            'duration' => 'PT'.intval($track->duration).'M',
            'datePublished' => $release->release_date->toIso8601String(),
            'byArtist' => [
                '@type' => 'MusicGroup',
                'name' => 'Las Canciones de un Papá',
                'url' => route('home'),
            ],
            'inAlbum' => [
                '@type' => 'MusicAlbum',
                'name' => $release->title,
                'url' => route('releases.show', $release->slug),
            ],
            'recordLabel' => [
                '@type' => 'Organization',
                'name' => 'CRUXYS MUSIC',
            ],
        ];

        $schemaJson = json_encode($schema);

        return view('releases.tracks.show', compact('release', 'track', 'schemaJson'));
    }
}
