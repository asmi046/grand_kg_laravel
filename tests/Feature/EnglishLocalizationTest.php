<?php

use App\Models\AuthorSection;
use App\Models\Company;
use App\Models\LegalCase;
use App\Models\Menu\Menu;
use App\Models\Page\Page;
use App\Models\PriceOffer;
use App\Models\SeoData;
use App\Models\Service;
use Database\Seeders\EnglishContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

uses(RefreshDatabase::class);

it('serves english pages under /en and keeps russian routes unchanged', function () {
    $this->get('/en')
        ->assertSuccessful()
        ->assertSee('<html lang="en">', false)
        ->assertSee('Legal services for business')
        ->assertSee('<meta property="og:locale" content="en_US" />', false)
        ->assertSee('hreflang="ru"', false)
        ->assertSee('hreflang="en"', false)
        ->assertSee('href="'.route('en.services.index').'"', false);
    expect(preg_match('#<link rel="canonical" href="[^"]+/en" />#', $this->get('/en')->getContent()))->toBe(1);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('<html lang="ru">', false)
        ->assertSee('Юридические услуги для бизнеса')
        ->assertSee('<meta property="og:locale" content="ru_RU" />', false)
        ->assertDontSee('<meta name="robots" content="noindex, follow" />', false);
});

it('renders target language letters inside header social links', function () {
    $enHtml = $this->get('/en')->assertSuccessful()->getContent();
    $ruHtml = $this->get('/')->assertSuccessful()->getContent();

    expect(substr_count($enHtml, 'class="header-social"'))->toBe(1)
        ->and(preg_match('/<div class="header-social">\s*<a class="button button-outline button-icon header-language"[^>]*>\s*<span class="header-language-code">RU<\/span>/', $enHtml))->toBe(1)
        ->and(str_contains($ruHtml, '<span class="header-language-code">EN</span>'))->toBeTrue();
});

it('keeps the copyright header phone and email in the shared contacts column', function () {
    $html = $this->get('/avtor')->assertSuccessful()->getContent();

    expect(preg_match('/<div class="header-contacts">.*?header-phone-autor.*?header-email.*?<\/div>\s*<div class="header-social">/s', $html))->toBe(1)
        ->and(preg_match('/<\/div>\s*<a class="header-phone header-phone-autor"/s', $html))->toBe(0);
});

it('renders english model fields and falls back with noindex when missing', function () {
    Service::query()->create([
        'title' => 'Русская услуга',
        'title_en' => 'English service title',
        'slug' => 'translated-service',
        'short_description' => 'Русское описание',
        'short_description_en' => 'English short description',
    ]);
    Service::query()->create([
        'title' => 'Непереведённая услуга',
        'slug' => 'fallback-service',
    ]);

    $this->get('/en/services/translated-service')
        ->assertSuccessful()
        ->assertSee('English service title')
        ->assertSee('English short description')
        ->assertDontSee('Русское описание')
        ->assertSee('hreflang="ru" href="', false);

    $this->get('/en/services/fallback-service')
        ->assertSuccessful()
        ->assertSee('Непереведённая услуга')
        ->assertSee('<meta name="robots" content="noindex, follow" />', false);
});

it('localizes database menus and caches menu titles per locale safely', function () {
    Menu::query()->create(['menu_name' => 'Главное меню', 'title' => 'Услуги', 'title_en' => 'Services', 'lnk' => '/services', 'order' => 1]);
    Menu::query()->create(['menu_name' => 'Главное меню', 'title' => 'О нас', 'title_en' => 'About us', 'lnk' => '/about', 'order' => 2]);
    Cache::forget('menu_Главное меню');

    $this->get('/')->assertSee('>Услуги</a>', false)->assertSee('href="/services"', false);
    $this->get('/en')->assertSee('>Services</a>', false)->assertSee('href="/en/services"', false);
});

it('renders translated legal case json blocks', function () {
    $case = LegalCase::factory()->create([
        'slug' => 'english-case',
        'title' => 'Русский заголовок дела',
        'title_en' => 'English case heading',
        'category_en' => 'Case law · Leasing',
        'excerpt_en' => 'English excerpt',
        'content_en' => [
            ['title' => 'English facts', 'title_type' => 'h2', 'text' => '<p>English body text</p>'],
        ],
    ]);

    $this->get('/en/cases/'.$case->slug)
        ->assertSuccessful()
        ->assertSee('English case heading')
        ->assertSee('English facts')
        ->assertSee('English body text', false)
        ->assertDontSee('Русский заголовок дела');
});

it('returns localized company modal data and english section links', function () {
    $section = AuthorSection::query()->create([
        'title' => 'Защита прав',
        'title_en' => 'Rights protection',
        'slug' => 'rights',
        'icon' => 'law-52',
    ]);
    $company = Company::query()->create([
        'title' => 'Acme',
        'region' => 'г. Курск',
        'region_en' => 'Kursk',
        'is_published' => true,
    ]);
    $company->sections()->attach($section);

    $this->getJson('/en/company/'.$company->id)
        ->assertSuccessful()
        ->assertJsonPath('region', 'Kursk')
        ->assertJsonPath('sections.0.title', 'Rights protection')
        ->assertJsonPath('sections.0.url', url('/en/avtor/rights'));
});

it('renders custom service templates and static pages on english routes', function (string $template) {
    Service::query()->create([
        'title' => 'Услуга',
        'title_en' => 'Translated service',
        'slug' => 'custom-service',
        'template' => $template,
    ]);

    $this->get('/en/services/custom-service')
        ->assertSuccessful()
        ->assertSee('<html lang="en">', false);
})->with([
    'arbitration' => 'arbitragnoe-pravo',
    'bankruptcy' => 'bankrotstvo-main',
    'corporate' => 'korporativnoe-pravo',
    'tax' => 'nalogovie-spori',
    'business support' => 'soprovogdenie-biznesa',
]);

it('uses english seo data, sitemap alternates and localized footer links', function () {
    SeoData::query()->create([
        'url' => 'services',
        'seo_title' => 'Русский SEO',
        'seo_description' => 'Русское описание',
        'seo_title_en' => 'English SEO services',
        'seo_description_en' => 'English SEO description',
    ]);
    Cache::forget('seo_i18n_'.md5('services'));
    Page::query()->create(['title' => 'Документ', 'title_en' => 'Document', 'slug' => 'doc', 'description' => 'Текст', 'description_en' => 'Text']);

    $this->get('/en/services')
        ->assertSuccessful()
        ->assertSee('English SEO services')
        ->assertSee('English SEO description')
        ->assertSee('href="/en/page/o-failax-cookie"', false);

    $this->get('/sitemap.xml')
        ->assertSuccessful()
        ->assertHeader('content-type', 'application/xml; charset=UTF-8')
        ->assertSee('/en/page/doc', false);
});

it('seeds english content idempotently', function () {
    Menu::query()->create(['menu_name' => 'Главное меню', 'title' => 'Услуги', 'lnk' => '/services']);
    PriceOffer::query()->create(['title' => 'Устная консультация', 'price' => 3000]);

    $this->seed(EnglishContentSeeder::class);
    $this->seed(EnglishContentSeeder::class);

    expect(Menu::first()->title_en)->toBe('Services')
        ->and(PriceOffer::first()->title_en)->toContain('Oral consultation');
});
