<?php
/**
 * The page shown after an order is placed.
 *
 * @package ember-oak
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether this is a fresh, successful order. WooCommerce runs the same filters
 * for cancelled, refunded and failed orders, which keep its own words.
 *
 * @param WC_Order|null $order The order, if WooCommerce passes one.
 * @return bool
 */
function eo_is_new_order( $order ) {
	return $order instanceof WC_Order
		&& ! $order->has_status( array( 'cancelled', 'refunded', 'completed', 'failed' ) );
}

/**
 * A friendlier heading, with the arch and tick above it.
 *
 * @param string        $title WooCommerce's heading.
 * @param WC_Order|null $order The order.
 * @return string
 */
function eo_order_received_title( $title, $order = null ) {
	if ( ! eo_is_new_order( $order ) ) {
		return $title;
	}

	// The tick is decoration, so screen readers skip it.
	return '<span class="eo-order-tick" aria-hidden="true">&#10003;</span>'
		. esc_html__( 'Thank you for your order', 'ember-oak' );
}
add_filter( 'woocommerce_thankyou_order_received_title', 'eo_order_received_title', 10, 2 );

/**
 * Say what happens next.
 *
 * @param string        $text  WooCommerce's message.
 * @param WC_Order|null $order The order.
 * @return string
 */
function eo_order_received_text( $text, $order = null ) {
	if ( ! eo_is_new_order( $order ) ) {
		return $text;
	}

	return esc_html__( 'We will pour, pack and send it.', 'ember-oak' );
}
add_filter( 'woocommerce_thankyou_order_received_text', 'eo_order_received_text', 10, 2 );

/**
 * Don't ask for cash for an order that was cancelled or failed.
 *
 * @param int $order_id The order's ID.
 */
function eo_hide_cash_instructions( $order_id ) {
	$order = wc_get_order( $order_id );

	if ( ! $order || ! $order->has_status( array( 'cancelled', 'failed' ) ) ) {
		return;
	}

	$gateways = WC()->payment_gateways()->payment_gateways();

	if ( isset( $gateways['cod'] ) ) {
		remove_action( 'woocommerce_thankyou_cod', array( $gateways['cod'], 'thankyou_page' ) );
	}
}
// Priority 1, so it runs before the gateway prints at 10.
add_action( 'woocommerce_thankyou_cod', 'eo_hide_cash_instructions', 1 );
