<?php

// Written for Laravel. Users are the app's; their Elementor meta is in el_usermeta.

function get_current_user_id() {
	return (int) auth()->id();
}

function get_user_meta( $user_id, $key = '', $single = false ) {
	$query = laravelementor_table( 'el_usermeta' )->where( 'user_id', (int) $user_id );

	if ( '' !== $key ) {
		$query->where( 'meta_key', $key );
	}

	$rows = $query->orderBy( 'umeta_id' )->get();

	if ( '' === $key ) {
		$all = [];

		foreach ( $rows as $row ) {
			$all[ $row->meta_key ][] = $row->meta_value;
		}

		return $all;
	}

	$values = $rows->map( fn ( $row ) => maybe_unserialize( $row->meta_value ) )->all();

	// WordPress writes this when it creates a user; Laravel users never had it.
	if ( 'rich_editing' === $key && ! $values ) {
		$values = [ 'true' ];
	}

	return $single ? ( $values[0] ?? '' ) : $values;
}

function update_user_meta( $user_id, $meta_key, $meta_value, $prev_value = '' ) {
	return laravelementor_table( 'el_usermeta' )->updateOrInsert(
		[ 'user_id' => (int) $user_id, 'meta_key' => $meta_key ],
		[ 'meta_value' => maybe_serialize( wp_unslash( $meta_value ) ) ]
	);
}

function get_user_option( $option, $user = 0 ) {
	return false;
}

function get_userdata( $user_id ) {
	return false;
}

if ( ! function_exists( 'get_blogs_of_user' ) ) {
/**
 * Gets the sites a user belongs to.
 *
 * @since 3.0.0
 * @since 4.7.0 Converted to use `get_sites()`.
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 *
 * @param int  $user_id User ID
 * @param bool $all     Whether to retrieve all sites, or only sites that are not
 *                      marked as deleted, archived, or spam.
 * @return object[] A list of the user's sites. An empty array if the user doesn't exist
 *                  or belongs to no sites.
 */
function get_blogs_of_user( $user_id, $all = false ) {
	global $wpdb;

	$user_id = (int) $user_id;

	// Logged out users can't have sites.
	if ( empty( $user_id ) ) {
		return array();
	}

	/**
	 * Filters the list of a user's sites before it is populated.
	 *
	 * Returning a non-null value from the filter will effectively short circuit
	 * get_blogs_of_user(), returning that value instead.
	 *
	 * @since 4.6.0
	 *
	 * @param null|object[] $sites   An array of site objects of which the user is a member.
	 * @param int           $user_id User ID.
	 * @param bool          $all     Whether the returned array should contain all sites, including
	 *                               those marked 'deleted', 'archived', or 'spam'. Default false.
	 */
	$sites = apply_filters( 'pre_get_blogs_of_user', null, $user_id, $all );

	if ( null !== $sites ) {
		return $sites;
	}

	$keys = get_user_meta( $user_id );
	if ( empty( $keys ) ) {
		return array();
	}

	if ( ! is_multisite() ) {
		$site_id                        = get_current_blog_id();
		$sites                          = array( $site_id => new stdClass() );
		$sites[ $site_id ]->userblog_id = $site_id;
		$sites[ $site_id ]->blogname    = get_option( 'blogname' );
		$sites[ $site_id ]->domain      = '';
		$sites[ $site_id ]->path        = '';
		$sites[ $site_id ]->site_id     = 1;
		$sites[ $site_id ]->siteurl     = get_option( 'siteurl' );
		$sites[ $site_id ]->archived    = 0;
		$sites[ $site_id ]->spam        = 0;
		$sites[ $site_id ]->deleted     = 0;
		return $sites;
	}

	$site_ids = array();

	if ( isset( $keys[ $wpdb->base_prefix . 'capabilities' ] ) && defined( 'MULTISITE' ) ) {
		$site_ids[] = 1;
		unset( $keys[ $wpdb->base_prefix . 'capabilities' ] );
	}

	$keys = array_keys( $keys );

	foreach ( $keys as $key ) {
		if ( ! str_ends_with( $key, 'capabilities' ) ) {
			continue;
		}
		if ( $wpdb->base_prefix && ! str_starts_with( $key, $wpdb->base_prefix ) ) {
			continue;
		}
		$site_id = str_replace( array( $wpdb->base_prefix, '_capabilities' ), '', $key );
		if ( ! is_numeric( $site_id ) ) {
			continue;
		}

		$site_ids[] = (int) $site_id;
	}

	$sites = array();

	if ( ! empty( $site_ids ) ) {
		$args = array(
			'number'   => '',
			'site__in' => $site_ids,
		);
		if ( ! $all ) {
			$args['archived'] = 0;
			$args['spam']     = 0;
			$args['deleted']  = 0;
		}

		$_sites = get_sites( $args );

		foreach ( $_sites as $site ) {
			$sites[ $site->id ] = (object) array(
				'userblog_id' => $site->id,
				'blogname'    => $site->blogname,
				'domain'      => $site->domain,
				'path'        => $site->path,
				'site_id'     => $site->network_id,
				'siteurl'     => $site->siteurl,
				'archived'    => $site->archived,
				'mature'      => $site->mature,
				'spam'        => $site->spam,
				'deleted'     => $site->deleted,
			);
		}
	}

	/**
	 * Filters the list of sites a user belongs to.
	 *
	 * @since MU (3.0.0)
	 *
	 * @param object[] $sites   An array of site objects belonging to the user.
	 * @param int      $user_id User ID.
	 * @param bool     $all     Whether the returned sites array should contain all sites, including
	 *                          those flagged for deletion, archived, or marked as spam.
	 */
	return apply_filters( 'get_blogs_of_user', $sites, $user_id, $all );
}
}

// Enough of a WordPress user to name an author: only lookup by ID.
function get_user_by( $field, $value ) {
	$user = 'id' === strtolower( $field ) && $value ? auth()->getProvider()?->retrieveById( (int) $value ) : null;

	return $user ? (object) [ 'ID' => (int) $value, 'display_name' => (string) ( $user->name ?? '' ) ] : false;
}
