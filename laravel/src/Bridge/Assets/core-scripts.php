<?php

/*
 * The scripts and styles WordPress registers itself, using WordPress's own registration
 * functions. The browser files are copied from WordPress into laravel/wordpress.
 */
add_action( 'wp_default_scripts', 'wp_default_scripts' );
add_action( 'wp_default_scripts', 'wp_default_packages' );
add_action( 'wp_default_styles', 'wp_default_styles' );
add_action( 'admin_enqueue_scripts', 'wp_localize_jquery_ui_datepicker', 1000 );

// WordPress registers its files relative to the site root; ours are published under vendor/.
add_action( 'wp_default_scripts', function ( $scripts ) {
	$scripts->base_url = $scripts->content_url = home_url( 'vendor/elementor' );
}, 20 );
add_action( 'wp_default_styles', function ( $styles ) {
	$styles->base_url = $styles->content_url = home_url( 'vendor/elementor' );
}, 20 );

// Month and day names for the script data.
add_action( 'wp_default_scripts', function () {
	$GLOBALS['wp_locale'] ??= new WP_Locale();
}, 0 );

// No media library yet: answer wp_enqueue_media's queries without the database.
add_filter( 'media_library_show_audio_playlist', '__return_false' );
add_filter( 'media_library_show_video_playlist', '__return_false' );
add_filter( 'media_library_months_with_files', '__return_empty_array' );

// From WordPress's default filters: what prints the footer scripts.
add_action( 'wp_print_footer_scripts', '_wp_footer_scripts' );
add_action( 'wp_print_scripts', 'wp_just_in_time_script_localization' );
