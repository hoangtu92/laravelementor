<?php

// Written for Laravel. Post types are registered in memory, as in WordPress.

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

$GLOBALS['_wp_post_type_features'] = [ 'post' => [], 'page' => [], 'attachment' => [] ];
$GLOBALS['wp_post_types']          = [];

foreach ( [ 'post' => [ 'Posts', 'Post' ], 'page' => [ 'Pages', 'Page' ], 'attachment' => [ 'Media', 'Media' ] ] as $laravelementor_type => [ $laravelementor_plural, $laravelementor_singular ] ) {
	$GLOBALS['wp_post_types'][ $laravelementor_type ] = (object) [
		'name'               => $laravelementor_type,
		'label'              => $laravelementor_plural,
		'public'             => true,
		'publicly_queryable' => 'page' !== $laravelementor_type,
		'_builtin'           => true,
		'_edit_link'         => '',
		'hierarchical'       => 'page' === $laravelementor_type,
		'labels'             => (object) [ 'name' => $laravelementor_plural, 'singular_name' => $laravelementor_singular ],
		'cap'                => laravelementor_post_type_caps(
			'attachment' === $laravelementor_type ? 'post' : $laravelementor_type,
			'attachment' === $laravelementor_type ? 'posts' : "{$laravelementor_type}s"
		),
	];
}

