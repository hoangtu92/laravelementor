<?php

// Written for Laravel: WordPress ends requests with die; here it is an exception.

function wp_die( $message = '', $title = '', $args = [] ) {
	$args = is_int( $args ) ? [ 'response' => $args ] : (array) $args;

	if ( is_int( $title ) ) {
		$args['response'] = $title;
	}

	if ( is_wp_error( $message ) ) {
		$message = $message->get_error_message();
	}

	$status = (int) ( $args['response'] ?? ( wp_doing_ajax() ? 200 : 500 ) );

	throw new \LaravElementor\Support\Halt( is_scalar( $message ) ? (string) $message : '', $status );
}

function wp_send_json( $response, $status_code = null, $flags = 0 ) {
	throw new \LaravElementor\Support\Halt( (string) wp_json_encode( $response, $flags ), (int) ( $status_code ?? 200 ) );
}

function wp_send_json_success( $value = null, $status_code = null, $flags = 0 ) {
	$response = [ 'success' => true ];

	if ( isset( $value ) ) {
		$response['data'] = $value;
	}

	wp_send_json( $response, $status_code, $flags );
}

function wp_send_json_error( $value = null, $status_code = null, $flags = 0 ) {
	$response = [ 'success' => false ];

	if ( isset( $value ) ) {
		if ( is_wp_error( $value ) ) {
			$value = array_map(
				fn ( $code ) => [ 'code' => $code, 'message' => $value->get_error_message( $code ) ],
				$value->get_error_codes()
			);
		}

		$response['data'] = $value;
	}

	wp_send_json( $response, $status_code, $flags );
}

function check_ajax_referer( $action = -1, $query_arg = false, $stop = true ) {
	$nonce = $_REQUEST[ $query_arg ?: '_ajax_nonce' ] ?? $_REQUEST['_wpnonce'] ?? '';
	$valid = wp_verify_nonce( $nonce, $action );

	if ( ! $valid && $stop ) {
		wp_die( '-1', 403 );
	}

	return $valid;
}
