<?php
/**
 * Shop and category pages.
 *
 * @package ember-oak
 */

defined( 'ABSPATH' ) || exit;

/**
 * Show three full rows of four products on each shop page.
 *
 * @return int
 */
function eo_products_per_page() {
	return 12;
}
// After WooCommerce's own default, so ours is the one that counts.
add_filter( 'loop_shop_per_page', 'eo_products_per_page', 20 );

/**
 * Show "From $28.00" instead of a price range on products with sizes.
 *
 * @param string              $price   The price range HTML.
 * @param WC_Product_Variable $product The variable product.
 * @return string
 */
function eo_variable_price_from( $price, $product ) {
	$lowest = $product->get_variation_price( 'min', true );

	// One price for every size needs no "From".
	if ( $lowest === $product->get_variation_price( 'max', true ) ) {
		return $price;
	}

	/* translators: %s: the lowest price of the product. */
	return sprintf( esc_html__( 'From %s', 'ember-oak' ), wc_price( $lowest ) ) . $product->get_price_suffix();
}
add_filter( 'woocommerce_variable_price_html', 'eo_variable_price_from', 10, 2 );

/**
 * The address of the shop page, for the header and footer links.
 *
 * @return string
 */
function eo_get_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '#';
}

/**
 * The address of the Gift sets category, or the shop if it is missing.
 *
 * @return string
 */
function eo_get_gift_sets_url() {
	$url = get_term_link( 'gift-sets', 'product_cat' );

	return is_wp_error( $url ) ? eo_get_shop_url() : $url;
}
