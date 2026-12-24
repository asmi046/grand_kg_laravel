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

        return view('index', [
            'blocks' => $blocks,
        ]);
        // return view('coming-soon');
    }
}
