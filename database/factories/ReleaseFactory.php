<?php

namespace Database\Factories;

use App\Models\Release;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Release>
 */
class ReleaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'cover_path' => null,
            'release_date' => $this->faker->dateTimeBetween('-6 months', '+3 months'),
            'smart_link_url' => $this->faker->url(),
            'description' => $this->faker->paragraph(),
        ];
    }
}
