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

        return view('about', [
            'blocks' => $blocks,
        ]);
    }
}
