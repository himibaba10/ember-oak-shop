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
}
add_action( 'init', 'eo_enqueue_block_styles' );
