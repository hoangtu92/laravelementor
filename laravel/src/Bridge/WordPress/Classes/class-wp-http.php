<?php

// Written for Laravel: Elementor extends this class. Outgoing requests stay blocked (see http.php).
class WP_Http {
	public function request( $url, $args = [] ) {
		return wp_remote_request( $url, $args );
	}

	public function get( $url, $args = [] ) {
		return wp_remote_get( $url, $args );
	}

	public function post( $url, $args = [] ) {
		return wp_remote_post( $url, $args );
	}

	public function head( $url, $args = [] ) {
		return wp_remote_head( $url, $args );
	}
}
