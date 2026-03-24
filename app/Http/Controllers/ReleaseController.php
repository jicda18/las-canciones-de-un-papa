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

        return view('releases.show', compact('release'));
    }

    public function showTrack(string $releaseSlug, string $trackSlug): View
    {
        $release = Release::whereSlug($releaseSlug)->firstOrFail();

        $track = Track::whereSlug($trackSlug)
            ->whereReleaseId($release->id)
            ->with(['links.store' => fn ($query) => $query->orderBy('position')])
            ->firstOrFail();

        return view('releases.tracks.show', compact('release', 'track'));
    }
}
