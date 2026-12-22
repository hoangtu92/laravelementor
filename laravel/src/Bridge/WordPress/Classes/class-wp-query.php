<?php

// Written for Laravel. TEMPORARY: there are no posts until docs/PLAN.md, step 3.

class WP_Query {
	public $posts = [];
	public $post_count = 0;
	public $found_posts = 0;
	public $max_num_pages = 0;
	public $query_vars = [];

	public function __construct( $query = '' ) {
		$this->query_vars = wp_parse_args( $query );
	}

	public function get_posts() {
		return $this->posts;
	}

	public function have_posts() {
		return false;
	}

	public function get( $query_var, $default_value = '' ) {
		return $this->query_vars[ $query_var ] ?? $default_value;
	}
}
