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
            title: '¿Qué Será?',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/que_sera.jpg',
            releaseDate: '2026-02-06',
            smartLinkUrl: 'https://ditto.fm/que_sera_f0dccdc7',
            description: 'Una canción curiosa sobre qué será lo próximo.',
        );

        $createTrack->execute($release, '¿Qué Será?', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/que_sera.jpg', 94, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/album/5OKZabKPFeHGnNOsWHoGUv', $spotify->position);
        $createLink->execute($release, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_lunEFj3nL_SnkpANw72Gq0REnZ_imMxdk', $youtubeMusic->position);
        $createLink->execute($release, $youtube->id, 'https://www.youtube.com/watch?v=CDSLS6BON2Y&list=OLAK5uy_lunEFj3nL_SnkpANw72Gq0REnZ_imMxdk&index=1', $youtube->position);
        $createLink->execute($release, $amazonMusic->id, 'https://music.amazon.com/albums/B0GK92N5VN?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
