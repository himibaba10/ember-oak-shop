<?php
/**
 * Theme functions for Ember & Oak.
 *
 * @package ember-oak
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load stylesheets only on pages that render the block they style.
 */
function eo_enqueue_block_styles() {
	wp_enqueue_block_style(
		'core/navigation',
		array(
			'handle' => 'eo-header',
			'src'    => get_theme_file_uri( 'assets/css/header.css' ),
			'path'   => get_theme_file_path( 'assets/css/header.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/button',
		array(
			'handle' => 'eo-button',
			'src'    => get_theme_file_uri( 'assets/css/button.css' ),
			'path'   => get_theme_file_path( 'assets/css/button.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/image',
		array(
			'handle' => 'eo-hero',
			'src'    => get_theme_file_uri( 'assets/css/hero.css' ),
			'path'   => get_theme_file_path( 'assets/css/hero.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/group',
		array(
			'handle' => 'eo-scents',
			'src'    => get_theme_file_uri( 'assets/css/scents.css' ),
			'path'   => get_theme_file_path( 'assets/css/scents.css' ),
		)
	);
}
add_action( 'init', 'eo_enqueue_block_styles' );

/**
 * Ask the browser to fetch the large centre photo of the hero first.
 *
 * @param string $content Rendered Image block.
 * @param array  $block   Parsed block data.
 * @return string
 */
function eo_prioritise_hero_image( $content, $block ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'eo-arch--3' ) ) {
		return $content;
	}

	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag( 'img' ) ) {
		$tags->set_attribute( 'fetchpriority', 'high' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'eo_prioritise_hero_image', 10, 2 );
