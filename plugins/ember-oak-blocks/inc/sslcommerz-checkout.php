<?php
/**
 * Connects SSLCommerz to WooCommerce's Checkout block.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Add our class to WooCommerce's list of block payment methods.
 *
 * @param object $registry WooCommerce's list.
 */
function eo_register_sslcommerz_payment( $registry ) {
	// Without the SSLCommerz plugin there is nothing to connect.
	if ( ! class_exists( 'WC_sslcommerz' ) ) {
		return;
	}

	require_once __DIR__ . '/class-sslcommerz-blocks-payment.php';

	$registry->register( new SSLCommerz_Blocks_Payment() );
}
add_action( 'woocommerce_blocks_payment_method_type_registration', __NAMESPACE__ . '\\eo_register_sslcommerz_payment' );

/**
 * Load the redirect fix, only on the page that sends shoppers to SSLCommerz.
 */
function eo_enqueue_sslcommerz_redirect() {
	if ( ! is_wc_endpoint_url( 'order-pay' ) ) {
		return;
	}

	$file = 'assets/js/sslcommerz-redirect.js';

	wp_enqueue_script(
		'eo-sslcommerz-redirect',
		plugins_url( $file, __DIR__ ),
		array(),
		(string) filemtime( dirname( __DIR__ ) . '/' . $file ),
		true
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\eo_enqueue_sslcommerz_redirect' );
