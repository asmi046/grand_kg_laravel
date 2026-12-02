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
            'title' => 'Кейсы — судебная практика',
            'description' => 'Разборы реальных дел: лизинговые споры, поставки, перевозки, налоговые споры. Результаты, достигнутые для наших доверителей.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Кейсы', 'current' => true],
            ],
        ]);
    }

    public function show(string $slug)
    {
        $case = LegalCase::published()->where('slug', $slug)->firstOrFail();

        return view('case', [
            'case' => $case,
            'title' => $case->title,
            'description' => $case->excerpt,
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => route('home')],
                ['label' => 'Кейсы', 'url' => route('cases.index')],
                ['label' => $case->title, 'current' => true],
            ],
        ]);
    }
}
