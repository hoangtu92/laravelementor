<?php

// Written for Laravel. TEMPORARY: user meta arrives with the database in docs/PLAN.md, step 3.

function get_current_user_id() {
	return (int) auth()->id();
}

function get_user_meta( $user_id, $key = '', $single = false ) {
	return $single ? '' : [];
}

function update_user_meta( $user_id, $meta_key, $meta_value, $prev_value = '' ) {
	return false;
}

function get_user_option( $option, $user = 0 ) {
	return false;
}

function get_userdata( $user_id ) {
	return false;
}
