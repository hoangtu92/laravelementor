<?php

// Written for Laravel.

function get_bloginfo( $show = '', $filter = 'raw' ) {
	$values = [
		''            => config( 'app.name' ),
		'name'        => config( 'app.name' ),
		'version'     => $GLOBALS['wp_version'],
		'charset'     => 'UTF-8',
		'language'    => str_replace( '_', '-', app()->getLocale() ),
		'url'         => url( '/' ),
		'wpurl'       => url( '/' ),
		'admin_email' => (string) config( 'mail.from.address' ),
	];

	return $values[ $show ] ?? $values[''];
}

function wp_get_document_title() {
	return apply_filters( 'document_title', (string) ( get_the_title() ?: config( 'app.name' ) ) );
}

function get_the_archive_title() {
	return '';
}

function get_the_archive_description() {
	return '';
}

function get_the_excerpt( $post = null ) {
	$post = get_post( $post );

	return $post ? $post->post_excerpt : '';
}

function get_search_query( $escaped = true ) {
	return '';
}
