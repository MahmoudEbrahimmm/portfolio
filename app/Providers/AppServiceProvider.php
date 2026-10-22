<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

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
        Paginator::useBootstrapFive();

        // Add performance headers to all front-end responses
        if (!$this->app->runningInConsole()) {
            app('router')->matched(function (\Illuminate\Routing\Events\RouteMatched $event) {
                $name = $event->route->getName();
                // Cache home page for 1 hour in browser / CDN
                if ($name === 'home') {
                    header('Cache-Control: public, max-age=3600, stale-while-revalidate=600');
                    header('Vary: Accept-Encoding');
                }
                // Never cache dashboard pages
                if ($name && str_starts_with($name, 'dashboard.')) {
                    header('Cache-Control: no-store, no-cache, must-revalidate');
                    header('Pragma: no-cache');
                }
            });
        }
    }
}
