<?php

namespace LaravElementor\Documents;

use Elementor\Plugin;
use LaravElementor\Bootstrap\Loader;
use LaravElementor\Support\Warnings;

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

        Loader::boot();

        // Exists only in memory: rendering content must not write it to the database.
        return $this->post(wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'laravelementor_virtual' => true,
            'meta_input' => [
                '_elementor_edit_mode' => 'builder',
                '_elementor_template_type' => 'wp-page',
                '_elementor_data' => wp_slash(json_encode($elements)),
            ],
        ]));
    }

    /** The saved content of a document. */
    public function post(int $id): string
    {
        Loader::boot();

        // WordPress always has a current post while a page renders; Elementor relies on it.
        $previous = $GLOBALS['post'] ?? null;
        $GLOBALS['post'] = get_post($id);

        try {
            $body = Warnings::logged(function () use ($id) {
                if (! $this->booted) {
                    Plugin::$instance->frontend->init();
                    do_action('wp_enqueue_scripts');
                    $this->booted = true;
                }

                return Plugin::$instance->frontend->get_builder_content($id, true);
            });
        } finally {
            $GLOBALS['post'] = $previous;
        }

        if ($body === '') {
            return '';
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

    private function capture(callable $print): string
    {
        ob_start();
        $print();

        return (string) ob_get_clean();
    }
}
