<?php

// Written for Laravel. Elementor's strings are not translated yet.
// __() is in Bootstrap/i18n.php.

function _e( $text, $domain = 'default' ) {
	echo $text;
}

function _x( $text, $context, $domain = 'default' ) {
	return $text;
}

function _n( $single, $plural, $number, $domain = 'default' ) {
	return 1 === (int) $number ? $single : $plural;
}

function _nx( $single, $plural, $number, $context, $domain = 'default' ) {
	return _n( $single, $plural, $number, $domain );
}

function esc_html__( $text, $domain = 'default' ) {
	return esc_html( $text );
}

function esc_attr__( $text, $domain = 'default' ) {
	return esc_attr( $text );
}

function esc_html_e( $text, $domain = 'default' ) {
	echo esc_html( $text );
}

function esc_attr_e( $text, $domain = 'default' ) {
	echo esc_attr( $text );
}

function esc_html_x( $text, $context, $domain = 'default' ) {
	return esc_html( $text );
}

function esc_attr_x( $text, $context, $domain = 'default' ) {
	return esc_attr( $text );
}

function load_plugin_textdomain( $domain, $deprecated = false, $plugin_rel_path = false ) {
	return false;
}

function get_locale() {
	return apply_filters( 'locale', app()->getLocale() );
}

function get_user_locale( $user = 0 ) {
	return get_locale();
}

function determine_locale() {
	return get_locale();
}

function is_rtl() {
	return false;
}

function wp_get_list_item_separator() {
	return ', ';
}
