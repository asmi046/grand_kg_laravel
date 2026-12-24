<?php

use App\Models\AuthorSection;
use App\Models\AuthorSubsection;
use App\Models\LegalCase;
use App\Models\Page\Page;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders localized prices H1 on Russian and English pages', function () {
    $this->get('/prices')
        ->assertSuccessful()
        ->assertSee('<h1>Цены на юридические услуги</h1>', false);

    $this->get('/en/prices')
        ->assertSuccessful()
        ->assertSee('<h1>Legal service prices</h1>', false);
});

it('uses canonical origin and clean self canonical urls even on www requests with query parameters', function () {
    config(['app.url' => 'https://grand-kg.ru']);

    foreach ([
        '/prices' => 'https://grand-kg.ru/prices',
        '/en/prices' => 'https://grand-kg.ru/en/prices',
        '/' => 'https://grand-kg.ru',
        '/en' => 'https://grand-kg.ru/en',
        '/services' => 'https://grand-kg.ru/services',
        '/en/contacts' => 'https://grand-kg.ru/en/contacts',
    ] as $path => $canonical) {
        $url = 'http://www.grand-kg.ru'.($path === '/' ? '' : $path).'?utm_source=audit&page=2';
        $response = $this->get($url);

        $response->assertSuccessful()->assertSee('<link rel="canonical" href="'.$canonical.'" />', false);
        $response->assertSee('<meta property="og:url" content="'.$canonical.'" />', false);
    }
});

it('includes all meaningful public entities in sitemap without english fields and lists RU and EN loc URLs', function () {
    config(['app.url' => 'https://grand-kg.ru']);

    $page = Page::query()->create([
        'title' => 'Страница без перевода',
        'slug' => 'only-russian-page',
        'description' => 'Текст',
    ]);
    $service = Service::query()->create([
        'title' => 'Услуга без перевода',
        'slug' => 'only-russian-service',
    ]);
    $publishedCase = LegalCase::factory()->create([
        'slug' => 'published-case-without-en',
        'title_en' => null,
        'content_en' => null,
        'is_published' => true,
    ]);
    LegalCase::factory()->create([
        'slug' => 'draft-case-excluded',
        'is_published' => false,
    ]);
    $section = AuthorSection::query()->create([
        'title' => 'Раздел без перевода',
        'slug' => 'only-russian-section',
        'icon' => 'law',
    ]);
    $subsection = AuthorSubsection::query()->create([
        'author_section_id' => $section->id,
        'title' => 'Подраздел без перевода',
        'slug' => 'only-russian-section/only-russian-child',
    ]);

    $response = $this->get('/sitemap.xml')->assertSuccessful();
    $dom = new DOMDocument;
    $dom->loadXML($response->getContent());
    $locs = [];
    foreach ($dom->getElementsByTagName('loc') as $element) {
        $locs[] = $element->nodeValue;
    }

    $expected = [
        'https://grand-kg.ru',
        'https://grand-kg.ru/en',
        'https://grand-kg.ru/contacts',
        'https://grand-kg.ru/en/contacts',
        'https://grand-kg.ru/prices',
        'https://grand-kg.ru/en/prices',
        'https://grand-kg.ru/about',
        'https://grand-kg.ru/en/about',
        'https://grand-kg.ru/avtor',
        'https://grand-kg.ru/en/avtor',
        'https://grand-kg.ru/services',
        'https://grand-kg.ru/en/services',
        'https://grand-kg.ru/cases',
        'https://grand-kg.ru/en/cases',
        'https://grand-kg.ru/page/'.$page->slug,
        'https://grand-kg.ru/en/page/'.$page->slug,
        'https://grand-kg.ru/services/'.$service->slug,
        'https://grand-kg.ru/en/services/'.$service->slug,
        'https://grand-kg.ru/cases/'.$publishedCase->slug,
        'https://grand-kg.ru/en/cases/'.$publishedCase->slug,
        'https://grand-kg.ru/avtor/'.$section->slug,
        'https://grand-kg.ru/en/avtor/'.$section->slug,
        'https://grand-kg.ru/avtor/'.$subsection->slug,
        'https://grand-kg.ru/en/avtor/'.$subsection->slug,
    ];

    foreach ($expected as $url) {
        expect(in_array($url, $locs, true))->toBeTrue("Missing sitemap URL: {$url}");
    }

    expect($locs)->toHaveCount(24)
        ->and(count(array_unique($locs)))->toBe(24)
        ->and($locs)->not->toContain('https://grand-kg.ru/cases/draft-case-excluded')
        ->and($response->getContent())->not->toContain('/company/');

    foreach ($dom->getElementsByTagName('url') as $urlElement) {
        expect($urlElement->getElementsByTagNameNS('http://www.w3.org/1999/xhtml', 'link'))->toHaveCount(3);
    }
});
