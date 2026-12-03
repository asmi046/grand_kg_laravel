<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockBots
{
    private const BAD_UA = '/curl|wget|python|scrapy|httpclient|zgrab|libwww|java\/|go-http-client|masscan|nmap/i';

    private const BAD_PATHS = '#(^|/)(wp-|xmlrpc|index\.php|\.env|\.git|phpmyadmin|vendor/)#i';

    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = (string) $request->userAgent();

        if ($userAgent === '' || preg_match(self::BAD_UA, $userAgent)) {
            abort(403);
        }

        if (preg_match(self::BAD_PATHS, $request->path())) {
            abort(404);
        }

        return $next($request);
    }
}
