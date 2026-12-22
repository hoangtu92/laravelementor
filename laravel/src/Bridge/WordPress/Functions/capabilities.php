<?php

// Written for Laravel: see LaravElementor\Support\Access.

function current_user_can( $capability, ...$args ) {
	return \LaravElementor\Support\Access::allows( (string) $capability );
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
