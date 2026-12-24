@props([
    'block' => null,
])

@php
    $eyebrow = $block?->subtitle ?? 'Консалтинговая группа «ГрандЪ»';
    $title = $block?->title ?? 'Юридические услуги для бизнеса';
    $text = $block?->content['text'] ?? 'Мы всегда стремимся быть лучшими в своем деле и прилагаем максимум усилий, чтобы наши клиенты были №1 в своем.';
    $buttons = $block?->content['buttons'] ?? [
        ['label' => 'Записаться на консультацию', 'url' => '#contact-form', 'style' => 'primary'],
        ['label' => 'Смотреть услуги', 'url' => route('services.index'), 'style' => 'ghost'],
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
                        <a href="{{ $button['url'] ?? '#' }}"
                            class="button{{ ($button['style'] ?? 'primary') === 'ghost' ? ' button-ghost' : '' }}">
                            {{ $button['label'] ?? '' }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
