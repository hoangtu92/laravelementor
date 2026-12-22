<?php

/*
 * Must be required before vendor/autoload.php: Laravel also declares __().
 * A string second argument is a WordPress text domain; anything else is Laravel's call.
 */
if ( ! function_exists( '__' ) ) {
	function __( $key = null, $replace = [], $locale = null ) {
		if ( is_string( $replace ) ) {
			return (string) $key; // Elementor's own strings are not translated yet.
		}

		return null === $key ? $key : trans( $key, $replace, $locale );
	}
}
