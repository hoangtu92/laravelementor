<?php

namespace LaravElementor\Bootstrap;

use ReflectionFunction;
use RuntimeException;

/**
 * Loads Elementor once, the first time something needs it.
 */
class Loader
{
    private static bool $booted = false;

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }

        if (! str_ends_with(str_replace('\\', '/', (string) (new ReflectionFunction('__'))->getFileName()), '/Bootstrap/i18n.php')) {
            throw new RuntimeException(
                "Require the package's src/Bootstrap/i18n.php before vendor/autoload.php (see its README)."
            );
        }

        require_once __DIR__.'/elementor.php';

        // Inline CSS: no files to write or serve for a document's own styles.
        add_filter('pre_option_elementor_css_print_method', fn () => 'internal');

        // The Kit holds global colours, fonts and layout defaults. WordPress creates it on activation.
        \Elementor\Core\Kits\Manager::create_default_kit();

        self::$booted = true;
    }
}
