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

/**
 * Tell the browser how wide each card photo appears, and load the first row
 * right away because it is on screen already.
 *
 * @param string   $html     The Product Image block's HTML.
 * @param array    $block    The parsed block.
 * @param WP_Block $instance The block being rendered.
 * @return string
 */
function eo_card_image_loading( $html, $block, $instance ) {
	static $count = 0;

	if ( ! function_exists( 'is_shop' ) ) {
		return $html;
	}

	$in_shop = is_shop() || is_product_category();
	// The product gallery uses this block too. A related card shows another product.
	$is_related = is_product() && get_queried_object_id() !== (int) ( $instance->context['postId'] ?? 0 );

	if ( ! $in_shop && ! $is_related ) {
		return $html;
	}

	$tags = new WP_HTML_Tag_Processor( $html );

	if ( ! $tags->next_tag( 'img' ) ) {
		return $html;
	}

	++$count;

	// Match the columns in assets/css/product-card.css.
	$sizes = '(max-width: 560px) 85vw, (max-width: 960px) 45vw, 260px';

	// Four cards make the first row of the shop. All others stay lazy, related
	// products included, because they start below the fold.
	if ( $in_shop && $count <= 4 ) {
		$tags->set_attribute( 'loading', 'eager' );

		// The first photo is likely the largest thing on screen.
		if ( 1 === $count ) {
			$tags->set_attribute( 'fetchpriority', 'high' );
		}
	} else {
		// "auto" only works on lazy photos.
		$tags->set_attribute( 'loading', 'lazy' );
		$sizes = 'auto, ' . $sizes;
	}

	$tags->set_attribute( 'sizes', $sizes );

	return $tags->get_updated_html();
}
add_filter( 'render_block_woocommerce/product-image', 'eo_card_image_loading', 10, 3 );

/**
 * Say "basket" on the product page's button, as the design does.
 *
 * @return string
 */
function eo_add_to_basket_text() {
	return __( 'Add to basket', 'ember-oak' );
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'eo_add_to_basket_text' );

/**
 * Add each option's price to its chip on the product page, or "Sold out". CSS
 * shows it under the name, so WooCommerce's own chips keep doing the choosing.
 *
 * @param string $html The chips block's HTML.
 * @return string
 */
function eo_add_chip_prices( $html ) {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return $html;
	}

	$prices = eo_get_option_prices( wc_get_product( get_queried_object_id() ) );
	$tags   = new WP_HTML_Tag_Processor( $html );

	while ( $tags->next_tag( 'button' ) ) {
		$value = $tags->get_attribute( 'value' );

		if ( ! isset( $prices[ $value ] ) ) {
			continue;
		}

		$tags->set_attribute( 'data-eo-price', $prices[ $value ] );
		// Can't be chosen: CSS stops the mouse and tabindex stops the Tab key. Not
		// "disabled", because WooCommerce's script removes that again.
		if ( __( 'Sold out', 'ember-oak' ) === $prices[ $value ] ) {
			$tags->add_class( 'eo-sold-out' );
			$tags->set_attribute( 'aria-disabled', 'true' );
			$tags->set_attribute( 'tabindex', '-1' );
		}

		// Screen readers get the same text. Not aria-label: WooCommerce's script
		// sets that back to the name alone once the page has loaded.
		$tags->set_attribute( 'aria-description', $prices[ $value ] );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_woocommerce/product-filter-chips', 'eo_add_chip_prices' );

/**
 * The text under each option of a variable product, such as Small and Large:
 * its price, or "Sold out".
 *
 * Returns nothing when there is more than one choice to make (size and scent,
 * say), because one price per option would then be misleading.
 *
 * @param WC_Product|false|null $product The product.
 * @return array<string, string> Option value => plain text.
 */
function eo_get_option_prices( $product ) {
	if ( ! $product instanceof WC_Product_Variable || 1 !== count( $product->get_variation_attributes() ) ) {
		return array();
	}

	$prices = array();

	foreach ( $product->get_children() as $variation_id ) {
		$variation = wc_get_product( $variation_id );

		if ( ! $variation instanceof WC_Product_Variation || ! $variation->variation_is_visible() || '' === $variation->get_price() ) {
			continue;
		}

		$value = current( $variation->get_attributes() );

		if ( ! $variation->is_in_stock() ) {
			$prices[ $value ] = __( 'Sold out', 'ember-oak' );
			continue;
		}

		$price = wc_price( wc_get_price_to_display( $variation ) );

		// wc_price() returns HTML. An attribute needs plain text.
		$prices[ $value ] = html_entity_decode( wp_strip_all_tags( $price ), ENT_QUOTES, 'UTF-8' );
	}

	return $prices;
}
