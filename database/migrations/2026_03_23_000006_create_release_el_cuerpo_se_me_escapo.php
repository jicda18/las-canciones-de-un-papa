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
            title: 'El cuerpo se me escapó',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/el_cuerpo_se_me_escapo.jpg',
            releaseDate: '2026-02-22',
            smartLinkUrl: 'https://ditto.fm/el-cuerpo-se-me-escapo',
            description: 'Una canción cómica sobre perder el control.',
        );

        $createTrack->execute($release, 'El cuerpo se me escapó', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/el_cuerpo_se_me_escapo.jpg', 112, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/track/5EWr3MhTykGrgwU6NYmp8K', $spotify->position);
        $createLink->execute($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=AQIGeEH40LU', $youtubeMusic->position);
        $createLink->execute($release, $youtube->id, 'https://www.youtube.com/watch?v=AQIGeEH40LU', $youtube->position);
        $createLink->execute($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GMYB6ZF4?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
