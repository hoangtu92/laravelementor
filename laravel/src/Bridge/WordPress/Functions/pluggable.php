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

function wp_generate_password( $length = 12, $special_chars = true, $extra_special_chars = false ) {
	return \Illuminate\Support\Str::password( $length, symbols: $special_chars );
}

function wp_rand( $min = null, $max = null ) {
	return random_int( (int) ( $min ?? 0 ), (int) ( $max ?? 4294967295 ) );
}
