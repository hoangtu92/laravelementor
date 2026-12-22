<?php

// Copied from WordPress wp-includes/script-loader.php by tools/port_wp.py. GPL-2.0-or-later.

if ( ! function_exists( 'wp_print_footer_scripts' ) ) {
/**
 * Hooks to print the scripts and styles in the footer.
 *
 * @since 2.8.0
 */
function wp_print_footer_scripts() {
	/**
	 * Fires when footer scripts are printed.
	 *
	 * @since 2.8.0
	 */
	do_action( 'wp_print_footer_scripts' );
}
}

if ( ! function_exists( 'wp_print_head_scripts' ) ) {
/**
 * Prints the script queue in the HTML head on the front end.
 *
 * Postpones the scripts that were queued for the footer.
 * wp_print_footer_scripts() is called in the footer to print these scripts.
 *
 * @since 2.8.0
 *
 * @global WP_Scripts $wp_scripts
 *
 * @return string[] Handles of the scripts that were printed.
 */
function wp_print_head_scripts() {
	global $wp_scripts;

	if ( ! did_action( 'wp_print_scripts' ) ) {
		/** This action is documented in wp-includes/functions.wp-scripts.php */
		do_action( 'wp_print_scripts' );
	}

	if ( ! ( $wp_scripts instanceof WP_Scripts ) ) {
		return array(); // No need to run if nothing is queued.
	}

	return print_head_scripts();
}
}

if ( ! function_exists( 'print_head_scripts' ) ) {
/**
 * Prints the script queue in the HTML head on admin pages.
 *
 * Postpones the scripts that were queued for the footer.
 * print_footer_scripts() is called in the footer to print these scripts.
 *
 * @since 2.8.0
 *
 * @see wp_print_scripts()
 *
 * @return string[] Handles of the scripts that were printed.
 */
function print_head_scripts() {
	if ( ! did_action( 'wp_print_scripts' ) ) {
		/** This action is documented in wp-includes/functions.wp-scripts.php */
		do_action( 'wp_print_scripts' );
	}

	$wp_scripts = wp_scripts();
	$wp_scripts->do_head_items();

	/**
	 * Filters whether to print the head scripts.
	 *
	 * @since 2.8.0
	 * @deprecated 7.2.0 Scripts are no longer concatenated, so there is nothing for this filter to control.
	 *
	 * @param bool $print Whether to print the head scripts. Default true.
	 */
	apply_filters_deprecated( 'print_head_scripts', array( true ), '7.2.0' );

	$wp_scripts->reset();
	return $wp_scripts->done;
}
}

if ( ! function_exists( 'wp_get_script_tag' ) ) {
/**
 * Formats `<script>` loader tags.
 *
 * It is possible to inject attributes in the `<script>` tag via the {@see 'wp_script_attributes'} filter.
 * Automatically injects type attribute if needed.
 *
 * @since 5.7.0
 *
 * @param array<string, string|bool> $attributes Key-value pairs representing `<script>` tag attributes.
 * @return string String containing `<script>` opening and closing tags.
 *
 * @phpstan-return non-falsy-string
 */
function wp_get_script_tag( $attributes ) {
	/**
	 * Filters attributes to be added to a script tag.
	 *
	 * @since 5.7.0
	 *
	 * @param array $attributes Key-value pairs representing `<script>` tag attributes.
	 *                          Only the attribute name is added to the `<script>` tag for
	 *                          entries with a boolean value, and that are true.
	 */
	$attributes = apply_filters( 'wp_script_attributes', $attributes );

	$processor = new WP_HTML_Tag_Processor( '<script></script>' );
	$processor->next_tag();
	foreach ( $attributes as $name => $value ) {
		/*
		 * Lexical variations of an attribute name may represent the
		 * same attribute in HTML, therefore it’s possible that the
		 * input array might contain duplicate attributes even though
		 * it’s keyed on their name. Calling code should rewrite an
		 * attribute’s value rather than sending a duplicate attribute.
		 *
		 * Example:
		 *
		 *     array( 'id' => 'main', 'ID' => 'nav' )
		 *
		 * In this example, there are two keys both describing the `id`
		 * attribute. PHP array iteration is in key-insertion order so
		 * the 'id' value will be set in the SCRIPT tag.
		 */
		if ( null !== $processor->get_attribute( $name ) ) {
			continue;
		}

		$processor->set_attribute( $name, $value ?? true );
	}
	return "{$processor->get_updated_html()}\n";
}
}

