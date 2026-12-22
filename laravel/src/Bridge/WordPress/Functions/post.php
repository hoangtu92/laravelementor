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

// Written for Laravel: posts and post meta in the el_posts and el_postmeta tables.
// Posts with an id from LARAVELEMENTOR_VIRTUAL_ID up exist only in memory: they carry content
// that is rendered without being saved.

define( 'LARAVELEMENTOR_VIRTUAL_ID', 900000000 );

$GLOBALS['laravelementor_posts']   = [];
$GLOBALS['laravelementor_meta']    = [];
$GLOBALS['laravelementor_virtual'] = 0;

function laravelementor_table( $name ) {
	return \Illuminate\Support\Facades\DB::connection( config( 'elementor.connection' ) )->table( $name );
}

function laravelementor_flush_cache() {
	$keep = fn ( $id ) => $id >= LARAVELEMENTOR_VIRTUAL_ID;

	$GLOBALS['laravelementor_posts']   = array_filter( $GLOBALS['laravelementor_posts'], $keep, ARRAY_FILTER_USE_KEY );
	$GLOBALS['laravelementor_meta']    = array_filter( $GLOBALS['laravelementor_meta'], $keep, ARRAY_FILTER_USE_KEY );
	$GLOBALS['laravelementor_options'] = [];
}

function laravelementor_post_row( $id ) {
	if ( ! array_key_exists( $id, $GLOBALS['laravelementor_posts'] ) && $id > 0 && $id < LARAVELEMENTOR_VIRTUAL_ID ) {
		$row = laravelementor_table( 'el_posts' )->where( 'ID', $id )->first();

		if ( $row ) {
			$row = (array) $row;

			foreach ( [ 'ID', 'post_author', 'post_parent', 'menu_order', 'comment_count' ] as $column ) {
				$row[ $column ] = (int) $row[ $column ];
			}

			$GLOBALS['laravelementor_posts'][ $id ] = $row;
		}
	}

	return $GLOBALS['laravelementor_posts'][ $id ] ?? null;
}

function wp_insert_post( $postarr, $wp_error = false, $fire_after_hooks = true ) {
	$data    = (array) wp_unslash( $postarr );
	$id      = (int) ( $data['ID'] ?? 0 );
	$meta    = $data['meta_input'] ?? [];
	$virtual = ! empty( $data['laravelementor_virtual'] ) || $id >= LARAVELEMENTOR_VIRTUAL_ID;
	$old     = $id ? laravelementor_post_row( $id ) : null;
	$now     = now()->toDateTimeString();
	$gmt     = now()->utc()->toDateTimeString();

	if ( $id && ! $old ) {
		return $wp_error ? new WP_Error( 'invalid_post', 'Invalid post ID.' ) : 0;
	}

	$columns = [
		'post_author' => get_current_user_id(), 'post_date' => $now, 'post_date_gmt' => $gmt, 'post_content' => '',
		'post_title' => '', 'post_excerpt' => '', 'post_status' => 'draft', 'comment_status' => 'closed',
		'ping_status' => 'closed', 'post_password' => '', 'post_name' => '', 'to_ping' => '', 'pinged' => '',
		'post_content_filtered' => '', 'post_parent' => 0, 'guid' => '', 'menu_order' => 0, 'post_type' => 'post',
		'post_mime_type' => '', 'comment_count' => 0,
	];

	$row = array_merge( $old ?? $columns, array_intersect_key( $data, $columns ) );

	$row['post_modified']     = $now;
	$row['post_modified_gmt'] = $gmt;
	unset( $row['ID'] );

	if ( $virtual ) {
		$id = $id ?: LARAVELEMENTOR_VIRTUAL_ID + ++$GLOBALS['laravelementor_virtual'];

		$GLOBALS['laravelementor_posts'][ $id ] = [ 'ID' => $id ] + $row;
	} else {
		if ( $old ) {
			laravelementor_table( 'el_posts' )->where( 'ID', $id )->update( $row );
		} else {
			$id = (int) laravelementor_table( 'el_posts' )->insertGetId( $row, 'ID' );
		}

		unset( $GLOBALS['laravelementor_posts'][ $id ] );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}

	if ( ! $virtual ) {
		$post = get_post( $id );

		do_action( 'save_post', $id, $post, (bool) $old );
		do_action( 'wp_insert_post', $id, $post, (bool) $old );
	}

	return $id;
}

function wp_update_post( $postarr = [], $wp_error = false, $fire_after_hooks = true ) {
	$data = (array) $postarr;

	if ( empty( $data['ID'] ) ) {
		return $wp_error ? new WP_Error( 'invalid_post', 'Invalid post ID.' ) : 0;
	}

	return wp_insert_post( $data, $wp_error );
}

