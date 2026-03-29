<?php

use App\Actions\CreateRelease;
use App\Actions\CreateTrack;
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

        $release = $createRelease->execute(
            title: 'No Sabes, ¡Memorándum de Madrugada!',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/No_Sabes_Memorandum_de_Madrugada.jpg',
            releaseDate: '2026-03-27',
            smartLinkUrl: 'https://ditto.fm/no-sabes-memorandum-de-madrugada',
            description: '',
        );

        $tracks = [
            [
                'title' => 'La cuna tiene púas',
                'description' => '',
                'coverPath' => 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/La_cuna_tiene_puas.jpg',
                'duration' => 223,
            ],
            [
                'title' => 'Es muy dificil ser bebé',
                'description' => '',
                'coverPath' => 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Es_muy_dificil_ser_bebe.jpg',
                'duration' => 303,
            ],
            [
                'title' => 'Territorio Virgen',
                'description' => '',
                'coverPath' => 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Territorio_Virgen.jpg',
                'duration' => 277,
            ],
            [
                'title' => 'La cuna tiene púas (Anexo: Sentimiento Profundo)',
                'description' => '',
                'coverPath' => 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/La_cuna_tiene_puas_Anexo.jpg',
                'duration' => 217,
            ],
            [
                'title' => 'Es muy difícil ser bebé (Anexo: Drama Existencial)',
                'description' => '',
                'coverPath' => 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Es_muy_dificil_ser_bebe_Anexo.jpg',
                'duration' => 229,
            ],
            [
                'title' => 'Territorio Virgen (Anexo Rebeldía Activa)',
                'description' => '',
                'coverPath' => 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Territorio_Virgen_Anexo.jpg',
                'duration' => 279,
            ],
        ];

        foreach ($tracks as $index => $trackData) {
            $createTrack->execute(
                release: $release,
                title: $trackData['title'],
                coverPath: $trackData['coverPath'],
                duration: $trackData['duration'],
                description: $trackData['description'],
                position: $index + 1
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add down logic if necessary
    }
};
