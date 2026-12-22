<?php

namespace LaravElementor;

/**
 * The app's own additions to Elementor. Call from a service provider's boot().
 *
 * Elementor::widgets([App\Elementor\Widgets\LatestPosts::class]);
 */
class Elementor
{
    /** @var array<class-string, true> */
    private static array $widgets = [];

    /**
     * Only class names are kept: widgets extend an Elementor class, which loads when first needed.
     *
     * @param  array<int, class-string>  $classes
     */
    public static function widgets(array $classes): void
    {
        foreach ($classes as $class) {
            $new = ! isset(self::$widgets[$class]);
            self::$widgets[$class] = true;

            // Elementor may already have collected its widgets.
            if ($new && function_exists('did_action') && did_action('elementor/widgets/register')) {
                \Elementor\Plugin::$instance->widgets_manager->register(new $class);
            }
        }
    }

    /** @return array<int, class-string> */
    public static function registeredWidgets(): array
    {
        return array_keys(self::$widgets);
    }
}
