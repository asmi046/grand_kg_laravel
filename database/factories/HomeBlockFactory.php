<?php

namespace Database\Factories;

use App\Models\HomeBlock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HomeBlock>
 */
class HomeBlockFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(),
            'title' => fake()->sentence(3),
            'subtitle' => fake()->optional()->sentence(4),
            'content' => null,
            'image' => null,
            'image2' => null,
            'is_active' => true,
        ];
    }
}
