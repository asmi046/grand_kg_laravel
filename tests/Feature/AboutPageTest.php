<?php

use App\Models\PageBlock;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows about page with default block', function () {
    $this->get(route('about.index'))
        ->assertOk()
        ->assertSee('Экспертиза, которой доверяют')
        ->assertSee('Связаться с нами');
});

it('renders block content from database by page and key', function () {
    PageBlock::factory()->create([
        'page' => PageBlock::PAGE_ABOUT,
        'key' => PageBlock::KEY_INTRO,
        'title' => 'Кастомный заголовок about',
        'subtitle' => 'Кастомный надзаголовок',
        'content' => [
            'texts' => [
                ['text' => 'Первый текст из базы'],
                ['text' => 'Второй текст из базы'],
            ],
            'button' => ['label' => 'Написать нам', 'url' => '/write'],
            'images' => [
                ['image' => 'img/ab_1.webp', 'alt' => 'Фото из базы'],
            ],
        ],
    ]);

    $this->get(route('about.index'))
        ->assertOk()
        ->assertSee('Кастомный заголовок about')
        ->assertSee('Кастомный надзаголовок')
        ->assertSee('Первый текст из базы')
        ->assertSee('Второй текст из базы')
        ->assertSee('Написать нам')
        ->assertSee('/write')
        ->assertSee('Фото из базы');
});

it('hides inactive blocks and falls back to defaults', function () {
    PageBlock::factory()->create([
        'page' => PageBlock::PAGE_ABOUT,
        'key' => PageBlock::KEY_INTRO,
        'title' => 'Скрытый заголовок',
        'is_active' => false,
    ]);

    $this->get(route('about.index'))
        ->assertOk()
        ->assertDontSee('Скрытый заголовок')
        ->assertSee('Экспертиза, которой доверяют');
});

it('does not mix blocks from other pages', function () {
    PageBlock::factory()->create([
        'page' => 'services',
        'key' => PageBlock::KEY_INTRO,
        'title' => 'Блок другой страницы',
    ]);

    $this->get(route('about.index'))
        ->assertOk()
        ->assertDontSee('Блок другой страницы');
});