function register_post_type( $post_type, $args = [] ) {
	$args           = (array) $args + [ 'public' => false, 'label' => $post_type, '_builtin' => false, 'hierarchical' => false, '_edit_link' => '' ];
	$args          += [ 'publicly_queryable' => $args['public'] ];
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
		// Autosaves go with their post.
		foreach ( laravelementor_table( 'el_posts' )->where( 'post_type', 'revision' )->where( 'post_parent', $post->ID )->pluck( 'ID' ) as $revision ) {
			wp_delete_post( (int) $revision, true );
		}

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

// From every post at once.
function delete_post_meta_by_key( $post_meta_key ) {
	$deleted = laravelementor_table( 'el_postmeta' )->where( 'meta_key', $post_meta_key )->delete();

	foreach ( array_keys( $GLOBALS['laravelementor_meta'] ?? [] ) as $post_id ) {
		unset( $GLOBALS['laravelementor_meta'][ $post_id ][ $post_meta_key ] );
	}

	return $deleted > 0;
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

if ( ! function_exists( 'wp_check_post_lock' ) ) {
/**
 * Determines whether the post is currently being edited by another user.
 *
 * @since 2.5.0
 *
 * @param int|WP_Post $post ID or object of the post to check for editing.
 * @return int|false ID of the user with lock. False if the post does not exist, post is not locked,
 *                   the user with lock does not exist, or the post is locked by current user.
 */
function wp_check_post_lock( $post ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return false;
	}

	$lock = get_post_meta( $post->ID, '_edit_lock', true );

	if ( ! $lock ) {
		return false;
	}

	$lock = explode( ':', $lock );
	$time = $lock[0];
	$user = isset( $lock[1] ) ? (int) $lock[1] : (int) get_post_meta( $post->ID, '_edit_last', true );

	if ( ! get_userdata( $user ) ) {
		return false;
	}

	/** This filter is documented in wp-admin/includes/ajax-actions.php */
	$time_window = apply_filters( 'wp_check_post_lock_window', 150 );

	if ( $time && $time > time() - $time_window && get_current_user_id() !== $user ) {
		return $user;
	}

	return false;
}
}

if ( ! function_exists( 'is_post_type_viewable' ) ) {
/**
 * Determines whether a post type is considered "viewable".
 *
 * For built-in post types such as posts and pages, the 'public' value will be evaluated.
 * For all others, the 'publicly_queryable' value will be used.
 *
 * @since 4.4.0
 * @since 4.5.0 Added the ability to pass a post type name in addition to object.
 * @since 4.6.0 Converted the `$post_type` parameter to accept a `WP_Post_Type` object.
 * @since 5.9.0 Added `is_post_type_viewable` hook to filter the result.
 *
 * @param string|WP_Post_Type $post_type Post type name or object.
 * @return bool Whether the post type should be considered viewable.
 */
function is_post_type_viewable( $post_type ) {
	if ( is_scalar( $post_type ) ) {
		$post_type = get_post_type_object( $post_type );

		if ( ! $post_type ) {
			return false;
		}
	}

	if ( ! is_object( $post_type ) ) {
		return false;
	}

	$is_viewable = $post_type->publicly_queryable || ( $post_type->_builtin && $post_type->public );

	/**
	 * Filters whether a post type is considered "viewable".
	 *
	 * The returned filtered value must be a boolean type to ensure
	 * `is_post_type_viewable()` only returns a boolean. This strictness
	 * is by design to maintain backwards-compatibility and guard against
	 * potential type errors in PHP 8.1+. Non-boolean values (even falsey
	 * and truthy values) will result in the function returning false.
	 *
	 * @since 5.9.0
	 *
	 * @param bool         $is_viewable Whether the post type is "viewable" (strict type).
	 * @param WP_Post_Type $post_type   Post type object.
	 */
	return true === apply_filters( 'is_post_type_viewable', $is_viewable, $post_type );
}
}

if ( ! function_exists( 'get_post_status_object' ) ) {
/**
 * Retrieves a post status object by name.
 *
 * @since 3.0.0
 *
 * @see register_post_status()
 *
 * @global stdClass[] $wp_post_statuses List of post statuses.
 *
 * @param string $post_status The name of a registered post status.
 * @return stdClass|null A post status object.
 */
function get_post_status_object( $post_status ) {
	global $wp_post_statuses;

	if ( ! is_string( $post_status ) || empty( $wp_post_statuses[ $post_status ] ) ) {
		return null;
	}

	return $wp_post_statuses[ $post_status ];
}
}

if ( ! function_exists( 'get_post_mime_types' ) ) {
/**
 * Gets default post mime types.
 *
 * @since 2.9.0
 * @since 5.3.0 Added the 'Documents', 'Spreadsheets', and 'Archives' mime type groups.
 *
 * @return array<string, array{0: string, 1: string, 2: array}> List of post mime types, keyed by mime type group
 *                                                              or by a comma-separated list of mime types. Each
 *                                                              value is a three-item array: the plural name of the
 *                                                              group, the label for its "Manage" screen, and the
 *                                                              translatable count strings returned by _n_noop().
 *
 * @phpstan-return array<string, array{
 *     0: string,
 *     1: string,
 *     2: array{
 *         singular: literal-string,
 *         plural: literal-string,
 *         context: literal-string|null,
 *         domain: literal-string|null,
 *         ...
 *     },
 * }>
 */
function get_post_mime_types() {
	$post_mime_types = array(   // array( adj, noun )
		'image'       => array(
			__( 'Images' ),
			__( 'Manage Images' ),
			/* translators: %s: Number of images. */
			_n_noop(
				'Image <span class="count">(%s)</span>',
				'Images <span class="count">(%s)</span>'
			),
		),
		'audio'       => array(
			_x( 'Audio', 'file type group' ),
			__( 'Manage Audio' ),
			/* translators: %s: Number of audio files. */
			_n_noop(
				'Audio <span class="count">(%s)</span>',
				'Audio <span class="count">(%s)</span>'
			),
		),
		'video'       => array(
			_x( 'Video', 'file type group' ),
			__( 'Manage Video' ),
			/* translators: %s: Number of video files. */
			_n_noop(
				'Video <span class="count">(%s)</span>',
				'Video <span class="count">(%s)</span>'
			),
		),
		'document'    => array(
			__( 'Documents' ),
			__( 'Manage Documents' ),
			/* translators: %s: Number of documents. */
			_n_noop(
				'Document <span class="count">(%s)</span>',
				'Documents <span class="count">(%s)</span>'
			),
		),
		'spreadsheet' => array(
			__( 'Spreadsheets' ),
			__( 'Manage Spreadsheets' ),
			/* translators: %s: Number of spreadsheets. */
			_n_noop(
				'Spreadsheet <span class="count">(%s)</span>',
				'Spreadsheets <span class="count">(%s)</span>'
			),
		),
		'archive'     => array(
			_x( 'Archives', 'file type group' ),
			__( 'Manage Archives' ),
			/* translators: %s: Number of archives. */
			_n_noop(
				'Archive <span class="count">(%s)</span>',
				'Archives <span class="count">(%s)</span>'
			),
		),
	);

	$ext_types  = wp_get_ext_types();
	$mime_types = wp_get_mime_types();

	foreach ( $post_mime_types as $group => $labels ) {
		if ( in_array( $group, array( 'image', 'audio', 'video' ), true ) ) {
			continue;
		}

		if ( ! isset( $ext_types[ $group ] ) ) {
			unset( $post_mime_types[ $group ] );
			continue;
		}

		$group_mime_types = array();
		foreach ( $ext_types[ $group ] as $extension ) {
			foreach ( $mime_types as $exts => $mime ) {
				if ( preg_match( '!^(' . $exts . ')$!i', $extension ) ) {
					$group_mime_types[] = $mime;
					break;
				}
			}
		}
		$group_mime_types = implode( ',', array_unique( $group_mime_types ) );

		$post_mime_types[ $group_mime_types ] = $labels;
		unset( $post_mime_types[ $group ] );
	}

	/**
	 * Filters the default list of post mime types.
	 *
	 * @since 2.5.0
	 *
	 * @param array<string, array{0: string, 1: string, 2: array}> $post_mime_types Default list of post mime types.
	 *                                                                              See {@see get_post_mime_types()}.
	 *
	 * @phpstan-param array<string, array{
	 *     0: string,
	 *     1: string,
	 *     2: array{
	 *         singular: literal-string,
	 *         plural: literal-string,
	 *         context: literal-string|null,
	 *         domain: literal-string|null,
	 *         ...
	 *     },
	 * }> $post_mime_types
	 */
	return apply_filters( 'post_mime_types', $post_mime_types );
}
}

if ( ! function_exists( 'wp_set_post_lock' ) ) {
/**
 * Marks the post as currently being edited by the current user.
 *
 * @since 2.5.0
 *
 * @param int|WP_Post $post ID or object of the post being edited.
 * @return array|false {
 *     Array of the lock time and user ID. False if the post does not exist, or there
 *     is no current user.
 *
 *     @type int $0 The current time as a Unix timestamp.
 *     @type int $1 The ID of the current user.
 * }
 */
function wp_set_post_lock( $post ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return false;
	}

	$user_id = get_current_user_id();

	if ( 0 === $user_id ) {
		return false;
	}

	$now  = time();
	$lock = "$now:$user_id";

	update_post_meta( $post->ID, '_edit_lock', $lock );

	return array( $now, $user_id );
}
}

