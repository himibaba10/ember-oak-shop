<?php
/**
 * Tells the block checkout about the SSLCommerz gateway.
 *
 * The SSLCommerz plugin still takes the payment. This only introduces it.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

defined( 'ABSPATH' ) || exit;

/**
 * SSLCommerz as a block checkout payment method.
 */
final class SSLCommerz_Blocks_Payment extends AbstractPaymentMethodType {

	/**
	 * The same id as the gateway, so WooCommerce matches the two.
	 *
	 * @var string
	 */
	protected $name = 'sslcommerz';

	/**
	 * Read the gateway's saved settings.
	 */
	public function initialize() {
		$this->settings = get_option( 'woocommerce_sslcommerz_settings', array() );
	}

	/**
	 * Offer it only when it is switched on.
	 */
	public function is_active() {
		return 'yes' === $this->get_setting( 'enabled' );
	}

	/**
	 * Register our checkout script and hand WooCommerce its name.
	 */
	public function get_payment_method_script_handles() {
		$folder = dirname( __DIR__ );
		// Written by the build: the script's version and what it imports.
		$asset = require $folder . '/build/sslcommerz-checkout/index.asset.php';

		wp_register_script(
			'eo-sslcommerz-checkout',
			plugins_url( 'build/sslcommerz-checkout/index.js', __DIR__ ),
			array_merge( $asset['dependencies'], array( 'wc-blocks-registry', 'wc-settings' ) ),
			$asset['version'],
			true
		);

		return array( 'eo-sslcommerz-checkout' );
	}

	/**
	 * What the browser gets. Anyone can read this, so never add the store
	 * ID or password.
	 */
	public function get_payment_method_data() {
		return array(
			'title'       => $this->get_setting( 'title' ),
			'description' => $this->get_setting( 'description' ),
			'supports'    => array( 'products' ),
		);
	}
}
