<?php
/**
 * Tests for the free delivery rule.
 *
 * @package EmberOak
 */

use EmberOak\Blocks\Free_Delivery_Rule;
use PHPUnit\Framework\TestCase;

/**
 * Each test sets up some shipping methods, asks the rule, and checks the answer.
 */
final class FreeDeliveryRuleTest extends TestCase {

	/**
	 * A stand-in for a WooCommerce shipping method: free over $60 unless changed.
	 *
	 * @param array $changes Properties to change.
	 */
	private function method( array $changes = array() ): object {
		return (object) array_merge(
			array(
				'id'               => 'free_shipping',
				'enabled'          => 'yes',
				'requires'         => 'min_amount',
				'min_amount'       => '60',
				'ignore_discounts' => 'no',
			),
			$changes
		);
	}

	public function test_the_minimum_becomes_the_target_in_cents(): void {
		$rule = Free_Delivery_Rule::from_methods( array( $this->method() ), 2 );

		$this->assertSame(
			array(
				'threshold'       => 6000,
				'ignoreDiscounts' => false,
			),
			$rule
		);
	}

	public function test_a_switched_off_method_gives_no_target(): void {
		$methods = array( $this->method( array( 'enabled' => 'no' ) ) );

		$this->assertSame( 0, Free_Delivery_Rule::from_methods( $methods, 2 )['threshold'] );
	}

	public function test_a_method_that_also_needs_a_coupon_is_skipped(): void {
		$methods = array(
			$this->method( array( 'requires' => 'both', 'min_amount' => '40' ) ),
			$this->method( array( 'requires' => 'either', 'min_amount' => '75' ) ),
		);

		$this->assertSame( 7500, Free_Delivery_Rule::from_methods( $methods, 2 )['threshold'] );
	}

	public function test_it_says_when_discounts_are_ignored(): void {
		$methods = array( $this->method( array( 'ignore_discounts' => 'yes' ) ) );

		$this->assertTrue( Free_Delivery_Rule::from_methods( $methods, 2 )['ignoreDiscounts'] );
	}

	public function test_no_free_shipping_gives_no_target(): void {
		$methods = array( $this->method( array( 'id' => 'flat_rate' ) ) );

		$this->assertSame( array( 'threshold' => 0 ), Free_Delivery_Rule::from_methods( $methods, 2 ) );
	}
}
