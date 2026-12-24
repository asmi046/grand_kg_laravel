<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\HomeBlock\Pages;

use App\Models\HomeBlock;
use App\MoonShine\Resources\HomeBlock\HomeBlockResource;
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
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends FormPage<HomeBlockResource, HomeBlock>
 */
final class HomeBlockFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        $key = $this->getResource()->getItem()?->key ?? HomeBlock::KEY_HERO;

        return [
            Box::make([
                ID::make(),

                Text::make('Ключ (место в шаблоне)', 'key')
                    ->hint('Менять не нужно — блок выводится в шаблоне по этому ключу')
                    ->readonly(),

                ...$this->fieldsForKey($key),

                Tabs::make([
                    Tab::make('English', $this->englishFieldsForKey($key)),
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
    private function fieldsForKey(string $key): array
    {
        return match ($key) {
            HomeBlock::KEY_HERO => [
                Text::make('Надзаголовок', 'subtitle'),
                Text::make('Заголовок (H1)', 'title')->required(),
                Textarea::make('Текст', 'content->text')->customAttributes(['rows' => 4]),
                Json::make('Кнопки', 'content->buttons')
                    ->fields([
                        Text::make('Подпись', 'label'),
                        Text::make('Ссылка', 'url'),
                        Select::make('Стиль', 'style')
                            ->options(['primary' => 'Основная', 'ghost' => 'Контурная'])
                            ->default('primary'),
                    ])
                    ->creatable()
                    ->removable(),
            ],
            HomeBlock::KEY_ADVANTAGES => [
                Text::make('Надзаголовок', 'subtitle'),
                Text::make('Заголовок (H2)', 'title')->required(),
                Json::make('Преимущества', 'content->items')
                    ->fields([
                        Text::make('Иконка (sprite)', 'icon')->placeholder('law-47'),
                        Text::make('Заголовок', 'title'),
                        Textarea::make('Текст', 'text'),
                    ])
                    ->creatable()
                    ->removable()
                    ->vertical(),
            ],
            HomeBlock::KEY_ABOUT => [
                Text::make('ФИО', 'title')->required(),
                Text::make('Должность', 'subtitle'),
                Image::make('Фото руководителя', 'image'),
                Image::make('Фото блока', 'image2'),
                Json::make('Тексты', 'content->texts')
                    ->fields([
                        Textarea::make('Текст', 'text'),
                    ])
                    ->creatable()
                    ->removable(),
                Json::make('Цифры', 'content->stats')
                    ->fields([
                        Text::make('Значение', 'value'),
                        Text::make('Подпись', 'label'),
                    ])
                    ->creatable()
                    ->removable(),
            ],
            HomeBlock::KEY_CTA => [
                Text::make('Заголовок', 'title')->required(),
                Textarea::make('Текст', 'subtitle'),
                Text::make('Телефон', 'content->phone')
                    ->placeholder('+7 910 217-19-19'),
            ],
            default => [
                Text::make('Заголовок', 'title')->required(),
                Textarea::make('Подзаголовок', 'subtitle'),
            ],
        };
    }

    private function englishFieldsForKey(string $key): array
    {
        $common = [
            Text::make('Заголовок (EN)', 'title_en'),
            Textarea::make('Подзаголовок (EN)', 'subtitle_en'),
        ];

        return match ($key) {
            HomeBlock::KEY_HERO => [...$common,
                Textarea::make('Текст (EN)', 'content_en->text'),
                Json::make('Кнопки (EN)', 'content_en->buttons')
                    ->fields([Text::make('Подпись', 'label'), Text::make('Ссылка', 'url'), Select::make('Стиль', 'style')->options(['primary' => 'Основная', 'ghost' => 'Контурная'])])
                    ->creatable()->removable(),
            ],
            HomeBlock::KEY_ADVANTAGES => [...$common,
                Json::make('Преимущества (EN)', 'content_en->items')
                    ->fields([Text::make('Иконка', 'icon'), Text::make('Заголовок', 'title'), Textarea::make('Текст', 'text')])
                    ->creatable()->removable()->vertical(),
            ],
            HomeBlock::KEY_ABOUT => [...$common,
                Json::make('Тексты (EN)', 'content_en->texts')
                    ->fields([Textarea::make('Текст', 'text')])->creatable()->removable(),
                Json::make('Цифры (EN)', 'content_en->stats')
                    ->fields([Text::make('Значение', 'value'), Text::make('Подпись', 'label')])->creatable()->removable(),
            ],
            default => $common,
        };
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'title' => ['required', 'string'],
            'subtitle' => ['nullable', 'string'],
            'content' => ['nullable', 'array'],
            'image' => ['nullable', 'string'],
            'image2' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'title_en' => ['nullable', 'string'],
            'subtitle_en' => ['nullable', 'string'],
            'content_en' => ['nullable', 'array'],
        ];
    }
}