if ( ! function_exists( 'print_footer_scripts' ) ) {
/**
 * Prints the scripts that were queued for the footer or too late for the HTML head.
 *
 * @since 2.8.0
 *
 * @global WP_Scripts $wp_scripts
 *
 * @return string[] Handles of the scripts that were printed.
 */
function print_footer_scripts() {
	global $wp_scripts;

	if ( ! ( $wp_scripts instanceof WP_Scripts ) ) {
		return array(); // No need to run if not instantiated.
	}
	$wp_scripts->do_footer_items();

	/**
	 * Filters whether to print the footer scripts.
	 *
	 * @since 2.8.0
	 * @deprecated 7.2.0 Scripts are no longer concatenated, so there is nothing for this filter to control.
	 *
	 * @param bool $print Whether to print the footer scripts. Default true.
	 */
	apply_filters_deprecated( 'print_footer_scripts', array( true ), '7.2.0' );

	$wp_scripts->reset();
	return $wp_scripts->done;
}
}

if ( ! function_exists( 'wp_get_inline_script_tag' ) ) {
/**
 * Constructs an inline script tag.
 *
 * It is possible to inject attributes in the `<script>` tag via the {@see 'wp_inline_script_attributes'} filter.
 *
 * If the `$data` is unsafe to embed in a `<script>` tag, an empty script tag with the provided
 * attributes will be returned. JavaScript and JSON contents can be escaped, so this is only likely
 * to be a problem with unusual content types.
 *
 * Example:
 *
 *     // The dangerous JavaScript in this example will be safely escaped.
 *     // A string with the script tag and the desired contents will be returned.
 *     wp_get_inline_script_tag( 'console.log( "</script>" );' );
 *
 *     // This data is unsafe and `text/plain` cannot be escaped.
 *     // The following will return `""` to indicate failure:
 *     wp_get_inline_script_tag( '</script>', array( 'type' => 'text/plain' ) );
 *
 * @since 5.7.0
 * @since 7.0.0 Returns an empty string if the data cannot be safely embedded in a script tag.
 *
 * @param string                     $data       Data for script tag: JavaScript, importmap, speculationrules, etc.
 * @param array<string, string|bool> $attributes Optional. Key-value pairs representing `<script>` tag attributes.
 * @return string HTML script tag containing the provided $data or the empty string `""` if the data cannot be safely embedded in a script tag.
 */
function wp_get_inline_script_tag( $data, $attributes = array() ) {
	$data = "\n" . trim( $data, "\n\r " ) . "\n";

	/**
	 * Filters attributes to be added to a script tag.
	 *
	 * Escaping and normalization can make the text a browser parses from the printed tag differ
	 * from `$data`. A callback that needs that text, such as one computing a CSP hash, can set
	 * `$data` as the modifiable text of a SCRIPT tag in a `WP_HTML_Tag_Processor` with the
	 * filtered attributes applied and then read {@see WP_HTML_Tag_Processor::get_modifiable_text()},
	 * at a late priority so that the attributes are final.
	 *
	 * @since 5.7.0
	 *
	 * @param array<string, string|bool> $attributes Key-value pairs representing `<script>` tag attributes.
	 *                                               Only the attribute name is added to the `<script>` tag for
	 *                                               entries with a boolean value, and that are true.
	 * @param string                     $data       Inline data.
	 */
	$attributes = apply_filters( 'wp_inline_script_attributes', $attributes, $data );

	$processor = new WP_HTML_Tag_Processor( '<script></script>' );
	$processor->next_tag();
	foreach ( $attributes as $name => $value ) {
		/*
		 * Lexical variations of an attribute name may represent the
		 * same attribute in HTML, therefore it’s possible that the
		 * input array might contain duplicate attributes even though
		 * it’s keyed on their name. Calling code should rewrite an
		 * attribute’s value rather than sending a duplicate attribute.
		 *
		 * Example:
		 *
		 *     array( 'id' => 'main', 'ID' => 'nav' )
		 *
		 * In this example, there are two keys both describing the `id`
		 * attribute. PHP array iteration is in key-insertion order so
		 * the 'id' value will be set in the SCRIPT tag.
		 */
		if ( null !== $processor->get_attribute( $name ) ) {
			continue;
		}

		$processor->set_attribute( $name, $value ?? true );
	}

	if ( ! $processor->set_modifiable_text( $data ) ) {
		return '';
	}

	return "{$processor->get_updated_html()}\n";
}
}
