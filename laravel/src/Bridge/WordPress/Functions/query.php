<?php

// Written for Laravel. No WordPress page query is running: conditional tags are false.

function is_embed( ...$args ) {
	return false;
}

function is_singular( ...$args ) {
	return false;
}

function is_single( ...$args ) {
	return false;
}

function is_page( ...$args ) {
	return false;
}

function is_archive( ...$args ) {
	return false;
}

function is_search( ...$args ) {
	return false;
}

function is_404( ...$args ) {
	return false;
}

function is_home( ...$args ) {
	return false;
}

function is_front_page( ...$args ) {
	return false;
}

function is_preview( ...$args ) {
	return false;
}

function is_feed( ...$args ) {
	return false;
}

function is_robots( ...$args ) {
	return false;
}

function is_trackback( ...$args ) {
	return false;
}

function is_category( ...$args ) {
	return false;
}

function is_tag( ...$args ) {
	return false;
}

function is_tax( ...$args ) {
	return false;
}

function is_author( ...$args ) {
	return false;
}

function is_date( ...$args ) {
	return false;
}

function is_post_type_archive( ...$args ) {
	return false;
}

function is_attachment( ...$args ) {
	return false;
}

function is_customize_preview( ...$args ) {
	return false;
}

function get_queried_object() {
	return null;
}

function get_queried_object_id() {
	return 0;
}

function get_query_var( $query_var, $default_value = '' ) {
	return $default_value;
}

function get_posts( $args = null ) {
	$args = wp_parse_args( $args, [ 'numberposts' => 5, 'orderby' => 'date', 'order' => 'DESC', 'post_type' => 'post', 'post_status' => 'publish', 'no_found_rows' => true ] );

	if ( ! empty( $args['include'] ) ) {
		$args['post__in']    = wp_parse_id_list( $args['include'] );
		$args['numberposts'] = -1;
	}

	$args['posts_per_page'] ??= $args['numberposts'];

	return ( new WP_Query() )->query( $args );
}

function query_posts( $query ) {
	$GLOBALS['wp_query'] = new WP_Query( $query );

	return $GLOBALS['wp_query']->posts;
}

function wp_reset_query() {
	unset( $GLOBALS['wp_query'] );
}

function wp_reset_postdata() {
}

function setup_postdata( $post ) {
	$GLOBALS['post'] = get_post( $post );

	return true;
}

function in_the_loop() {
	return false;
}

function is_main_query() {
	return false;
}
