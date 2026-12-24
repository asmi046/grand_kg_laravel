<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        return view('services');
    }

    public function show(string $slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();

        $view = $service->template
            ? 'templates.services.'.$service->template
            : 'service';

        request()->attributes->set('translation_complete', $service->hasEnglishTranslation('title'));

        return view($view, [
            'service' => $service,
            'title' => $service->translated('title'),
            'description' => $service->translated('short_description'),
            'breadcrumbs' => [
                ['label' => __('Главная'), 'url' => localized_route('home')],
                ['label' => __('Услуги'), 'url' => localized_route('services.index')],
                ['label' => $service->translated('title'), 'current' => true],
            ],
        ]);
    }
}
