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
            title: 'El Dino Tiene Hambre',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/El_Dino_Tiene_Hambre.jpg',
            releaseDate: '2026-02-13',
            smartLinkUrl: 'https://ditto.fm/el-dino-tiene-hambre',
            description: 'Una canción sobre un dinosaurio hambriento.',
        );

        $createTrack->execute($release, 'El Dino Tiene Hambre', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/El_Dino_Tiene_Hambre.jpg', 109, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/track/25p5L04xgMdhcDC9dnK3na', $spotify->position);
        $createLink->execute($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=ASr-NSw42Bs', $youtubeMusic->position);
        $createLink->execute($release, $youtube->id, 'https://www.youtube.com/watch?v=ASr-NSw42Bs', $youtube->position);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
