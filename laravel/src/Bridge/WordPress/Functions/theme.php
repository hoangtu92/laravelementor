<?php

// Written for Laravel. The Laravel app is the "theme": no WordPress theme features.

function get_theme_mod( $name, $default_value = false ) {
	return $default_value;
}

function current_theme_supports( $feature, ...$args ) {
	return false;
}

function add_theme_support( $feature, ...$args ) {
	return true;
}

function get_template() {
	return 'laravel';
}

function get_stylesheet() {
	return 'laravel';
}

function get_template_directory() {
	return resource_path();
}

function get_stylesheet_directory() {
	return resource_path();
}

function wp_get_theme( $stylesheet = '', $theme_root = '' ) {
	return new class() {
		public function exists() {
			return true;
		}

		public function get( $header ) {
			return 'Name' === $header ? 'Laravel' : '';
		}

		public function get_stylesheet() {
			return 'laravel';
		}

		public function get_template() {
			return 'laravel';
		}

		public function parent() {
			return false;
		}
	};
}

// There is no theme: pages are the app's own views.
function wp_theme_has_theme_json() {
	return false;
}

function get_theme_file_path( $file = '' ) {
	return '';
}

function get_theme_file_uri( $file = '' ) {
	return '';
}

if ( ! function_exists( 'get_editor_stylesheets' ) ) {
/**
 * Retrieves any registered editor stylesheet URLs.
 *
 * @since 4.0.0
 *
 * @global array $editor_styles Registered editor stylesheets
 *
 * @return string[] If registered, a list of editor stylesheet URLs.
 */
function get_editor_stylesheets() {
	$stylesheets = array();
	// Load editor_style.css if the active theme supports it.
	if ( ! empty( $GLOBALS['editor_styles'] ) && is_array( $GLOBALS['editor_styles'] ) ) {
		$editor_styles = $GLOBALS['editor_styles'];

		$editor_styles = array_unique( array_filter( $editor_styles ) );
		$style_uri     = get_stylesheet_directory_uri();
		$style_dir     = get_stylesheet_directory();

		// Support externally referenced styles (like, say, fonts).
		foreach ( $editor_styles as $key => $file ) {
			if ( preg_match( '~^(https?:)?//~', $file ) ) {
				$stylesheets[] = sanitize_url( $file );
				unset( $editor_styles[ $key ] );
			}
		}

		// Look in a parent theme first, that way child theme CSS overrides.
		if ( is_child_theme() ) {
			$template_uri = get_template_directory_uri();
			$template_dir = get_template_directory();

			foreach ( $editor_styles as $key => $file ) {
				if ( $file && file_exists( "$template_dir/$file" ) ) {
					$stylesheets[] = "$template_uri/$file";
				}
			}
		}

		foreach ( $editor_styles as $file ) {
			if ( $file && file_exists( "$style_dir/$file" ) ) {
				$stylesheets[] = "$style_uri/$file";
			}
		}
	}

	/**
	 * Filters the array of URLs of stylesheets applied to the editor.
	 *
	 * @since 4.3.0
	 *
	 * @param string[] $stylesheets Array of URLs of stylesheets to be applied to the editor.
	 */
	return apply_filters( 'editor_stylesheets', $stylesheets );
}
}
