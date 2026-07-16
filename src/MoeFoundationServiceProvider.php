<?php

namespace Moe\Foundation;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Moe\Foundation\Http\Middleware\MaintenanceMode;
use Moe\Foundation\Http\Middleware\SetLocale;

class MoeFoundationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/moe-foundation.php', 'moe-foundation');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/moe-foundation.php' => config_path('moe-foundation.php'),
            ], 'moe-foundation-config');
        }

        $router = $this->app->make(Router::class);
        $router->aliasMiddleware('locale', SetLocale::class);
        $router->aliasMiddleware('maintenance', MaintenanceMode::class);
    }
}
