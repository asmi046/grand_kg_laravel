<footer class="site-footer" id="contacts">
    <div class="container footer-grid">
        <div class="footer-brand-col">
            <a class="brand footer-brand" href="{{ localized_route('home') }}" aria-label="{{ __('Грандъ — на главную') }}">
                <img class="brand__img" src="{{ asset('img/logo-white.svg') }}" alt="{{ __('Грандъ') }}" width="160"
                    height="59" loading="lazy" decoding="async" />
                <img class="brand__img brand__img--autor" src="{{ asset('img/grand_ap_white.svg') }}" alt="{{ __('Грандъ') }}"
                    width="160" height="59" loading="lazy" decoding="async" hidden />
            </a>
            <p class="footer-copy">{{ __('Эффективные правовые решения для бизнеса в Курске.') }}</p>
        </div>

        <nav class="footer-col" aria-label="{{ __('Навигация в подвале') }}">
            <h2 class="footer-title">{{ __('Навигация') }}</h2>
            <x-menues.puncts name="Меню в подвале" />
        </nav>

        <nav class="footer-col" aria-label="{{ __('Услуги') }}">
            <h2 class="footer-title">{{ __('Услуги') }}</h2>
            <x-menues.puncts name="Услуги" />
        </nav>

        <address class="footer-col footer-contact">
            <h2 class="footer-title">{{ __('Контакты') }}</h2>
            <p>{{ contact('address') }}</p>
            <p><a href="tel:{{ contact('phone') }}">{{ contact('phone') }}</a></p>
            <p><a href="tel:{{ contact('phone_2') }}">{{ contact('phone_2') }}</a></p>
            <p><a href="tel:{{ contact('phone_autor') }}">{{ contact('phone_autor') }}</a> {{ __('- по вопросам авторского права') }}</p>
            <p><a href="mailto:{{ contact('email') }}">{{ contact('email') }}</a></p>
        </address>
    </div>

    <div class="container footer-bottom">
        <p>{{ __('Все права защищены © 2022') }}</p>
        <p>{{ __('ООО «Консалтинговая группа Грандъ»') }}</p>
    </div>

    <div class="container footer-legal">
        <ul class="footer-legal__list">
            <li><a href="{{ localized_url('/page/politika-v-oblasti-obrabotki-personalnyx-dannyx') }}">{{ __('Политика конфиденциальности') }}</a></li>
            <li><a href="{{ localized_url('/page/o-failax-cookie') }}">{{ __('Политика использования cookie') }}</a></li>
            <li><a href="{{ localized_url('/page/soglasie-na-obrabotku-personalnyx-dannyx') }}">{{ __('Согласие на обработку персональных данных') }}</a>
            </li>
            <li><a href="{{ localized_url('/page/soglasie-na-publikaciiu-otzyvov-na-saite') }}">{{ __('Согласие на публикацию отзывов на сайте') }}</a>
            </li>
        </ul>
    </div>
</footer>
