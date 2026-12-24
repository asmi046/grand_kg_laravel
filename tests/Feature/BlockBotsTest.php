<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

test('blocks aggressive scanner user agents and empty user agents', function (string $userAgent) {
    $this->get('/', ['User-Agent' => $userAgent])->assertForbidden();
})->with([
    'scrapy' => ['scrapy/2.11'],
    'masscan' => ['masscan/1.3'],
    'empty' => [''],
]);

test('returns 404 for scanner paths', function (string $path) {
    $this->get($path)->assertNotFound();
})->with([
    '/wp-login.php',
    '/xmlrpc.php',
    '/.env',
    '/index.php',
]);

test('allows browsers and useful search or automated clients', function (string $userAgent) {
    $this->get('/', ['User-Agent' => $userAgent])->assertSuccessful();
})->with([
    'browser' => ['Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131 Safari/537.36'],
    'curl' => ['curl/8.6.0'],
    'python' => ['python-requests/2.31.0'],
    'googlebot' => ['Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'],
    'openai search' => ['OAI-SearchBot/1.0'],
    'perplexity' => ['PerplexityBot/1.0'],
]);

test('uses a crawl-friendly site limit and stricter limit for company json', function () {
    $limit = RateLimiter::limiter('site')(Request::create('/', 'GET'));

    expect($limit->maxAttempts)->toBe(180)
        ->and(app('router')->getRoutes()->getByName('company.show')->gatherMiddleware())->toContain('throttle:30,1');
});
