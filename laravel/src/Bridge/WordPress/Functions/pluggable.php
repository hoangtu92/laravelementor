<?php

// Written for Laravel.

function is_user_logged_in() {
	return auth()->check();
}

function wp_get_current_user() {
	return new WP_User();
}

function wp_create_nonce( $action = -1 ) {
	return (string) csrf_token();
}

function wp_verify_nonce( $nonce, $action = -1 ) {
	return $nonce && hash_equals( (string) csrf_token(), (string) $nonce ) ? 1 : false;
}
