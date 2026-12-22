<?php

// Written for Laravel.

function is_admin() {
	return false; // The editor routes will switch this on.
}

function is_multisite() {
	return false;
}

function get_current_blog_id() {
	return 1;
}

function wp_installing( $is_installing = null ) {
	return false;
}

function wp_doing_ajax() {
	return (bool) apply_filters( 'wp_doing_ajax', defined( 'DOING_AJAX' ) && DOING_AJAX );
}

function wp_doing_cron() {
	return false;
}

function is_ssl() {
	return request()->isSecure();
}

function is_wp_error( $thing ) {
	return $thing instanceof WP_Error;
}

function absint( $maybeint ) {
	return abs( (int) $maybeint );
}

function wp_using_ext_object_cache( $using = null ) {
	return false;
}

function wp_is_json_request() {
	return request()->wantsJson();
}
