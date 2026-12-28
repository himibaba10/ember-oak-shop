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
