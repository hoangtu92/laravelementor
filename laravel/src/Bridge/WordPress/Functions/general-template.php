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
