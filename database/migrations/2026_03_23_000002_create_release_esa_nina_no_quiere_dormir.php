<?php

use App\Actions\CreateLink;
use App\Actions\CreateRelease;
use App\Actions\CreateTrack;
use App\Models\Store;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $createRelease = new CreateRelease;
        $createTrack = new CreateTrack;
        $createLink = new CreateLink;

        $spotify = Store::where('name', 'Spotify')->first();
        $youtubeMusic = Store::where('name', 'YouTube Music')->first();
        $youtube = Store::where('name', 'YouTube')->first();
        $amazonMusic = Store::where('name', 'Amazon Music')->first();

        $release = $createRelease->execute(
            title: 'Esa Niña No Quiere Dormir',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/esa_nina_no_quiere_dormir.jpg',
            releaseDate: '2026-01-23',
            smartLinkUrl: 'https://ditto.fm/esa-nina-no-quiere-dormir',
            description: 'Una canción sobre una niña que no quiere dormir.',
        );

        $track = $createTrack->execute($release, 'Esa Niña No Quiere Dormir', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/esa_nina_no_quiere_dormir.jpg', 113, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/album/0iw1cwnAkzUGXARreW7sQS', $spotify->position);
        $createLink->execute($release, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_kgJeu4j19WmZeXYLvb5EY4DfaHW1dSh44', $youtubeMusic->position);
        $createLink->execute($release, $youtube->id, 'https://www.youtube.com/watch?v=-LNQ_G2mE2I&list=OLAK5uy_m1q-PORVy8wOHkjmQJCSZpuNiqcNZTOPc', $youtube->position);
        $createLink->execute($release, $amazonMusic->id, 'https://music.amazon.com/albums/B0GDR8CP61?ref=dm_ff_amazonmusic_3p&tag=featurefm-20', $amazonMusic->position);

        $createLink->execute($track, $spotify->id, 'https://open.spotify.com/album/0iw1cwnAkzUGXARreW7sQS', $spotify->position);
        $createLink->execute($track, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_kgJeu4j19WmZeXYLvb5EY4DfaHW1dSh44', $youtubeMusic->position);
        $createLink->execute($track, $youtube->id, 'https://www.youtube.com/watch?v=-LNQ_G2mE2I&list=OLAK5uy_m1q-PORVy8wOHkjmQJCSZpuNiqcNZTOPc', $youtube->position);
        $createLink->execute($track, $amazonMusic->id, 'https://music.amazon.com/albums/B0GDR8CP61?ref=dm_ff_amazonmusic_3p&tag=featurefm-20', $amazonMusic->position);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
