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
            title: 'Nos vamos de parranda',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Nos_vamos_de_parranda.jpg',
            releaseDate: '2026-03-20',
            smartLinkUrl: 'https://ditto.fm/nos-vamos-de-parranda',
            description: 'Una canción alegre que invita a ponerse a jugar y bailar con los amigos.',
        );

        $createTrack->execute($release, 'Nos vamos de parranda', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Nos_vamos_de_parranda.jpg', 144, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/track/3y3wC6D4tbn9tlj2mzD8xx', $spotify->position);
        $createLink->execute($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=3cdNvHVGMoE', $youtubeMusic->position);
        $createLink->execute($release, $youtube->id, 'https://www.youtube.com/watch?v=3cdNvHVGMoE', $youtube->position);
        $createLink->execute($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GS45GL4L?ref=dm_ff_amazonmusic_3p&tag=featurefm-20', $amazonMusic->position);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
