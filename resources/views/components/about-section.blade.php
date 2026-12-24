@props([
    'block' => null,
])

@php
    $eyebrow = $block?->translated('subtitle') ?? __('О компании');
    $title = $block?->translated('title') ?? __('Экспертиза, которой доверяют');
    $texts = $block?->translatedArray('content')['texts'] ?? [
        ['text' => __('Наша команда объединяет опытных юристов и консультантов, которые помогают клиентам решать правовые задачи любой сложности. Мы выстраиваем долгосрочные отношения, основанные на доверии, профессионализме и внимании к деталям.')],
        ['text' => __('Сопровождаем сделки, консультируем по корпоративным вопросам и защищаем интересы клиентов в судах — от первой консультации до полного закрытия вопроса.')],
    ];
    $button = $block?->translatedArray('content')['button'] ?? ['label' => __('Связаться с нами'), 'url' => '/contacts'];
    $images = $block?->translatedArray('content')['images'] ?? [
        ['image' => 'img/grohotov_an.webp', 'alt' => __('Команда Грандъ за работой')],
        ['image' => 'img/ab_1.webp', 'alt' => __('Специалисты компании ГрандЪ')],
        ['image' => 'img/ab_2.webp', 'alt' => __('Эксперты компании ГрандЪ')],
    ];
@endphp

<section class="about-section section" aria-labelledby="about-section-title">
    <div class="container about-section-grid">
        <div class="about-section-content">
            @if ($eyebrow)
                <span class="eyebrow">{{ $eyebrow }}</span>
            @endif
            <h2 id="about-section-title">{{ $title }}</h2>
            @foreach ($texts as $text)
                <p class="about-section-text">{{ is_array($text) ? ($text['text'] ?? '') : $text }}</p>
            @endforeach
            @if ($button['label'] ?? null)
                <a class="button" href="{{ localized_url($button['url'] ?? '#') }}">{{ $button['label'] }}</a>
            @endif
        </div>
        <div class="about-section-media">
            @foreach ($images as $image)
                <img src="{{ asset($image['image'] ?? '') }}" alt="{{ $image['alt'] ?? '' }}" loading="lazy" />
            @endforeach
        </div>
    </div>
</section>
