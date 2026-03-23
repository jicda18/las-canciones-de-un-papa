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
            title: 'El Gasesito',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/El_Gasesito.jpg',
            releaseDate: '2026-02-27',
            smartLinkUrl: 'https://ditto.fm/el-gasesito',
            description: 'Una canción graciosa sobre los gases.',
        );

        $createTrack->execute($release, 'El Gasesito', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/El_Gasesito.jpg', 79, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/track/0LDf6nlnJrt4GMJ3TY2dX6', $spotify->position);
        $createLink->execute($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=3-VzvMOUUzE', $youtubeMusic->position);
        $createLink->execute($release, $youtube->id, 'https://www.youtube.com/watch?v=3-VzvMOUUzE', $youtube->position);
        $createLink->execute($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GNXFSL1M?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
