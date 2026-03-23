<?php

namespace App\Actions;

use App\Models\Release;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CreateRelease
{
    public function execute(string $title, string $coverPath, string $releaseDate, string $smartLinkUrl, string $description): Release
    {
        return Release::create([
            'title' => $title,
            'slug' => Str::slug($title),
            'cover_path' => $coverPath,
            'release_date' => Carbon::parse($releaseDate),
            'smart_link_url' => $smartLinkUrl,
            'description' => $description,
        ]);
    }
}
