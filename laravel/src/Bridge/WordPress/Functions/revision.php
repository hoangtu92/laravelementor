<?php

// Written for Laravel. Autosaves only: there is no revision history yet.
// As in WordPress, an autosave is a `revision` post, one per post and user, holding unpublished changes.

function wp_is_post_revision( $post ) {
	$post = get_post( $post );

	return $post && 'revision' === $post->post_type ? (int) $post->post_parent : false;
}

function wp_is_post_autosave( $post ) {
	$post   = get_post( $post );
	$parent = $post ? wp_is_post_revision( $post ) : false;

	return $parent && str_starts_with( $post->post_name, "{$parent}-autosave" ) ? $parent : false;
}

function wp_get_post_autosave( $post_id, $user_id = 0 ) {
	$args = [
		'post_type'   => 'revision',
		'post_status' => 'inherit',
		'post_parent' => (int) $post_id,
		'name'        => "{$post_id}-autosave-v1",
		'numberposts' => 1,
	];

	if ( $user_id ) {
		$args['author'] = (int) $user_id;
	}

	return get_posts( $args )[0] ?? false;
}

function wp_create_post_autosave( $post_data ) {
	$post_data = (array) $post_data;
	$parent    = (int) ( $post_data['post_ID'] ?? $post_data['ID'] ?? 0 );
	$existing  = wp_get_post_autosave( $parent, get_current_user_id() );

	$autosave = [
		'ID'           => $existing ? $existing->ID : 0,
		'post_type'    => 'revision',
		'post_status'  => 'inherit',
		'post_parent'  => $parent,
		'post_name'    => "{$parent}-autosave-v1",
		'post_author'  => get_current_user_id(),
		'post_title'   => $post_data['post_title'] ?? '',
		'post_excerpt' => $post_data['post_excerpt'] ?? '',
		'post_content' => $post_data['post_content'] ?? '',
	];

	return wp_insert_post( $autosave );
}

function wp_get_post_revisions( $post = 0, $args = null ) {
	return [];
}

if ( ! function_exists( 'wp_revisions_enabled' ) ) {
/**
 * Determines whether revisions are enabled for a given post.
 *
 * @since 3.6.0
 *
 * @param WP_Post $post The post object.
 * @return bool True if number of revisions to keep isn't zero, false otherwise.
 */
function wp_revisions_enabled( $post ) {
	return wp_revisions_to_keep( $post ) !== 0;
}
}

if ( ! function_exists( 'wp_revisions_to_keep' ) ) {
/**
 * Determines how many revisions to retain for a given post.
 *
 * By default, an infinite number of revisions are kept.
 *
 * The constant WP_POST_REVISIONS can be set in wp-config to specify the limit
 * of revisions to keep.
 *
 * @since 3.6.0
 *
 * @param WP_Post $post The post object.
 * @return int The number of revisions to keep.
 */
function wp_revisions_to_keep( $post ) {
	$num = WP_POST_REVISIONS;

	if ( true === $num ) {
		$num = -1;
	} else {
		$num = (int) $num;
	}

	if ( ! post_type_supports( $post->post_type, 'revisions' ) ) {
		$num = 0;
	}

	/**
	 * Filters the number of revisions to save for the given post.
	 *
	 * Overrides the value of WP_POST_REVISIONS.
	 *
	 * @since 3.6.0
	 *
	 * @param int     $num  Number of revisions to store.
	 * @param WP_Post $post Post object.
	 */
	$num = apply_filters( 'wp_revisions_to_keep', $num, $post );

	/**
	 * Filters the number of revisions to save for the given post by its post type.
	 *
	 * Overrides both the value of WP_POST_REVISIONS and the {@see 'wp_revisions_to_keep'} filter.
	 *
	 * The dynamic portion of the hook name, `$post->post_type`, refers to
	 * the post type slug.
	 *
	 * Possible hook names include:
	 *
	 *  - `wp_post_revisions_to_keep`
	 *  - `wp_page_revisions_to_keep`
	 *
	 * @since 5.8.0
	 *
	 * @param int     $num  Number of revisions to store.
	 * @param WP_Post $post Post object.
	 */
	$num = apply_filters( "wp_{$post->post_type}_revisions_to_keep", $num, $post );

	return (int) $num;
}
}

function wp_get_post_parent_id( $post = null ) {
	$post = get_post( $post );

	return $post ? (int) $post->post_parent : false;
}

function wp_get_post_revision( &$post, $output = 'OBJECT', $filter = 'raw' ) {
	$revision = get_post( $post, $output, $filter );

	return $revision && wp_is_post_revision( $post ) ? $revision : null;
}

function wp_delete_post_revision( $revision ) {
	$revision = get_post( $revision );

	return $revision && 'revision' === $revision->post_type ? wp_delete_post( $revision->ID, true ) : false;
}

// No history is kept.
function wp_save_post_revision( $post_id ) {
	return null;
}
