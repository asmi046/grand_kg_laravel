<?php

namespace Database\Factories;

use App\Models\PageBlock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageBlock>
 */
class PageBlockFactory extends Factory
{
    public function definition(): array
    {
        return [
            'page' => PageBlock::PAGE_ABOUT,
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
