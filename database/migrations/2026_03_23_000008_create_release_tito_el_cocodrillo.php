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
            title: 'Tito El Cocodrillo',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Tito_El_Cocodrillo.jpg',
            releaseDate: '2026-03-06',
            smartLinkUrl: 'https://ditto.fm/tito-el-cocodrillo',
            description: 'Una canción sobre Tito, un cocodrillo muy especial.',
        );

        $createTrack->execute($release, 'Tito El Cocodrillo', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Tito_El_Cocodrillo.jpg', 179, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/track/1RCY45zOoJomvzlWsKoVuF', $spotify->position);
        $createLink->execute($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=nXxwvKDBucw', $youtubeMusic->position);
        $createLink->execute($release, $youtube->id, 'https://www.youtube.com/watch?v=nXxwvKDBucw', $youtube->position);
        $createLink->execute($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GQ5K4W81?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
