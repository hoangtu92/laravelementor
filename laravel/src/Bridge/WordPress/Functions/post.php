<?php

// Written for Laravel. Post types are registered in memory, as in WordPress.
// Posts themselves do not exist yet: docs/PLAN.md, step 3.

// Capability names of a post type, as WordPress derives them.
function laravelementor_post_type_caps( $singular, $plural, $overrides = [] ) {
	$caps = [];

	foreach ( [ 'edit_post', 'read_post', 'delete_post' ] as $cap ) {
		$caps[ $cap ] = str_replace( '_post', "_{$singular}", $cap );
	}

	foreach ( [ 'edit_posts', 'edit_others_posts', 'delete_posts', 'publish_posts', 'read_private_posts', 'create_posts', 'edit_published_posts', 'delete_published_posts' ] as $cap ) {
		$caps[ $cap ] = str_replace( '_posts', "_{$plural}", $cap );
	}

	return (object) ( (array) $overrides + $caps );
}

$GLOBALS['_wp_post_type_features'] = [ 'post' => [], 'page' => [] ];
$GLOBALS['wp_post_types']          = [];

foreach ( [ 'post' => 'Posts', 'page' => 'Pages' ] as $laravelementor_type => $laravelementor_label ) {
	$GLOBALS['wp_post_types'][ $laravelementor_type ] = (object) [
		'name'   => $laravelementor_type,
		'label'  => $laravelementor_label,
		'public' => true,
		'labels' => (object) [ 'name' => $laravelementor_label, 'singular_name' => rtrim( $laravelementor_label, 's' ) ],
		'cap'    => laravelementor_post_type_caps( $laravelementor_type, "{$laravelementor_type}s" ),
	];
}

function register_post_type( $post_type, $args = [] ) {
	$args           = (array) $args + [ 'public' => false, 'label' => $post_type ];
	$args['name']   = $post_type;
	$args['labels'] = (object) ( (array) ( $args['labels'] ?? [] ) + [ 'name' => $args['label'], 'singular_name' => $args['label'] ] );
	$args['cap']    = laravelementor_post_type_caps( 'post', 'posts', $args['capabilities'] ?? [] );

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

// TEMPORARY: posts and post meta live in memory until docs/PLAN.md, step 3.

$GLOBALS['laravelementor_posts'] = [];
$GLOBALS['laravelementor_meta']  = [];

function wp_insert_post( $postarr, $wp_error = false, $fire_after_hooks = true ) {
	$data = (array) wp_unslash( $postarr );
	$id   = (int) ( $data['ID'] ?? 0 ) ?: count( $GLOBALS['laravelementor_posts'] ) + 1;
	$meta = $data['meta_input'] ?? [];
	unset( $data['meta_input'] );

	$GLOBALS['laravelementor_posts'][ $id ] = [ 'ID' => $id ] + $data + [
		'post_type'     => 'post',
		'post_status'   => 'draft',
		'post_title'    => '',
		'post_content'  => '',
		'post_excerpt'  => '',
		'post_parent'   => 0,
		'post_author'   => get_current_user_id(),
		'post_password' => '',
		'post_name'     => '',
		'post_date'     => now()->toDateTimeString(),
		'post_modified' => now()->toDateTimeString(),
	];

	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}

	return $id;
}

function get_post( $post = null, $output = 'OBJECT', $filter = 'raw' ) {
	if ( $post instanceof WP_Post ) {
		return $post;
	}

	$post = $post ?: ( $GLOBALS['post'] ?? null );
	$id   = is_object( $post ) ? $post->ID : (int) $post;
	$data = $GLOBALS['laravelementor_posts'][ $id ] ?? null;

	return $data ? new WP_Post( (object) $data ) : null;
}

function get_the_ID() {
	$post = get_post();

	return $post ? $post->ID : false;
}

function get_post_type( $post = null ) {
	$post = get_post( $post );

	return $post ? $post->post_type : false;
}

