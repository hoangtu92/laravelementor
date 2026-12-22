<?php

namespace LaravElementor\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeWidgetCommand extends Command
{
    protected $signature = 'elementor:make-widget {name : Class name, for example LatestPosts} {--force}';

    protected $description = 'Create an Elementor widget with a Blade view';

    public function handle(Filesystem $files): int
    {
        $class = Str::studly($this->argument('name'));

        if (! preg_match('/^[A-Za-z][A-Za-z0-9]*$/', $class)) {
            $this->error('Use letters and numbers, for example LatestPosts.');

            return self::FAILURE;
        }

        $slug = Str::kebab($class);
        $replace = [
            '{{ namespace }}' => $this->laravel->getNamespace().'Elementor\\Widgets',
            '{{ class }}' => $class,
            // Prefixed, so it cannot collide with one of Elementor's widgets.
            '{{ name }}' => "app-{$slug}",
            '{{ title }}' => Str::headline($class),
            '{{ view }}' => "elementor.{$slug}",
        ];

        $targets = [
            'widget.php.stub' => app_path("Elementor/Widgets/{$class}.php"),
            'widget.blade.php.stub' => resource_path("views/elementor/{$slug}.blade.php"),
        ];

        foreach ($targets as $path) {
            if ($files->exists($path) && ! $this->option('force')) {
                $this->error("{$path} already exists.");

                return self::FAILURE;
            }
        }

        foreach ($targets as $stub => $path) {
            $files->ensureDirectoryExists(dirname($path));
            $files->put($path, strtr($files->get(__DIR__."/../../stubs/{$stub}"), $replace));
            $this->info("Created {$path}");
        }

        $this->line('Register it in a service provider\'s boot():');
        $this->line("    \\LaravElementor\\Elementor::widgets([\\{$replace['{{ namespace }}']}\\{$class}::class]);");

        return self::SUCCESS;
    }
}
