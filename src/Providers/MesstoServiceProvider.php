<?php

namespace Gcorpllc\Messto\Providers;

use Gcorpllc\Messto\GatewayManager;
use Gcorpllc\Messto\Messto;
use Illuminate\Support\ServiceProvider;

class MesstoServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(GatewayManager::class, function ($app) {
            return new GatewayManager();
        });

        $this->app->bind('messto', function ($app) {
            return new Messto($app->make(GatewayManager::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->mergeConfigFrom(__DIR__.'/../../config/messto.php', 'messto');

        $this->publishes([
            __DIR__.'/../../config/messto.php' => config_path('messto.php'),
        ], 'messto-config');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../database/migrations' => database_path('migrations'),
            ], 'messto-migrations');
        }
    }
}
