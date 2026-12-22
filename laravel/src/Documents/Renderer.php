<?php

namespace LaravElementor\Documents;

use Elementor\Plugin;

/**
 * Turns saved Elementor elements into HTML with their stylesheets.
 */
class Renderer
{
    /**
     * @param  array<int, array<string, mixed>>  $elements  The decoded `_elementor_data` of a page.
     * @return array{head: string, classes: string[], body: string, footer: string}
     */
    public function render(array $elements): array
    {
        require_once dirname(__DIR__).'/Bootstrap/elementor.php';

        // Inline CSS: no files to write or serve for a document's own styles.
        update_option('elementor_css_print_method', 'internal');

        // The Kit holds global colours, fonts and layout defaults. WordPress creates it on activation.
        \Elementor\Core\Kits\Manager::create_default_kit();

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

        Plugin::$instance->frontend->init();

        do_action('wp_enqueue_scripts');

        $body = Plugin::$instance->frontend->get_builder_content($id, true);

        // wp_head first: Elementor adds its body classes and font stylesheets on it.
        $head = $this->capture(function () {
            do_action('wp_head');
            wp_print_styles();
            wp_print_head_scripts();
        });

        $page = [
            'head' => $head,
            'classes' => apply_filters('body_class', [], []),
            'body' => $body,
            'footer' => $this->capture(function () {
                do_action('wp_footer');
                wp_print_styles();
                print_footer_scripts();
            }),
        ];

        $GLOBALS['post'] = $previous;

        return $page;
    }

    private function capture(callable $print): string
    {
        ob_start();
        $print();

        return (string) ob_get_clean();
    }
}
