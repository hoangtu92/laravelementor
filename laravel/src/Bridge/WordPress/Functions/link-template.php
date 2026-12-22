<?php

// Written for Laravel. URLs of files inside this package: the path they are published at.

function plugins_url( $path = '', $plugin = '' ) {
	$dir = $plugin ? trim( str_replace( wp_normalize_path( dirname( __DIR__, 5 ) ), '', wp_normalize_path( dirname( $plugin ) ) ), '/' ) : '';
	$url = rtrim( url( 'vendor/elementor' ) . '/' . $dir, '/' );

	return apply_filters( 'plugins_url', $path ? $url . '/' . ltrim( $path, '/' ) : $url, $path, $plugin );
}

function home_url( $path = '', $scheme = null ) {
	return rtrim( url( '/' ), '/' ) . ( $path ? '/' . ltrim( $path, '/' ) : '' );
}

function site_url( $path = '', $scheme = null ) {
	return home_url( $path, $scheme );
}

function get_home_url( $blog_id = null, $path = '', $scheme = null ) {
	return home_url( $path, $scheme );
}

function get_site_url( $blog_id = null, $path = '', $scheme = null ) {
	return home_url( $path, $scheme );
}

function admin_url( $path = '', $scheme = 'admin' ) {
	return home_url( 'elementor/' . ltrim( $path, '/' ) );
}

function get_permalink( $post = 0, $leavename = false ) {
	$post = get_post( $post );

	return $post ? home_url( "?p={$post->ID}" ) : false;
}

function includes_url( $path = '', $scheme = null ) {
	return home_url( 'vendor/elementor/wp-includes/' . ltrim( $path, '/' ) );
}

function content_url( $path = '' ) {
	return WP_CONTENT_URL . ( $path ? '/' . ltrim( $path, '/' ) : '' );
}

function set_url_scheme( $url, $scheme = null ) {
	return $url;
}
