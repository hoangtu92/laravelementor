<?php

// Written for Laravel. URLs of files inside this package: the path they are published at.

function plugins_url( $path = '', $plugin = '' ) {
	$dir = $plugin ? trim( str_replace( wp_normalize_path( dirname( __DIR__, 5 ) ), '', wp_normalize_path( dirname( $plugin ) ) ), '/' ) : '';
	$url = rtrim( url( 'vendor/elementor' ) . '/' . $dir, '/' );

	return apply_filters( 'plugins_url', $path ? $url . '/' . ltrim( $path, '/' ) : $url, $path, $plugin );
}
