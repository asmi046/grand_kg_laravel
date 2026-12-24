<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\HomeBlock;

use App\Models\HomeBlock;
use App\MoonShine\Resources\HomeBlock\Pages\HomeBlockFormPage;
use App\MoonShine\Resources\HomeBlock\Pages\HomeBlockIndexPage;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<HomeBlock, HomeBlockIndexPage, HomeBlockFormPage, null>
 */
#[Icon('rectangle-group')]
#[Group('Контент', 'content', translatable: false)]
#[Order(20)]
class HomeBlockResource extends ModelResource
{
    protected string $model = HomeBlock::class;

    protected string $column = 'title';

    protected bool $withPolicy = true;

    public function getTitle(): string
    {
        return 'Блоки главной';
    }

    protected function pages(): array
    {
        return [
            HomeBlockIndexPage::class,
            HomeBlockFormPage::class,
        ];
    }

    protected function search(): array
    {
        return [
            'id',
            'key',
            'title',
        ];
    }
}
