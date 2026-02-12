<?php

namespace App\Providers;

use App\Services\SanityService;
use Illuminate\Support\ServiceProvider;

class SanityServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(SanityService::class, function ($app) {
            return new SanityService(
                config('sanity.project_id'),
                config('sanity.dataset'),
                config('sanity.api_version'),
                config('sanity.token'),
                config('sanity.use_cdn')
            );
        });

        $this->app->alias(SanityService::class, 'sanity');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
