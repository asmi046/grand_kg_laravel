@props([
    'block' => null,
])

@php
    $name = $block?->translated('title') ?? __('Александр Грохотов');
    $role = $block?->translated('subtitle') ?? __('Юрист со стажем более 15 лет, кандидат юридических наук');
    $managerPhoto = $block?->image ? asset($block->image) : asset('img/grohotov_an.webp');
    $photo = $block?->image2 ? asset($block->image2) : asset('img/fem_1.webp');
    $texts = $block?->translatedArray('content')['texts'] ?? [
        ['text' => __('Мы предлагаем только эффективные правовые решения для бизнеса.')],
        ['text' => __('Мы всегда стремимся быть лучшими в своем деле и прилагаем максимум усилий, чтобы наши клиенты были №1 в своем.')],
        ['text' => __('Мы расширяем спектр и качество оказываемых услуг в соответствии с требованиями сегодняшнего и завтрашнего дня, поскольку наша основная задача заключается в профессиональном управлении бизнесом в настоящем и будущем.')],
    ];
    $stats = $block?->translatedArray('content')['stats'] ?? [
        ['value' => '18', 'label' => __('лет оказываем качественные юридические услуги бизнесу')],
        ['value' => '1570', 'label' => __('выигранных дел для наших клиентов')],
    ];
@endphp

<section class="about section" id="about">
    <div class="container about-grid">
        <article class="about-panel">
            <header class="about-manager">
                <img class="about-manager-photo" src="{{ $managerPhoto }}" alt="{{ $name }}" width="120" height="120" loading="lazy" decoding="async" />
                <div class="about-manager-info">
                    <h3>{{ $name }}</h3>
                    <p>{{ $role }}</p>
                </div>
            </header>
            <div class="about-text">
                @foreach ($texts as $text)
                    <p>{{ is_array($text) ? ($text['text'] ?? '') : $text }}</p>
                @endforeach
            </div>
        </article>

        <div class="about-media">
            <img class="about-photo" src="{{ $photo }}" alt="{{ __('Консалтинговая группа Грандъ') }}" width="1376" height="768" loading="lazy" decoding="async" />
            @if (! empty($stats))
                <div class="about-stats">
                    @foreach ($stats as $stat)
                        <div class="about-stat">
                            <span class="about-stat-num">{{ $stat['value'] ?? '' }}</span>
                            <span class="about-stat-label">{{ $stat['label'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
