<?php

// Written for Laravel. TEMPORARY: an empty database. No query is executed.
// Replaced by an adapter over Laravel's connection in docs/PLAN.md, step 3.

class wpdb {
	public $prefix = 'el_';
	public $base_prefix = 'el_';
	public $posts = 'el_posts';
	public $postmeta = 'el_postmeta';
	public $options = 'el_options';
	public $users = 'el_users';
	public $usermeta = 'el_usermeta';
	public $terms = 'el_terms';
	public $termmeta = 'el_termmeta';
	public $term_taxonomy = 'el_term_taxonomy';
	public $term_relationships = 'el_term_relationships';
	public $comments = 'el_comments';
	public $sitemeta = 'el_sitemeta';
	public $insert_id = 0;
	public $last_error = '';

	public function prepare( $query, ...$args ) {
		$args = is_array( $args[0] ?? null ) ? $args[0] : $args;
		$args = array_map( fn ( $value ) => is_int( $value ) || is_float( $value ) ? $value : addslashes( (string) $value ), $args );

		return vsprintf( str_replace( '%s', "'%s'", $query ), $args );
	}

	public function esc_like( $text ) {
		return addcslashes( $text, '_%\\' );
	}

	public function get_var( $query = null, $x = 0, $y = 0 ) {
		return null;
	}

	public function get_row( $query = null, $output = 'OBJECT', $y = 0 ) {
		return null;
	}

	public function get_col( $query = null, $x = 0 ) {
		return [];
	}

	public function get_results( $query = null, $output = 'OBJECT' ) {
		return [];
	}

	public function query( $query ) {
		return 0;
	}
}
