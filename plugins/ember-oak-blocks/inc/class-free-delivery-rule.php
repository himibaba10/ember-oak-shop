<?php
/**
 * Decides which free delivery target the shop promises.
 *
 * It only looks at what it is given, so it can be tested without WordPress.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * The free delivery rule.
 */
final class Free_Delivery_Rule {

	/**
	 * Takes the first free shipping method with a minimum amount.
	 *
	 * @param object[]      $methods   Shipping methods, as WooCommerce describes them.
	 * @param int           $decimals  Decimal places the currency has.
	 * @param callable|null $to_number Reads a typed amount; plain floatval() if not given.
	 * @return array The target in cents, or 0 when there is none.
	 */
	public static function from_methods( array $methods, int $decimals, ?callable $to_number = null ): array {
		foreach ( $methods as $method ) {
			// "either" also allows a coupon; "both" needs one, so skip it.
			if (
				'free_shipping' === $method->id
				&& 'yes' === $method->enabled
				&& in_array( $method->requires, array( 'min_amount', 'either' ), true )
			) {
				$minimum = (float) ( $to_number ?? 'floatval' )( $method->min_amount );

				return array(
					// In cents, like the cart totals.
					'threshold'       => (int) round( $minimum * 10 ** $decimals ),
					'ignoreDiscounts' => 'yes' === $method->ignore_discounts,
				);
			}
		}

		return array( 'threshold' => 0 );
	}
}
