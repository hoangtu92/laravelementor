<?php

// Written for Laravel. The signed-in user of the app's default guard.

class WP_User {
	public $ID = 0;
	public $roles = [];
	public $caps = [];
	public $allcaps = [];
	public $user_email = '';
	public $display_name = '';

	public function __construct() {
		$user = auth()->user();

		if ( $user ) {
			$this->ID           = (int) $user->getAuthIdentifier();
			$this->user_email   = (string) ( $user->email ?? '' );
			$this->display_name = (string) ( $user->name ?? '' );
		}
	}

	public function exists() {
		return $this->ID > 0;
	}

	public function has_cap( $cap, ...$args ) {
		return current_user_can( $cap, ...$args );
	}
}
