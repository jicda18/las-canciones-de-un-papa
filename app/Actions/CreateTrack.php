<?php

namespace App\Actions;

use App\Models\Release;
use App\Models\Track;
use Illuminate\Support\Str;

class CreateTrack
{
    public function execute(Release $release, string $title, string $coverPath, int $duration, string $description, int $position = 1): Track
    {
        return Track::create([
            'release_id' => $release->id,
            'title' => $title,
            'slug' => $release->slug.'/'.Str::slug($title),
            'cover_path' => $coverPath,
            'duration' => $duration,
            'description' => $description,
            'position' => $position,
        ]);
    }
}
