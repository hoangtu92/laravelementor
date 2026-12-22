<?php

// Written for Laravel. TEMPORARY: kept in memory, so every request starts with an empty
// database. Replaced by real storage in docs/PLAN.md, step 3.

$GLOBALS['laravelementor_options'] = [];

function get_option( $option, $default_value = false ) {
	$value = array_key_exists( $option, $GLOBALS['laravelementor_options'] )
		? $GLOBALS['laravelementor_options'][ $option ]
		: apply_filters( "default_option_{$option}", $default_value, $option, func_num_args() > 1 );

	return apply_filters( "option_{$option}", $value, $option );
}

function update_option( $option, $value, $autoload = null ) {
	$GLOBALS['laravelementor_options'][ $option ] = $value;

	return true;
}

function add_option( $option, $value = '', $deprecated = '', $autoload = null ) {
	return ! array_key_exists( $option, $GLOBALS['laravelementor_options'] ) && update_option( $option, $value );
}

function delete_option( $option ) {
	$exists = array_key_exists( $option, $GLOBALS['laravelementor_options'] );
	unset( $GLOBALS['laravelementor_options'][ $option ] );

	return $exists;
}

function get_site_option( $option, $default_value = false, $deprecated = true ) {
	return get_option( $option, $default_value );
}

function update_site_option( $option, $value ) {
	return update_option( $option, $value );
}

function get_transient( $transient ) {
	return get_option( "_transient_{$transient}" );
}

function set_transient( $transient, $value, $expiration = 0 ) {
	return update_option( "_transient_{$transient}", $value );
}

function delete_transient( $transient ) {
	return delete_option( "_transient_{$transient}" );
}

function get_site_transient( $transient ) {
	return get_transient( $transient );
}

function set_site_transient( $transient, $value, $expiration = 0 ) {
	return set_transient( $transient, $value, $expiration );
}
