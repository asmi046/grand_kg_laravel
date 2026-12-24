<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;

class LegalCaseController extends Controller
{
    public function index()
    {
        $cases = LegalCase::published()->ordered()->get();

        return view('cases', [
            'cases' => $cases,
            'title' => __('Кейсы — судебная практика'),
            'description' => __('Разборы реальных дел: лизинговые споры, поставки, перевозки, налоговые споры. Результаты, достигнутые для наших доверителей.'),
            'breadcrumbs' => [
                ['label' => __('Главная'), 'url' => localized_route('home')],
                ['label' => __('Кейсы'), 'current' => true],
            ],
        ]);
    }

    public function show(string $slug)
    {
        $case = LegalCase::published()->where('slug', $slug)->firstOrFail();

        request()->attributes->set('translation_complete', $case->hasEnglishTranslation('title', 'excerpt', 'content'));

        return view('case', [
            'case' => $case,
            'title' => $case->translated('title'),
            'description' => $case->translated('excerpt'),
            'breadcrumbs' => [
                ['label' => __('Главная'), 'url' => localized_route('home')],
                ['label' => __('Кейсы'), 'url' => localized_route('cases.index')],
                ['label' => $case->translated('title'), 'current' => true],
            ],
        ]);
    }
}
