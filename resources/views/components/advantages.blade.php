@props([
    'block' => null,
])

@php
    $eyebrow = $block?->translated('subtitle') ?? __('Преимущества');
    $title = $block?->translated('title') ?? __('Почему мы');
    $items = $block?->translatedArray('content')['items'] ?? [
        [
            'icon' => 'law-47',
            'title' => __('Снижение издержек'),
            'text' => __('Существенно сокращаете издержки бизнеса: затраты на персонал, налоги с фонда оплаты труда, обучение, оборудование рабочих мест и сопутствующие расходы.'),
        ],
        [
            'icon' => 'law-27',
            'title' => __('Фокус на стратегии'),
            'text' => __('Высвобождаете управленческие ресурсы из операционной деятельности и направляете их на стратегические задачи компании.'),
        ],
        [
            'icon' => 'law-91',
            'title' => __('Рабочие инструменты'),
            'text' => __('Получаете доступ к эффективным инструментам ведения бизнеса, проверенным в нашей практике и проектах клиентов.'),
        ],
        [
            'icon' => 'law-51',
            'title' => __('Гибкая модель услуг'),
            'text' => __('Получаете индивидуальный подход и систему ценообразования, адаптированную под ваши задачи и масштаб бизнеса.'),
        ],
    ];
@endphp

<section class="advantages section" id="advantages">
    <div class="container">
        <div class="section-heading">
            @if ($eyebrow)
                <p class="eyebrow">{{ $eyebrow }}</p>
            @endif
            <h2>{{ $title }}</h2>
        </div>
        <div class="advantages-grid">
            @foreach ($items as $item)
                <article class="info-card">
                    <div class="info-card-icon">
                        <svg class="sprite_icon"><use xlink:href="#{{ $item['icon'] ?? 'law-47' }}"></use></svg>
                    </div>
                    <h3>{{ $item['title'] ?? '' }}</h3>
                    <p>{{ $item['text'] ?? '' }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
