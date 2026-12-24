@props([
    'block' => null,
])

@php
    $eyebrow = $block?->translated('subtitle') ?? __('Консалтинговая группа «ГрандЪ»');
    $title = $block?->translated('title') ?? __('Юридические услуги для бизнеса');
    $text = $block?->translatedArray('content')['text'] ?? __('Мы всегда стремимся быть лучшими в своем деле и прилагаем максимум усилий, чтобы наши клиенты были №1 в своем.');
    $buttons = $block?->translatedArray('content')['buttons'] ?? [
        ['label' => __('Записаться на консультацию'), 'url' => '#contact-form', 'style' => 'primary'],
        ['label' => __('Смотреть услуги'), 'url' => localized_route('services.index'), 'style' => 'ghost'],
    ];
@endphp

<section class="hero" id="hero" aria-labelledby="hero-title">
    <div class="container hero-grid">
        <div class="hero-copy">
            @if ($eyebrow)
                <p class="eyebrow">{{ $eyebrow }}</p>
            @endif
            <h1 id="hero-title">{{ $title }}</h1>
            <p class="hero-text">{{ $text }}</p>
            @if (! empty($buttons))
                <div class="hero-actions">
                    @foreach ($buttons as $button)
                        <a href="{{ localized_url($button['url'] ?? '#') }}"
                            class="button{{ ($button['style'] ?? 'primary') === 'ghost' ? ' button-ghost' : '' }}">
                            {{ $button['label'] ?? '' }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
