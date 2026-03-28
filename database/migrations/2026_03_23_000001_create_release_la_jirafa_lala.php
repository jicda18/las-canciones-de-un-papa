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
            title: 'La Jirafa Lala',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/la_jirafa_lala.jpg',
            releaseDate: '2026-01-16',
            smartLinkUrl: 'https://ditto.fm/la-jirafa-lala',
            description: 'Una canción infantil divertida acerca de una jirafa llamada Lala.',
        );

        $track = $createTrack->execute($release, 'La Jirafa Lala', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/la_jirafa_lala.jpg', 36, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/album/0gFSfr9u1YfJz6AVFskSK2', $spotify->position);
        $createLink->execute($release, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_lTkI7EA3JAQNuq6la850-Rl9VdEcEyoto', $youtubeMusic->position);
        $createLink->execute($release, $youtube->id, 'https://www.youtube.com/watch?v=96fv5_Wp27s&list=OLAK5uy_kWtXeNhuV2J7qavnrcMsxIMW82pp7EMac', $youtube->position);
        $createLink->execute($release, $amazonMusic->id, 'https://music.amazon.com/albums/B0GDNL5WNZ?ref=dm_ff_amazonmusic_3p&tag=featurefm-20', $amazonMusic->position);

        $createLink->execute($track, $spotify->id, 'https://open.spotify.com/album/0gFSfr9u1YfJz6AVFskSK2', $spotify->position);
        $createLink->execute($track, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_lTkI7EA3JAQNuq6la850-Rl9VdEcEyoto', $youtubeMusic->position);
        $createLink->execute($track, $youtube->id, 'https://www.youtube.com/watch?v=96fv5_Wp27s&list=OLAK5uy_kWtXeNhuV2J7qavnrcMsxIMW82pp7EMac', $youtube->position);
        $createLink->execute($track, $amazonMusic->id, 'https://music.amazon.com/albums/B0GDNL5WNZ?ref=dm_ff_amazonmusic_3p&tag=featurefm-20', $amazonMusic->position);

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
