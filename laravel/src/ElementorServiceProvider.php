<?php

namespace LaravElementor;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use LaravElementor\Documents\Renderer;

/**
 * Entry point of the package. Elementor boots only when something needs it.
 */
class ElementorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/elementor.php', 'elementor');
        $this->app->singleton(Renderer::class);
    }

    public function boot(): void
    {
        Blade::componentNamespace('LaravElementor\\View\\Components', 'elementor');

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->app->make(Kernel::class)->pushMiddleware(Http\Middleware\InjectAssets::class);

        if ($this->app->runningInConsole()) {
            $this->commands([Console\BootCommand::class, Console\RenderCommand::class]);

            $this->publishes([
                __DIR__.'/../config/elementor.php' => config_path('elementor.php'),
            ], 'elementor-config');

            $this->publishes($this->assets(), 'elementor-assets');
        }
    }

    /** Browser files, published to the URL the Bridge gives Elementor: /vendor/elementor. */
    private function assets(): array
    {
        $root = dirname(__DIR__, 2);
        $paths = [dirname(__DIR__).'/wordpress/wp-includes/js' => public_path('vendor/elementor/wp-includes/js')];

        foreach (['css', 'js', 'lib', 'images', 'data', 'shapes', 'svg-paths', 'mask-shapes'] as $folder) {
            $paths["{$root}/assets/{$folder}"] = public_path("vendor/elementor/assets/{$folder}");
        }

        return $paths;
    }
}
