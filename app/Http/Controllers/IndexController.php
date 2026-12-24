<?php

namespace App\Http\Controllers;

use App\Models\HomeBlock;

class IndexController extends Controller
{
    public function index()
    {
        $blocks = HomeBlock::query()
            ->active()
            ->whereIn('key', HomeBlock::KEYS)
            ->get()
            ->keyBy('key');

        request()->attributes->set('translation_complete', $blocks->every(fn (HomeBlock $block): bool => $block->hasEnglishTranslation('title')));

        return view('index', [
            'blocks' => $blocks,
        ]);
        // return view('coming-soon');
    }
}
