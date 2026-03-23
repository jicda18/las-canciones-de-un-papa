<?php

namespace Database\Factories;

use App\Models\Release;
use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Track>
 */
class TrackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(2);

        return [
            'release_id' => Release::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'cover_path' => null,
            'duration' => sprintf('%d:%02d', $this->faker->numberBetween(2, 5), $this->faker->numberBetween(0, 59)),
            'description' => $this->faker->paragraph(),
            'position' => $this->faker->numberBetween(1, 10),
        ];
    }
}