if ( ! function_exists( 'register_post_status' ) ) {
/**
 * Registers a post status. Do not use before init.
 *
 * A simple function for creating or modifying a post status based on the
 * parameters given. The function will accept an array (second optional
 * parameter), along with a string for the post status name.
 *
 * Arguments prefixed with an _underscore shouldn't be used by plugins and themes.
 *
 * @since 3.0.0
 *
 * @global stdClass[] $wp_post_statuses Inserts new post status object into the list
 *
 * @param string       $post_status Name of the post status.
 * @param array|string $args {
 *     Optional. Array or string of post status arguments.
 *
 *     @type bool|string $label                     A descriptive name for the post status marked
 *                                                  for translation. Defaults to value of $post_status.
 *     @type array|false $label_count               Nooped plural text from _n_noop() to provide the singular
 *                                                  and plural forms of the label for counts. Default false
 *                                                  which means the `$label` argument will be used for both
 *                                                  the singular and plural forms of this label.
 *     @type bool        $exclude_from_search       Whether to exclude posts with this post status
 *                                                  from search results. Default is value of $internal.
 *     @type bool        $_builtin                  Whether the status is built-in. Core-use only.
 *                                                  Default false.
 *     @type bool        $public                    Whether posts of this status should be shown
 *                                                  in the front end of the site. Default false.
 *     @type bool        $internal                  Whether the status is for internal use only.
 *                                                  Default false.
 *     @type bool        $protected                 Whether posts with this status should be protected.
 *                                                  Default false.
 *     @type bool        $private                   Whether posts with this status should be private.
 *                                                  Default false.
 *     @type bool        $publicly_queryable        Whether posts with this status should be publicly-
 *                                                  queryable. Default is value of $public.
 *     @type bool        $show_in_admin_all_list    Whether to include posts in the edit listing for
 *                                                  their post type. Default is the opposite value
 *                                                  of $internal.
 *     @type bool        $show_in_admin_status_list Show in the list of statuses with post counts at
 *                                                  the top of the edit listings,
 *                                                  e.g. All (12) | Published (9) | My Custom Status (2)
 *                                                  Default is the opposite value of $internal.
 *     @type bool        $date_floating             Whether the post has a floating creation date.
 *                                                  Default to false.
 * }
 * @return object
 *
 * @phpstan-param lowercase-string&non-falsy-string $post_status
 */
function register_post_status( $post_status, $args = array() ) {
	global $wp_post_statuses;

	if ( ! is_array( $wp_post_statuses ) ) {
		$wp_post_statuses = array();
	}

	// Args prefixed with an underscore are reserved for internal use.
	$defaults = array(
		'label'                     => false,
		'label_count'               => false,
		'exclude_from_search'       => null,
		'_builtin'                  => false,
		'public'                    => null,
		'internal'                  => null,
		'protected'                 => null,
		'private'                   => null,
		'publicly_queryable'        => null,
		'show_in_admin_status_list' => null,
		'show_in_admin_all_list'    => null,
		'date_floating'             => null,
	);
	$args     = wp_parse_args( $args, $defaults );
	$args     = (object) $args;

	$post_status = sanitize_key( $post_status );
	$args->name  = $post_status;

	// Set various defaults.
	if ( null === $args->public && null === $args->internal && null === $args->protected && null === $args->private ) {
		$args->internal = true;
	}

	$args->public                    ??= false;
	$args->private                   ??= false;
	$args->protected                 ??= false;
	$args->internal                  ??= false;
	$args->publicly_queryable        ??= $args->public;
	$args->exclude_from_search       ??= $args->internal;
	$args->show_in_admin_all_list    ??= ! $args->internal;
	$args->show_in_admin_status_list ??= ! $args->internal;
	$args->date_floating             ??= false;

	if ( false === $args->label ) {
		$args->label = $post_status;
	}

	if ( false === $args->label_count ) {
		// phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralSingular,WordPress.WP.I18n.NonSingularStringLiteralPlural
		$args->label_count = _n_noop( $args->label, $args->label ); // @phpstan-ignore argument.type, argument.type (The label is a runtime value, so there is nothing to extract for translation.)
	}

	$wp_post_statuses[ $post_status ] = $args;

	return $args;
}
}

