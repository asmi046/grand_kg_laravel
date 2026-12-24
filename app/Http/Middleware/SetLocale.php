<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale = 'ru'): Response
    {
        App::setLocale(in_array($locale, ['ru', 'en'], true) ? $locale : 'ru');

        return $next($request);
    }
}
