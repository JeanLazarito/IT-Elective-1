<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Railway serves the site over HTTPS through a proxy.
        // Force https:// for every asset() and url() link so the browser doesn't block them.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
