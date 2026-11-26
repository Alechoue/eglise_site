<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'album_id' => Album::factory(),
            'path' => 'gallery/'.fake()->uuid().'.webp',
            'caption' => fake()->optional()->sentence(4),
            'position' => fake()->numberBetween(0, 20),
        ];
    }
}
