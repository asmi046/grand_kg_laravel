<?php

namespace App\Http\Controllers;

use App\Models\AuthorSection;
use App\Models\AuthorSubsection;
use App\Models\Company;
use Illuminate\Support\Str;

class AuthorRightsController extends Controller
{
    public function index()
    {
        return view('author-rights', [
            'og_img' => asset('img/og-avtor-green.webp'),
            'title' => __('Авторское право'),
            'description' => __('Защита авторских и смежных прав, регистрация произведений, досудебное и судебное урегулирование споров в сфере интеллектуальной собственности.'),
            'breadcrumbs' => [
                ['label' => __('Главная'), 'url' => localized_route('home')],
                ['label' => __('Авторское право'), 'current' => true],
            ],
            'sections' => AuthorSection::query()->orderBy('order')->orderBy('id')->get(),
            'companies' => Company::query()->published()->orderBy('title')->get(),
        ]);
    }

    public function show(AuthorSection $section)
    {
        $title = $section->translated('title');

        request()->attributes->set('translation_complete', $section->hasEnglishTranslation('title', 'description'));

        return view('author-section', [
            'og_img' => asset('img/og-avtor-green.webp'),
            'section' => $section,
            'title' => $title,
            'description' => Str::limit($section->translated('description'), 160),
            'breadcrumbs' => [
                ['label' => __('Главная'), 'url' => localized_route('home')],
                ['label' => __('Авторское право'), 'url' => localized_route('author-rights.index')],
                ['label' => $title, 'current' => true],
            ],
            'companies' => $section->companies()
                ->published()
                ->orderBy('letter')
                ->orderBy('order')
                ->get(),
            'subsections' => $section->subsections()->get(),
        ]);
    }

    public function subsection(AuthorSection $section, string $subsection)
    {
        $authorSubsection = AuthorSubsection::query()
            ->where('slug', $section->slug.'/'.$subsection)
            ->firstOrFail();
        $title = $authorSubsection->translated('title');

        request()->attributes->set('translation_complete', $authorSubsection->hasEnglishTranslation('title', 'description'));

        return view('author-subsection', [
            'og_img' => asset('img/og-avtor-green.webp'),
            'section' => $section,
            'subsection' => $authorSubsection,
            'title' => $title,
            'description' => Str::limit($authorSubsection->translated('description'), 160),
            'breadcrumbs' => [
                ['label' => __('Главная'), 'url' => localized_route('home')],
                ['label' => __('Авторское право'), 'url' => localized_route('author-rights.index')],
                ['label' => $section->translated('title'), 'url' => localized_route('author-rights.show', $section)],
                ['label' => $title, 'current' => true],
            ],
            'companies' => $authorSubsection->companies()
                ->published()
                ->orderBy('letter')
                ->orderBy('order')
                ->get(),
        ]);
    }
}
