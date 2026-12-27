<?php
/**
 * Block bindings sources.
 *
 * @package ember-oak
 */

defined( 'ABSPATH' ) || exit;

/**
 * The copyright line, with the current year.
 *
 * @return string
 */
function eo_get_copyright() {
	return sprintf(
		/* translators: %s: current year. */
		esc_html__( '© %s Ember & Oak. A fictional brand, made for a design exercise.', 'ember-oak' ),
		wp_date( 'Y' )
	);
}

/**
 * Register the block bindings source used by the footer pattern.
 */
function eo_register_block_bindings() {
	register_block_bindings_source(
		'ember-oak/copyright',
		array(
			'label'              => __( 'Copyright line', 'ember-oak' ),
			'get_value_callback' => 'eo_get_copyright',
		)
	);
}
add_action( 'init', 'eo_register_block_bindings' );
