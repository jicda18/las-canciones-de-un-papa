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
            title: 'Jesús vive dentro en mí',
            coverPath: 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Jesus_vive_dentro_en_mi.jpg',
            releaseDate: '2026-04-04',
            smartLinkUrl: 'https://ditto.fm/jesus-vive-dentro-en-mi',
            description: '',
        );

        $tracks = [
            [
                'title' => 'Jesús vive dentro en mí',
                'description' => '',
                'coverPath' => 'https://eu2.contabostorage.com/b506db52d7524bdf98919e96f03241c1:public/las-canciones-de-un-papa/Jesus_vive_dentro_en_mi.jpg',
                'duration' => 164,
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
