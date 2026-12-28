<?php
/**
 * Delivery choices in the basket and checkout.
 *
 * This is a shop rule, not a look, so it lives in the plugin and keeps working
 * if the theme changes.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * When free delivery applies, stop offering the paid delivery beside it.
 *
 * @param array $rates The delivery choices for one package, keyed by rate ID.
 * @return array
 */
function eo_hide_paid_delivery( $rates ) {
	$methods = array_map(
		static function ( $rate ) {
			return $rate->get_method_id();
		},
		$rates
	);

	if ( ! in_array( 'free_shipping', $methods, true ) ) {
		return $rates;
	}

	return array_filter(
		$rates,
		static function ( $rate ) {
			return 'flat_rate' !== $rate->get_method_id();
		}
	);
}
add_filter( 'woocommerce_package_rates', __NAMESPACE__ . '\\eo_hide_paid_delivery' );
