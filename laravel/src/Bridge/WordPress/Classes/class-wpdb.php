<?php

// Written for Laravel: WordPress's $wpdb over a Laravel database connection.
// Raw SQL written for MySQL is passed through unchanged.

use Illuminate\Support\Facades\DB;

class wpdb {
	public $prefix;
	public $base_prefix;
	public $posts;
	public $postmeta;
	public $options;
	public $users = 'users';
	public $usermeta;
	public $terms;
	public $termmeta;
	public $term_taxonomy;
	public $term_relationships;
	public $comments;
	public $sitemeta;
	public $insert_id = 0;
	public $rows_affected = 0;
	public $last_error = '';
	public $last_result = [];

	public function __construct() {
		$this->prefix = $this->base_prefix = $this->connection()->getTablePrefix() . 'el_';

		foreach ( [ 'posts', 'postmeta', 'options', 'usermeta', 'terms', 'termmeta', 'term_taxonomy', 'term_relationships', 'comments', 'sitemeta' ] as $table ) {
			$this->$table = $this->prefix . $table;
		}
	}

	private function connection() {
		return DB::connection( config( 'elementor.connection' ) );
	}

	public function get_blog_prefix( $blog_id = null ) {
		return $this->prefix;
	}

	public function get_charset_collate() {
		return '';
	}

	public function hide_errors() {
		return false;
	}

	public function suppress_errors( $suppress = true ) {
		return false;
	}

	public function prepare( $query, ...$args ) {
		if ( 1 === count( $args ) && is_array( $args[0] ) ) {
			$args = $args[0];
		}

		$args  = array_values( $args );
		$query = str_replace( [ "'%s'", '"%s"' ], '%s', $query );
		$next  = 0;

		return preg_replace_callback( '/%(%|(?:(\d+)\$)?([dfsFi]))/', function ( $match ) use ( $args, &$next ) {
			if ( '%' === $match[1] ) {
				return '%';
			}

			$index = '' !== $match[2] ? (int) $match[2] - 1 : $next++;

			if ( ! array_key_exists( $index, $args ) ) {
				throw new InvalidArgumentException( 'wpdb::prepare: more placeholders than values.' );
			}

			$value = $args[ $index ];

			return match ( $match[3] ) {
				'd'      => (string) (int) $value,
				'f', 'F' => sprintf( '%F', (float) $value ),
				'i'      => $this->connection()->getQueryGrammar()->wrap( (string) $value ),
				default  => $this->connection()->getPdo()->quote( (string) $value ),
			};
		}, $query );
	}

	public function esc_like( $text ) {
		return addcslashes( $text, '_%\\' );
	}

	public function get_results( $query = null, $output = 'OBJECT' ) {
		$rows              = null === $query ? $this->last_result : $this->select( $query );
		$this->last_result = $rows;

		if ( 'ARRAY_A' === $output ) {
			return array_map( fn ( $row ) => (array) $row, $rows );
		}

		if ( 'ARRAY_N' === $output ) {
			return array_map( fn ( $row ) => array_values( (array) $row ), $rows );
		}

		if ( 'OBJECT_K' === $output ) {
			$keyed = [];

			foreach ( $rows as $row ) {
				$keyed[ array_values( (array) $row )[0] ] ??= $row;
			}

			return $keyed;
		}

		return $rows;
	}

	private function select( $query ) {
		// MySQL's table check, answered for any database.
		if ( preg_match( '/^\s*SHOW\s+TABLES\s+LIKE\s+\'(.*)\'\s*$/i', $query, $match ) ) {
			$table  = stripslashes( $match[1] );
			$schema = $this->connection()->getSchemaBuilder();
			$prefix = $this->connection()->getTablePrefix();

			return $schema->hasTable( substr( $table, strlen( $prefix ) ) ) ? [ (object) [ 'name' => $table ] ] : [];
		}

		return $this->connection()->select( $query );
	}

	public function get_row( $query = null, $output = 'OBJECT', $y = 0 ) {
		return $this->get_results( $query, $output )[ $y ] ?? null;
	}

	public function get_col( $query = null, $x = 0 ) {
		return array_map( fn ( $row ) => array_values( (array) $row )[ $x ] ?? null, $this->get_results( $query ) );
	}

	public function get_var( $query = null, $x = 0, $y = 0 ) {
		return $this->get_col( $query, $x )[ $y ] ?? null;
	}

	public function query( $query ) {
		$verb = strtolower( strtok( ltrim( $query ), " \n\t(" ) );

		if ( in_array( $verb, [ 'select', 'show' ], true ) ) {
			return count( $this->get_results( $query ) );
		}

		if ( in_array( $verb, [ 'insert', 'replace' ], true ) ) {
			$this->connection()->insert( $query );
			$this->insert_id = (int) $this->connection()->getPdo()->lastInsertId();

			return $this->rows_affected = 1;
		}

		return $this->rows_affected = $this->connection()->affectingStatement( $query );
	}

	public function insert( $table, $data, $format = null ) {
		$this->insert_id = (int) $this->table( $table )->insertGetId( $data );

		return 1;
	}

	public function update( $table, $data, $where, $format = null, $where_format = null ) {
		return $this->table( $table )->where( $where )->update( $data );
	}

	public function delete( $table, $where, $where_format = null ) {
		return $this->table( $table )->where( $where )->delete();
	}

	// Our table names already carry the connection prefix, which the query builder adds itself.
	private function table( $table ) {
		return $this->connection()->table( substr( $table, strlen( $this->connection()->getTablePrefix() ) ) );
	}
}
