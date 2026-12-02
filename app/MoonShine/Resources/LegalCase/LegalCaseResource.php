<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LegalCase;

use App\Models\LegalCase;
use App\MoonShine\Resources\LegalCase\Pages\LegalCaseFormPage;
use App\MoonShine\Resources\LegalCase\Pages\LegalCaseIndexPage;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<LegalCase, LegalCaseIndexPage, LegalCaseFormPage, null>
 */
#[Icon('scale')]
#[Group('Контент', 'content', translatable: false)]
#[Order(10)]
class LegalCaseResource extends ModelResource
{
    protected string $model = LegalCase::class;

    protected string $column = 'title';

    public function getTitle(): string
    {
        return 'Кейсы';
    }

    protected function pages(): array
    {
        return [
            LegalCaseIndexPage::class,
            LegalCaseFormPage::class,
        ];
    }

    protected function search(): array
    {
        return [
            'id',
            'title',
            'slug',
            'case_number',
        ];
    }
}
