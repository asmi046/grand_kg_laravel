<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $mainMenu = [
            ['title' => 'Услуги', 'order' => 1, 'lnk' => '/services'],
            ['title' => 'О нас', 'order' => 2, 'lnk' => '/about'],
            ['title' => 'Цены', 'order' => 3, 'lnk' => '/prices'],
            ['title' => 'Кейсы', 'order' => 4, 'lnk' => '/cases'],
            ['title' => 'Авторское право', 'order' => 5, 'lnk' => '/avtor'],
            ['title' => 'Контакты', 'order' => 6, 'lnk' => '/contacts'],
        ];

        $footerServices = [
            ['title' => 'Арбитражные споры', 'order' => 1, 'lnk' => '/services/arbitrazhnye-spory'],
            ['title' => 'Банкротство юридических лиц', 'order' => 2, 'lnk' => '/services/bankrotstvo-juridicheskih-lic'],
            ['title' => 'Налоговые споры', 'order' => 3, 'lnk' => '/services/nalogovye-spory'],
            ['title' => 'Сопровождение бизнеса', 'order' => 4, 'lnk' => '/services/kompleksnoe-soprovozhdenie-biznesa'],
            ['title' => 'Корпоративное право', 'order' => 5, 'lnk' => '/services/korporativnoe-pravo'],
        ];

        DB::table('menus')->delete();

        $titlesEn = [
            'Услуги' => 'Services',
            'О нас' => 'About us',
            'Цены' => 'Prices',
            'Кейсы' => 'Cases',
            'Авторское право' => 'Copyright law',
            'Контакты' => 'Contacts',
            'Арбитражные споры' => 'Arbitration disputes',
            'Банкротство юридических лиц' => 'Corporate bankruptcy',
            'Налоговые споры' => 'Tax disputes',
            'Сопровождение бизнеса' => 'Business legal support',
            'Корпоративное право' => 'Corporate law',
        ];

        $rows = [];
        foreach (['Главное меню' => $mainMenu, 'Меню в подвале' => $mainMenu, 'Услуги' => $footerServices] as $name => $items) {
            foreach ($items as $item) {
                $rows[] = $item + [
                    'menu_name' => $name,
                    'parent' => null,
                    'title_en' => $titlesEn[$item['title']],
                ];
            }
        }

        DB::table('menus')->insert($rows);

        foreach (['Главное меню', 'Меню в подвале', 'Услуги'] as $name) {
            Cache::forget('menu_'.$name);
        }
    }
}
