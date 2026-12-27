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
 * The intro line of the shop: a category's own description, or our default.
 *
 * @return string
 */
function eo_get_shop_intro() {
	$description = is_tax( 'product_cat' ) ? wp_strip_all_tags( term_description() ) : '';

	if ( '' !== trim( $description ) ) {
		return esc_html( $description );
	}

	return esc_html__( 'Soy wax, cotton wicks, poured by hand. Pick a mood and light it tonight.', 'ember-oak' );
}

/**
 * Register our block bindings sources.
 */
function eo_register_block_bindings() {
	register_block_bindings_source(
		'ember-oak/copyright',
		array(
			'label'              => __( 'Copyright line', 'ember-oak' ),
			'get_value_callback' => 'eo_get_copyright',
		)
	);

	register_block_bindings_source(
		'ember-oak/shop-intro',
		array(
			'label'              => __( 'Shop intro', 'ember-oak' ),
			'get_value_callback' => 'eo_get_shop_intro',
		)
	);
}
add_action( 'init', 'eo_register_block_bindings' );
