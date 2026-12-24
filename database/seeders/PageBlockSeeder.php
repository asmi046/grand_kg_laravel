<?php

namespace Database\Seeders;

use App\Models\PageBlock;
use Illuminate\Database\Seeder;

class PageBlockSeeder extends Seeder
{
    public function run(): void
    {
        PageBlock::query()->updateOrCreate(
            [
                'page' => PageBlock::PAGE_ABOUT,
                'key' => PageBlock::KEY_INTRO,
            ],
            [
                'title' => 'Экспертиза, которой доверяют',
                'subtitle' => 'О компании',
                'content' => [
                    'texts' => [
                        ['text' => 'Наша команда объединяет опытных юристов и консультантов, которые помогают клиентам решать правовые задачи любой сложности. Мы выстраиваем долгосрочные отношения, основанные на доверии, профессионализме и внимании к деталям.'],
                        ['text' => 'Сопровождаем сделки, консультируем по корпоративным вопросам и защищаем интересы клиентов в судах — от первой консультации до полного закрытия вопроса.'],
                    ],
                    'button' => ['label' => 'Связаться с нами', 'url' => '/contacts'],
                    'images' => [
                        ['image' => 'img/grohotov_an.webp', 'alt' => 'Команда Грандъ за работой'],
                        ['image' => 'img/ab_1.webp', 'alt' => 'Специалисты компании ГрандЪ'],
                        ['image' => 'img/ab_2.webp', 'alt' => 'Эксперты компании ГрандЪ'],
                    ],
                ],
            ]
        );
    }
}
