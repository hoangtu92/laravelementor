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
