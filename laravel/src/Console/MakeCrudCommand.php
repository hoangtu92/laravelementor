<?php

namespace LaravElementor\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeCrudCommand extends Command
{
    protected $signature = 'elementor:make-crud {name : Model name, for example Post} {--force : Overwrite existing files}';

    protected $description = 'Create a model, migration, controller, views and routes with Elementor content';

    /** Names that would clash with a variable or an import in the generated code. */
    private const RESERVED = ['class', 'controller', 'gate', 'list', 'model', 'record', 'request', 'rule', 'status', 'str', 'this'];

    public function handle(Filesystem $files): int
    {
        $class = Str::studly($this->argument('name'));

        if (! preg_match('/^[A-Za-z][A-Za-z0-9]*$/', $class) || in_array(strtolower($class), self::RESERVED, true)) {
            $this->error('Use letters and numbers, for example Post. Some names, such as Request, are reserved.');

            return self::FAILURE;
        }

        $routes = Str::kebab(Str::pluralStudly($class));
        $table = Str::snake(Str::pluralStudly($class));
        $label = Str::headline($class);

        $replace = [
            '{{ class }}' => $class,
            '{{ variable }}' => Str::camel($class),
            '{{ modelNamespace }}' => $this->laravel->getNamespace().'Models',
            '{{ controllerNamespace }}' => $this->laravel->getNamespace().'Http\\Controllers',
            '{{ table }}' => $table,
            '{{ routes }}' => $routes,
            '{{ views }}' => $routes,
            '{{ label }}' => $label,
            '{{ labelLower }}' => Str::lower($label),
            '{{ plural }}' => Str::plural($label),
            '{{ marker }}' => "elementor:make-crud {$class}",
        ];

        // A second run with --force rewrites the same migration instead of adding one.
        $migration = $files->glob(database_path("migrations/*_create_{$table}_table.php"))[0]
            ?? database_path('migrations/'.date('Y_m_d_His')."_create_{$table}_table.php");

        $targets = [
            'model.php.stub' => app_path("Models/{$class}.php"),
            'migration.php.stub' => $migration,
            'controller.php.stub' => app_path("Http/Controllers/{$class}Controller.php"),
        ];

        foreach (['layout' => 'layout', 'index' => 'index', 'create' => 'create', 'edit' => 'edit', 'show' => 'show', 'form' => '_form'] as $stub => $view) {
            $targets["{$stub}.blade.php.stub"] = resource_path("views/{$routes}/{$view}.blade.php");
        }

        // Check everything first, so a refusal leaves nothing half made.
        $existing = array_filter($targets, fn (string $path) => $files->exists($path));

        if ($existing && ! $this->option('force')) {
            foreach ($existing as $path) {
                $this->error("{$path} already exists.");
            }

            $this->line('Nothing was created. Pick another name, or pass --force to overwrite.');

            return self::FAILURE;
        }

        foreach ($targets as $stub => $path) {
            $files->ensureDirectoryExists(dirname($path));
            $files->put($path, strtr($files->get(__DIR__."/../../stubs/crud/{$stub}"), $replace));
            $this->info("Created {$path}");
        }

        $web = base_path('routes/web.php');

        if (preg_match('/^\/\/ '.preg_quote($replace['{{ marker }}'], '/').'\r?$/m', $files->get($web))) {
            $this->line("Routes are already in {$web}.");
        } else {
            $files->append($web, strtr($files->get(__DIR__.'/../../stubs/crud/routes.php.stub'), $replace));
            $this->info("Added routes to {$web}");
        }

        $this->newLine();
        $this->line('Next: php artisan migrate');
        $this->line("Then sign in as someone who passes the edit-elementor gate and open /admin/{$routes}");

        return self::SUCCESS;
    }
}
