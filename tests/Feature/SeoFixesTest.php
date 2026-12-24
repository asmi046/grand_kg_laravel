<?php

use App\Models\AuthorSection;
use App\Models\AuthorSubsection;
use App\Models\Contact;
use App\Models\Menu\Menu;
use App\Models\Page\Page;
use App\Models\PriceOffer;
use App\Models\SeoData;
use Database\Seeders\MenuSeeder;
use Database\Seeders\PageSeeder;
use Database\Seeders\PriceOfferSeeder;
use Database\Seeders\SeoOptimizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

uses(RefreshDatabase::class);

it('aligns price offers with the reference service page and is idempotent', function () {
    (new PriceOfferSeeder)->run();
    (new PriceOfferSeeder)->run();

    expect(PriceOffer::query()->count())->toBe(23)
        ->and(PriceOffer::query()->where('title', 'like', 'Устная консультация (правовой совет)%')->sole()->price)->toBe(15000)
        ->and(PriceOffer::query()->where('title', 'like', 'Устная консультация с предварительным анализом%')->sole()->price)->toBe(15000)
        ->and(PriceOffer::query()->where('title', 'like', 'Составление искового заявления, иного заявления, которыми инициируется дело в арбитражных судах%')->sole()->price)->toBe(90000)
        ->and(PriceOffer::query()->where('title', 'Судебное представительство «под ключ» в арбитражном суде первой инстанции')->sole()->price)->toBe(150000);
});

it('publishes matching cookie and consent content and redirects the former o-nas page', function () {
    (new PageSeeder)->run();

    $englishPages = json_decode(file_get_contents(database_path('seeders/data/en_pages.json')), true, 512, JSON_THROW_ON_ERROR);
    Page::query()->where('slug', 'o-failax-cookie')->update($englishPages['o-failax-cookie']);
    (new SeoOptimizationSeeder)->run();

    $this->get('/page/o-failax-cookie')
        ->assertSuccessful()
        ->assertSee('Политика использования файлов cookie')
        ->assertSee('Уведомление об использовании файлов cookie')
        ->assertDontSee('СОГЛАСИЕ посетителя сайта');

    $this->get('/page/soglasie-na-obrabotku-personalnyx-dannyx')
        ->assertSuccessful()
        ->assertSee('СОГЛАСИЕ посетителя сайта')
        ->assertDontSee('Categories of cookies');

    $this->get('/en/page/o-failax-cookie')
        ->assertSuccessful()
        ->assertSee('<title>Cookie policy - Grand Consulting Group</title>', false)
        ->assertSee('Notice on the use of cookies')
        ->assertDontSee('<meta name="robots" content="noindex, follow" />', false);

    $this->get('/page/o-nas')->assertRedirect('/about')->assertStatus(301);
    $this->get('/en/page/o-nas')->assertRedirect('/en/about')->assertStatus(301);
    $this->get('/author')->assertRedirect('/avtor')->assertStatus(301);
    $this->get('/en/author')->assertRedirect('/en/avtor')->assertStatus(301);

    expect(Page::query()->where('slug', 'o-nas')->exists())->toBeFalse();
});

it('passes the company name from contacts to the map', function () {
    Contact::query()->create(['name' => 'company_name', 'title' => 'Название компании', 'value' => 'Grand Test Company']);
    Contact::query()->create(['name' => 'address', 'title' => 'Адрес', 'value' => 'Курск, тестовый адрес']);
    Contact::query()->create(['name' => 'geo', 'title' => 'Координаты', 'value' => '51.7, 36.1']);
    Cache::forget('all_contacts_name');

    $this->get('/contacts')
        ->assertSuccessful()
        ->assertSee('«Grand Test Company»', false)
        ->assertDontSee('Денталика');
});

it('aligns footer menus with the header and existing services', function () {
    (new MenuSeeder)->run();

    $footerLinks = Menu::query()->where('menu_name', 'Меню в подвале')->orderBy('order')->pluck('lnk')->all();
    $headerLinks = Menu::query()->where('menu_name', 'Главное меню')->orderBy('order')->pluck('lnk')->all();
    $serviceLinks = Menu::query()->where('menu_name', 'Услуги')->orderBy('order')->pluck('lnk')->all();

    expect($footerLinks)->toBe($headerLinks)->toHaveCount(6)
        ->and($serviceLinks)->toHaveCount(5)
        ->and(Menu::query()->where('menu_name', 'Меню в подвале')->where('lnk', '/avtor')->exists())->toBeTrue();

    foreach (['/author', 'soprovozhdenie-procedur-bankrotstva', 'intellektualnaja-sobstvennost', 'soprovozhdenie-sdelok', 'osparivanie-kadastrovoj-stoimosti'] as $oldLink) {
        $this->get('/')->assertDontSee($oldLink, false);
        $this->get('/en')->assertDontSee($oldLink, false);
    }
});

