<?php

namespace LaravElementor\Documents;

use Elementor\Plugin;
use ReflectionFunction;
use RuntimeException;

/**
 * Turns saved Elementor elements into HTML. Call block() for each piece of content on a
 * page, then assets() once for the stylesheets and scripts they need.
 *
 * WordPress state is global, so one page per PHP process: not safe under Octane.
 */
class Renderer
{
    private bool $booted = false;

    private bool $pending = false;

    /**
     * @param  array<int, array<string, mixed>>|string|null  $elements  `_elementor_data`, decoded or as JSON.
     */
    public function block(array|string|null $elements): string
    {
        if (is_string($elements)) {
            $elements = trim($elements) === '' ? [] : json_decode($elements, true, flags: JSON_THROW_ON_ERROR);
        }

        if (! $elements) {
            return '';
        }

        $this->boot();

        $id = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'meta_input' => [
                '_elementor_edit_mode' => 'builder',
                '_elementor_template_type' => 'wp-page',
                '_elementor_data' => wp_slash(json_encode($elements)),
            ],
        ]);

        // WordPress always has a current post while a page renders; Elementor relies on it.
        $previous = $GLOBALS['post'] ?? null;
        $GLOBALS['post'] = get_post($id);

        try {
            if (! $this->booted) {
                Plugin::$instance->frontend->init();
                do_action('wp_enqueue_scripts');
                $this->booted = true;
            }

            $body = Plugin::$instance->frontend->get_builder_content($id, true);
        } finally {
            $GLOBALS['post'] = $previous;
        }

        $this->pending = true;

        // The Kit's colours and fonts are scoped to this class. On a wrapper, not the app's <body>.
        $kit = (int) Plugin::$instance->kits_manager->get_active_id();

        return '<div class="elementor-default elementor-kit-'.$kit.'">'.$body.'</div>';
    }

    /** Whether blocks were rendered and assets() has not been called since. */
    public function hasPendingAssets(): bool
    {
        return $this->pending;
    }

    /**
     * @return array{head: string, footer: string}
     */
    public function assets(): array
    {
        if (! $this->pending) {
            return ['head' => '', 'footer' => ''];
        }

        $this->pending = false;

        return [
            // wp_head first: Elementor adds its font stylesheets on it.
            'head' => $this->capture(function () {
                do_action('wp_head');
                wp_print_styles();
                wp_print_head_scripts();
            }),
            'footer' => $this->capture(function () {
                do_action('wp_footer');
                wp_print_styles();
                print_footer_scripts();
            }),
        ];
    }

    private function boot(): void
    {
        if ($this->booted) {
            return;
        }

        if (! str_ends_with(str_replace('\\', '/', (string) (new ReflectionFunction('__'))->getFileName()), '/Bootstrap/i18n.php')) {
            throw new RuntimeException(
                "Require the package's src/Bootstrap/i18n.php before vendor/autoload.php (see its README)."
            );
        }

        require_once dirname(__DIR__).'/Bootstrap/elementor.php';

        // Inline CSS: no files to write or serve for a document's own styles.
        update_option('elementor_css_print_method', 'internal');

        // The Kit holds global colours, fonts and layout defaults. WordPress creates it on activation.
        \Elementor\Core\Kits\Manager::create_default_kit();
    }

    private function capture(callable $print): string
    {
        ob_start();
        $print();

        return (string) ob_get_clean();
    }
}
