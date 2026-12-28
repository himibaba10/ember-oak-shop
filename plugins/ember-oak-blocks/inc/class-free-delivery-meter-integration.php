<?php
/**
 * The Free Delivery Meter's script, as WooCommerce's Cart block expects it.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

use Automattic\WooCommerce\Blocks\Integrations\IntegrationInterface;

defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce loads these scripts before the Cart block draws itself.
 */
class Free_Delivery_Meter_Integration implements IntegrationInterface {

	/**
	 * A unique name for this integration.
	 */
	public function get_name() {
		return 'ember-oak-free-delivery-meter';
	}

	/**
	 * Register the script. WooCommerce decides when to load it.
	 */
	public function initialize() {
		$asset = require dirname( __DIR__ ) . '/build/free-delivery-meter-view/index.asset.php';

		wp_register_script(
			'eo-free-delivery-meter',
			plugins_url( 'build/free-delivery-meter-view/index.js', __DIR__ ),
			array( ...$asset['dependencies'], 'wc-blocks-checkout', 'wc-blocks-data-store', 'wc-settings' ),
			$asset['version'],
			array( 'in_footer' => true )
		);
	}

	/**
	 * Scripts for the cart page.
	 */
	public function get_script_handles() {
		return array( 'eo-free-delivery-meter' );
	}

	/**
	 * Scripts for the editor. Ours is already loaded through block.json.
	 */
	public function get_editor_script_handles() {
		return array();
	}

	/**
	 * Data to pass from PHP to the script: the free delivery rule.
	 *
	 * This fetches the shipping methods; Free_Delivery_Rule decides. A shop with
	 * different amounts per zone would need to match the shopper's address.
	 */
	public function get_script_data() {
		$zones = \WC_Shipping_Zones::get_zones();

		$rule = Free_Delivery_Rule::from_methods(
			array_merge( ...array_column( $zones, 'shipping_methods' ) ),
			wc_get_price_decimals(),
			'wc_format_decimal'
		);

		// WooCommerce counts tax towards the minimum when the cart shows it.
		$rule['includesTax'] = wc_tax_enabled() && 'incl' === get_option( 'woocommerce_tax_display_cart' );

		return $rule;
	}
}
