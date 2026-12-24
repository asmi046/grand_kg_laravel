<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\PageBlock\Pages;

use App\Models\PageBlock;
use App\MoonShine\Resources\PageBlock\PageBlockResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Layout\Flex;
use MoonShine\UI\Components\Tabs;
use MoonShine\UI\Components\Tabs\Tab;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends FormPage<PageBlockResource, PageBlock>
 */
final class PageBlockFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        $item = $this->getResource()->getItem();
        $page = $item?->page ?? PageBlock::PAGE_ABOUT;
        $key = $item?->key ?? PageBlock::KEY_INTRO;

        return [
            Box::make([
                ID::make(),

                Flex::make([
                    Text::make('Страница', 'page')
                        ->hint('Менять не нужно — блок выводится в шаблоне страницы')
                        ->readonly(),

                    Text::make('Ключ (место в шаблоне)', 'key')
                        ->hint('Менять не нужно')
                        ->readonly(),
                ]),

                ...$this->fieldsForKey($page, $key),

                Tabs::make([
                    Tab::make('English', [
                        Text::make('Надзаголовок (EN)', 'subtitle_en'),
                        Text::make('Заголовок (EN)', 'title_en'),
                        Json::make('Тексты (EN)', 'content_en->texts')
                            ->fields([Textarea::make('Текст', 'text')])->creatable()->removable(),
                        Json::make('Кнопка (EN)', 'content_en->button')
                            ->fields([Text::make('Подпись', 'label'), Text::make('Ссылка', 'url')]),
                        Json::make('Фотографии — alt (EN)', 'content_en->images')
                            ->fields([Text::make('Изображение (путь)', 'image'), Text::make('Alt', 'alt')])->creatable()->removable(),
                    ]),
                ]),

                Flex::make([
                    Switcher::make('Активен', 'is_active'),
                ]),
            ]),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    private function fieldsForKey(string $page, string $key): array
    {
        return match ($page.'.'.$key) {
            PageBlock::PAGE_ABOUT.'.'.PageBlock::KEY_INTRO => [
                Text::make('Надзаголовок', 'subtitle'),
                Text::make('Заголовок (H2)', 'title')->required(),
                Json::make('Тексты', 'content->texts')
                    ->fields([
                        Textarea::make('Текст', 'text'),
                    ])
                    ->creatable()
                    ->removable(),
                Json::make('Кнопка', 'content->button')
                    ->fields([
                        Text::make('Подпись', 'label'),
                        Text::make('Ссылка', 'url'),
                    ]),
                Json::make('Фотографии', 'content->images')
                    ->fields([
                        Image::make('Фото', 'image'),
                        Text::make('Alt', 'alt'),
                    ])
                    ->creatable()
                    ->removable(),
            ],
            default => [
                Text::make('Заголовок', 'title')->required(),
                Textarea::make('Подзаголовок', 'subtitle'),
            ],
        };
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'title' => ['required', 'string'],
            'subtitle' => ['nullable', 'string'],
            'content' => ['nullable', 'array'],
            'is_active' => ['boolean'],
            'title_en' => ['nullable', 'string'],
            'subtitle_en' => ['nullable', 'string'],
            'content_en' => ['nullable', 'array'],
        ];
    }
}
