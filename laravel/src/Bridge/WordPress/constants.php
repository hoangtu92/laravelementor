<?php

defined( 'WPINC' ) || define( 'WPINC', 'wp-includes' );
defined( 'WP_CONTENT_DIR' ) || define( 'WP_CONTENT_DIR', storage_path( 'app/public/elementor' ) );
defined( 'WP_CONTENT_URL' ) || define( 'WP_CONTENT_URL', url( 'storage/elementor' ) );
defined( 'WP_PLUGIN_DIR' ) || define( 'WP_PLUGIN_DIR', WP_CONTENT_DIR . '/plugins' );
defined( 'WPMU_PLUGIN_DIR' ) || define( 'WPMU_PLUGIN_DIR', WP_CONTENT_DIR . '/mu-plugins' );
defined( 'WP_PLUGIN_URL' ) || define( 'WP_PLUGIN_URL', WP_CONTENT_URL . '/plugins' );
defined( 'WPMU_PLUGIN_URL' ) || define( 'WPMU_PLUGIN_URL', WP_CONTENT_URL . '/mu-plugins' );
defined( 'WP_DEBUG' ) || define( 'WP_DEBUG', (bool) config( 'app.debug' ) );
defined( 'SCRIPT_DEBUG' ) || define( 'SCRIPT_DEBUG', false );

defined( 'MINUTE_IN_SECONDS' ) || define( 'MINUTE_IN_SECONDS', 60 );
defined( 'HOUR_IN_SECONDS' ) || define( 'HOUR_IN_SECONDS', 3600 );
defined( 'DAY_IN_SECONDS' ) || define( 'DAY_IN_SECONDS', 86400 );
defined( 'WEEK_IN_SECONDS' ) || define( 'WEEK_IN_SECONDS', 604800 );
defined( 'MONTH_IN_SECONDS' ) || define( 'MONTH_IN_SECONDS', 2592000 );
defined( 'YEAR_IN_SECONDS' ) || define( 'YEAR_IN_SECONDS', 31536000 );

// Globals wp-settings.php normally sets up. This file is included from inside a method.
global $wp_plugin_paths, $wp_version;

$wp_plugin_paths = $wp_plugin_paths ?? [];
$wp_version      = $wp_version ?? '7.2';

global $wpdb;

$wpdb = $wpdb ?? new wpdb();

// Classic WordPress sidebar widgets: none exist here.
global $wp_widget_factory;

$wp_widget_factory = $wp_widget_factory ?? (object) [ 'widgets' => [] ];

// WordPress turns bare URLs in text into embeds (oEmbed). Not supported: text stays as it is.
global $wp_embed;

$wp_embed = $wp_embed ?? new class() {
	public function run_shortcode( $content ) {
		return $content;
	}

	public function autoembed( $content ) {
		return $content;
	}
};

// Result formats of $wpdb.
defined( 'OBJECT' ) || define( 'OBJECT', 'OBJECT' );
defined( 'OBJECT_K' ) || define( 'OBJECT_K', 'OBJECT_K' );
defined( 'ARRAY_A' ) || define( 'ARRAY_A', 'ARRAY_A' );
defined( 'ARRAY_N' ) || define( 'ARRAY_N', 'ARRAY_N' );

// Sizes.
defined( 'KB_IN_BYTES' ) || define( 'KB_IN_BYTES', 1024 );
defined( 'MB_IN_BYTES' ) || define( 'MB_IN_BYTES', 1024 * KB_IN_BYTES );
defined( 'GB_IN_BYTES' ) || define( 'GB_IN_BYTES', 1024 * MB_IN_BYTES );

// Cookie settings WordPress's scripts are told about. Laravel manages the real cookies.
foreach ( [ 'COOKIEPATH' => '/', 'SITECOOKIEPATH' => '/', 'ADMIN_COOKIE_PATH' => '/', 'PLUGINS_COOKIE_PATH' => '/', 'COOKIE_DOMAIN' => '', 'COOKIEHASH' => 'laravel' ] as $name => $value ) {
	defined( $name ) || define( $name, $value );
}

// No revisions yet.
defined( 'WP_POST_REVISIONS' ) || define( 'WP_POST_REVISIONS', false );
defined( 'AUTOSAVE_INTERVAL' ) || define( 'AUTOSAVE_INTERVAL', 60 );
defined( 'EMPTY_TRASH_DAYS' ) || define( 'EMPTY_TRASH_DAYS', 30 );
defined( 'MEDIA_TRASH' ) || define( 'MEDIA_TRASH', false );
foreach ( [ 'TB_IN_BYTES' => 1024 ** 4, 'PB_IN_BYTES' => 1024 ** 5, 'EB_IN_BYTES' => 1024 ** 6, 'ZB_IN_BYTES' => 1024 ** 7, 'YB_IN_BYTES' => 1024 ** 8 ] as $name => $value ) {
	defined( $name ) || define( $name, $value );
}
defined( 'WP_MEMORY_LIMIT' ) || define( 'WP_MEMORY_LIMIT', '256M' );
defined( 'WP_MAX_MEMORY_LIMIT' ) || define( 'WP_MAX_MEMORY_LIMIT', '512M' );

defined( 'WP_LANG_DIR' ) || define( 'WP_LANG_DIR', lang_path() );
defined( 'FS_CHMOD_DIR' ) || define( 'FS_CHMOD_DIR', 0755 );
defined( 'FS_CHMOD_FILE' ) || define( 'FS_CHMOD_FILE', 0644 );

foreach ( [ 'UNCATEGORIZED' => 'uncategorized', 'HEADER' => 'header', 'FOOTER' => 'footer', 'SIDEBAR' => 'sidebar', 'NAVIGATION_OVERLAY' => 'navigation-overlay' ] as $name => $value ) {
	defined( "WP_TEMPLATE_PART_AREA_{$name}" ) || define( "WP_TEMPLATE_PART_AREA_{$name}", $value );
}
