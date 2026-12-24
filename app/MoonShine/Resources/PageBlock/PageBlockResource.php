<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\PageBlock;

use App\Models\PageBlock;
use App\MoonShine\Resources\PageBlock\Pages\PageBlockFormPage;
use App\MoonShine\Resources\PageBlock\Pages\PageBlockIndexPage;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<PageBlock, PageBlockIndexPage, PageBlockFormPage, null>
 */
#[Icon('bars-3')]
#[Group('Контент', 'content', translatable: false)]
#[Order(30)]
class PageBlockResource extends ModelResource
{
    protected string $model = PageBlock::class;

    protected string $column = 'title';

    protected bool $withPolicy = true;

    public function getTitle(): string
    {
        return 'Блоки страниц';
    }

    protected function pages(): array
    {
        return [
            PageBlockIndexPage::class,
            PageBlockFormPage::class,
        ];
    }

    protected function search(): array
    {
        return [
            'id',
            'page',
            'key',
            'title',
        ];
    }
}
