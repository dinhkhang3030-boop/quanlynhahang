<?php

namespace App\Providers;

use Carbon\Carbon;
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
        Carbon::setLocale('vi');
        app()->setLocale('vi');

        if (
            request()->header('X-Forwarded-Proto') === 'https'
            || str_contains(request()->getHost(), 'trycloudflare.com')
            || app()->environment('production')
        ) {
            URL::forceScheme('https');
        }
    }
}