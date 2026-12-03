@extends('layouts.all')

@section('main')
    <x-page-header title="Кейсы" />

    <section class="breadcrumbs_section">
        <div class="container">
            <x-breadcrumbs.main :breadcrumbs="$breadcrumbs"></x-breadcrumbs.main>
        </div>
    </section>

    <section class="cases-list section">
        <div class="container">
            @if ($cases->isEmpty())
                <p>Кейсы скоро появятся.</p>
            @else
                <div class="cases-grid">
                    @foreach ($cases as $case)
                        <article class="case-card">
                            <p class="case-card-category">{{ $case->category }}</p>

                            <h2 class="case-card-title">
                                <a href="{{ route('cases.show', $case->slug) }}">{{ $case->title }}</a>
                            </h2>

                            <p class="case-card-excerpt">{{ $case->excerpt }}</p>

                            <div class="case-card-meta">
                                @if ($case->case_number)
                                    <span>Дело № {{ $case->case_number }}</span>
                                @endif
                                @if ($case->decision_date)
                                    <span>{{ $case->decision_date->format('d.m.Y') }}</span>
                                @endif
                            </div>

                            <div class="case-card-foot">
                                @if ($case->result_amount)
                                    <span class="case-card-amount">{{ number_format((float) $case->result_amount, 0, ',', ' ') }} ₽</span>
                                @endif
                                <a class="button case-card-link" href="{{ route('cases.show', $case->slug) }}">Подробнее</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <x-services-cta />
@endsection
