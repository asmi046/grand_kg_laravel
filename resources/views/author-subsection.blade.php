@extends('layouts.all')

@section('body-class', 'autor_right')

@section('main')
    <x-author-rights.hero-section
        :title="$subsection->translated('title')"
        :subtitle="$subsection->price_label"
        :image="$subsection->img_url"
        :image-alt="$subsection->translated('title')"
        :caption="$subsection->number_label ? __('Направление').' '.$subsection->number_label : ''"
        button-text="{{ __('Будем рады ответить на ваши вопросы') }}"
        reverse />

    <section class="breadcrumbs_section">
        <div class="container">
            <x-breadcrumbs.main :title="$subsection->translated('title')" :breadcrumbs="$breadcrumbs" />
        </div>
    </section>

    <x-content-panel>
        <p>{{ $subsection->translated('description') }}</p>
    </x-content-panel>

    <section class="portfolio section" id="portfolio">
        <div class="container content-stack">
            <div class="section-heading">
                <p class="eyebrow">{{ __('компетенции') }}</p>
                <h2>{{ __('Портфолио по направлению') }}</h2>
            </div>

            <x-author-rights.alpha-index :companies="$companies" />
        </div>
    </section>

    <x-services-cta />
@endsection
