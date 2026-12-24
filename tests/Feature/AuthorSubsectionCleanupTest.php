<?php

use App\Models\AuthorSection;
use App\Models\AuthorSubsection;
use Database\Seeders\AuthorSubsectionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('deletes outdated subsections and seo without prepared statements', function () {
    $section = AuthorSection::query()->create([
        'title' => 'Раздел',
        'slug' => 'ap-is',
        'icon' => 'law-52',
    ]);
    AuthorSubsection::query()->create([
        'author_section_id' => $section->id,
        'title' => 'Оставить',
        'slug' => 'ap-is/support',
        'price' => 100,
    ]);
    AuthorSubsection::query()->create([
        'author_section_id' => $section->id,
        'title' => 'Оставить с кавычкой',
        'slug' => "ap-is/quote'ok",
    ]);
    AuthorSubsection::query()->create([
        'author_section_id' => $section->id,
        'title' => 'Удалить',
        'slug' => 'ap-is/outdated',
    ]);
    DB::table('seo_data')->insert([
        ['url' => 'avtor/ap-is/support', 'seo_title' => 'Keep', 'seoable_type' => AuthorSubsection::class],
        ['url' => 'avtor/ap-is/outdated', 'seo_title' => 'Remove', 'seoable_type' => AuthorSubsection::class],
    ]);

    $seeder = new class extends AuthorSubsectionSeeder
    {
        public function cleanup(array $sectionIds, array $slugs): void
        {
            $this->removeOutdatedSubsections($sectionIds, $slugs);
        }
    };
    $seeder->cleanup([$section->id], ['ap-is/support', "ap-is/quote'ok"]);

    $this->assertDatabaseMissing('author_subsections', ['slug' => 'ap-is/outdated']);
    $this->assertDatabaseMissing('seo_data', ['url' => 'avtor/ap-is/outdated']);
    $this->assertDatabaseHas('author_subsections', ['slug' => 'ap-is/support']);
    $this->assertDatabaseHas('author_subsections', ['slug' => "ap-is/quote'ok"]);
    $this->assertDatabaseHas('seo_data', ['url' => 'avtor/ap-is/support']);
});
