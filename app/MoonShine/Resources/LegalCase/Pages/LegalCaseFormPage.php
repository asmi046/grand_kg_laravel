<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LegalCase\Pages;

use App\Models\LegalCase;
use App\MoonShine\Resources\LegalCase\LegalCaseResource;
use Illuminate\Validation\Rule;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Slug;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\TinyMce\Fields\TinyMce;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Layout\Flex;
use MoonShine\UI\Components\Tabs;
use MoonShine\UI\Components\Tabs\Tab;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends FormPage<LegalCaseResource, LegalCase>
 */
final class LegalCaseFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                Tabs::make([
                    Tab::make('Основное', [
                        ID::make(),

                        Text::make('Заголовок (H1)', 'title')->required(),

                        Textarea::make('Подзаголовок', 'subtitle'),

                        Text::make('Рубрика', 'category')
                            ->placeholder('Судебная практика · Лизинг')
                            ->required(),

                        Slug::make('URL-код', 'slug')
                            ->from('title')
                            ->locale('ru')
                            ->unique()
                            ->required(),

                        Textarea::make('Лид-аннотация', 'excerpt')->required(),

                        Flex::make([
                            Switcher::make('Опубликован', 'is_published'),
                            Number::make('Сортировка', 'sort_order')->default(0),
                        ]),
                    ]),

                    Tab::make('Паспорт дела', [
                        Flex::make([
                            Text::make('№ дела', 'case_number')
                                ->placeholder('А40-169730/2025'),
                            Date::make('Дата решения', 'decision_date')
                                ->format('d.m.Y'),
                        ]),

                        Text::make('Суд / орган', 'court'),

                        Number::make('Сумма результата', 'result_amount')
                            ->step(0.01),

                        Json::make('Цифры блока «Итог»', 'results')
                            ->fields([
                                Text::make('Значение', 'value'),
                                Text::make('Подпись', 'label'),
                            ])
                            ->creatable()
                            ->removable(),
                    ]),

                    Tab::make('Контент', [
                        Json::make('Блоки контента', 'content')
                            ->fields([
                                Text::make('Заголовок', 'title'),
                                Select::make('Тип заголовка', 'title_type')
                                    ->options(LegalCase::TITLE_TYPES)
                                    ->default('h2')
                                    ->required(),
                                TinyMce::make('Текст (HTML)', 'text')
                                    ->locale('ru'),
                            ])
                            ->creatable()
                            ->removable()
                            ->vertical(),
                    ]),

                    Tab::make('CTA и дисклеймер', [
                        Text::make('Вопрос CTA-блока', 'cta_title'),
                        Textarea::make('Текст CTA-блока', 'cta_text'),
                        Textarea::make('Дисклеймер', 'disclaimer')->customAttributes(['rows' => 3]),
                    ]),

                    Tab::make('English', [
                        Text::make('Title (H1)', 'title_en'),
                        Textarea::make('Subtitle', 'subtitle_en'),
                        Text::make('Category', 'category_en'),
                        Textarea::make('Excerpt', 'excerpt_en')->required(false),
                        Text::make('Court / authority', 'court_en'),
                        Json::make('Result figures', 'results_en')
                            ->fields([
                                Text::make('Value', 'value'),
                                Text::make('Label', 'label'),
                            ])
                            ->creatable()
                            ->removable(),
                        Json::make('Content blocks (English)', 'content_en')
                            ->fields([
                                Text::make('Title', 'title'),
                                Select::make('Title type', 'title_type')
                                    ->options(LegalCase::TITLE_TYPES)
                                    ->default('h2'),
                                TinyMce::make('Text (HTML)', 'text')->locale('en'),
                            ])
                            ->creatable()
                            ->removable()
                            ->vertical(),
                        Text::make('CTA title', 'cta_title_en'),
                        Textarea::make('CTA text', 'cta_text_en'),
                        Textarea::make('Disclaimer', 'disclaimer_en')->customAttributes(['rows' => 3]),
                    ]),
                ]),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'title' => ['required', 'string'],
            'category' => ['required', 'string'],
            'slug' => [
                'required',
                'string',
                Rule::unique('legal_cases', 'slug')->ignoreModel($item->getOriginal()),
            ],
            'excerpt' => ['required', 'string'],
            'decision_date' => ['nullable', 'date'],
            'result_amount' => ['nullable', 'numeric', 'min:0'],
            'content' => ['nullable', 'array'],
            'content.*.title' => ['nullable', 'string'],
            'content.*.title_type' => ['required', Rule::in(array_keys(LegalCase::TITLE_TYPES))],
            'content.*.text' => ['nullable', 'string'],
            'results' => ['nullable', 'array'],
            'results.*.value' => ['nullable', 'string'],
            'results.*.label' => ['nullable', 'string'],
            'title_en' => ['nullable', 'string'],
            'subtitle_en' => ['nullable', 'string'],
            'category_en' => ['nullable', 'string'],
            'excerpt_en' => ['nullable', 'string'],
            'court_en' => ['nullable', 'string'],
            'content_en' => ['nullable', 'array'],
            'content_en.*.title' => ['nullable', 'string'],
            'content_en.*.title_type' => ['nullable', Rule::in(array_keys(LegalCase::TITLE_TYPES))],
            'content_en.*.text' => ['nullable', 'string'],
            'results_en' => ['nullable', 'array'],
            'results_en.*.value' => ['nullable', 'string'],
            'results_en.*.label' => ['nullable', 'string'],
            'cta_title_en' => ['nullable', 'string'],
            'cta_text_en' => ['nullable', 'string'],
            'disclaimer_en' => ['nullable', 'string'],
        ];
    }
}
