<?php

// Written for Laravel: the part of WP_Query that Elementor uses, over el_posts and el_postmeta.
// Taxonomy conditions are not supported: there are no terms.

class WP_Query {
	public $posts = [];
	public $post = null;
	public $post_count = 0;
	public $found_posts = 0;
	public $max_num_pages = 0;
	public $current_post = -1;
	public $in_the_loop = false;
	public $query_vars = [];
	public $query = [];

	public function __construct( $query = '' ) {
		if ( '' !== $query && [] !== $query ) {
			$this->query( $query );
		}
	}

	public function query( $query ) {
		$this->query = $this->query_vars = wp_parse_args( $query );

		return $this->get_posts();
	}

	public function get( $query_var, $default_value = '' ) {
		return $this->query_vars[ $query_var ] ?? $default_value;
	}

	public function set( $query_var, $value ) {
		$this->query_vars[ $query_var ] = $value;
	}

	public function get_posts() {
		$vars    = $this->query_vars;
		$builder = laravelementor_table( 'el_posts' );

		$id = (int) ( $vars['p'] ?? $vars['page_id'] ?? 0 );

		if ( $id ) {
			$builder->where( 'ID', $id );
		}

		$types = (array) ( $vars['post_type'] ?? ( $id ? 'any' : 'post' ) );

		if ( ! in_array( 'any', $types, true ) ) {
			$builder->whereIn( 'post_type', $types );
		}

		$status = $vars['post_status'] ?? ( $id ? 'any' : 'publish' );
		$status = is_string( $status ) ? array_map( 'trim', explode( ',', $status ) ) : (array) $status;

		if ( ! in_array( 'any', $status, true ) ) {
			$builder->whereIn( 'post_status', $status );
		}

		foreach ( [ 'post__in' => 'whereIn', 'post__not_in' => 'whereNotIn' ] as $var => $method ) {
			if ( ! empty( $vars[ $var ] ) ) {
				$builder->$method( 'ID', array_map( 'intval', (array) $vars[ $var ] ) );
			}
		}

		if ( isset( $vars['post_parent'] ) && '' !== $vars['post_parent'] ) {
			$builder->where( 'post_parent', (int) $vars['post_parent'] );
		}

		foreach ( [ 'name' => 'post_name', 'title' => 'post_title', 'author' => 'post_author' ] as $var => $column ) {
			if ( ! empty( $vars[ $var ] ) ) {
				$builder->where( $column, $vars[ $var ] );
			}
		}

		if ( ! empty( $vars['post_mime_type'] ) ) {
			$mimes = is_array( $vars['post_mime_type'] ) ? $vars['post_mime_type'] : explode( ',', $vars['post_mime_type'] );

			$builder->where( function ( $group ) use ( $mimes ) {
				foreach ( $mimes as $mime ) {
					// "image" and "image/*" mean every image type.
					$mime = str_replace( '*', '%', trim( $mime ) );
					$group->orWhere( 'post_mime_type', 'like', str_contains( $mime, '/' ) ? $mime : "{$mime}/%" );
				}
			} );
		}

		if ( ! empty( $vars['s'] ) ) {
			$like = '%' . $vars['s'] . '%';

			$builder->where( fn ( $group ) => $group->where( 'post_title', 'like', $like )->orWhere( 'post_excerpt', 'like', $like )->orWhere( 'post_content', 'like', $like ) );
		}

		$meta = (array) ( $vars['meta_query'] ?? [] );

		if ( ! empty( $vars['meta_key'] ) ) {
			$clause = [ 'key' => $vars['meta_key'] ];

			if ( isset( $vars['meta_value'] ) ) {
				$clause['value'] = $vars['meta_value'];
			}

			$meta[] = $clause;
		}

		if ( $meta ) {
			$this->where_meta( $builder, $meta );
		}

		$limit = (int) ( $vars['posts_per_page'] ?? $vars['numberposts'] ?? 10 );
		$limit = ! empty( $vars['nopaging'] ) ? -1 : $limit;
		$page  = max( 1, (int) ( $vars['paged'] ?? 1 ) );

		if ( empty( $vars['no_found_rows'] ) ) {
			$this->found_posts = ( clone $builder )->count();
		}

		$columns = [ 'ID' => 'ID', 'title' => 'post_title', 'date' => 'post_date', 'modified' => 'post_modified', 'menu_order' => 'menu_order', 'name' => 'post_name' ];
		$orderby = $vars['orderby'] ?? 'date';
		$orderby = is_array( $orderby ) ? $orderby : [ $orderby => $vars['order'] ?? 'DESC' ];

		foreach ( $orderby as $name => $direction ) {
			$builder->orderBy( $columns[ $name ] ?? 'post_date', 'ASC' === strtoupper( $direction ) ? 'asc' : 'desc' );
		}

		$builder->orderBy( 'ID', 'desc' );

		if ( $limit >= 0 ) {
			$builder->offset( isset( $vars['offset'] ) ? (int) $vars['offset'] : ( $page - 1 ) * $limit )->limit( $limit );
		}

		$ids    = array_map( 'intval', $builder->pluck( 'ID' )->all() );
		$fields = $vars['fields'] ?? '';

		$this->posts      = 'ids' === $fields ? $ids : array_values( array_filter( array_map( 'get_post', $ids ) ) );
		$this->post_count = count( $this->posts );

		if ( ! empty( $vars['no_found_rows'] ) ) {
			$this->found_posts = $this->post_count;
		}

		$this->max_num_pages = $limit > 0 ? (int) ceil( $this->found_posts / $limit ) : 1;
		$this->post          = $this->posts[0] ?? null;
		$this->current_post  = -1;

		return $this->posts;
	}

