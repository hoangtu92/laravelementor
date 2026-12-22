<?php

// Written for Laravel. Like WordPress without a persistent object cache: per process only.

$GLOBALS['laravelementor_object_cache'] = [];

function wp_cache_get( $key, $group = '', $force = false, &$found = null ) {
	$found = isset( $GLOBALS['laravelementor_object_cache'][ $group ] )
		&& array_key_exists( $key, $GLOBALS['laravelementor_object_cache'][ $group ] );

	return $found ? $GLOBALS['laravelementor_object_cache'][ $group ][ $key ] : false;
}

function wp_cache_set( $key, $data, $group = '', $expire = 0 ) {
	$GLOBALS['laravelementor_object_cache'][ $group ][ $key ] = $data;

	return true;
}

function wp_cache_add( $key, $data, $group = '', $expire = 0 ) {
	wp_cache_get( $key, $group, false, $found );

	return ! $found && wp_cache_set( $key, $data, $group );
}

function wp_cache_delete( $key, $group = '' ) {
	unset( $GLOBALS['laravelementor_object_cache'][ $group ][ $key ] );

	return true;
}

function wp_cache_flush() {
	$GLOBALS['laravelementor_object_cache'] = [];

	return true;
}

function wp_cache_add_non_persistent_groups( $groups ) {
}

function wp_cache_add_global_groups( $groups ) {
}
