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
        $amazonMusic = Store::where('name', 'Amazon Music')->first();

        $release = $createRelease->execute(
            title: 'Pim, Pam, Pum',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Pim_Pam_Pum.jpg',
            releaseDate: '2026-03-13',
            smartLinkUrl: 'https://ditto.fm/pim-pam-pum',
            description: 'Una canción divertida y rítmica para los niños.',
        );

        $createTrack->execute($release, 'Pim, Pam, Pum', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Pim_Pam_Pum.jpg', 134, 'Track principal del álbum');

        $createLink->execute($release, $spotify->id, 'https://open.spotify.com/track/7zdI8SQ339MPkLU99wXxrJ', $spotify->position);
        $createLink->execute($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GR2P8C9H?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
