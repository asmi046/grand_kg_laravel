<?php

namespace App\Http\Controllers;

use App\Models\PageBlock;

class AboutController extends Controller
{
    public function index()
    {
        $blocks = PageBlock::query()
            ->active()
            ->forPage(PageBlock::PAGE_ABOUT)
            ->get()
            ->keyBy('key');

        request()->attributes->set('translation_complete', $blocks->every(fn (PageBlock $block): bool => $block->hasEnglishTranslation('title')));

        return view('about', [
            'blocks' => $blocks,
        ]);
    }
}
