<?php

namespace LaravElementor\Support;

use Illuminate\Support\Facades\Log;

/**
 * Elementor is written for WordPress, where a PHP warning or notice does not stop the request.
 * Laravel turns them into exceptions, so inside Elementor calls they are logged instead.
 * Errors and exceptions are not affected.
 */
class Warnings
{
    public static function logged(callable $callback): mixed
    {
        set_error_handler(function (int $level, string $message, string $file, int $line) {
            // Respect the @ operator.
            if (error_reporting() & $level) {
                Log::warning("Elementor: {$message}", ['at' => "{$file}:{$line}"]);
            }

            return true;
        }, E_WARNING | E_NOTICE | E_DEPRECATED | E_USER_WARNING | E_USER_NOTICE | E_USER_DEPRECATED);

        try {
            return $callback();
        } finally {
            restore_error_handler();
        }
    }
}
