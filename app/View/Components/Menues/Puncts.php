<?php

namespace App\View\Components\Menues;

use App\Models\Menu\Menu;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\Component;

class Puncts extends Component
{
    public array $puncts;

    public function __construct(public string $name = 'Главное меню')
    {
        $items = Cache::rememberForever('menu_'.$name, function () use ($name) {
            return Menu::query()
                ->where('menu_name', $name)
                ->whereNull('parent')
                ->with(['children' => fn ($query) => $query->orderBy('order')])
                ->orderBy('order')
                ->get()
                ->map(fn (Menu $item): array => [
                    'title' => $item->title,
                    'title_en' => $item->title_en,
                    'lnk' => $item->lnk,
                    'children' => $item->children
                        ->map(fn (Menu $child): array => [
                            'title' => $child->title,
                            'title_en' => $child->title_en,
                            'lnk' => $child->lnk,
                        ])
                        ->all(),
                ])
                ->all();
        });

        $mapItem = function (array $item) {
            return [
                'title' => app()->getLocale() === 'en' && filled($item['title_en']) ? $item['title_en'] : $item['title'],
                'lnk' => localized_url($item['lnk']),
                'children' => array_map($this->mapChild(...), $item['children'] ?? []),
            ];
        };

        $this->puncts = array_map($mapItem, $items);
    }

    private function mapChild(array $item): array
    {
        return [
            'title' => app()->getLocale() === 'en' && filled($item['title_en']) ? $item['title_en'] : $item['title'],
            'lnk' => localized_url($item['lnk']),
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.menues.puncts');
    }
}
