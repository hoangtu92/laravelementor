<?php

// Written for Laravel. Nobody may do anything until the editor maps these to Gate.

function current_user_can( $capability, ...$args ) {
	return false;
}

function user_can( $user, $capability, ...$args ) {
	return false;
}

function get_role( $role ) {
	return null;
}

function is_super_admin( $user_id = false ) {
	return false;
}
