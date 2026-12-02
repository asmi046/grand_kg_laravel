<?php

use App\Models\LegalCase;
use Database\Seeders\LegalCaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('casts content and results to arrays', function () {
    $case = LegalCase::factory()->create();

    expect($case->content)->toBeArray()
        ->and($case->content[0])->toHaveKeys(['title', 'title_type', 'text'])
        ->and($case->results)->toBeArray()
        ->and($case->results[0])->toHaveKeys(['value', 'label']);
});

it('normalizes content blocks with defaults', function () {
    $case = LegalCase::factory()->create([
        'content' => [
            ['text' => '<p>Без заголовка</p>'],
        ],
    ]);

    expect($case->content_blocks)->toBe([
        ['title' => null, 'title_type' => 'paragraph', 'text' => '<p>Без заголовка</p>'],
    ]);
});

it('seeds six published cases from docx materials', function () {
    $this->seed(LegalCaseSeeder::class);

    $cases = LegalCase::query()->ordered()->get();

    expect($cases)->toHaveCount(6)
        ->and($cases->every(fn (LegalCase $case) => $case->is_published))->toBeTrue()
        ->and($cases->pluck('slug')->all())->toContain(
            'cargo-fire-carrier-liability',
            'lease-terminated-by-unauthorized-agent',
            'lease-termination-saldo-recovery',
            'unfair-lease-termination-clause',
            'torg-13-supply-documents',
            'tax-dispute-gift-usn',
        );

    $cases->each(function (LegalCase $case) {
        expect($case->content)->not->toBeEmpty();

        foreach ($case->content as $block) {
            expect($block)->toHaveKeys(['title', 'title_type', 'text'])
                ->and($block['title_type'])->toBeIn(array_keys(LegalCase::TITLE_TYPES));
        }
    });
});

it('is idempotent', function () {
    $this->seed(LegalCaseSeeder::class);
    $this->seed(LegalCaseSeeder::class);

    expect(LegalCase::count())->toBe(6);
});
