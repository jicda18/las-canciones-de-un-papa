<?php

namespace Database\Factories;

use App\Models\Link;
use App\Models\Release;
use App\Models\Store;
use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Link>
 */
class LinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $linkableModel = $this->faker->randomElement([Release::class, Track::class]);
        $linkable = $linkableModel === Release::class
            ? Release::factory()->create()
            : Track::factory()->create();

        return [
            'store_id' => Store::factory(),
            'linkable_id' => $linkable->id,
            'linkable_type' => $linkableModel,
            'url' => $this->faker->url(),
            'position' => $this->faker->numberBetween(0, 10),
        ];
    }
}
