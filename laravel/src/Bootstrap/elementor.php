<?php

/*
 * Loads Elementor inside the current PHP process. Boot spike: see docs/PLAN.md, step 2.
 */
$package = dirname( __DIR__, 3 );
$bridge  = dirname( __DIR__ ) . '/Bridge/WordPress';

defined( 'ABSPATH' ) || define( 'ABSPATH', $package . '/laravel/wordpress/' );

require_once $bridge . '/Classes/class-wpdb.php';
require_once $bridge . '/constants.php';
require_once $bridge . '/Functions/plugin.php';

foreach ( glob( $bridge . '/Functions/*.php' ) as $file ) {
	require_once $file;
}

spl_autoload_register( function ( $class ) use ( $bridge ) {
	$file = $bridge . '/Classes/class-' . strtolower( str_replace( '_', '-', $class ) ) . '.php';

	if ( false === strpos( $class, '\\' ) && is_file( $file ) ) {
		require_once $file;
	}
} );

require_once dirname( __DIR__ ) . '/Bridge/Assets/core-scripts.php';
require_once __DIR__ . '/../Bridge/Assets/editor-endpoints.php';
require_once __DIR__ . '/../Bridge/Assets/media-endpoints.php';
require_once __DIR__ . '/../Bridge/Assets/app-widgets.php';
require_once $package . '/elementor.php';

do_action( 'plugins_loaded' );
do_action( 'init' );
do_action( 'wp_loaded' );
