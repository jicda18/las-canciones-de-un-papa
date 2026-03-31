<?php

namespace Database\Factories;

use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Store>
 */
class StoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'logo_path' => 'https://picsum.photos/seed/'.$this->faker->word().'/64/64',
            'position' => $this->faker->numberBetween(0, 10),
            'artist_url' => $this->faker->url(),
        ];
    }
}
