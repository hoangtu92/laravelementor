<?php

// Written for Laravel. Post meta is in post.php; user meta is in user.php.

function get_metadata( $meta_type, $object_id, $meta_key = '', $single = false ) {
	if ( 'post' === $meta_type ) {
		return get_post_meta( $object_id, $meta_key, $single );
	}

	return 'user' === $meta_type ? get_user_meta( $object_id, $meta_key, $single ) : ( $single ? '' : [] );
}

function update_metadata( $meta_type, $object_id, $meta_key, $meta_value, $prev_value = '' ) {
	if ( 'post' === $meta_type ) {
		return update_post_meta( $object_id, $meta_key, $meta_value );
	}

	return 'user' === $meta_type && update_user_meta( $object_id, $meta_key, $meta_value );
}

function add_metadata( $meta_type, $object_id, $meta_key, $meta_value, $unique = false ) {
	return 'post' === $meta_type && add_post_meta( $object_id, $meta_key, $meta_value, $unique );
}

function delete_metadata( $meta_type, $object_id, $meta_key, $meta_value = '', $delete_all = false ) {
	return 'post' === $meta_type && delete_post_meta( $object_id, $meta_key, $meta_value );
}
