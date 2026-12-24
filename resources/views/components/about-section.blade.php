@props([
    'block' => null,
])

@php
    $eyebrow = $block?->subtitle ?? 'О компании';
    $title = $block?->title ?? 'Экспертиза, которой доверяют';
    $texts = $block?->content['texts'] ?? [
        ['text' => 'Наша команда объединяет опытных юристов и консультантов, которые помогают клиентам решать правовые задачи любой сложности. Мы выстраиваем долгосрочные отношения, основанные на доверии, профессионализме и внимании к деталям.'],
        ['text' => 'Сопровождаем сделки, консультируем по корпоративным вопросам и защищаем интересы клиентов в судах — от первой консультации до полного закрытия вопроса.'],
    ];
    $button = $block?->content['button'] ?? ['label' => 'Связаться с нами', 'url' => '/contacts'];
    $images = $block?->content['images'] ?? [
        ['image' => 'img/grohotov_an.webp', 'alt' => 'Команда Грандъ за работой'],
        ['image' => 'img/ab_1.webp', 'alt' => 'Специалисты компании ГрандЪ'],
        ['image' => 'img/ab_2.webp', 'alt' => 'Эксперты компании ГрандЪ'],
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
                <a class="button" href="{{ $button['url'] ?? '#' }}">{{ $button['label'] }}</a>
            @endif
        </div>
        <div class="about-section-media">
            @foreach ($images as $image)
                <img src="{{ asset($image['image'] ?? '') }}" alt="{{ $image['alt'] ?? '' }}" loading="lazy" />
            @endforeach
        </div>
    </div>
</section>
