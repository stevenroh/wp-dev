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

/**
 * Unregister selected parent (Frost) block patterns.
 *
 * Frost registers patterns via files in its `patterns/` directory, auto-registered
 * by core at `init` (priority 10). Pull each pattern's slug from the file header
 * (`Slug: frost/<name>`) and list it here to remove it from the inserter.
 *
 * @link https://developer.wordpress.org/reference/functions/unregister_pattern/
 */
function frost_child_unregister_patterns() {
	$patterns = array(
		// 'frost/cta-button-dark',
		// 'frost/cta-stacked-dark',
		// 'frost/cta-button',
		// 'frost/hero-one-column',
		// 'frost/posts-grid',
	);

	$registry = WP_Block_Patterns_Registry::get_instance();

	foreach ( $patterns as $slug ) {
		if ( $registry->is_registered( $slug ) ) {
			// echo 'Unregistering pattern: ' . esc_html( $slug ) . '<br>';
			// die();
			$registry->unregister( $slug );
		}
	}
}
add_action( 'init', 'frost_child_unregister_patterns', 100 );

/**
 * Unregister selected blocks.
 *
 * The parent child framework may register blocks via block.json or
 * register_block_type(). Add their slugs here to disable them.
 *
 * @link https://developer.wordpress.org/reference/functions/unregister_block_type/
 */
function frost_child_unregister_blocks() {
	$blocks = array(
		'demo-block/demo-block',
		// 'frost/block-name',
	);

	$block_registry = WP_Block_Type_Registry::get_instance();

	foreach ( $blocks as $name ) {
		if ( $block_registry->is_registered( $name ) ) {
			$block_registry->unregister( $name );
		}
	}
}
add_action( 'init', 'frost_child_unregister_blocks', 100 );