<?php

use App\Models\Contact;
use App\Models\ContentBlock;
use App\Services\SeoServices;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Route;

if (! function_exists('seo_data')) {
    function seo_data(?string $ogImg = null): SeoServices
    {
        return app()->makeWith(SeoServices::class, ['ogImg' => $ogImg]);
    }
}

// Месяц текстом
if (! function_exists('get_month')) {
    function get_month($date)
    {
        $monthes = [
            1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
            5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
            9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
        ];

        return $monthes[(date('n', strtotime($date)))];
    }
}

// Форматирование номера телефона

if (! function_exists('phone_format')) {
    function phone_format($phone)
    {
        $phone = trim($phone);

        $res = preg_replace(
            [
                '/[\+]?([7|8])[-|\s]?\([-|\s]?(\d{3})[-|\s]?\)[-|\s]?(\d{3})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
                '/[\+]?([7|8])[-|\s]?(\d{3})[-|\s]?(\d{3})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
                '/[\+]?([7|8])[-|\s]?\([-|\s]?(\d{4})[-|\s]?\)[-|\s]?(\d{2})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
                '/[\+]?([7|8])[-|\s]?(\d{4})[-|\s]?(\d{2})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
                '/[\+]?([7|8])[-|\s]?\([-|\s]?(\d{4})[-|\s]?\)[-|\s]?(\d{3})[-|\s]?(\d{3})/',
                '/[\+]?([7|8])[-|\s]?(\d{4})[-|\s]?(\d{3})[-|\s]?(\d{3})/',
            ],
            [
                '$2$3$4$5',
                '$2$3$4$5',
                '$2$3$4$5',
                '$2$3$4$5',
                '$2$3$4',
                '$2$3$4',
            ],
            $phone
        );

        return $res;
    }
}

// Получение контент-блоков по группе
if (! function_exists('content_block')) {
    function content_block(string $group): Collection
    {
        return ContentBlock::group($group);
    }
}

// Получение контакта по имени
if (! function_exists('contact')) {
    function contact(string $name): ?string
    {
        $contact = Contact::allFromCacheName()->get($name);

        return $contact?->translated('value');
    }
}

// Ссылка на чат в Telegram по нику пользователя из таблицы контактов
if (! function_exists('telegram_chat_link')) {
    function telegram_chat_link(string $name = 'telegram_autor'): ?string
    {
        $username = trim((string) contact($name));

        if ($username === '') {
            return null;
        }

        // В контактах может лежать либо ник (@name), либо готовая ссылка
        if (preg_match('#^https?://#i', $username)) {
            return $username;
        }

        return 'https://t.me/'.ltrim($username, '@');
    }
}

if (! function_exists('localized_route')) {
    function localized_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        if (app()->getLocale() === 'en' && Route::has('en.'.$name)) {
            $name = 'en.'.$name;
        }

        return route($name, $parameters, $absolute);
    }
}

if (! function_exists('localized_url')) {
    function localized_url(string $url): string
    {
        if ($url === '' || ! str_starts_with($url, '/') || str_starts_with($url, '//')) {
            return $url;
        }

        $parts = preg_split('/([?#])/', $url, 2, PREG_SPLIT_DELIM_CAPTURE);
        $path = '/'.ltrim($parts[0] ?? '/', '/');
        $suffix = isset($parts[1]) ? $parts[1].($parts[2] ?? '') : '';

        if (app()->getLocale() === 'en') {
            $path = $path === '/' ? '/en' : '/en'.$path;
        }

        return $path.$suffix;
    }
}

if (! function_exists('alternate_locale_url')) {
    function alternate_locale_url(string $locale): string
    {
        $path = trim(request()->path(), '/');
        if ($path === 'en') {
            $path = '';
        } elseif (str_starts_with($path, 'en/')) {
            $path = substr($path, 3);
        }

        $targetPath = $locale === 'en'
            ? '/en'.($path !== '' ? '/'.$path : '')
            : '/'.($path !== '' ? $path : '');

        $query = request()->getQueryString();

        return $targetPath.($query ? '?'.$query : '');
    }
}
