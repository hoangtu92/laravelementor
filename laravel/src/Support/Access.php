<?php

namespace LaravElementor\Support;

use Illuminate\Support\Facades\Gate;

/**
 * Answers WordPress capability checks. Without a signed-in user who passes the gate,
 * nothing is allowed, except while the app's own code saves a document.
 */
class Access
{
    private static int $trusted = 0;

    /** Run app code that may edit content. Raw HTML still needs the unfiltered-HTML gate. */
    public static function trusted(callable $callback): mixed
    {
        self::$trusted++;

        try {
            return $callback();
        } finally {
            self::$trusted--;
        }
    }

    public static function allows(string $capability): bool
    {
        if ($capability === 'unfiltered_html') {
            return Gate::allows('elementor-unfiltered-html');
        }

        // Site-wide settings, such as cleaning up global classes, are a separate permission.
        if ($capability === 'manage_options') {
            return Gate::allows('manage-elementor');
        }

        if ($capability === 'upload_files') {
            return self::$trusted > 0 || Gate::allows('edit-elementor');
        }

        // Otherwise content capabilities only: no WordPress administration exists here.
        if (! preg_match('/^((edit|publish|read|delete)_|elementor_global_classes_)/', $capability)) {
            return false;
        }

        return self::$trusted > 0 || Gate::allows('edit-elementor');
    }
}
