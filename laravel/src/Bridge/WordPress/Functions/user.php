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
