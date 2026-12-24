<?php

use Database\Seeders\AuthorSubsectionSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

function reprepareTestSeeder(): AuthorSubsectionSeeder
{
    return new class extends AuthorSubsectionSeeder
    {
        public function runWithRetry(Closure $callback): void
        {
            $this->executeWithReprepareRetry($callback);
        }
    };
}

it('reconnects and retries cleanup when mysql reports prepared statement needs re-preparation', function () {
    $exception = new QueryException(
        'mysql',
        'delete from author_subsections',
        [],
        new RuntimeException('SQLSTATE[HY000]: General error: 1615 Prepared statement needs to be re-prepared', 1615),
    );
    $attempts = 0;
    DB::shouldReceive('purge')->once();

    reprepareTestSeeder()->runWithRetry(function () use (&$attempts, $exception): void {
        $attempts++;
        if ($attempts === 1) {
            throw $exception;
        }
    });

    expect($attempts)->toBe(2);
});

it('does not retry or purge other database exceptions', function () {
    DB::shouldReceive('purge')->never();
    $exception = new QueryException('mysql', 'delete from author_subsections', [], new RuntimeException('Deadlock found', 1213));

    try {
        reprepareTestSeeder()->runWithRetry(fn () => throw $exception);
        expect(false)->toBeTrue();
    } catch (QueryException $thrown) {
        expect($thrown)->toBe($exception);
    }
});
