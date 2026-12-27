<?php
/**
 * Burn time and scent notes, two extra fields on every product.
 *
 * They live in the plugin, not the theme, so the data keeps working if the
 * theme changes.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Show the two fields in the product editor, under Product data > General.
 */
function eo_show_product_fields() {
	echo '<div class="options_group">';

	woocommerce_wp_text_input(
		array(
			'id'                => '_eo_burn_time',
			'label'             => __( 'Burn time (hours)', 'ember-oak' ),
			'type'              => 'number',
			'custom_attributes' => array(
				'min'  => '1',
				'step' => '1',
			),
		)
	);

	woocommerce_wp_text_input(
		array(
			'id'          => '_eo_scent_notes',
			'label'       => __( 'Scent notes', 'ember-oak' ),
			'placeholder' => __( 'Cedar, Smoke, Vanilla', 'ember-oak' ),
			'desc_tip'    => true,
			'description' => __( 'Separate the notes with commas.', 'ember-oak' ),
		)
	);

	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', __NAMESPACE__ . '\eo_show_product_fields' );

/**
 * Clean and store what was typed. WooCommerce has already checked the nonce
 * and the user's permission before this hook runs, and saves the product after.
 *
 * @param \WC_Product $product The product being saved.
 */
function eo_save_product_fields( $product ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	if ( isset( $_POST['_eo_burn_time'] ) ) {
		$hours = absint( wp_unslash( $_POST['_eo_burn_time'] ) );
		$product->update_meta_data( '_eo_burn_time', $hours ? $hours : '' );
	}

	if ( isset( $_POST['_eo_scent_notes'] ) ) {
		$notes = sanitize_text_field( wp_unslash( $_POST['_eo_scent_notes'] ) );
		$product->update_meta_data( '_eo_scent_notes', $notes );
	}
	// phpcs:enable WordPress.Security.NonceVerification.Missing
}
add_action( 'woocommerce_admin_process_product_object', __NAMESPACE__ . '\eo_save_product_fields' );

/**
 * Tell WordPress about the fields, so blocks can read them.
 */
function eo_register_product_meta() {
	$fields = array(
		'_eo_burn_time'   => array( 'integer', 'absint' ),
		'_eo_scent_notes' => array( 'string', 'sanitize_text_field' ),
	);

	foreach ( $fields as $key => list( $type, $sanitize ) ) {
		register_post_meta(
			'product',
			$key,
			array(
				'type'              => $type,
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => $sanitize,
				// Names starting with "_" are protected, so say who may edit.
				'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\eo_register_product_meta' );
