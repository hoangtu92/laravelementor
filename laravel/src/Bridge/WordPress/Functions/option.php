<?php

// Written for Laravel: options in the el_options table, read once per process.

$GLOBALS['laravelementor_options'] = [];

function laravelementor_options_table() {
	return \Illuminate\Support\Facades\DB::connection( config( 'elementor.connection' ) )->table( 'el_options' );
}

// [ found, value ]
function laravelementor_read_option( $option ) {
	if ( ! array_key_exists( $option, $GLOBALS['laravelementor_options'] ) ) {
		$row = laravelementor_options_table()->where( 'option_name', $option )->first();

		$GLOBALS['laravelementor_options'][ $option ] = $row ? [ true, maybe_unserialize( $row->option_value ) ] : [ false, null ];
	}

	[ $found, $value ] = $GLOBALS['laravelementor_options'][ $option ];

	return [ $found, is_object( $value ) ? clone $value : $value ];
}

function get_option( $option, $default_value = false ) {
	$pre = apply_filters( "pre_option_{$option}", false, $option, $default_value );

	if ( false !== $pre ) {
		return $pre;
	}

	[ $found, $value ] = laravelementor_read_option( $option );

	if ( ! $found ) {
		// What a new WordPress site has, for the options where "nothing" would print blank.
		$default_value = func_num_args() > 1 ? $default_value : ( [ 'date_format' => 'F j, Y', 'time_format' => 'g:i a' ][ $option ] ?? false );

		return apply_filters( "default_option_{$option}", $default_value, $option, func_num_args() > 1 );
	}

	return apply_filters( "option_{$option}", $value, $option );
}

function update_option( $option, $value, $autoload = null ) {
	[ $found, $old ] = laravelementor_read_option( $option );

	$value = apply_filters( "pre_update_option_{$option}", $value, $old, $option );

	if ( $found && maybe_serialize( $value ) === maybe_serialize( $old ) ) {
		return false;
	}

	laravelementor_options_table()->updateOrInsert( [ 'option_name' => $option ], [ 'option_value' => maybe_serialize( $value ) ] );
	unset( $GLOBALS['laravelementor_options'][ $option ] );

	if ( $found ) {
		do_action( "update_option_{$option}", $old, $value, $option );
		do_action( 'updated_option', $option, $old, $value );
	} else {
		do_action( "add_option_{$option}", $option, $value );
		do_action( 'added_option', $option, $value );
	}

	return true;
}

function add_option( $option, $value = '', $deprecated = '', $autoload = null ) {
	return ! laravelementor_read_option( $option )[0] && update_option( $option, $value );
}

function delete_option( $option ) {
	$deleted = laravelementor_options_table()->where( 'option_name', $option )->delete() > 0;
	unset( $GLOBALS['laravelementor_options'][ $option ] );

	if ( $deleted ) {
		do_action( "delete_option_{$option}", $option );
	}

	return $deleted;
}

function get_site_option( $option, $default_value = false, $deprecated = true ) {
	return get_option( $option, $default_value );
}

function update_site_option( $option, $value ) {
	return update_option( $option, $value );
}

// Transients go to Laravel's cache, which handles expiry.
function get_transient( $transient ) {
	return \Illuminate\Support\Facades\Cache::get( "elementor:{$transient}", false );
}

function set_transient( $transient, $value, $expiration = 0 ) {
	return \Illuminate\Support\Facades\Cache::put( "elementor:{$transient}", $value, $expiration > 0 ? (int) $expiration : null );
}

function delete_transient( $transient ) {
	return \Illuminate\Support\Facades\Cache::forget( "elementor:{$transient}" );
}

function get_site_transient( $transient ) {
	return get_transient( $transient );
}

function set_site_transient( $transient, $value, $expiration = 0 ) {
	return set_transient( $transient, $value, $expiration );
}

if ( ! function_exists( 'get_user_setting' ) ) {
/**
 * Retrieves user interface setting value based on setting name.
 *
 * @since 2.7.0
 *
 * @param string       $name          The name of the setting.
 * @param string|false $default_value Optional. Default value to return when $name is not set. Default false.
 * @return mixed The last saved user setting or the default value/false if it doesn't exist.
 */
function get_user_setting( $name, $default_value = false ) {
	$all_user_settings = get_all_user_settings();

	return $all_user_settings[ $name ] ?? $default_value;
}
}

if ( ! function_exists( 'get_all_user_settings' ) ) {
/**
 * Retrieves all user interface settings.
 *
 * @since 2.7.0
 *
 * @global array $_updated_user_settings
 *
 * @return array The last saved user settings or empty array.
 */
function get_all_user_settings() {
	global $_updated_user_settings;

	$user_id = get_current_user_id();
	if ( ! $user_id ) {
		return array();
	}

	if ( isset( $_updated_user_settings ) && is_array( $_updated_user_settings ) ) {
		return $_updated_user_settings;
	}

	$user_settings = array();

	if ( isset( $_COOKIE[ 'wp-settings-' . $user_id ] ) ) {
		$cookie = preg_replace( '/[^A-Za-z0-9=&_-]/', '', $_COOKIE[ 'wp-settings-' . $user_id ] );

		if ( strpos( $cookie, '=' ) ) { // '=' cannot be 1st char.
			parse_str( $cookie, $user_settings );
		}
	} else {
		$option = get_user_option( 'user-settings', $user_id );

		if ( $option && is_string( $option ) ) {
			parse_str( $option, $user_settings );
		}
	}

	$_updated_user_settings = $user_settings;
	return $user_settings;
}
}
