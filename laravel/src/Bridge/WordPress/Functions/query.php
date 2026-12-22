<?php

// Written for Laravel. No WordPress page query is running.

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
