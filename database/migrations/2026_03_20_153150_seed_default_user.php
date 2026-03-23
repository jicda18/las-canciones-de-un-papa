<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('users')->insertOrIgnore([
            'name' => 'Josue Cruz',
            'username' => 'jcruz',
            'email' => 'jcruz@cruxys.dev',
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // Todo: change for production
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')->where('username', 'jcruz')->delete();
    }
};
