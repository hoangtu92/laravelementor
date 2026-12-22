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
