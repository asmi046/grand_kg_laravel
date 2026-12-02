<?php

namespace Database\Factories;

use App\Models\LegalCase;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LegalCase>
 */
class LegalCaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => Str::slug(fake()->unique()->words(3, true)),
            'category' => 'Судебная практика · '.fake()->word(),
            'title' => fake()->sentence(),
            'subtitle' => fake()->sentence(),
            'excerpt' => fake()->paragraph(),
            'case_number' => 'А40-'.fake()->numerify('######').'/'.fake()->year(),
            'court' => 'Арбитражный суд г. Москвы',
            'decision_date' => fake()->date(),
            'result_amount' => fake()->randomFloat(2, 100000, 5000000),
            'content' => [
                [
                    'title' => 'Фабула',
                    'title_type' => 'h2',
                    'text' => '<p>'.fake()->paragraph().'</p>',
                ],
                [
                    'title' => null,
                    'title_type' => 'paragraph',
                    'text' => '<p>'.fake()->paragraph().'</p>',
                ],
            ],
            'results' => [
                ['value' => '1 000 000 ₽', 'label' => 'взыскано в пользу доверителя'],
            ],
            'cta_title' => fake()->sentence(),
            'cta_text' => fake()->paragraph(),
            'disclaimer' => 'Указанный результат достигнут в конкретном деле и не гарантирует аналогичного исхода в других спорах.',
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
