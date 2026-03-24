<?php

namespace App\Http\Controllers;

use App\Models\Release;
use App\Models\Track;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $releases = Release::orderBy('updated_at', 'desc')->get();
        $tracks = Track::with('release')->orderBy('updated_at', 'desc')->get();

        return response()
            ->view('sitemap', compact('releases', 'tracks'))
            ->header('Content-Type', 'application/xml');
    }
}
