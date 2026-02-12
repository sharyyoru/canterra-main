<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register @vite directive for Laravel 8
        Blade::directive('vite', function ($expression) {
            return '<?php echo \App\Helpers\Vite::assets(' . $expression . '); ?>';
        });
    }
}