	private function where_meta( $builder, array $meta ) {
		$method = 'OR' === strtoupper( $meta['relation'] ?? 'AND' ) ? 'orWhere' : 'where';
		unset( $meta['relation'] );

		$builder->where( function ( $group ) use ( $meta, $method ) {
			foreach ( $meta as $clause ) {
				$group->$method( function ( $query ) use ( $clause ) {
					if ( ! isset( $clause['key'] ) && ! isset( $clause['value'] ) ) {
						$this->where_meta( $query, $clause );

						return;
					}

					$compare = strtoupper( $clause['compare'] ?? ( is_array( $clause['value'] ?? null ) ? 'IN' : '=' ) );
					$exists  = function ( $sub ) use ( $clause, $compare ) {
						$prefix = $sub->getConnection()->getTablePrefix();
						$sub->from( 'el_postmeta' )->whereRaw( "{$prefix}el_postmeta.post_id = {$prefix}el_posts.ID" );

						if ( isset( $clause['key'] ) ) {
							$sub->where( 'meta_key', $clause['key'] );
						}

						if ( ! isset( $clause['value'] ) || in_array( $compare, [ 'EXISTS', 'NOT EXISTS' ], true ) ) {
							return;
						}

						$values = (array) $clause['value'];

						match ( $compare ) {
							'IN', 'NOT IN'     => $sub->whereIn( 'meta_value', $values ),
							'LIKE', 'NOT LIKE' => $sub->where( 'meta_value', 'like', '%' . $values[0] . '%' ),
							default            => $sub->where( 'meta_value', '!=' === $compare ? '=' : $compare, $values[0] ),
						};
					};

					if ( in_array( $compare, [ 'NOT EXISTS', 'NOT IN', 'NOT LIKE', '!=' ], true ) ) {
						$query->whereNotExists( $exists );
					} else {
						$query->whereExists( $exists );
					}
				} );
			}
		} );
	}

	public function have_posts() {
		return $this->current_post + 1 < $this->post_count;
	}

	public function the_post() {
		$this->in_the_loop = true;
		$this->post        = $this->posts[ ++$this->current_post ];
		$GLOBALS['post']   = $this->post;
	}

	public function rewind_posts() {
		$this->current_post = -1;
	}
}
