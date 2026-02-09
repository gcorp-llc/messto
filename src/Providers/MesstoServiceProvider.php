<?php

namespace Gcorpllc\Messto\Providers;

use Illuminate\Support\ServiceProvider;

class MesstoServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'messto');
        $this->loadTranslationsFrom(__DIR__.'/../../resources/lang', 'messto');
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->mergeConfigFrom(__DIR__.'/../../config/messto.php', 'messto');

        $this->publishes([__DIR__.'/../../config/messto.php' => config_path('messto.php'),], 'paypey-config');
    }
}
