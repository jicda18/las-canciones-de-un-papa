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
            title: 'Tengo un plan secreto',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Tengo_Un_Plan_Secreto.jpg',
            releaseDate: '2026-01-30',
            smartLinkUrl: 'https://ditto.fm/tengo-un-plan-secreto',
            description: 'Una canción misteriosa sobre un plan secreto.',
        );

        $track = $createTrack->execute($release, 'Tengo un plan secreto', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Tengo_Un_Plan_Secreto.jpg', 120, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/album/2gCZqTCVvhsWxvEnYwVVH1', $spotify->position);
        $createLink->execute($release, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_laI5-I8wQ6N8e_p48R5Yw-keThEH4YB-s', $youtubeMusic->position);
        $createLink->execute($release, $youtube->id, 'https://www.youtube.com/watch?v=H4aqZowZY5k&list=OLAK5uy_laI5-I8wQ6N8e_p48R5Yw-keThEH4YB-s&index=1', $youtube->position);
        $createLink->execute($release, $amazonMusic->id, 'https://music.amazon.com/albums/B0GHRZKKXF?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);

        $createLink->execute($track, $spotify->id, 'https://open.spotify.com/album/2gCZqTCVvhsWxvEnYwVVH1', $spotify->position);
        $createLink->execute($track, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_laI5-I8wQ6N8e_p48R5Yw-keThEH4YB-s', $youtubeMusic->position);
        $createLink->execute($track, $youtube->id, 'https://www.youtube.com/watch?v=H4aqZowZY5k&list=OLAK5uy_laI5-I8wQ6N8e_p48R5Yw-keThEH4YB-s&index=1', $youtube->position);
        $createLink->execute($track, $amazonMusic->id, 'https://music.amazon.com/albums/B0GHRZKKXF?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
