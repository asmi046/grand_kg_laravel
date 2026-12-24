@props(['showLanguage' => false])

<div class="header-social">
    @if ($showLanguage)
        <a class="button button-outline button-icon header-language"
            href="{{ alternate_locale_url(app()->getLocale() === 'en' ? 'ru' : 'en') }}"
            lang="{{ app()->getLocale() === 'en' ? 'ru' : 'en' }}"
            title="{{ app()->getLocale() === 'en' ? __('Русская версия') : 'English version' }}"
            aria-label="{{ app()->getLocale() === 'en' ? __('Русская версия') : 'English version' }}">
            <span class="header-language-code">{{ app()->getLocale() === 'en' ? 'RU' : 'EN' }}</span>
        </a>
    @endif

    <a class="button button-outline button-icon" href="{{ contact('telegram') }}" aria-label="Telegram" target="_blank"
        rel="noopener">
        <svg class="sprite_icon">
            <use xlink:href="#icon-telegram"></use>
        </svg>
    </a>
    <a class="button button-outline button-icon" href="{{ contact('max') }}" aria-label="Max" target="_blank"
        rel="noopener">
        <svg class="sprite_icon">
            <use xlink:href="#icon-max"></use>
        </svg>
    </a>
    <a class="button button-outline button-icon header-social-phone" href="tel:{{ contact('phone') }}"
        aria-label="{{ __('Позвонить') }}">
        <svg class="sprite_icon">
            <use xlink:href="#icon-phone"></use>
        </svg>
    </a>
</div>
