<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('blocks requests with bot user agents', function (string $userAgent) {
    $this->get('/', ['User-Agent' => $userAgent])->assertForbidden();
})->with([
    'curl' => ['curl/8.6.0'],
    'python' => ['python-requests/2.31.0'],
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

test('allows regular browser requests', function () {
    $this->get('/', ['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36'])
        ->assertOk();
});
