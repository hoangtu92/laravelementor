<?php

namespace LaravElementor\Console;

use Illuminate\Console\Command;

class BootCommand extends Command
{
    protected $signature = 'elementor:boot';

    protected $description = 'Boot Elementor and report what was loaded';

    public function handle(): int
    {
        try {
            require dirname(__DIR__).'/Bootstrap/elementor.php';

            $widgets = \Elementor\Plugin::$instance->widgets_manager->get_widget_types();
        } catch (\Throwable $e) {
            $this->line('BOOT-FAIL '.get_class($e).': '.$e->getMessage());
            $this->line('at '.$e->getFile().':'.$e->getLine());

            return self::FAILURE;
        }

        $this->info('Elementor '.ELEMENTOR_VERSION.' booted');
        $this->line('elementor/loaded: '.did_action('elementor/loaded').', elementor/init: '.did_action('elementor/init'));
        $this->line(count($widgets).' widgets: '.implode(', ', array_keys($widgets)));

        return self::SUCCESS;
    }
}
