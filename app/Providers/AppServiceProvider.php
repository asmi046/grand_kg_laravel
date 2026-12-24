<?php

namespace App\Providers;

use App\View\Composers\BreadcrumbsComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.breadcrumbs.main', BreadcrumbsComposer::class);

        RateLimiter::for('site', fn (Request $request) => Limit::perMinute(180)->by($request->ip()));
    }
}
