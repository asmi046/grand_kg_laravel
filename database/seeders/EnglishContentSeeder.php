<?php

namespace Database\Seeders;

use App\Models\AuthorSection;
use App\Models\AuthorSubsection;
use App\Models\Company;
use App\Models\Contact;
use App\Models\HomeBlock;
use App\Models\LegalCase;
use App\Models\Menu\Menu;
use App\Models\Page\Page;
use App\Models\PageBlock;
use App\Models\PriceOffer;
use App\Models\SeoData;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class EnglishContentSeeder extends Seeder
{
    public function run(): void
    {
        $core = $this->loadData('en_core.json');
        $cases = $this->loadData('en_cases.json');
        $pages = $this->loadData('en_pages.json');

        foreach (Menu::query()->get() as $item) {
            if (isset($core['menus'][$item->title])) {
                $item->forceFill(['title_en' => $core['menus'][$item->title]])->save();
            }
        }

        $priceTranslations = array_values($core['price_offers']);
        foreach (PriceOffer::query()->orderBy('id')->get() as $index => $offer) {
            if ($offer->title === 'Судебное представительство «под ключ» в арбитражном суде первой инстанции') {
                $offer->forceFill(['title_en' => 'Turnkey representation in the first instance of arbitration court proceedings'])->save();
            } elseif (isset($priceTranslations[$index])) {
                $offer->forceFill(['title_en' => $priceTranslations[$index]])->save();
            }
        }

        foreach (Service::query()->get() as $service) {
            if (isset($core['services'][$service->slug])) {
                $service->forceFill([
                    'title_en' => $core['services'][$service->slug],
                    'short_description_en' => $core['service_short_descriptions'][$service->slug] ?? null,
                ])->save();
            }
        }

        foreach (AuthorSection::query()->get() as $section) {
            if (isset($core['author_sections'][$section->slug])) {
                $section->forceFill($core['author_sections'][$section->slug])->save();
            }
        }

        foreach (AuthorSubsection::query()->get() as $subsection) {
            if (isset($core['author_subsections'][$subsection->slug])) {
                $subsection->forceFill($core['author_subsections'][$subsection->slug])->save();
            }
        }

        foreach (HomeBlock::query()->get() as $block) {
            if (isset($core['home_blocks'][$block->key])) {
                $block->forceFill($core['home_blocks'][$block->key])->save();
            }
        }

        foreach (PageBlock::query()->get() as $block) {
            $key = $block->page.':'.$block->key;
            if (isset($core['page_blocks'][$key])) {
                $block->forceFill($core['page_blocks'][$key])->save();
            }
        }

        foreach (Contact::query()->get() as $contact) {
            if (isset($core['contacts'][$contact->name])) {
                $contact->forceFill(['value_en' => $core['contacts'][$contact->name]])->save();
            }
        }

        Company::query()->whereIn('region', array_keys($core['company_regions']))->get()->each(function (Company $company) use ($core): void {
            $company->forceFill(['region_en' => $core['company_regions'][$company->region]])->save();
        });

        foreach (Page::query()->get() as $page) {
            if (isset($pages[$page->slug])) {
                $page->forceFill($pages[$page->slug])->save();
            }
        }

        foreach (LegalCase::query()->get() as $case) {
            if (isset($cases[$case->slug])) {
                $case->forceFill($cases[$case->slug])->save();
            }
        }

        $this->seedSeo($core);

        Cache::forget('all_contacts_name');
        Cache::forget('all_contacts_title');
        foreach (Menu::query()->distinct()->pluck('menu_name') as $menuName) {
            Cache::forget('menu_'.$menuName);
        }

        $this->call(SeoOptimizationSeeder::class);
    }

    private function seedSeo(array $core): void
    {
        foreach ($core['seo_static'] as $url => [$title, $description]) {
            $this->updateSeo($url, $title, $description, $title);
        }

        foreach ($core['author_sections'] as $slug => $translation) {
            $this->updateSeo('avtor/'.$slug, $translation['title_en'], Str::limit($translation['description_en'], 235), $translation['title_en']);
        }
        foreach ($core['author_subsections'] as $slug => $translation) {
            $this->updateSeo('avtor/'.$slug, $translation['title_en'], Str::limit($translation['description_en'], 235), $translation['title_en']);
        }

        foreach ($core['seo_cases'] as $slug => [$title, $description]) {
            $case = LegalCase::query()->where('slug', $slug)->first();
            $this->updateSeo('cases/'.$slug, $title, $description, $case?->title_en ?? $title);
        }

        SeoData::query()->pluck('url')->each(function (string $url): void {
            $path = trim($url, '/');
            $basePath = $path === '' ? '' : $path;
            Cache::forget('seo_i18n_'.md5($basePath));
        });
    }

    private function updateSeo(string $url, string $title, string $description, string $pageTitle): void
    {
        SeoData::query()->where('url', $url)->update([
            'seo_title_en' => $title,
            'seo_description_en' => $description,
            'page_title_en' => $pageTitle,
        ]);
    }

    private function loadData(string $file): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/'.$file), true, 512, JSON_THROW_ON_ERROR);
    }
}
