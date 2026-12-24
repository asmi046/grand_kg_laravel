<?php

namespace Database\Seeders;

use App\Models\Page\Page;
use DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'title' => 'Политика в области обработки персональных данных',
                'slug' => 'politika-v-oblasti-obrabotki-personalnyx-dannyx',
                'description' => file_get_contents(public_path('page_text/policy.html')),
                'seo_title' => 'Политика обработки персональных данных',
                'seo_description' => 'Политика обработки персональных данных посетителей сайта КГ «ГрандЪ»: цели, основания, сроки и защита персональных данных.',
            ],
            [
                'title' => 'Согласие на обработку персональных данных',
                'slug' => 'soglasie-na-obrabotku-personalnyx-dannyx',
                'description' => file_get_contents(public_path('page_text/accept.html')),
                'seo_title' => 'Согласие на обработку персональных данных',
                'seo_description' => 'Согласие посетителя сайта КГ «ГрандЪ» на обработку персональных данных при отправке обращения или заявки.',
            ],
            [
                'title' => 'Политика использования файлов cookie',
                'slug' => 'o-failax-cookie',
                'description' => file_get_contents(public_path('page_text/cookie.html')),
                'seo_title' => 'Политика использования файлов cookie',
                'seo_description' => 'Информация об использовании технических и аналитических файлов cookie на сайте КГ «ГрандЪ» и о способах управления ими.',
            ],
            [
                'title' => 'Согласие на публикацию отзывов на сайте',
                'slug' => 'soglasie-na-publikaciiu-otzyvov-na-saite',
                'description' => file_get_contents(public_path('page_text/review.html')),
                'seo_title' => 'Согласие на публикацию отзывов',
                'seo_description' => 'Согласие на обработку и публикацию отзыва о юридических услугах КГ «ГрандЪ» на официальном сайте.',
            ],
        ];

        $now = now();

        foreach ($data as $item) {
            $pageData = [
                'title' => $item['title'],
                'slug' => $item['slug'],
                'description' => $item['description'],
                'created_at' => $now,
                'updated_at' => $now,
            ];

            DB::table('pages')->upsert(
                [$pageData],
                ['slug'],
                ['title', 'description', 'updated_at']
            );

            $pageId = DB::table('pages')->where('slug', $item['slug'])->value('id');

            DB::table('seo_data')->upsert(
                [[
                    'url' => 'page/'.$item['slug'],
                    'seo_title' => $item['seo_title'],
                    'seo_description' => $item['seo_description'],
                    'page_title' => $item['title'],
                    'seoable_id' => $pageId,
                    'seoable_type' => Page::class,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]],
                ['url'],
                ['seo_title', 'seo_description', 'page_title', 'seoable_id', 'seoable_type', 'updated_at']
            );
        }

        DB::table('seo_data')->where('url', 'page/o-nas')->delete();
        Page::query()->where('slug', 'o-nas')->delete();

        foreach ($data as $item) {
            Cache::forget('seo_i18n_'.md5('page/'.$item['slug']));
        }
        Cache::forget('seo_i18n_'.md5('page/o-nas'));
    }
}
