<?php

use App\Models\Link;
use App\Models\Release;
use App\Models\Store;
use App\Models\Track;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

return new class extends Migration
{
    private function createRelease(string $title, string $coverPath, string $releaseDate, string $smartLinkUrl, string $description): Release
    {
        return Release::create([
            'title' => $title,
            'slug' => Str::slug($title),
            'cover_path' => $coverPath,
            'release_date' => Carbon::parse($releaseDate),
            'smart_link_url' => $smartLinkUrl,
            'description' => $description,
        ]);
    }

    private function createTrack(Release $release, string $title, string $coverPath, int $duration, string $description, int $position = 1): Track
    {
        return Track::create([
            'release_id' => $release->id,
            'title' => $title,
            'slug' => $release->slug . '/' . Str::slug($title),
            'cover_path' => $coverPath,
            'duration' => $duration,
            'description' => $description,
            'position' => $position,
        ]);
    }

    private function createLink(Model $linkable, int $storeId, string $url, int $position): Link
    {
        return Link::create([
            'store_id' => $storeId,
            'linkable_id' => $linkable->getKey(),
            'linkable_type' => $linkable->getMorphClass(),
            'url' => $url,
            'position' => $position,
        ]);
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $spotify = Store::where('name', 'Spotify')->first();
        $youtubeMusic = Store::where('name', 'YouTube Music')->first();
        $youtube = Store::where('name', 'YouTube')->first();
        $amazonMusic = Store::where('name', 'Amazon Music')->first();

        $release = $this->createRelease(
            title: 'La Jirafa Lala',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/la_jirafa_lala.jpg',
            releaseDate: '2026-01-16',
            smartLinkUrl: 'https://ditto.fm/la-jirafa-lala',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/album/0gFSfr9u1YfJz6AVFskSK2', $spotify->position);
        $this->createLink($release, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_lTkI7EA3JAQNuq6la850-Rl9VdEcEyoto', $youtubeMusic->position);
        $this->createLink($release, $youtube->id, 'https://www.youtube.com/watch?v=96fv5_Wp27s&list=OLAK5uy_kWtXeNhuV2J7qavnrcMsxIMW82pp7EMac', $youtube->position);
        $this->createLink($release, $amazonMusic->id, 'https://music.amazon.com/albums/B0GDNL5WNZ?ref=dm_ff_amazonmusic_3p&tag=featurefm-20', $amazonMusic->position);

        $this->createTrack($release, 'La Jirafa Lala', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/la_jirafa_lala.jpg', 36, '');

        $release = $this->createRelease(
            title: 'Esa Niña No Quiere Dormir',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/esa_niña_no_quiere_dormir.jpg',
            releaseDate: '2026-01-23',
            smartLinkUrl: 'https://ditto.fm/esa-nina-no-quiere-dormir',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/album/0iw1cwnAkzUGXARreW7sQS', $spotify->position);
        $this->createLink($release, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_kgJeu4j19WmZeXYLvb5EY4DfaHW1dSh44', $youtubeMusic->position);
        $this->createLink($release, $youtube->id, 'https://www.youtube.com/watch?v=-LNQ_G2mE2I&list=OLAK5uy_m1q-PORVy8wOHkjmQJCSZpuNiqcNZTOPc', $youtube->position);
        $this->createLink($release, $amazonMusic->id, 'https://music.amazon.com/albums/B0GDR8CP61?ref=dm_ff_amazonmusic_3p&tag=featurefm-20', $amazonMusic->position);

        $this->createTrack($release, 'Esa Niña No Quiere Dormir', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/esa_niña_no_quiere_dormir.jpg', 113, '');

        $release = $this->createRelease(
            title: 'Tengo un plan secreto',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Tengo_Un_Plan_Secreto.jpg',
            releaseDate: '2026-01-30',
            smartLinkUrl: 'https://ditto.fm/tengo-un-plan-secreto',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/album/2gCZqTCVvhsWxvEnYwVVH1', $spotify->position);
        $this->createLink($release, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_laI5-I8wQ6N8e_p48R5Yw-keThEH4YB-s', $youtubeMusic->position);
        $this->createLink($release, $youtube->id, 'https://www.youtube.com/watch?v=H4aqZowZY5k&list=OLAK5uy_laI5-I8wQ6N8e_p48R5Yw-keThEH4YB-s&index=1', $youtube->position);
        $this->createLink($release, $amazonMusic->id, 'https://music.amazon.com/albums/B0GHRZKKXF?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);

        $this->createTrack($release, 'Tengo un plan secreto', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Tengo_Un_Plan_Secreto.jpg', 120, '');

        $release = $this->createRelease(
            title: '¿Qué Será?',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/que_sera.jpg',
            releaseDate: '2026-02-06',
            smartLinkUrl: 'https://ditto.fm/que_sera_f0dccdc7',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/album/5OKZabKPFeHGnNOsWHoGUv', $spotify->position);
        $this->createLink($release, $youtubeMusic->id, 'https://music.youtube.com/playlist?list=OLAK5uy_lunEFj3nL_SnkpANw72Gq0REnZ_imMxdk', $youtubeMusic->position);
        $this->createLink($release, $youtube->id, 'https://www.youtube.com/watch?v=CDSLS6BON2Y&list=OLAK5uy_lunEFj3nL_SnkpANw72Gq0REnZ_imMxdk&index=1', $youtube->position);
        $this->createLink($release, $amazonMusic->id, 'https://music.amazon.com/albums/B0GK92N5VN?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);

        $this->createTrack($release, '¿Qué Será?', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/que_sera.jpg', 94, '');

        $release = $this->createRelease(
            title: 'El Dino Tiene Hambre',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/El_Dino_Tiene_Hambre.jpg',
            releaseDate: '2026-02-13',
            smartLinkUrl: 'https://ditto.fm/el-dino-tiene-hambre',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/track/25p5L04xgMdhcDC9dnK3na', $spotify->position);
        $this->createLink($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=ASr-NSw42Bs', $youtubeMusic->position);
        $this->createLink($release, $youtube->id, 'https://www.youtube.com/watch?v=ASr-NSw42Bs', $youtube->position);

        $this->createTrack($release, 'El Dino Tiene Hambre', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/El_Dino_Tiene_Hambre.jpg', 109, '');

        $release = $this->createRelease(
            title: 'El cuerpo se me escapó',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/el_cuerpo_se_me_escapo.jpg',
            releaseDate: '2026-02-22',
            smartLinkUrl: 'https://ditto.fm/el-cuerpo-se-me-escapo',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/track/5EWr3MhTykGrgwU6NYmp8K', $spotify->position);
        $this->createLink($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=AQIGeEH40LU', $youtubeMusic->position);
        $this->createLink($release, $youtube->id, 'https://www.youtube.com/watch?v=AQIGeEH40LU', $youtube->position);
        $this->createLink($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GMYB6ZF4?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);

        $this->createTrack($release, 'El cuerpo se me escapó', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/el_cuerpo_se_me_escapo.jpg', 112, '');

        $release = $this->createRelease(
            title: 'El Gasesito',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/El_Gasesito.jpg',
            releaseDate: '2026-02-27',
            smartLinkUrl: 'https://ditto.fm/el-gasesito',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/track/0LDf6nlnJrt4GMJ3TY2dX6', $spotify->position);
        $this->createLink($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=3-VzvMOUUzE', $youtubeMusic->position);
        $this->createLink($release, $youtube->id, 'https://www.youtube.com/watch?v=3-VzvMOUUzE', $youtube->position);
        $this->createLink($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GNXFSL1M?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);

        $this->createTrack($release, 'El Gasesito', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/El_Gasesito.jpg', 79, '');

        $release = $this->createRelease(
            title: 'Tito El Cocodrillo',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Tito_El_Cocodrillo.jpg',
            releaseDate: '2026-03-06',
            smartLinkUrl: 'https://ditto.fm/tito-el-cocodrillo',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/track/1RCY45zOoJomvzlWsKoVuF', $spotify->position);
        $this->createLink($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=nXxwvKDBucw', $youtubeMusic->position);
        $this->createLink($release, $youtube->id, 'https://www.youtube.com/watch?v=nXxwvKDBucw', $youtube->position);
        $this->createLink($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GQ5K4W81?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);

        $this->createTrack($release, 'Tito El Cocodrillo', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Tito_El_Cocodrillo.jpg', 179, '');

        $release = $this->createRelease(
            title: 'Pim, Pam, Pum',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Pim_Pam_Pum.jpg',
            releaseDate: '2026-03-13',
            smartLinkUrl: 'https://ditto.fm/pim-pam-pum',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/track/7zdI8SQ339MPkLU99wXxrJ', $spotify->position);
        $this->createLink($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GR2P8C9H?ref=dm_ff_amazonmusic_3p&tag=dttomsic-21;%20dttomsic11-20', $amazonMusic->position);

        $this->createTrack($release, 'Pim, Pam, Pum', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Pim_Pam_Pum.jpg', 134, '');

        $release = $this->createRelease(
            title: 'Nos vamos de parranda',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Nos_vamos_de_parranda.jpg',
            releaseDate: '2026-03-20',
            smartLinkUrl: 'https://ditto.fm/nos-vamos-de-parranda',
            description: '', // Todo: Add description
        );
        $this->createLink($release, $spotify->id, 'https://open.spotify.com/track/3y3wC6D4tbn9tlj2mzD8xx', $spotify->position);
        $this->createLink($release, $youtubeMusic->id, 'https://music.youtube.com/watch?v=3cdNvHVGMoE', $youtubeMusic->position);
        $this->createLink($release, $youtube->id, 'https://www.youtube.com/watch?v=3cdNvHVGMoE', $youtube->position);
        $this->createLink($release, $amazonMusic->id, 'https://music.amazon.com/tracks/B0GS45GL4L?ref=dm_ff_amazonmusic_3p&tag=featurefm-20', $amazonMusic->position);

        $this->createTrack($release, 'Nos vamos de parranda', 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Nos_vamos_de_parranda.jpg', 144, '');

        // Todo: add No Sabes, ¡Memorándum de Madrugada!
        // $release = $this->createRelease(
        //     title: '',
        //     coverPath: '',
        //     releaseDate: '',
        //     smartLinkUrl: '',
        //     description: '', // Todo: Add description
        // );
        // $this->createLink($release->id, $spotify->id, '', $id->position);
        // $this->createLink($release->id, $youtubeMusic->id, '', $id->position);
        // $this->createLink($release->id, $youtube->id, '', $id->position);
        // $this->createLink($release->id, $amazonMusic->id, '', $id->position);





    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
