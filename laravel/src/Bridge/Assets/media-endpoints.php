<?php

// Written for Laravel: the AJAX actions of WordPress's media window.

// WordPress stores these as options when it is installed.
foreach ( [ 'thumbnail_size_w' => 150, 'thumbnail_size_h' => 150, 'thumbnail_crop' => 1, 'medium_size_w' => 300, 'medium_size_h' => 300,
	'medium_large_size_w' => 768, 'medium_large_size_h' => 0, 'large_size_w' => 1024, 'large_size_h' => 1024 ] as $name => $value ) {
	add_filter( "default_option_{$name}", fn () => $value );
}

add_action( 'wp_ajax_query-attachments', function () {
	current_user_can( 'upload_files' ) || wp_send_json_error( null, 403 );

	$query = array_intersect_key(
		wp_unslash( (array) ( $_REQUEST['query'] ?? [] ) ),
		array_flip( [ 's', 'order', 'orderby', 'posts_per_page', 'paged', 'post_mime_type', 'post_parent', 'post__in', 'post__not_in' ] )
	);

	$query['post_type']      = 'attachment';
	$query['post_status']    = 'inherit';
	$query['posts_per_page'] = min( 200, max( 1, (int) ( $query['posts_per_page'] ?? 40 ) ) );

	$found = new WP_Query( $query );

	header( 'X-WP-Total: ' . $found->found_posts );
	header( 'X-WP-TotalPages: ' . $found->max_num_pages );

	wp_send_json_success( array_values( array_filter( array_map( 'wp_prepare_attachment_for_js', $found->posts ) ) ) );
} );

add_action( 'wp_ajax_get-attachment', function () {
	current_user_can( 'upload_files' ) || wp_send_json_error( null, 403 );

	$attachment = wp_prepare_attachment_for_js( absint( $_REQUEST['id'] ?? 0 ) );

	$attachment ? wp_send_json_success( $attachment ) : wp_send_json_error();
} );

add_action( 'wp_ajax_save-attachment', function () {
	$id      = absint( $_POST['id'] ?? 0 );
	$changes = wp_unslash( (array) ( $_POST['changes'] ?? [] ) );
	$post    = get_post( $id );

	check_ajax_referer( "update-post_{$id}", 'nonce' );
	( $post && 'attachment' === $post->post_type && current_user_can( 'edit_post', $id ) ) || wp_send_json_error();

	$update = [ 'ID' => $id ];

	foreach ( [ 'title' => 'post_title', 'caption' => 'post_excerpt', 'description' => 'post_content' ] as $from => $to ) {
		if ( isset( $changes[ $from ] ) ) {
			$update[ $to ] = 'title' === $from ? sanitize_text_field( $changes[ $from ] ) : wp_kses_post( $changes[ $from ] );
		}
	}

	wp_update_post( wp_slash( $update ) );

	if ( isset( $changes['alt'] ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( sanitize_text_field( $changes['alt'] ) ) );
	}

	wp_send_json_success();
} );

add_action( 'wp_ajax_save-attachment-compat', function () {
	wp_send_json_success( wp_prepare_attachment_for_js( absint( $_POST['id'] ?? 0 ) ) );
} );

add_action( 'wp_ajax_delete-post', function () {
	$id = absint( $_POST['id'] ?? 0 );

	check_ajax_referer( "delete-post_{$id}" );
	current_user_can( 'delete_post', $id ) || wp_die( '-1', 403 );

	// Only library files: documents are removed with their models.
	wp_die( ( new \LaravElementor\Media\Library() )->delete( $id ) ? '1' : '0' );
} );
