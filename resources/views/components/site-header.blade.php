<header class="site-header">
    <div class="container header-top">
        <a class="brand" href="{{ localized_route('home') }}" aria-label="{{ __('Грандъ — на главную') }}">
            <img class="brand__img" src="{{ asset('img/logo.svg') }}" alt="{{ __('Грандъ') }}" width="200" height="74"
                decoding="async" />
            <img class="brand__img brand__img--autor" src="{{ asset('img/grand_ap.svg') }}" alt="{{ __('Грандъ') }}"
                width="200" height="74" decoding="async" hidden />
        </a>

        <div class="header-meta">
            <x-menues.puncts />

            <div class="header-contacts">
                <a class="header-phone" href="tel:{{ contact('phone') }}">{{ contact('phone') }}</a>
                <a class="header-phone header-phone-autor"
                    href="tel:{{ contact('phone_autor') }}">{{ contact('phone_autor') }}</a>
                <a class="header-email" href="mailto:{{ contact('email') }}">{{ contact('email') }}</a>
            </div>

            <x-header-social :show-language="true" />
        </div>
    </div>
</header>
