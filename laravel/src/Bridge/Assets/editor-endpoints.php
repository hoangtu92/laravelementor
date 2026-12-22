<?php

// Written for Laravel: the parts of WordPress's admin endpoints the editor relies on.

// REST lives under the editor's route prefix.
add_filter( 'rest_url', fn ( $url, $path ) => admin_url( 'wp-json/' . ltrim( $path, '/' ) ), 10, 2 );

// Heartbeat: keeps the editor's nonce fresh and handles post locking.
add_filter( 'heartbeat_settings', function ( $settings ) {
	$settings['nonce'] = wp_create_nonce( 'heartbeat-nonce' );

	return $settings;
} );

add_action( 'wp_ajax_heartbeat', function () {
	$data     = wp_unslash( (array) ( $_POST['data'] ?? [] ) );
	$screen   = sanitize_key( $_POST['screen_id'] ?? '' );
	$response = apply_filters( 'heartbeat_received', [], $data, $screen );
	$response = apply_filters( 'heartbeat_send', $response, $screen );

	$response['server_time'] = time();

	wp_send_json( $response );
} );

// The post statuses a builder document can have.
add_action( 'init', function () {
	foreach ( [ 'publish' => 'Published', 'draft' => 'Draft', 'pending' => 'Pending', 'private' => 'Private' ] as $status => $label ) {
		register_post_status( $status, [ 'label' => $label, 'public' => 'publish' === $status ] );
	}
}, 0 );

// The classic text editor's helpers (quicktags, link dialog), used by the Text Editor widget.
add_action( 'elementor/editor/after_enqueue_scripts', function () {
	_WP_Editors::enqueue_scripts( true );
} );

// WordPress keeps this as a per-user preference; here the visual editor is always available.
add_filter( 'user_can_richedit', '__return_true' );
