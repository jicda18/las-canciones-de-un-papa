<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('stores')->insertOrIgnore([
            'name' => 'Spotify',
            'logo_path' => 'https://cloudinary-cdn.ffm.to/s--e_GXTT_B--/h_64,c_scale/f_webp/https%3A%2F%2Fassets.ffm.to%2Fimages%2Flogo%2Fmusic-service_spotify.png',
            'position' => 1,
            'artist_url' => 'https://open.spotify.com/artist/3rjEPune7ut0zwx7m1XfEY',
        ]);
        DB::table('stores')->insertOrIgnore([
            'name' => 'YouTube Music',
            'logo_path' => 'https://cloudinary-cdn.ffm.to/s--jKHhMXwr--/h_64,c_scale/f_webp/https%3A%2F%2Fassets.ffm.to%2Fimages%2Flogo%2Fmusic-service_youtubemusic_new.png',
            'position' => 2,
            'artist_url' => 'https://music.youtube.com/channel/UCK6Se7xVhO9dsq5RcWE7BHw',
        ]);
        DB::table('stores')->insertOrIgnore([
            'name' => 'YouTube',
            'logo_path' => 'https://cloudinary-cdn.ffm.to/s--nYvVzXAq--/h_64,c_scale/f_webp/https%3A%2F%2Fassets.ffm.to%2Fimages%2Flogo%2Fmusic-service_youtube.png',
            'position' => 3,
            'artist_url' => 'https://www.youtube.com/channel/UCK6Se7xVhO9dsq5RcWE7BHw',
        ]);
        DB::table('stores')->insertOrIgnore([
            'name' => 'Amazon Music',
            'logo_path' => 'https://cloudinary-cdn.ffm.to/s--uf3wpRWG--/h_64,c_scale/f_webp/https%3A%2F%2Fassets.ffm.to%2Fimages%2Flogo%2Fmusic-service_amazon.png',
            'position' => 5,
            'artist_url' => 'https://music.amazon.com/artists/B0GDNCMV4R/las-canciones-de-un-pap%C3%A1',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('stores')->where('name', 'Spotify')->delete();
        DB::table('stores')->where('name', 'YouTube Music')->delete();
        DB::table('stores')->where('name', 'YouTube')->delete();
        DB::table('stores')->where('name', 'Amazon Music')->delete();
    }
};
