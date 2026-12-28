<?php
/**
 * Loads the script that lets shoppers remove an item on the checkout page.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Load the script on pages that hold the Checkout block, and nowhere else.
 */
function eo_enqueue_checkout_remove() {
	if ( ! has_block( 'woocommerce/checkout' ) ) {
		return;
	}

	// The build writes this file: the scripts ours needs, and a version.
	$asset = require dirname( __DIR__ ) . '/build/checkout-remove/index.asset.php';

	wp_enqueue_script(
		'eo-checkout-remove',
		plugins_url( 'build/checkout-remove/index.js', __DIR__ ),
		array( ...$asset['dependencies'], 'wc-blocks-checkout', 'wc-blocks-data-store' ),
		$asset['version'],
		array( 'in_footer' => true )
	);

	wp_enqueue_style(
		'eo-checkout-remove',
		plugins_url( 'build/checkout-remove/style-index.css', __DIR__ ),
		array(),
		$asset['version']
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\eo_enqueue_checkout_remove' );
