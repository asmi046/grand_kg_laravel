<?php

use App\Models\LegalCase;
use Database\Seeders\LegalCaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows published cases on the index page', function () {
    $this->seed(LegalCaseSeeder::class);

    $this->get(route('cases.index'))
        ->assertOk()
        ->assertSee('Груз сгорел в пути', false)
        ->assertSee(route('cases.show', 'tax-dispute-gift-usn'), false);
});

it('does not show unpublished cases', function () {
    LegalCase::factory()->create(['is_published' => false, 'title' => 'Скрытый кейс']);
    $published = LegalCase::factory()->create(['is_published' => true]);

    $this->get(route('cases.index'))
        ->assertOk()
        ->assertDontSee('Скрытый кейс')
        ->assertSee($published->title);
});

it('shows a single case with content blocks and results', function () {
    $case = LegalCase::factory()->create([
        'is_published' => true,
        'content' => [
            ['title' => 'Фабула дела', 'title_type' => 'h2', 'text' => '<p>Текст фабулы</p>'],
            ['title' => null, 'title_type' => 'paragraph', 'text' => '<p>Просто абзац</p>'],
        ],
        'results' => [
            ['value' => '4 576 161 ₽', 'label' => 'взыскано в пользу доверителя'],
        ],
    ]);

    $this->get(route('cases.show', $case->slug))
        ->assertOk()
        ->assertSee('Фабула дела')
        ->assertSee('Текст фабулы', false)
        ->assertSee('Просто абзац', false)
        ->assertSee('4 576 161 ₽')
        ->assertSee('взыскано в пользу доверителя');
});

it('returns 404 for unpublished or missing cases', function () {
    $hidden = LegalCase::factory()->create(['is_published' => false]);

    $this->get(route('cases.show', $hidden->slug))->assertNotFound();
    $this->get('/cases/net-takogo-keysa')->assertNotFound();
});
