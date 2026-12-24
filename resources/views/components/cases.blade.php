@if ($cases->isNotEmpty())
    <section class="cases-home section" id="cases" aria-labelledby="cases-title">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">{{ __('Судебная практика') }}</p>
                <h2 id="cases-title">{{ __('Кейсы') }}</h2>
            </div>
            <div class="cases-grid">
                @foreach ($cases as $case)
                    <article class="case-card">
                        <p class="case-card-category">{{ $case->translated('category') }}</p>

                        <h3 class="case-card-title">
                            <a href="{{ localized_route('cases.show', $case->slug) }}">{{ $case->translated('title') }}</a>
                        </h3>

                        <p class="case-card-excerpt">{{ $case->translated('excerpt') }}</p>

                        <div class="case-card-meta">
                            @if ($case->case_number)
                                <span>{{ __('Дело') }} № {{ $case->case_number }}</span>
                            @endif
                            @if ($case->decision_date)
                                <span>{{ $case->decision_date->format('d.m.Y') }}</span>
                            @endif
                        </div>

                        <div class="case-card-foot">
                            @if ($case->result_amount)
                                <span class="case-card-amount">{{ number_format((float) $case->result_amount, 0, ',', ' ') }} ₽</span>
                            @endif
                            <a class="button case-card-link" href="{{ localized_route('cases.show', $case->slug) }}">{{ __('Подробнее') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="cases-more">
                <a class="button button-outline" href="{{ localized_route('cases.index') }}">{{ __('Все кейсы') }}</a>
            </div>
        </div>
    </section>
@endif
