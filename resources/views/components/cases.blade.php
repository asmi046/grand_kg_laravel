@if ($cases->isNotEmpty())
    <section class="cases-home section" id="cases" aria-labelledby="cases-title">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Судебная практика</p>
                <h2 id="cases-title">Кейсы</h2>
            </div>
            <div class="cases-grid">
                @foreach ($cases as $case)
                    <article class="case-card">
                        <p class="case-card-category">{{ $case->category }}</p>

                        <h3 class="case-card-title">
                            <a href="{{ route('cases.show', $case->slug) }}">{{ $case->title }}</a>
                        </h3>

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
            <div class="cases-more">
                <a class="button button-outline" href="{{ route('cases.index') }}">Все кейсы</a>
            </div>
        </div>
    </section>
@endif
