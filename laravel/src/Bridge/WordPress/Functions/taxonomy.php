<?php

// Written for Laravel. Taxonomies are registered in memory; terms do not exist yet.

$GLOBALS['wp_taxonomies'] = [];

function register_taxonomy( $taxonomy, $object_type, $args = [] ) {
	$args                = (array) $args;
	$args['name']        = $taxonomy;
	$args['object_type'] = (array) $object_type;
	$args['labels']      = (object) ( (array) ( $args['labels'] ?? [] ) );

	$GLOBALS['wp_taxonomies'][ $taxonomy ] = (object) $args;

	return $GLOBALS['wp_taxonomies'][ $taxonomy ];
}

function get_taxonomy( $taxonomy ) {
	return $GLOBALS['wp_taxonomies'][ $taxonomy ] ?? false;
}

function taxonomy_exists( $taxonomy ) {
	return isset( $GLOBALS['wp_taxonomies'][ $taxonomy ] );
}

function get_taxonomies( $args = [], $output = 'names', $operator = 'and' ) {
	return 'names' === $output ? array_keys( $GLOBALS['wp_taxonomies'] ) : $GLOBALS['wp_taxonomies'];
}

function get_object_taxonomies( $object_type, $output = 'names' ) {
	return array_keys( array_filter(
		$GLOBALS['wp_taxonomies'],
		fn ( $taxonomy ) => in_array( $object_type, $taxonomy->object_type, true )
	) );
}

function get_terms( $args = [], $deprecated = '' ) {
	return [];
}

function term_exists( $term, $taxonomy = '', $parent_term = null ) {
	return null;
}

// Template types are also kept in post meta, which is what the library reads, so assigning terms
// does nothing.
function wp_set_object_terms( $object_id, $terms, $taxonomy, $append = false ) {
	return [];
}

function wp_get_object_terms( $object_ids, $taxonomies, $args = [] ) {
	return [];
}

function wp_get_post_terms( $post_id = 0, $taxonomy = 'post_tag', $args = [] ) {
	return [];
}

function get_the_terms( $post, $taxonomy ) {
	return false;
}
