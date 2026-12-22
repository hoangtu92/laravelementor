<?php

namespace LaravElementor;

use Illuminate\Support\ServiceProvider;

/**
 * Entry point of the package. Elementor is not booted yet: see docs/PLAN.md, Phase 1.
 */
class ElementorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/elementor.php', 'elementor');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/elementor.php' => config_path('elementor.php'),
        ], 'elementor-config');
    }
}