if ( ! function_exists( 'wp_attachment_is_image' ) ) {
/**
 * Determines whether an attachment is an image.
 *
 * For more information on this and similar theme functions, check out
 * the {@link https://developer.wordpress.org/themes/basics/conditional-tags/
 * Conditional Tags} article in the Theme Developer Handbook.
 *
 * @since 2.1.0
 * @since 4.2.0 Modified into wrapper for wp_attachment_is() and
 *              allowed WP_Post object to be passed.
 *
 * @param int|WP_Post $post Optional. Attachment ID or object. Default is global $post.
 * @return bool Whether the attachment is an image.
 */
function wp_attachment_is_image( $post = null ) {
	return wp_attachment_is( 'image', $post );
}
}

if ( ! function_exists( 'wp_attachment_is' ) ) {
/**
 * Verifies an attachment is of a given type.
 *
 * @since 4.2.0
 *
 * @param string      $type Attachment type. Accepts `image`, `audio`, `video`, or a file extension.
 * @param int|WP_Post $post Optional. Attachment ID or object. Default is global $post.
 * @return bool True if an accepted type or a matching file extension, false otherwise.
 */
function wp_attachment_is( $type, $post = null ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return false;
	}

	$file = get_attached_file( $post->ID );

	if ( ! $file ) {
		return false;
	}

	if ( str_starts_with( $post->post_mime_type, $type . '/' ) ) {
		return true;
	}

	$check = wp_check_filetype( $file );

	if ( empty( $check['ext'] ) ) {
		return false;
	}

	$ext = $check['ext'];

	if ( 'import' !== $post->post_mime_type ) {
		return $type === $ext;
	}

	switch ( $type ) {
		case 'image':
			$image_exts = array( 'jpg', 'jpeg', 'jpe', 'gif', 'png', 'webp', 'avif', 'heic' );
			return in_array( $ext, $image_exts, true );

		case 'audio':
			return in_array( $ext, wp_get_audio_extensions(), true );

		case 'video':
			return in_array( $ext, wp_get_video_extensions(), true );

		default:
			return $type === $ext;
	}
}
}

if ( ! function_exists( 'get_attached_file' ) ) {
/**
 * Retrieves attached file path based on attachment ID.
 *
 * By default the path will go through the {@see 'get_attached_file'} filter, but
 * passing `true` to the `$unfiltered` argument will return the file path unfiltered.
 *
 * The function works by retrieving the `_wp_attached_file` post meta value.
 * This is a convenience function to prevent looking up the meta name and provide
 * a mechanism for sending the attached filename through a filter.
 *
 * @since 2.0.0
 *
 * @param int  $attachment_id Attachment ID.
 * @param bool $unfiltered    Optional. Whether to skip the {@see 'get_attached_file'} filter.
 *                            Default false.
 * @return string|false The file path to where the attached file should be, false otherwise.
 */
function get_attached_file( $attachment_id, $unfiltered = false ) {
	$file = get_post_meta( $attachment_id, '_wp_attached_file', true );

	// If the file is relative, prepend upload dir.
	if ( $file && ! str_starts_with( $file, '/' ) && ! preg_match( '|^.:\\\|', $file ) ) {
		$uploads = wp_get_upload_dir();
		if ( false === $uploads['error'] ) {
			$file = $uploads['basedir'] . "/$file";
		}
	}

	if ( $unfiltered ) {
		return $file;
	}

	/**
	 * Filters the attached file based on the given ID.
	 *
	 * @since 2.1.0
	 *
	 * @param string|false $file          The file path to where the attached file should be, false otherwise.
	 * @param int          $attachment_id Attachment ID.
	 */
	return apply_filters( 'get_attached_file', $file, $attachment_id );
}
}

if ( ! function_exists( 'update_attached_file' ) ) {
/**
 * Updates attachment file path based on attachment ID.
 *
 * Used to update the file path of the attachment, which uses post meta name
 * `_wp_attached_file` to store the path of the attachment.
 *
 * @since 2.1.0
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $file          File path for the attachment.
 * @return int|bool Meta ID if the `_wp_attached_file` key didn't exist for the attachment.
 *                  True on successful update, false on failure or if the `$file` value passed
 *                  to the function is the same as the one that is already in the database.
 */
function update_attached_file( $attachment_id, $file ) {
	if ( ! get_post( $attachment_id ) ) {
		return false;
	}

	/**
	 * Filters the path to the attached file to update.
	 *
	 * @since 2.1.0
	 *
	 * @param string $file          Path to the attached file to update.
	 * @param int    $attachment_id Attachment ID.
	 */
	$file = apply_filters( 'update_attached_file', $file, $attachment_id );

	$file = _wp_relative_upload_path( $file );
	if ( $file ) {
		return update_post_meta( $attachment_id, '_wp_attached_file', $file );
	} else {
		return delete_post_meta( $attachment_id, '_wp_attached_file' );
	}
}
}

