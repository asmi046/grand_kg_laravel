@extends('layouts.all')

@section('main')
    <x-page-header :title="$case->title" />

    <section class="breadcrumbs_section">
        <div class="container">
            <x-breadcrumbs.main :breadcrumbs="$breadcrumbs"></x-breadcrumbs.main>
        </div>
    </section>

    <article class="case-page section">
        <div class="container">
            <p class="case-category">{{ $case->category }}</p>

            @if ($case->subtitle)
                <p class="case-subtitle">{{ $case->subtitle }}</p>
            @endif

            @if ($case->case_number || $case->court || $case->decision_date)
                <div class="case-passport">
                    @if ($case->case_number)
                        <div class="case-passport-item">
                            <span class="case-passport-label">Дело</span>
                            <span class="case-passport-value">№ {{ $case->case_number }}</span>
                        </div>
                    @endif
                    @if ($case->court)
                        <div class="case-passport-item">
                            <span class="case-passport-label">Инстанция</span>
                            <span class="case-passport-value">{{ $case->court }}</span>
                        </div>
                    @endif
                    @if ($case->decision_date)
                        <div class="case-passport-item">
                            <span class="case-passport-label">Решение</span>
                            <span class="case-passport-value">от {{ $case->decision_date->format('d.m.Y') }}</span>
                        </div>
                    @endif
                    @if ($case->result_amount)
                        <div class="case-passport-item">
                            <span class="case-passport-label">Результат</span>
                            <span class="case-passport-value">{{ number_format((float) $case->result_amount, 2, ',', ' ') }} ₽</span>
                        </div>
                    @endif
                </div>
            @endif

            <p class="case-excerpt">{{ $case->excerpt }}</p>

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

            @if ($case->results)
                <div class="case-results">
                    @foreach ($case->results as $result)
                        <div class="case-result">
                            <span class="case-result-value">{{ $result['value'] ?? '' }}</span>
                            <span class="case-result-label">{{ $result['label'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($case->cta_title || $case->cta_text)
                <div class="case-cta">
                    @if ($case->cta_title)
                        <h2>{{ $case->cta_title }}</h2>
                    @endif
                    @if ($case->cta_text)
                        <p>{{ $case->cta_text }}</p>
                    @endif
                    <a class="case-cta-button" href="{{ route('contacts.index') }}">Обсудить ситуацию</a>
                </div>
            @endif

            @if ($case->disclaimer)
                <p class="case-disclaimer">{{ $case->disclaimer }}</p>
            @endif
        </div>
    </article>

    <x-services-cta />
@endsection
