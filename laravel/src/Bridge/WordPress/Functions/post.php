<?php

// Written for Laravel. Post types are registered in memory, as in WordPress.
// Posts themselves do not exist yet: docs/PLAN.md, step 3.

$GLOBALS['_wp_post_type_features'] = [ 'post' => [], 'page' => [] ];
$GLOBALS['wp_post_types']          = [];

foreach ( [ 'post' => 'Posts', 'page' => 'Pages' ] as $laravelementor_type => $laravelementor_label ) {
	$GLOBALS['wp_post_types'][ $laravelementor_type ] = (object) [
		'name'   => $laravelementor_type,
		'label'  => $laravelementor_label,
		'public' => true,
		'labels' => (object) [ 'name' => $laravelementor_label, 'singular_name' => rtrim( $laravelementor_label, 's' ) ],
		'cap'    => (object) [ 'edit_posts' => "edit_{$laravelementor_type}s" ],
	];
}

function register_post_type( $post_type, $args = [] ) {
	$args           = (array) $args + [ 'public' => false, 'label' => $post_type ];
	$args['name']   = $post_type;
	$args['labels'] = (object) ( (array) ( $args['labels'] ?? [] ) + [ 'name' => $args['label'], 'singular_name' => $args['label'] ] );
	$args['cap']    = (object) ( $args['capabilities'] ?? [ 'edit_posts' => 'edit_posts' ] );

	$GLOBALS['wp_post_types'][ $post_type ] = (object) $args;

	foreach ( (array) ( $args['supports'] ?? [ 'title', 'editor' ] ) as $feature ) {
		add_post_type_support( $post_type, $feature );
	}

	do_action( 'registered_post_type', $post_type, $GLOBALS['wp_post_types'][ $post_type ] );

	return $GLOBALS['wp_post_types'][ $post_type ];
}

function post_type_exists( $post_type ) {
	return isset( $GLOBALS['wp_post_types'][ $post_type ] );
}

function get_post_type_object( $post_type ) {
	return $GLOBALS['wp_post_types'][ $post_type ] ?? null;
}

function get_post_types( $args = [], $output = 'names', $operator = 'and' ) {
	$found = array_filter( $GLOBALS['wp_post_types'], function ( $type ) use ( $args ) {
		return ! array_diff_assoc( (array) $args, array_filter( (array) $type, 'is_scalar' ) );
	} );

	return 'names' === $output ? array_combine( array_keys( $found ), array_keys( $found ) ) : $found;
}

function add_post_type_support( $post_type, $feature, ...$args ) {
	foreach ( (array) $feature as $name ) {
		$GLOBALS['_wp_post_type_features'][ $post_type ][ $name ] = $args ?: true;
	}
}

function remove_post_type_support( $post_type, $feature ) {
	unset( $GLOBALS['_wp_post_type_features'][ $post_type ][ $feature ] );
}

function post_type_supports( $post_type, $feature ) {
	return isset( $GLOBALS['_wp_post_type_features'][ $post_type ][ $feature ] );
}

function get_post_types_by_support( $feature, $operator = 'and' ) {
	return array_values( array_filter(
		array_keys( $GLOBALS['_wp_post_type_features'] ),
		fn ( $type ) => post_type_supports( $type, $feature )
	) );
}
