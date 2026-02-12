<?php

namespace App\Providers;

use App\Services\SupabaseService;
use Illuminate\Support\ServiceProvider;

class SupabaseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(SupabaseService::class, function ($app) {
            return new SupabaseService(
                config('supabase.url'),
                config('supabase.key'),
                config('supabase.service_key')
            );
        });

        $this->app->alias(SupabaseService::class, 'supabase');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
