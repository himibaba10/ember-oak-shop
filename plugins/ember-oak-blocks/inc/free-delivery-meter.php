<?php
/**
 * Connects the Free Delivery Meter to WooCommerce's Cart block.
 *
 * @package EmberOak
 */

namespace EmberOak\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Have WooCommerce mark our block with its name, so the cart page can find it.
 *
 * WooCommerce calls this filter experimental, so check it after big updates.
 *
 * @param string[] $blocks Block names to mark.
 * @return string[]
 */
function eo_mark_free_delivery_meter( $blocks ) {
	$blocks[] = 'ember-oak/free-delivery-meter';
	return $blocks;
}
add_filter( '__experimental_woocommerce_blocks_add_data_attributes_to_block', __NAMESPACE__ . '\\eo_mark_free_delivery_meter' );

/**
 * Give WooCommerce our script, so it loads before the Cart block draws itself.
 *
 * @param object $registry WooCommerce's list of Cart integrations.
 */
function eo_register_free_delivery_meter( $registry ) {
	// Loaded here because the interface only exists when WooCommerce is active.
	require_once __DIR__ . '/class-free-delivery-rule.php';
	require_once __DIR__ . '/class-free-delivery-meter-integration.php';

	$registry->register( new Free_Delivery_Meter_Integration() );
}
add_action( 'woocommerce_blocks_cart_block_registration', __NAMESPACE__ . '\\eo_register_free_delivery_meter' );