if ( ! function_exists( '_wp_relative_upload_path' ) ) {
/**
 * Returns relative path to an uploaded file.
 *
 * The path is relative to the current upload dir.
 *
 * @since 2.9.0
 * @access private
 *
 * @param string $path Full path to the file.
 * @return string Relative path on success, unchanged path on failure.
 */
function _wp_relative_upload_path( $path ) {
	$new_path = $path;

	$uploads = wp_get_upload_dir();
	if ( str_starts_with( $new_path, $uploads['basedir'] ) ) {
			$new_path = str_replace( $uploads['basedir'], '', $new_path );
			$new_path = ltrim( $new_path, '/' );
	}

	/**
	 * Filters the relative path to an uploaded file.
	 *
	 * @since 2.9.0
	 *
	 * @param string $new_path Relative path to the file.
	 * @param string $path     Full path to the file.
	 */
	return apply_filters( '_wp_relative_upload_path', $new_path, $path );
}
}

if ( ! function_exists( 'wp_get_attachment_url' ) ) {
/**
 * Retrieves the URL for an attachment.
 *
 * @since 2.1.0
 *
 * @global string $pagenow The filename of the current screen.
 *
 * @param int $attachment_id Optional. Attachment post ID. Defaults to global $post.
 * @return string|false Attachment URL, otherwise false.
 */
function wp_get_attachment_url( $attachment_id = 0 ) {
	global $pagenow;

	$attachment_id = (int) $attachment_id;

	$post = get_post( $attachment_id );

	if ( ! $post ) {
		return false;
	}

	if ( 'attachment' !== $post->post_type ) {
		return false;
	}

	$url = '';
	// Get attached file.
	$file = get_post_meta( $post->ID, '_wp_attached_file', true );
	if ( $file ) {
		// Get upload directory.
		$uploads = wp_get_upload_dir();
		if ( $uploads && false === $uploads['error'] ) {
			// Check that the upload base exists in the file location.
			if ( str_starts_with( $file, $uploads['basedir'] ) ) {
				// Replace file location with url location.
				$url = str_replace( $uploads['basedir'], $uploads['baseurl'], $file );
			} elseif ( str_contains( $file, 'wp-content/uploads' ) ) {
				// Get the directory name relative to the basedir (back compat for pre-2.7 uploads).
				$url = trailingslashit( $uploads['baseurl'] . '/' . _wp_get_attachment_relative_path( $file ) ) . wp_basename( $file );
			} else {
				// It's a newly-uploaded file, therefore $file is relative to the basedir.
				$url = $uploads['baseurl'] . "/$file";
			}
		}
	}

	/*
	 * If any of the above options failed, Fallback on the GUID as used pre-2.7,
	 * not recommended to rely upon this.
	 */
	if ( ! $url ) {
		$url = get_the_guid( $post->ID );
	}

	// On SSL front end, URLs should be HTTPS.
	if ( is_ssl() && ! is_admin() && 'wp-login.php' !== $pagenow ) {
		$url = set_url_scheme( $url );
	}

	/**
	 * Filters the attachment URL.
	 *
	 * @since 2.1.0
	 *
	 * @param string $url           URL for the given attachment.
	 * @param int    $attachment_id Attachment post ID.
	 */
	$url = apply_filters( 'wp_get_attachment_url', $url, $post->ID );

	if ( ! $url ) {
		return false;
	}

	return $url;
}
}

