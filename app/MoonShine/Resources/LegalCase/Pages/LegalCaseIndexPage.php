<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LegalCase\Pages;

use App\MoonShine\Resources\LegalCase\LegalCaseResource;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;

/**
 * @extends IndexPage<LegalCaseResource>
 */
final class LegalCaseIndexPage extends IndexPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),

            Text::make('Заголовок', 'title'),

            Text::make('Рубрика', 'category'),

            Text::make('№ дела', 'case_number'),

            Date::make('Дата решения', 'decision_date')
                ->format('d.m.Y')
                ->sortable(),

            Number::make('Сумма результата', 'result_amount')
                ->sortable(),

            Switcher::make('Опубликован', 'is_published'),

            Number::make('Сортировка', 'sort_order')
                ->sortable(),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            Text::make('Рубрика', 'category'),
            Switcher::make('Опубликован', 'is_published'),
        ];
    }

    /**
     * @param  TableBuilder  $component
     */
    protected function modifyListComponent(ComponentContract $component): TableBuilder
    {
        return $component->columnSelection();
    }
}
