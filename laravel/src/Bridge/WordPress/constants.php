<?php

defined( 'WPINC' ) || define( 'WPINC', 'wp-includes' );
defined( 'WP_CONTENT_DIR' ) || define( 'WP_CONTENT_DIR', storage_path( 'app/elementor' ) );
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
