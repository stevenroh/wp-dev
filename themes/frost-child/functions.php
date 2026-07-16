<?php
/**
 * Frost Child theme functions.
 *
 * @package Frost_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue parent and child theme stylesheets.
 *
 * The parent "Frost" theme is a block theme and registers its own styles via
 * wp_enqueue_style_editor_style() / theme.json. We also pull the parent's
 * style.css for any classic CSS it ships, plus this child's stylesheet.
 */
function frost_child_enqueue_styles() {
	$parent_style_handle = 'frost-style';

	// Parent theme stylesheet.
	wp_enqueue_style(
		$parent_style_handle,
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( 'frost' )->get( 'Version' )
	);

	// Child theme stylesheet (depends on parent so it can cascade overrides).
	wp_enqueue_style(
		'frost-child-style',
		get_stylesheet_uri(),
		array( $parent_style_handle ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'frost_child_enqueue_styles' );