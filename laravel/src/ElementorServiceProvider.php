<?php

namespace LaravElementor;

use Illuminate\Support\ServiceProvider;

/**
 * Entry point of the package. Elementor only boots on demand (elementor:boot) for now.
 */
class ElementorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/elementor.php', 'elementor');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([Console\BootCommand::class, Console\RenderCommand::class]);
        }

        $this->publishes([
            __DIR__.'/../config/elementor.php' => config_path('elementor.php'),
        ], 'elementor-config');
    }
}