if ( ! function_exists( 'wp_get_attachment_metadata' ) ) {
/**
 * Retrieves attachment metadata for attachment ID.
 *
 * @since 2.1.0
 * @since 6.0.0 The `$filesize` value was added to the returned array.
 * @since 7.1.0 `false` is now returned if the metadata is not an array, and when the result is
 *              filtered the `sizes` key is always an array when present.
 *
 * @param int  $attachment_id Attachment post ID. Defaults to global $post.
 * @param bool $unfiltered    Optional. If true, filters are not run. Default false.
 * @return array|false {
 *     Attachment metadata. False on failure.
 *
 *     @type int    $width      The width of the attachment.
 *     @type int    $height     The height of the attachment.
 *     @type string $file       The file path relative to `wp-content/uploads`.
 *     @type array  $sizes      Keys are size slugs, each value is an array containing
 *                              'file', 'width', 'height', and 'mime-type'.
 *     @type array  $image_meta Image metadata.
 *     @type int    $filesize   File size of the attachment.
 * }
 *
 * @phpstan-return array{
 *                     width?: int<1, max>,
 *                     height?: int<1, max>,
 *                     file?: non-empty-string,
 *                     filesize?: int<0, max>,
 *                     original_image?: non-empty-string,
 *                     source_image?: non-empty-string,
 *                     sizes?: array<non-empty-string, array{
 *                                                         file: non-empty-string,
 *                                                         width: int<1, max>,
 *                                                         height: int<1, max>,
 *                                                         'mime-type': non-empty-string,
 *                                                         filesize?: int<0, max>,
 *                                                         ...
 *                                                     }>,
 *                     image_meta?: array{
 *                                      aperture: numeric-string|int,
 *                                      credit: string,
 *                                      camera: string,
 *                                      caption: string,
 *                                      created_timestamp: numeric-string|int,
 *                                      copyright: string,
 *                                      focal_length: numeric-string|int,
 *                                      iso: numeric-string|int,
 *                                      shutter_speed: numeric-string|int,
 *                                      title: string,
 *                                      orientation: numeric-string|int,
 *                                      keywords: list<string>,
 *                                      alt: string,
 *                                  },
 *                     ...
 *                 }|false
 */
function wp_get_attachment_metadata( $attachment_id = 0, $unfiltered = false ) {
	$attachment_id = (int) $attachment_id;

	if ( ! $attachment_id ) {
		$post = get_post();

		if ( ! $post ) {
			return false;
		}

		$attachment_id = $post->ID;
	}

	$data = get_post_meta( $attachment_id, '_wp_attachment_metadata', true );

	if ( ! is_array( $data ) || ! $data ) {
		return false;
	}

	if ( $unfiltered ) {
		return $data;
	}

	/**
	 * Filters the attachment meta data.
	 *
	 * @since 2.1.0
	 *
	 * @param array $data          Array of meta data for the given attachment.
	 * @param int   $attachment_id Attachment post ID.
	 */
	$data = apply_filters( 'wp_get_attachment_metadata', $data, $attachment_id );

	if ( ! is_array( $data ) ) {
		return false;
	}

	if ( array_key_exists( 'sizes', $data ) && ! is_array( $data['sizes'] ) ) {
		$data['sizes'] = array();
	}

	return $data;
}
}

if ( ! function_exists( 'wp_update_attachment_metadata' ) ) {
/**
 * Updates metadata for an attachment.
 *
 * @since 2.1.0
 *
 * @param int   $attachment_id Attachment post ID.
 * @param array $data          Attachment meta data.
 * @return int|bool Whether the metadata was successfully updated.
 *                  True on success, the Meta ID if the key didn't exist.
 *                  False if $post is invalid, on failure, or if $data is the same as the existing metadata.
 */
function wp_update_attachment_metadata( $attachment_id, $data ) {
	$attachment_id = (int) $attachment_id;

	$post = get_post( $attachment_id );

	if ( ! $post ) {
		return false;
	}

	/**
	 * Filters the updated attachment meta data.
	 *
	 * @since 2.1.0
	 *
	 * @param array $data          Array of updated attachment meta data.
	 * @param int   $attachment_id Attachment post ID.
	 */
	$data = apply_filters( 'wp_update_attachment_metadata', $data, $post->ID );
	if ( $data ) {
		return update_post_meta( $post->ID, '_wp_attachment_metadata', $data );
	} else {
		return delete_post_meta( $post->ID, '_wp_attachment_metadata' );
	}
}
}

if ( ! function_exists( 'wp_get_attachment_thumb_url' ) ) {
/**
 * Retrieves URL for an attachment thumbnail.
 *
 * @since 2.1.0
 * @since 6.1.0 Changed to use wp_get_attachment_image_url().
 *
 * @param int $post_id Optional. Attachment ID. Default is the ID of the global `$post`.
 * @return string|false Thumbnail URL on success, false on failure.
 */
function wp_get_attachment_thumb_url( $post_id = 0 ) {
	$post_id = (int) $post_id;

	/*
	 * This uses image_downsize() which also looks for the (very) old format $image_meta['thumb']
	 * when the newer format $image_meta['sizes']['thumbnail'] doesn't exist.
	 */
	$thumbnail_url = wp_get_attachment_image_url( $post_id, 'thumbnail' );

	if ( empty( $thumbnail_url ) ) {
		return false;
	}

	/**
	 * Filters the attachment thumbnail URL.
	 *
	 * @since 2.1.0
	 *
	 * @param string $thumbnail_url URL for the attachment thumbnail.
	 * @param int    $post_id       Attachment ID.
	 */
	return apply_filters( 'wp_get_attachment_thumb_url', $thumbnail_url, $post_id );
}
}

