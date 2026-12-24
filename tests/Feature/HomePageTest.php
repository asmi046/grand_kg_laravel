<?php

use App\Models\HomeBlock;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows home page with default blocks', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Юридические услуги для бизнеса')
        ->assertSee('Почему мы');
});

it('renders block content from database by key', function () {
    HomeBlock::factory()->create([
        'key' => HomeBlock::KEY_HERO,
        'title' => 'Тестовый заголовок hero',
        'subtitle' => 'Тестовый надзаголовок',
        'content' => [
            'text' => 'Тестовый текст hero',
            'buttons' => [
                ['label' => 'Тестовая кнопка', 'url' => '#test', 'style' => 'ghost'],
            ],
        ],
    ]);

    HomeBlock::factory()->create([
        'key' => HomeBlock::KEY_ADVANTAGES,
        'title' => 'Тестовые преимущества',
        'subtitle' => 'Надзаголовок',
        'content' => [
            'items' => [
                ['icon' => 'law-47', 'title' => 'Первый пункт', 'text' => 'Текст первого пункта'],
            ],
        ],
    ]);

    HomeBlock::factory()->create([
        'key' => HomeBlock::KEY_ABOUT,
        'title' => 'Иван Иванов',
        'subtitle' => 'Партнер',
        'content' => [
            'texts' => [['text' => 'Описание компании из базы']],
            'stats' => [['value' => '20', 'label' => 'лет опыта']],
        ],
    ]);

    HomeBlock::factory()->create([
        'key' => HomeBlock::KEY_CTA,
        'title' => 'Кастомный CTA',
        'subtitle' => 'Кастомный текст CTA',
        'content' => ['phone' => '+79999999999'],
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Тестовый заголовок hero')
        ->assertSee('Тестовый текст hero')
        ->assertSee('Тестовая кнопка')
        ->assertSee('Первый пункт')
        ->assertSee('Иван Иванов')
        ->assertSee('Описание компании из базы')
        ->assertSee('20')
        ->assertSee('Кастомный CTA')
        ->assertSee('tel:+79999999999');
});

it('hides inactive blocks and falls back to defaults', function () {
    HomeBlock::factory()->create([
        'key' => HomeBlock::KEY_HERO,
        'title' => 'Скрытый заголовок',
        'is_active' => false,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Скрытый заголовок')
        ->assertSee('Юридические услуги для бизнеса');
});
