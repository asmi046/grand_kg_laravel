@props([
    'title' => '',
    'subtitle' => '',
    'buttonText' => __('Будем рады ответить на ваши вопросы'),
])

@php
    $buttonLink = telegram_chat_link() ?: localized_route('contacts.index');
@endphp

<section class="autor-hero" aria-labelledby="autor-hero-title">
    <div class="container">
        <h1 class="autor-hero__title" id="autor-hero-title">{!! $title !!}</h1>
        @if ($subtitle)
            <p class="autor-hero__subtitle">{{ $subtitle }}</p>
        @endif
        <div class="autor-hero__actions">
            <a class="button" href="{{ $buttonLink }}" target="_blank" rel="noopener">{{ $buttonText }}</a>
        </div>
    </div>
</section>
