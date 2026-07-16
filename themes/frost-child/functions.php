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
 * Register a custom block pattern category for child theme patterns.
 *
 * Must run before theme patterns are auto-registered (init priority 10).
 *
 * @link https://developer.wordpress.org/reference/functions/register_block_pattern_category/
 */
function frost_child_register_pattern_categories() {
	register_block_pattern_category(
		'frost-child',
		array( 'label' => __( 'Frost Child', 'frost-child' ) )
	);
}
add_action( 'init', 'frost_child_register_pattern_categories', 5 );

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
		// Frost Footer patterns (dark and light variants).
		"frost/footer-default-dark",
		"frost/footer-default",
		"frost/footer-mega-dark",
		"frost/footer-mega",
		"frost/footer-stacked-dark",
		"frost/footer-stacked",
		"frost/footer-three-columns-dark",
		"frost/footer-three-columns",
		"frost/footer-two-columns-dark",
		// Frost pricing patterns (dark and light variants).
		"frost/pricing-four-columns-dark",
		"frost/pricing-four-columns",
		"frost/pricing-three-columns-dark",
		"frost/pricing-three-columns",
		"frost/pricing-two-columns-dark",
		"frost/pricing-two-columns-main",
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

function frost_child_unregister_style_variations( $response, $handler, $request ) {
    // Only target the theme style *variations* list endpoint,
    // not the singular /themes/{stylesheet} endpoint (associative array).
    if ( ! preg_match( '#^/wp/v2/global-styles/themes/[^/]+/variations/?$#', $request->get_route() ) ) {
        return $response;
    }

    $data = $response instanceof WP_REST_Response ? $response->get_data() : $response;

    if ( ! is_array( $data ) || empty( $data ) ) {
        return $response;
    }

    // Titles as they appear in each style's theme.json ("title" field),
    // case-insensitive since that's the only reliable field here.
    $variations_to_remove = [
        'graphite', 'green', 'magenta', 'orange', 'purple', 'red', 'teal',
    ];

    $filtered = array_values(
        array_filter(
            $data,
            static function ( $variation ) use ( $variations_to_remove ) {
                $title = strtolower( (string) ( $variation['title'] ?? '' ) );
                return ! in_array( $title, $variations_to_remove, true );
            }
        )
    );

    if ( $response instanceof WP_REST_Response ) {
        $response->set_data( $filtered );
        return $response;
    }

    return $filtered;
}
add_filter( 'rest_request_after_callbacks', 'frost_child_unregister_style_variations', 10, 3 );