function wp_delete_post( $post_id = 0, $force_delete = false ) {
	$post = get_post( $post_id );

	if ( ! $post ) {
		return false;
	}

	do_action( 'before_delete_post', $post->ID, $post );

	if ( $post->ID < LARAVELEMENTOR_VIRTUAL_ID ) {
		laravelementor_table( 'el_postmeta' )->where( 'post_id', $post->ID )->delete();
		laravelementor_table( 'el_posts' )->where( 'ID', $post->ID )->delete();
	}

	unset( $GLOBALS['laravelementor_posts'][ $post->ID ], $GLOBALS['laravelementor_meta'][ $post->ID ] );

	do_action( 'deleted_post', $post->ID, $post );

	return $post;
}

function clean_post_cache( $post ) {
	$id = is_object( $post ) ? $post->ID : (int) $post;

	if ( $id < LARAVELEMENTOR_VIRTUAL_ID ) {
		unset( $GLOBALS['laravelementor_posts'][ $id ], $GLOBALS['laravelementor_meta'][ $id ] );
	}
}

function get_post( $post = null, $output = 'OBJECT', $filter = 'raw' ) {
	if ( $post instanceof WP_Post ) {
		return $post;
	}

	$post = $post ?: ( $GLOBALS['post'] ?? null );
	$data = laravelementor_post_row( is_object( $post ) ? (int) $post->ID : (int) $post );

	if ( ! $data ) {
		return null;
	}

	$object = new WP_Post( (object) $data );

	if ( 'ARRAY_A' === $output ) {
		return $object->to_array();
	}

	return $object;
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

// All meta of a post: key => list of stored (possibly serialized) values.
function laravelementor_post_meta( $post_id ) {
	if ( ! isset( $GLOBALS['laravelementor_meta'][ $post_id ] ) ) {
		$all = [];

		if ( $post_id > 0 && $post_id < LARAVELEMENTOR_VIRTUAL_ID ) {
			foreach ( laravelementor_table( 'el_postmeta' )->where( 'post_id', $post_id )->orderBy( 'meta_id' )->get() as $row ) {
				$all[ $row->meta_key ][] = $row->meta_value;
			}
		}

		$GLOBALS['laravelementor_meta'][ $post_id ] = $all;
	}

	return $GLOBALS['laravelementor_meta'][ $post_id ];
}

function get_post_meta( $post_id, $key = '', $single = false ) {
	$all = laravelementor_post_meta( (int) $post_id );

	if ( '' === $key ) {
		return $all;
	}

	$values = array_map( 'maybe_unserialize', $all[ $key ] ?? [] );

	return $single ? ( $values[0] ?? '' ) : $values;
}

function add_post_meta( $post_id, $meta_key, $meta_value, $unique = false ) {
	$post_id = (int) $post_id;
	$all     = laravelementor_post_meta( $post_id );

	if ( $unique && isset( $all[ $meta_key ] ) ) {
		return false;
	}

	$stored = (string) maybe_serialize( wp_unslash( $meta_value ) );

	if ( $post_id < LARAVELEMENTOR_VIRTUAL_ID ) {
		laravelementor_table( 'el_postmeta' )->insert( [ 'post_id' => $post_id, 'meta_key' => $meta_key, 'meta_value' => $stored ] );
	}

	$GLOBALS['laravelementor_meta'][ $post_id ][ $meta_key ][] = $stored;

	return true;
}

function update_post_meta( $post_id, $meta_key, $meta_value, $prev_value = '' ) {
	$post_id = (int) $post_id;

	if ( ! isset( laravelementor_post_meta( $post_id )[ $meta_key ] ) ) {
		return add_post_meta( $post_id, $meta_key, $meta_value );
	}

	$stored = (string) maybe_serialize( wp_unslash( $meta_value ) );

	if ( $post_id < LARAVELEMENTOR_VIRTUAL_ID ) {
		laravelementor_table( 'el_postmeta' )->where( 'post_id', $post_id )->where( 'meta_key', $meta_key )->update( [ 'meta_value' => $stored ] );
	}

	$GLOBALS['laravelementor_meta'][ $post_id ][ $meta_key ] = [ $stored ];

	return true;
}

function delete_post_meta( $post_id, $meta_key, $meta_value = '' ) {
	$post_id = (int) $post_id;

	if ( ! isset( laravelementor_post_meta( $post_id )[ $meta_key ] ) ) {
		return false;
	}

	if ( $post_id < LARAVELEMENTOR_VIRTUAL_ID ) {
		laravelementor_table( 'el_postmeta' )->where( 'post_id', $post_id )->where( 'meta_key', $meta_key )->delete();
	}

	unset( $GLOBALS['laravelementor_meta'][ $post_id ][ $meta_key ] );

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