function get_post_status( $post = null ) {
	$post = get_post( $post );

	return $post ? $post->post_status : false;
}

function get_the_title( $post = 0 ) {
	$post = get_post( $post );

	return $post ? $post->post_title : '';
}

function post_password_required( $post = null ) {
	return false;
}

function get_post_meta( $post_id, $key = '', $single = false ) {
	$all = $GLOBALS['laravelementor_meta'][ (int) $post_id ] ?? [];

	if ( '' === $key ) {
		return array_map( fn ( $value ) => [ $value ], $all );
	}

	if ( ! array_key_exists( $key, $all ) ) {
		return $single ? '' : [];
	}

	return $single ? $all[ $key ] : [ $all[ $key ] ];
}

// One value per key: enough for Elementor's document meta.
function update_post_meta( $post_id, $meta_key, $meta_value, $prev_value = '' ) {
	$GLOBALS['laravelementor_meta'][ (int) $post_id ][ $meta_key ] = wp_unslash( $meta_value );

	return true;
}

function delete_post_meta( $post_id, $meta_key, $meta_value = '' ) {
	unset( $GLOBALS['laravelementor_meta'][ (int) $post_id ][ $meta_key ] );

	return true;
}

// No media library yet.
function wp_attachment_is_image( $post = null ) {
	return false;
}

function wp_attachment_is( $type, $post = null ) {
	return false;
}

function get_attached_file( $attachment_id, $unfiltered = false ) {
	return false;
}

function wp_get_attachment_url( $attachment_id = 0 ) {
	return false;
}

function wp_get_attachment_metadata( $attachment_id = 0, $unfiltered = false ) {
	return false;
}

function get_post_statuses() {
	return [ 'draft' => 'Draft', 'pending' => 'Pending Review', 'private' => 'Private', 'publish' => 'Published' ];
}

function get_page_templates( $post = null, $post_type = 'page' ) {
	return [];
}

function get_page_template_slug( $post = null ) {
	$post = get_post( $post );

	return $post ? (string) get_post_meta( $post->ID, '_wp_page_template', true ) : false;
}

function is_post_type_hierarchical( $post_type ) {
	return ! empty( $GLOBALS['wp_post_types'][ $post_type ]->hierarchical );
}

function get_post_ancestors( $post ) {
	return [];
}

if ( ! function_exists( 'get_extended' ) ) {
/**
 * Gets extended entry info (<!--more-->).
 *
 * There should not be any space after the second dash and before the word
 * 'more'. There can be text or space(s) after the word 'more', but won't be
 * referenced.
 *
 * The returned array has 'main', 'extended', and 'more_text' keys. Main has the text before
 * the `<!--more-->`. The 'extended' key has the content after the
 * `<!--more-->` comment. The 'more_text' key has the custom "Read More" text.
 *
 * @since 1.0.0
 *
 * @param string $post Post content.
 * @return string[] {
 *     Extended entry info.
 *
 *     @type string $main      Content before the more tag.
 *     @type string $extended  Content after the more tag.
 *     @type string $more_text Custom read more text, or empty string.
 * }
 */
function get_extended( $post ) {
	// Match the new style more links.
	if ( preg_match( '/<!--more(.*?)?-->/', $post, $matches ) ) {
		list($main, $extended) = explode( $matches[0], $post, 2 );
		$more_text             = $matches[1];
	} else {
		$main      = $post;
		$extended  = '';
		$more_text = '';
	}

	// Leading and trailing whitespace.
	$main      = preg_replace( '/^[\s]*(.*)[\s]*$/', '\\1', $main );
	$extended  = preg_replace( '/^[\s]*(.*)[\s]*$/', '\\1', $extended );
	$more_text = preg_replace( '/^[\s]*(.*)[\s]*$/', '\\1', $more_text );

	return array(
		'main'      => $main,
		'extended'  => $extended,
		'more_text' => $more_text,
	);
}
}
