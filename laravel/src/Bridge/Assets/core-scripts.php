<?php

/*
 * Scripts WordPress registers itself and Elementor depends on. The files in
 * laravel/wordpress/wp-includes/js are copied from WordPress (jQuery and jQuery UI, MIT).
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_register_script( 'jquery-core', includes_url( 'js/jquery/jquery.min.js' ), [], '3.7.1' );
	wp_register_script( 'jquery', false, [ 'jquery-core' ], '3.7.1' );
	wp_register_script( 'jquery-ui-core', includes_url( 'js/jquery/ui/core.min.js' ), [ 'jquery' ], '1.14.2', true );
	wp_register_script( 'jquery-ui-position', false, [ 'jquery-ui-core' ], '1.14.2' );
}, 0 );