it('uses the green open graph image across the avtor section and its nested pages', function () {
    expect(public_path('img/og-avtor-green.webp'))->toBeFile();

    $section = AuthorSection::query()->create([
        'title' => 'Авторские права',
        'title_en' => 'Copyright',
        'description' => 'Описание',
        'description_en' => 'Description',
        'slug' => 'og-test-rights',
        'icon' => 'law',
    ]);
    AuthorSubsection::query()->create([
        'author_section_id' => $section->id,
        'title' => 'Подраздел',
        'title_en' => 'Subsection',
        'description' => 'Описание',
        'description_en' => 'Description',
        'slug' => $section->slug.'/og-child',
    ]);

    foreach (['/avtor', '/en/avtor', '/avtor/'.$section->slug, '/en/avtor/'.$section->slug, '/avtor/'.$section->slug.'/og-child', '/en/avtor/'.$section->slug.'/og-child'] as $url) {
        $this->get($url)
            ->assertSuccessful()
            ->assertSee('og:image" content="'.asset('img/og-avtor-green.webp').'"', false);
    }

    $this->get('/')->assertSee('og:image" content="'.asset('img/og-grand-kg.webp').'"', false);
});

it('uses the new default open graph image and provides unique clean metadata for all remaining pages', function () {
    expect(public_path('img/og-grand-kg.webp'))->toBeFile();

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('og:image" content="'.asset('img/og-grand-kg.webp').'"', false);

    foreach (SeoOptimizationSeeder::data() as $url => $values) {
        SeoData::query()->create(['url' => $url] + array_combine(
            ['seo_title', 'seo_description', 'seo_title_en', 'seo_description_en'],
            $values,
        ));
    }

    (new SeoOptimizationSeeder)->run();

    $data = SeoOptimizationSeeder::data();
    $this->get('/')->assertSee($data['/'][1], false);
    $titlesRu = [];
    $titlesEn = [];
    $descriptionsRu = [];
    $descriptionsEn = [];
    $postfixRu = ' - '.config('asmiseo.title_postfix');
    $postfixEn = ' - '.config('asmiseo.title_postfix_en');

    foreach ($data as $url => [$titleRu, $descriptionRu, $titleEn, $descriptionEn]) {
        $fullTitleRu = str_contains($titleRu, config('asmiseo.title_postfix')) ? $titleRu : $titleRu.$postfixRu;
        $fullTitleEn = str_contains($titleEn, config('asmiseo.title_postfix_en')) ? $titleEn : $titleEn.$postfixEn;

        expect(mb_strlen($fullTitleRu))->toBeLessThanOrEqual(60)
            ->and(mb_strlen($fullTitleEn))->toBeLessThanOrEqual(60)
            ->and(mb_strlen($descriptionRu))->toBeGreaterThanOrEqual(70)->toBeLessThanOrEqual(160)
            ->and(mb_strlen($descriptionEn))->toBeGreaterThanOrEqual(70)->toBeLessThanOrEqual(160)
            ->and($descriptionRu)->not->toEndWith('...')
            ->and($descriptionEn)->not->toEndWith('...')
            ->and(SeoData::query()->where('url', $url)->value('seo_description'))->toBe($descriptionRu);

        $titlesRu[$fullTitleRu] = true;
        $titlesEn[$fullTitleEn] = true;
        $descriptionsRu[$descriptionRu] = true;
        $descriptionsEn[$descriptionEn] = true;
    }

    expect($titlesRu)->toHaveCount(49)
        ->and($titlesEn)->toHaveCount(49)
        ->and($descriptionsRu)->toHaveCount(49)
        ->and($descriptionsEn)->toHaveCount(49)
        ->and(SeoData::query()->where('url', 'page/o-nas')->exists())->toBeFalse();
});
