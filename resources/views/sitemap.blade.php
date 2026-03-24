@php echo '<?xml version="1.0" encoding="UTF-8"?>'; @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Home page -->
    <url>
        <loc>{{ route('home') }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>

    <!-- Releases list page -->
    <url>
        <loc>{{ route('releases') }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>

    <!-- Tracks list page -->
    <url>
        <loc>{{ route('tracks') }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>

    <!-- Individual releases -->
    @foreach ($releases as $release)
        <url>
            <loc>{{ route('releases.show', $release->slug) }}</loc>
            <lastmod>{{ $release->updated_at->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach

    <!-- Individual tracks -->
    @foreach ($tracks as $track)
        @if ($track->release)
            <url>
                <loc>{{ route('releases.tracks.show', [$track->release->slug, $track->slug]) }}</loc>
                <lastmod>{{ $track->updated_at->toAtomString() }}</lastmod>
                <changefreq>monthly</changefreq>
                <priority>0.7</priority>
            </url>
        @endif
    @endforeach
</urlset>
