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
	 * Takes the first free shipping method with a minimum amount. A shop with
	 * different amounts per zone would need to match the shopper's address.
	 */
	public function get_script_data() {
		foreach ( \WC_Shipping_Zones::get_zones() as $zone ) {
			foreach ( $zone['shipping_methods'] as $method ) {
				// "either" also allows a coupon; "both" needs one, so skip it.
				if (
					'free_shipping' === $method->id
					&& 'yes' === $method->enabled
					&& in_array( $method->requires, array( 'min_amount', 'either' ), true )
				) {
					$minimum = (float) wc_format_decimal( $method->min_amount );

					return array(
						// In cents, like the cart totals.
						'threshold'       => (int) round( $minimum * 10 ** wc_get_price_decimals() ),
						'ignoreDiscounts' => 'yes' === $method->ignore_discounts,
					);
				}
			}
		}

		return array( 'threshold' => 0 );
	}
}
