<?php

// Written for Laravel. Elementor calls elementor.com for templates, notices and licences.
// All outgoing requests are refused.

function laravelementor_blocked_request( $url ) {
	return new WP_Error( 'http_request_blocked', "Outgoing request blocked: {$url}" );
}

function wp_remote_get( $url, $args = [] ) {
	return laravelementor_blocked_request( $url );
}

function wp_remote_post( $url, $args = [] ) {
	return laravelementor_blocked_request( $url );
}

function wp_remote_request( $url, $args = [] ) {
	return laravelementor_blocked_request( $url );
}

function wp_remote_head( $url, $args = [] ) {
	return laravelementor_blocked_request( $url );
}

function wp_safe_remote_get( $url, $args = [] ) {
	return laravelementor_blocked_request( $url );
}

function wp_safe_remote_post( $url, $args = [] ) {
	return laravelementor_blocked_request( $url );
}