if ( ! function_exists( 'wp_mime_type_icon' ) ) {
/**
 * Retrieves the icon for a MIME type or attachment.
 *
 * @since 2.1.0
 * @since 6.5.0 Added the `$preferred_ext` parameter.
 *
 * @param string|int $mime          MIME type or attachment ID.
 * @param string     $preferred_ext File format to prefer in return. Default '.png'.
 * @return string|false Icon URL, or false if no icon was found.
 */
function wp_mime_type_icon( $mime = 0, $preferred_ext = '.png' ) {
	$icon = false;
	if ( ! is_numeric( $mime ) ) {
		$cached_icon = wp_cache_get( "mime_type_icon_$mime" );
		if ( is_string( $cached_icon ) ) {
			$icon = $cached_icon;
		}
	}

	// Check if preferred file format variable is present and is a validly formatted file extension.
	if ( ! empty( $preferred_ext ) && is_string( $preferred_ext ) && ! str_starts_with( $preferred_ext, '.' ) ) {
		$preferred_ext = '.' . strtolower( $preferred_ext );
	}

	$post_id = 0;
	if ( empty( $icon ) ) {
		$post_mimes = array();
		if ( is_numeric( $mime ) ) {
			$mime = (int) $mime;
			$post = get_post( $mime );
			if ( $post ) {
				$post_id = (int) $post->ID;
				$file    = get_attached_file( $post_id );
				$ext     = preg_replace( '/^.+?\.([^.]+)$/', '$1', $file );
				if ( ! empty( $ext ) ) {
					$post_mimes[] = $ext;
					$ext_type     = wp_ext2type( $ext );
					if ( $ext_type ) {
						$post_mimes[] = $ext_type;
					}
				}
				$mime = $post->post_mime_type;
			} else {
				$mime = 0;
			}
		} else {
			$post_mimes[] = $mime;
		}

		$icon_files = wp_cache_get( 'icon_files' );

		if ( ! is_array( $icon_files ) ) {
			/**
			 * Filters the icon directory path.
			 *
			 * @since 2.0.0
			 *
			 * @param string $path Icon directory absolute path.
			 */
			$icon_dir = apply_filters( 'icon_dir', ABSPATH . WPINC . '/images/media' );

			/**
			 * Filters the icon directory URI.
			 *
			 * @since 2.0.0
			 *
			 * @param string $uri Icon directory URI.
			 */
			$icon_dir_uri = apply_filters( 'icon_dir_uri', includes_url( 'images/media' ) );

			/**
			 * Filters the array of icon directory URIs.
			 *
			 * @since 2.5.0
			 *
			 * @param string[] $uris Array of icon directory URIs keyed by directory absolute path.
			 */
			$dirs       = apply_filters( 'icon_dirs', array( $icon_dir => $icon_dir_uri ) );
			$icon_files = array();
			$all_icons  = array();
			while ( $dirs ) {
				$keys = array_keys( $dirs );
				$dir  = array_shift( $keys );
				$uri  = array_shift( $dirs );
				$dh   = opendir( $dir );
				if ( $dh ) {
					while ( false !== $file = readdir( $dh ) ) {
						$file = wp_basename( $file );
						if ( str_starts_with( $file, '.' ) ) {
							continue;
						}

						$ext = strtolower( substr( $file, -4 ) );
						if ( ! in_array( $ext, array( '.svg', '.png', '.gif', '.jpg' ), true ) ) {
							if ( is_dir( "$dir/$file" ) ) {
								$dirs[ "$dir/$file" ] = "$uri/$file";
							}
							continue;
						}
						$all_icons[ "$dir/$file" ] = "$uri/$file";
						if ( $ext === $preferred_ext ) {
							$icon_files[ "$dir/$file" ] = "$uri/$file";
						}
					}
					closedir( $dh );
				}
			}
			// If directory only contained icons of a non-preferred format, return those.
			if ( empty( $icon_files ) ) {
				$icon_files = $all_icons;
			}
			wp_cache_add( 'icon_files', $icon_files, 'default', 600 );
		}

		$types = array();
		// Icon wp_basename - extension = MIME wildcard.
		foreach ( $icon_files as $file => $uri ) {
			$types[ preg_replace( '/^([^.]*).*$/', '$1', wp_basename( $file ) ) ] =& $icon_files[ $file ];
		}

		if ( ! empty( $mime ) ) {
			$post_mimes[] = substr( $mime, 0, strpos( $mime, '/' ) );
			$post_mimes[] = substr( $mime, strpos( $mime, '/' ) + 1 );
			$post_mimes[] = str_replace( '/', '_', $mime );
		}

		$matches            = wp_match_mime_types( array_keys( $types ), $post_mimes );
		$matches['default'] = array( 'default' );

		foreach ( $matches as $match => $wilds ) {
			foreach ( $wilds as $wild ) {
				$type_icon = $types[ $wild ] ?? null;
				if ( ! is_string( $type_icon ) ) {
					continue;
				}

				$icon = $type_icon;
				if ( ! is_numeric( $mime ) ) {
					wp_cache_add( "mime_type_icon_$mime", $icon );
				}
				break 2;
			}
		}
	}

	/**
	 * Filters the mime type icon.
	 *
	 * @since 2.1.0
	 *
	 * @param string|false $icon    URL of the mime type icon, or false if no icon was found.
	 * @param string|int   $mime    Mime type, or 0 if no post was found for the passed ID.
	 * @param int          $post_id Attachment ID. Will equal 0 if the function passed
	 *                              the mime type or no post was found for the passed ID.
	 */
	return apply_filters( 'wp_mime_type_icon', $icon, $mime, $post_id );
}
}

