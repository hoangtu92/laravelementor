<?php

// Written for Laravel. TEMPORARY: only post meta, in memory (see post.php).

function get_metadata( $meta_type, $object_id, $meta_key = '', $single = false ) {
	return 'post' === $meta_type ? get_post_meta( $object_id, $meta_key, $single ) : ( $single ? '' : [] );
}

function update_metadata( $meta_type, $object_id, $meta_key, $meta_value, $prev_value = '' ) {
	return 'post' === $meta_type && update_post_meta( $object_id, $meta_key, $meta_value );
}

function add_metadata( $meta_type, $object_id, $meta_key, $meta_value, $unique = false ) {
	return update_metadata( $meta_type, $object_id, $meta_key, $meta_value );
}

function delete_metadata( $meta_type, $object_id, $meta_key, $meta_value = '', $delete_all = false ) {
	return 'post' === $meta_type && delete_post_meta( $object_id, $meta_key );
}
