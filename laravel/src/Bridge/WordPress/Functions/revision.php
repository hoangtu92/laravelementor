<?php

// Written for Laravel. No revisions yet.

function wp_is_post_revision( $post ) {
	return false;
}

function wp_is_post_autosave( $post ) {
	return false;
}

function wp_get_post_autosave( $post_id, $user_id = 0 ) {
	return false;
}

function wp_get_post_revisions( $post = 0, $args = null ) {
	return [];
}