if ( ! function_exists( 'wp_get_attachment_caption' ) ) {
/**
 * Retrieves the caption for an attachment.
 *
 * @since 4.6.0
 *
 * @param int $post_id Optional. Attachment ID. Default is the ID of the global `$post`.
 * @return string|false Attachment caption on success, false on failure.
 */
function wp_get_attachment_caption( $post_id = 0 ) {
	$post_id = (int) $post_id;
	$post    = get_post( $post_id );

	if ( ! $post ) {
		return false;
	}

	if ( 'attachment' !== $post->post_type ) {
		return false;
	}

	$caption = $post->post_excerpt;

	/**
	 * Filters the attachment caption.
	 *
	 * @since 4.6.0
	 *
	 * @param string $caption Caption for the given attachment.
	 * @param int    $post_id Attachment ID.
	 */
	return apply_filters( 'wp_get_attachment_caption', $caption, $post->ID );
}
}

if ( ! function_exists( 'wp_match_mime_types' ) ) {
/**
 * Checks a MIME-Type against a list.
 *
 * If the `$wildcard_mime_types` parameter is a string, it must be comma separated
 * list. If the `$real_mime_types` is a string, it is also comma separated to
 * create the list.
 *
 * @since 2.5.0
 *
 * @param string|string[] $wildcard_mime_types Mime types, e.g. `audio/mpeg`, `image` (same as `image/*`),
 *                                             or `flash` (same as `*flash*`).
 * @param string|string[] $real_mime_types     Real post mime type values.
 * @return array<string[]> array(wildcard=>array(real types)).
 */
function wp_match_mime_types( $wildcard_mime_types, $real_mime_types ) {
	$matches = array();
	if ( is_string( $wildcard_mime_types ) ) {
		$wildcard_mime_types = array_map( 'trim', explode( ',', $wildcard_mime_types ) );
	}
	if ( is_string( $real_mime_types ) ) {
		$real_mime_types = array_map( 'trim', explode( ',', $real_mime_types ) );
	}

	$patternses = array();
	$wild       = '[-._a-z0-9]*';

	foreach ( (array) $wildcard_mime_types as $type ) {
		$mimes = array_map( 'trim', explode( ',', $type ) );
		foreach ( $mimes as $mime ) {
			$regex = str_replace( '__wildcard__', $wild, preg_quote( str_replace( '*', '__wildcard__', $mime ) ) );

			$patternses[][ $type ] = "^$regex$";

			if ( ! str_contains( $mime, '/' ) ) {
				$patternses[][ $type ] = "^$regex/";
				$patternses[][ $type ] = $regex;
			}
		}
	}
	asort( $patternses );

	foreach ( $patternses as $patterns ) {
		foreach ( $patterns as $type => $pattern ) {
			foreach ( (array) $real_mime_types as $real ) {
				if ( preg_match( "#$pattern#", $real )
					&& ( empty( $matches[ $type ] ) || ! in_array( $real, $matches[ $type ], true ) )
				) {
					$matches[ $type ][] = $real;
				}
			}
		}
	}

	return $matches;
}
}

if ( ! function_exists( 'is_post_status_viewable' ) ) {
/**
 * Determines whether a post status is considered "viewable".
 *
 * For built-in post statuses such as publish and private, the 'public' value will be evaluated.
 * For all others, the 'publicly_queryable' value will be used.
 *
 * @since 5.7.0
 * @since 5.9.0 Added `is_post_status_viewable` hook to filter the result.
 *
 * @param string|stdClass $post_status Post status name or object.
 * @return bool Whether the post status should be considered viewable.
 */
function is_post_status_viewable( $post_status ) {
	if ( is_scalar( $post_status ) ) {
		if ( ! is_string( $post_status ) ) {
			return false;
		}

		$post_status = get_post_status_object( $post_status );

		if ( ! $post_status ) {
			return false;
		}
	}

	if (
		! is_object( $post_status ) ||
		$post_status->internal ||
		$post_status->protected
	) {
		return false;
	}

	$is_viewable = $post_status->publicly_queryable || ( $post_status->_builtin && $post_status->public );

	/**
	 * Filters whether a post status is considered "viewable".
	 *
	 * The returned filtered value must be a boolean type to ensure
	 * `is_post_status_viewable()` only returns a boolean. This strictness
	 * is by design to maintain backwards-compatibility and guard against
	 * potential type errors in PHP 8.1+. Non-boolean values (even falsey
	 * and truthy values) will result in the function returning false.
	 *
	 * @since 5.9.0
	 *
	 * @param bool     $is_viewable Whether the post status is "viewable" (strict type).
	 * @param stdClass $post_status Post status object.
	 */
	return true === apply_filters( 'is_post_status_viewable', $is_viewable, $post_status );
}
}

// Builder documents and templates have no featured image.
function get_the_post_thumbnail_url( $post = null, $size = 'post-thumbnail' ) {
	return false;
}
