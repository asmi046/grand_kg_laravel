@extends('layouts.all')

@section('main')
    <x-page-header :title="$case->translated('title')" />

    <section class="breadcrumbs_section">
        <div class="container">
            <x-breadcrumbs.main :breadcrumbs="$breadcrumbs"></x-breadcrumbs.main>
        </div>
    </section>

    <article class="case-page section">
        <div class="container">
            <p class="case-category">{{ $case->translated('category') }}</p>

            @if ($case->translated('subtitle'))
                <p class="case-subtitle">{{ $case->translated('subtitle') }}</p>
            @endif

            @if ($case->case_number || $case->translated('court') || $case->decision_date)
                <div class="case-passport">
                    @if ($case->case_number)
                        <div class="case-passport-item">
                            <span class="case-passport-label">{{ __('Дело') }}</span>
                            <span class="case-passport-value">№ {{ $case->case_number }}</span>
                        </div>
                    @endif
                    @if ($case->translated('court'))
                        <div class="case-passport-item">
                            <span class="case-passport-label">{{ __('Инстанция') }}</span>
                            <span class="case-passport-value">{{ $case->translated('court') }}</span>
                        </div>
                    @endif
                    @if ($case->decision_date)
                        <div class="case-passport-item">
                            <span class="case-passport-label">{{ __('Решение') }}</span>
                            <span class="case-passport-value">{{ app()->getLocale() === 'en' ? '' : 'от ' }}{{ $case->decision_date->format('d.m.Y') }}</span>
                        </div>
                    @endif
                    @if ($case->result_amount)
                        <div class="case-passport-item">
                            <span class="case-passport-label">{{ __('Результат') }}</span>
                            <span class="case-passport-value">{{ number_format((float) $case->result_amount, 2, ',', ' ') }} ₽</span>
                        </div>
                    @endif
                </div>
            @endif

            <p class="case-excerpt">{{ $case->translated('excerpt') }}</p>

            <div class="case-content">
                @foreach ($case->content_blocks as $block)
                    <div class="case-block">
                        @if ($block['title'] && $block['title_type'] !== 'paragraph')
                            <{{ $block['title_type'] }}>{{ $block['title'] }}</{{ $block['title_type'] }}>
                        @endif
                        <div class="case-block-text">
                            {!! $block['text'] !!}
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($case->translatedArray('results'))
                <div class="case-results">
                    @foreach ($case->translatedArray('results') as $result)
                        <div class="case-result">
                            <span class="case-result-value">{{ $result['value'] ?? '' }}</span>
                            <span class="case-result-label">{{ $result['label'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($case->translated('cta_title') || $case->translated('cta_text'))
                <div class="case-cta">
                    @if ($case->translated('cta_title'))
                        <h2>{{ $case->translated('cta_title') }}</h2>
                    @endif
                    @if ($case->translated('cta_text'))
                        <p>{{ $case->translated('cta_text') }}</p>
                    @endif
                    <a class="case-cta-button" href="{{ localized_route('contacts.index') }}">{{ __('Обсудить ситуацию') }}</a>
                </div>
            @endif

            @if ($case->translated('disclaimer'))
                <p class="case-disclaimer">{{ $case->translated('disclaimer') }}</p>
            @endif
        </div>
    </article>

    <x-services-cta />
@endsection
